<script setup>
import { Plus, Trash2, ChevronUp, ChevronDown } from 'lucide-vue-next'
const props = defineProps({ modelValue: { type: Array, default: () => [] }, max: { type: Number, default: 8 }, icons: { type: Array, default: () => [] }, label: { type: String, default: 'Items' } })
const emit = defineEmits(['update:modelValue'])
function update(index, key, value) { const rows = props.modelValue.map((item, i) => i === index ? { ...item, [key]: value } : item); emit('update:modelValue', rows) }
function add() { if (props.modelValue.length < props.max) emit('update:modelValue', [...props.modelValue, { title: '', text: '', icon: '' }]) }
function remove(index) { emit('update:modelValue', props.modelValue.filter((_, i) => i !== index)) }
function move(index, delta) { const rows = [...props.modelValue]; const target = index + delta; if (target < 0 || target >= rows.length) return; [rows[index], rows[target]] = [rows[target], rows[index]]; emit('update:modelValue', rows) }
</script>

<template>
  <fieldset class="space-y-3"><legend class="label">{{ label }}</legend>
    <div v-for="(item, index) in modelValue" :key="index" class="rounded-xl border border-cream-200 p-4">
      <div class="mb-3 flex justify-end gap-1"><button type="button" class="icon-btn" aria-label="Move up" :disabled="index === 0" @click="move(index, -1)"><ChevronUp class="h-4 w-4" /></button><button type="button" class="icon-btn" aria-label="Move down" :disabled="index === modelValue.length - 1" @click="move(index, 1)"><ChevronDown class="h-4 w-4" /></button><button type="button" class="icon-btn text-red-600" aria-label="Remove item" @click="remove(index)"><Trash2 class="h-4 w-4" /></button></div>
      <label class="label">Title<input class="input" maxlength="120" :value="item.title" @input="update(index, 'title', $event.target.value)" /></label>
      <label class="label mt-3">Text<textarea class="input" maxlength="600" rows="3" :value="item.text" @input="update(index, 'text', $event.target.value)" /></label>
      <label v-if="icons.length" class="label mt-3">Icon<select class="input" :value="item.icon" @change="update(index, 'icon', $event.target.value)"><option value="">No icon</option><option v-for="icon in icons" :key="icon" :value="icon">{{ icon }}</option></select></label>
    </div>
    <button type="button" class="btn-secondary btn-sm" :disabled="modelValue.length >= max" @click="add"><Plus class="h-4 w-4" />Add {{ label.toLowerCase() }}</button>
  </fieldset>
</template>
