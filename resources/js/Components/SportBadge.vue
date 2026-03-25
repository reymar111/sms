<script setup lang="ts">
defineProps<{
  name: string
}>()
</script>

<template>
  <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800">
    {{ name }}
  </span>
</template>
