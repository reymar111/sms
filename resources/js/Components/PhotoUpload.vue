<script setup lang="ts">
import { ref } from 'vue'

interface Props {
  modelValue?: File | null
  currentPhoto?: string
}

const props = withDefaults(defineProps<Props>(), {
  currentPhoto: undefined,
})

const emit = defineEmits<{
  'update:modelValue': [file: File | null]
}>()

const preview = ref<string | undefined>(props.currentPhoto)
const fileInput = ref<HTMLInputElement>()

const handleFileChange = (e: Event) => {
  const target = e.target as HTMLInputElement
  const file = target.files?.[0]

  if (file) {
    const reader = new FileReader()
    reader.onload = (e) => {
      preview.value = e.target?.result as string
    }
    reader.readAsDataURL(file)
    emit('update:modelValue', file)
  }
}

const triggerFileInput = () => {
  fileInput.value?.click()
}
</script>

<template>
  <div class="flex flex-col items-center gap-4">
    <div v-if="preview" class="relative h-32 w-32 overflow-hidden rounded-lg bg-gray-100">
      <img :src="preview" alt="Preview" class="h-full w-full object-cover" />
      <button
        type="button"
        @click="triggerFileInput"
        class="absolute inset-0 flex items-center justify-center bg-black/50 opacity-0 transition-opacity hover:opacity-100"
      >
        <span class="text-sm font-medium text-white">Change photo</span>
      </button>
    </div>

    <div v-else class="flex h-32 w-32 items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-gray-50">
      <div class="text-center">
        <svg class="mx-auto h-8 w-8 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
          <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h24a4 4 0 004-4V20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
          <circle cx="18" cy="20" r="3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
          <path d="M40 12l-8 8m0 0l-4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <p class="mt-2 text-xs text-gray-500">Click to upload</p>
      </div>
    </div>

    <input
      ref="fileInput"
      type="file"
      accept="image/*"
      class="hidden"
      @change="handleFileChange"
    />

    <button
      type="button"
      @click="triggerFileInput"
      class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
    >
      {{ preview ? 'Change Photo' : 'Upload Photo' }}
    </button>
  </div>
</template>
