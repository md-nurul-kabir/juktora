<script setup>
import { onBeforeUnmount, ref, watch } from 'vue'
import { useEditor, EditorContent } from '@tiptap/vue-3'
import StarterKit from '@tiptap/starter-kit'
import { Mark, Node } from '@tiptap/core'
import { Bold, Heading2, Heading3, ImagePlus, Italic, Link2, List, ListOrdered, Quote, Undo2, Redo2 } from 'lucide-vue-next'
import api from '../../lib/api'
import { firstApiError, toastError, toastSuccess } from '../../lib/alert'

/** TipTap editor whose output matches the server-side HTML allow-list (HtmlSanitizer). */
const props = defineProps({ modelValue: { type: String, default: '' }, id: { type: String, default: undefined }, lang: { type: String, default: undefined } })
const emit = defineEmits(['update:modelValue'])
const imageInput = ref(null)
const uploading = ref(false)
const linkOpen = ref(false)
const linkUrl = ref('')
const linkNewTab = ref(true)

const InlineImage = Node.create({
    name: 'inlineImage',
    group: 'inline',
    inline: true,
    draggable: true,
    addAttributes: () => ({ src: { default: null }, alt: { default: '' } }),
    parseHTML: () => [{ tag: 'img[src]' }],
    renderHTML: ({ HTMLAttributes }) => ['img', HTMLAttributes],
})
const SafeLink = Mark.create({
    name: 'link',
    inclusive: false,
    addAttributes: () => ({
        href: { default: null, parseHTML: (el) => el.getAttribute('href') },
        target: { default: null, parseHTML: (el) => el.getAttribute('target') },
        rel: { default: null, parseHTML: (el) => el.getAttribute('rel') },
    }),
    parseHTML: () => [{ tag: 'a[href]' }],
    renderHTML: ({ HTMLAttributes }) => ['a', HTMLAttributes, 0],
})

const editor = useEditor({
    content: props.modelValue,
    extensions: [StarterKit.configure({ heading: { levels: [2, 3, 4] }, horizontalRule: false, strike: false }), InlineImage, SafeLink],
    onUpdate: ({ editor: e }) => emit('update:modelValue', e.isEmpty ? '' : e.getHTML()),
    editorProps: { attributes: { class: 'rich min-h-[200px] max-w-none px-4 py-3 focus:outline-none', ...(props.id ? { id: props.id } : {}), ...(props.lang ? { lang: props.lang } : {}) } },
})

watch(() => props.modelValue, (value) => {
    if (editor.value && value !== editor.value.getHTML() && !(value === '' && editor.value.isEmpty)) editor.value.commands.setContent(value || '', false)
})
onBeforeUnmount(() => editor.value?.destroy())

const run = (fn) => editor.value && fn(editor.value.chain().focus()).run()
const isActive = (name, attrs) => editor.value?.isActive(name, attrs)

function openLink() {
    linkUrl.value = editor.value?.getAttributes('link').href || ''
    linkOpen.value = true
}
function applyLink() {
    const href = linkUrl.value.trim()
    if (!href) {
        run((c) => c.extendMarkRange('link').unsetMark('link'))
        linkOpen.value = false
        return
    }
    if (!/^(https?:\/\/|mailto:|tel:|\/|#)/i.test(href)) {
        toastError('Enter an http(s), mailto:, tel: or site-relative link.')
        return
    }
    const attrs = { href, target: linkNewTab.value ? '_blank' : null, rel: linkNewTab.value ? 'noopener noreferrer' : null }
    if (editor.value.state.selection.empty) run((c) => c.insertContent({ type: 'text', text: href, marks: [{ type: 'link', attrs }] }))
    else run((c) => c.extendMarkRange('link').setMark('link', attrs))
    linkOpen.value = false
}

async function uploadImage(event) {
    const file = event.target.files?.[0]
    event.target.value = ''
    if (!file) return
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
        toastError('Choose a JPG, PNG or WebP image up to 5 MB.')
        return
    }
    const body = new FormData()
    body.append('image', file)
    uploading.value = true
    try {
        const { data } = await api.post('/api/v1/admin/uploads/image', body)
        run((c) => c.insertContent({ type: 'inlineImage', attrs: { src: data.data.url, alt: file.name.replace(/\.[^.]+$/, '') } }))
        toastSuccess('Image inserted.')
    } catch (error) {
        toastError(firstApiError(error, 'Could not upload the image.'))
    } finally {
        uploading.value = false
    }
}

