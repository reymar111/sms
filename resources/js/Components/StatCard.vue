<script setup lang="ts">
defineProps<{
  label: string
  value: number | string
  description?: string
  icon?: string
}>()
</script>

<template>
  <div class="rounded-lg bg-white p-6 shadow">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-sm font-medium text-gray-600">{{ label }}</p>
        <p class="mt-2 text-3xl font-bold text-gray-900">{{ value }}</p>
        <p v-if="description" class="mt-1 text-xs text-gray-500">{{ description }}</p>
      </div>
      <div v-if="icon" class="text-4xl">{{ icon }}</div>
    </div>
  </div>
</template>
