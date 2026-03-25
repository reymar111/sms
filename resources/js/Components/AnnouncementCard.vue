<script setup lang="ts">
defineProps<{
  title: string
  body: string
  date: string
}>()

const excerpt = (text: string) => {
  if (text.length > 100) {
    return text.substring(0, 100) + '...'
  }
  return text
}

const formatDate = (dateString: string) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}
</script>

<template>
  <div class="bg-white rounded-lg shadow p-4">
    <h3 class="font-semibold text-gray-900 mb-2">{{ title }}</h3>
    <p class="text-sm text-gray-600 mb-3">
      {{ excerpt(body) }}
    </p>
    <p class="text-xs text-gray-500">
      {{ formatDate(date) }}
    </p>
  </div>
</template>
