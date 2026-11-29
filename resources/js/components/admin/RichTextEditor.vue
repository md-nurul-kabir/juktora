<script setup>
import { watch, onBeforeUnmount, ref } from "vue";
import { useEditor, EditorContent } from "@tiptap/vue-3";
import StarterKit from "@tiptap/starter-kit";
import { Mark, Node } from "@tiptap/core";
import { ImagePlus, Link2 } from "lucide-vue-next";
import api from "../../lib/api";
import { toastError, firstApiError } from "../../lib/alert";

const props = defineProps({ modelValue: { type: String, default: "" } });
const emit = defineEmits(["update:modelValue"]);
const imageInput = ref(null);
const uploading = ref(false);
const linkEditorOpen = ref(false);
const linkUrl = ref('');
const linkText = ref('');
const linkNewTab = ref(true);
const linkHasSelection = ref(false);
const linkIsExisting = ref(false);
const InlineImage = Node.create({
    name: 'inlineImage', group: 'inline', inline: true, draggable: true,
    addAttributes: () => ({ src: { default: null }, alt: { default: '' } }),
    parseHTML: () => [{ tag: 'img[src]' }],
    renderHTML: ({ HTMLAttributes }) => ['img', { ...HTMLAttributes, class: 'inline-editor-image' }],
});
const SafeLink = Mark.create({
    name: 'link',
    inclusive: false,
    addAttributes: () => ({
        href: { default: null, parseHTML: element => element.getAttribute('href') },
        target: { default: null, parseHTML: element => element.getAttribute('target') },
        rel: { default: null, parseHTML: element => element.getAttribute('rel') },
    }),
    parseHTML: () => [{ tag: 'a[href]' }],
    renderHTML: ({ HTMLAttributes }) => ['a', { ...HTMLAttributes, class: 'text-brand-700 underline underline-offset-2' }, 0],
});

// StarterKit + default paste handling already preserves pasted Unicode
// (Bengali, etc.) since it works on the contenteditable DOM, not a
// custom parser — no special config needed for non-Latin scripts.
const editor = useEditor({
    content: props.modelValue,
    extensions: [StarterKit, InlineImage, SafeLink],
    onUpdate: ({ editor }) => emit("update:modelValue", editor.getHTML()),
    editorProps: {
        attributes: {
            class: "prose prose-sm max-w-none min-h-[220px] focus:outline-none px-3 py-2",
        },
    },
});

watch(
    () => props.modelValue,
    (value) => {
        if (editor.value && value !== editor.value.getHTML()) {
            editor.value.commands.setContent(value, false);
        }
    }
);

onBeforeUnmount(() => editor.value?.destroy());

function toggle(action) {
    if (!editor.value) return;
    const chain = editor.value.chain().focus();
    action(chain).run();
}

function openLinkEditor() {
    if (!editor.value) return;
    const attrs = editor.value.getAttributes('link');
    const selection = editor.value.state.selection;
    linkHasSelection.value = !selection.empty;
    linkIsExisting.value = Boolean(attrs.href);
    linkUrl.value = attrs.href || '';
    linkText.value = selection.empty ? '' : editor.value.state.doc.textBetween(selection.from, selection.to, ' ');
    linkNewTab.value = attrs.target === '_blank' || !attrs.href;
    linkEditorOpen.value = true;
}

