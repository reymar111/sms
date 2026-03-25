<script setup lang="ts">
defineProps<{
  format: string
}>()

const formatLabels = {
  single_elimination: 'Single Elimination',
  round_robin: 'Round Robin',
}

const formatColors = {
  single_elimination: 'bg-purple-100 text-purple-800',
  round_robin: 'bg-orange-100 text-orange-800',
}
</script>

<template>
  <span :class="['inline-flex items-center rounded-full px-3 py-1 text-xs font-medium', formatColors[format] || 'bg-gray-100 text-gray-800']">
    {{ formatLabels[format] || format }}
  </span>
</template>