const tools = [
    { label: 'Bold', icon: Bold, action: (c) => c.toggleBold(), active: () => isActive('bold') },
    { label: 'Italic', icon: Italic, action: (c) => c.toggleItalic(), active: () => isActive('italic') },
    { label: 'Heading 2', icon: Heading2, action: (c) => c.toggleHeading({ level: 2 }), active: () => isActive('heading', { level: 2 }) },
    { label: 'Heading 3', icon: Heading3, action: (c) => c.toggleHeading({ level: 3 }), active: () => isActive('heading', { level: 3 }) },
    { label: 'Bullet list', icon: List, action: (c) => c.toggleBulletList(), active: () => isActive('bulletList') },
    { label: 'Numbered list', icon: ListOrdered, action: (c) => c.toggleOrderedList(), active: () => isActive('orderedList') },
    { label: 'Quote', icon: Quote, action: (c) => c.toggleBlockquote(), active: () => isActive('blockquote') },
]
</script>

<template>
    <div class="overflow-hidden rounded-xl border border-line bg-surface focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-500/30">
        <div class="flex flex-wrap items-center gap-0.5 border-b border-line bg-bg px-2 py-1.5">
            <button v-for="tool in tools" :key="tool.label" type="button" class="icon-btn h-8 w-8" :class="tool.active() ? 'bg-surface text-ink-900' : ''" :aria-label="tool.label" :title="tool.label" @click="run(tool.action)">
                <component :is="tool.icon" class="h-4 w-4" :stroke-width="1.75" />
            </button>
            <button type="button" class="icon-btn h-8 w-8" :class="isActive('link') ? 'bg-surface text-ink-900' : ''" aria-label="Link" title="Link" @mousedown.prevent="openLink"><Link2 class="h-4 w-4" :stroke-width="1.75" /></button>
            <button type="button" class="icon-btn h-8 w-8" aria-label="Insert image" title="Insert image" :disabled="uploading" @click="imageInput?.click()"><ImagePlus class="h-4 w-4" :stroke-width="1.75" /></button>
            <span class="mx-1 h-5 w-px bg-line" aria-hidden="true" />
            <button type="button" class="icon-btn h-8 w-8" aria-label="Undo" @click="run((c) => c.undo())"><Undo2 class="h-4 w-4" :stroke-width="1.75" /></button>
            <button type="button" class="icon-btn h-8 w-8" aria-label="Redo" @click="run((c) => c.redo())"><Redo2 class="h-4 w-4" :stroke-width="1.75" /></button>
            <span v-if="uploading" class="ml-2 text-xs text-ink-500">Uploading…</span>
            <input ref="imageInput" type="file" class="hidden" accept="image/jpeg,image/png,image/webp" @change="uploadImage" />
        </div>
        <form v-if="linkOpen" class="flex flex-wrap items-center gap-2 border-b border-line bg-surface p-2" @submit.prevent="applyLink">
            <input v-model="linkUrl" type="text" inputmode="url" class="input h-9 min-h-0 flex-1 py-1.5 text-sm" placeholder="https://example.com (empty removes the link)" aria-label="Link URL" />
            <label class="inline-flex items-center gap-1.5 text-sm text-ink-700"><input v-model="linkNewTab" type="checkbox" class="checkbox" />New tab</label>
            <button type="submit" class="btn-primary btn-sm">Apply</button>
            <button type="button" class="btn-ghost btn-sm" @click="linkOpen = false">Cancel</button>
        </form>
        <EditorContent :editor="editor" />
    </div>
</template>