function applyLink() {
    const href = linkUrl.value.trim();
    const decoded = href.replace(/[\u0000-\u0020]/g, '');
    const safe = /^(https?:\/\/|mailto:|tel:|\/|#)/i.test(decoded);
    if (!safe) {
        toastError('Enter a valid http, https, mailto, tel, or site-relative link.');
        return;
    }
    const attrs = { href, target: linkNewTab.value ? '_blank' : null, rel: linkNewTab.value ? 'noopener noreferrer' : null };
    const activeEditor = editor.value;
    if (!activeEditor) return;
    if (activeEditor.state.selection.empty) {
        const text = linkText.value.trim() || href;
        activeEditor.chain().focus().insertContent({ type: 'text', text, marks: [{ type: 'link', attrs }] }).run();
    } else {
        activeEditor.chain().focus().extendMarkRange('link').setMark('link', attrs).run();
    }
    linkEditorOpen.value = false;
}

function removeLink() {
    editor.value?.chain().focus().extendMarkRange('link').unsetMark('link').run();
    linkEditorOpen.value = false;
}

async function uploadInlineImage(event) {
    const file = event.target.files?.[0];
    event.target.value = '';
    if (!file) return;
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 4 * 1024 * 1024) {
        toastError('Choose a JPG, PNG, or WebP image smaller than 4 MB.');
        return;
    }
    const body = new FormData(); body.append('image', file); uploading.value = true;
    try {
        const { data } = await api.post('/api/v1/admin/uploads/image', body);
        editor.value?.chain().focus().insertContent({ type: 'inlineImage', attrs: { src: data.data.url, alt: file.name } }).run();
    } catch (error) { toastError(firstApiError(error, 'Could not upload the image.')); }
    finally { uploading.value = false; }
}
</script>

<template>
    <div class="border border-gray-300 rounded-md overflow-hidden">
        <div class="flex flex-wrap gap-1 border-b border-gray-200 bg-gray-50 px-2 py-1">
            <button type="button" class="px-2 py-1 text-sm rounded hover:bg-gray-200" @click="toggle(c => c.toggleBold())">B</button>
            <button type="button" class="px-2 py-1 text-sm italic rounded hover:bg-gray-200" @click="toggle(c => c.toggleItalic())">I</button>
            <button type="button" class="px-2 py-1 text-sm rounded hover:bg-gray-200" @click="toggle(c => c.toggleBulletList())">List</button>
            <button type="button" class="px-2 py-1 text-sm rounded hover:bg-gray-200" @click="toggle(c => c.toggleHeading({ level: 2 }))">H2</button>
            <button type="button" class="px-2 py-1 text-sm rounded hover:bg-gray-200" @click="toggle(c => c.toggleBlockquote())">Quote</button>
            <button type="button" class="inline-flex items-center gap-1 rounded px-2 py-1 text-sm hover:bg-gray-200" @mousedown.prevent="openLinkEditor"><Link2 class="h-4 w-4" />Link</button>
            <button type="button" class="inline-flex items-center gap-1 rounded px-2 py-1 text-sm hover:bg-gray-200" :disabled="uploading" @click="imageInput?.click()"><ImagePlus class="h-4 w-4" />{{ uploading ? 'Uploading…' : 'Insert image' }}</button>
            <input ref="imageInput" class="hidden" type="file" accept="image/jpeg,image/png,image/webp" @change="uploadInlineImage" />
        </div>
        <form v-if="linkEditorOpen" class="grid gap-3 border-b border-gray-200 bg-white p-3 sm:grid-cols-2" @submit.prevent="applyLink">
            <label class="text-xs font-medium text-gray-700">URL<input v-model="linkUrl" type="text" inputmode="url" placeholder="https://example.com" class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm" required /></label>
            <label v-if="!linkHasSelection" class="text-xs font-medium text-gray-700">Link text<input v-model="linkText" type="text" placeholder="Link label (optional)" class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm" /></label>
            <label class="flex items-center gap-2 text-sm text-gray-700"><input v-model="linkNewTab" type="checkbox" class="rounded border-gray-300 text-brand-600" />Open in new tab</label>
            <div class="flex flex-wrap items-center justify-end gap-2 sm:col-span-2"><button v-if="linkIsExisting" type="button" class="rounded px-3 py-2 text-sm text-red-700 hover:bg-red-50" @click="removeLink">Remove link</button><button type="button" class="rounded px-3 py-2 text-sm hover:bg-gray-100" @click="linkEditorOpen = false">Cancel</button><button type="submit" class="rounded bg-brand-600 px-3 py-2 text-sm font-medium text-white hover:bg-brand-700">Apply link</button></div>
        </form>
        <editor-content :editor="editor" />
    </div>
</template>
