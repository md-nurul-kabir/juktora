<script setup>
import { ref, onMounted } from 'vue'
import { Plus, Pencil, Trash2, HelpCircle } from 'lucide-vue-next'
import { useResource } from '../../../composables/useResource'
import { confirmDelete, toastSuccess, toastError, firstApiError } from '../../../lib/alert'
import EmptyState from '../../../components/ui/EmptyState.vue'

const { items: faqs, loading, fetchAll, create, update, errors, saving, remove } = useResource('/api/v1/admin/faqs')
const showForm = ref(false)
const editingId = ref(null)
const emptyForm = () => ({ question: '', answer: '', sort_order: 0, is_published: true })
const form = ref(emptyForm())

onMounted(() => fetchAll())

function open(faq = null) {
  editingId.value = faq?.id ?? null
  form.value = faq ? { question: faq.question, answer: faq.answer, sort_order: faq.sort_order, is_published: faq.is_published } : emptyForm()
  showForm.value = true
}

async function submit() {
  const editing = Boolean(editingId.value)
  try {
    if (editing) await update(editingId.value, form.value)
    else await create(form.value)
    form.value = emptyForm()
    editingId.value = null
    showForm.value = false
    toastSuccess(editing ? 'FAQ updated.' : 'FAQ added.')
    await fetchAll()
  } catch (error) {
    toastError(firstApiError(error, 'Could not save this FAQ.'))
  }
}

async function handleDelete(faq) {
  if (!await confirmDelete({ title: `Delete “${faq.question}”?` })) return
  try {
    await remove(faq.id)
    toastSuccess('FAQ deleted.')
  } catch (error) {
    toastError(firstApiError(error))
  }
}
</script>

<template>
  <div>
    <header class="mb-6 flex items-center justify-between">
      <div><h1 class="font-display text-2xl font-semibold text-ink-900">FAQs</h1><p class="mt-0.5 text-sm text-gray-500">Answers shown on the public FAQ page.</p></div>
      <button class="btn-primary" @click="showForm ? (showForm = false) : open()"><Plus class="h-4 w-4" />{{ showForm ? 'Close' : 'New FAQ' }}</button>
    </header>

    <form v-if="showForm" class="card mb-6 space-y-4 p-6" @submit.prevent="submit">
      <h2 class="font-display font-semibold">{{ editingId ? 'Edit FAQ' : 'New FAQ' }}</h2>
      <label class="block"><span class="label">Question</span><input v-model="form.question" class="input" required maxlength="500" /><span v-if="errors.question" class="field-error">{{ errors.question[0] }}</span></label>
      <label class="block"><span class="label">Answer</span><textarea v-model="form.answer" class="input" rows="4" required /><span v-if="errors.answer" class="field-error">{{ errors.answer[0] }}</span></label>
      <div class="flex flex-wrap items-center gap-5"><label class="label">Sort order<input v-model.number="form.sort_order" type="number" min="0" class="input mt-1 w-32" /></label><label class="mt-5 flex items-center gap-2 text-sm"><input v-model="form.is_published" type="checkbox" />Published</label></div>
      <button type="submit" class="btn-primary" :disabled="saving">{{ saving ? 'Saving…' : editingId ? 'Save changes' : 'Add FAQ' }}</button>
    </form>

    <EmptyState v-if="!loading && faqs.length === 0" message="No FAQs yet." />
    <div v-else class="space-y-3">
      <article v-for="faq in faqs" :key="faq.id" class="card flex items-start justify-between gap-4 p-4">
        <div class="flex gap-3"><HelpCircle class="mt-0.5 h-5 w-5 shrink-0 text-brand-500" /><div><p class="font-medium text-sm text-ink-900">{{ faq.question }} <span class="badge" :class="faq.is_published ? 'badge-green' : 'badge-gray'">{{ faq.is_published ? 'Published' : 'Hidden' }}</span></p><p class="mt-1 whitespace-pre-line text-sm text-gray-500">{{ faq.answer }}</p></div></div>
        <div class="flex shrink-0 gap-1"><button class="icon-btn" title="Edit FAQ" @click="open(faq)"><Pencil class="h-4 w-4" /></button><button class="icon-btn hover:!text-red-600" title="Delete FAQ" @click="handleDelete(faq)"><Trash2 class="h-4 w-4" /></button></div>
      </article>
    </div>
  </div>
</template>
