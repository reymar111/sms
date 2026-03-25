<script setup lang="ts">
defineProps<{
  status: string
}>()

const statusColors = {
  upcoming: 'bg-blue-100 text-blue-800',
  ongoing: 'bg-green-100 text-green-800',
  completed: 'bg-gray-100 text-gray-800',
}
</script>

<template>
  <span :class="['inline-flex items-center rounded-full px-3 py-1 text-xs font-medium', statusColors[status] || 'bg-gray-100 text-gray-800']">
    {{ status }}
  </span>
</template>
