<script setup lang="ts">
import { ref } from 'vue'

interface Props {
  title: string
  message: string
  confirmLabel?: string
  confirmButtonClass?: string
  isOpen?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  confirmLabel: 'Confirm',
  confirmButtonClass: 'bg-red-600 hover:bg-red-700',
  isOpen: false,
})

const emit = defineEmits<{
  confirmed: []
  cancelled: []
}>()

const isOpen = ref(props.isOpen)

const confirm = () => {
  emit('confirmed')
  isOpen.value = false
}

const cancel = () => {
  emit('cancelled')
  isOpen.value = false
}

const openModal = () => {
  isOpen.value = true
}

const closeModal = () => {
  isOpen.value = false
}

defineExpose({ openModal, closeModal })
</script>

<template>
  <Teleport to="body" v-if="isOpen">
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
        <h3 class="text-lg font-semibold text-gray-900">{{ title }}</h3>
        <p class="mt-2 text-sm text-gray-600">{{ message }}</p>

        <div class="mt-6 flex justify-end gap-3">
          <button
            type="button"
            @click="cancel"
            class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300"
          >
            Cancel
          </button>
          <button
            type="button"
            @click="confirm"
            :class="['rounded-md px-4 py-2 text-sm font-medium text-white', confirmButtonClass]"
          >
            {{ confirmLabel }}
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>
