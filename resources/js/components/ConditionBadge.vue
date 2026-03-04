<script setup lang="ts">
defineProps<{
  condition: string
}>()

const getColor = (condition: string) => {
  switch (condition) {
    case 'good':
      return 'bg-green-100 text-green-800'
    case 'fair':
      return 'bg-yellow-100 text-yellow-800'
    case 'damaged':
      return 'bg-red-100 text-red-800'
    default:
      return 'bg-gray-100 text-gray-800'
  }
}
</script>

<template>
  <span :class="['inline-flex items-center rounded-full px-3 py-1 text-sm font-medium', getColor(condition)]">
    {{ condition.charAt(0).toUpperCase() + condition.slice(1) }}
  </span>
</template>
