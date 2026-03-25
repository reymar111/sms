<script setup lang="ts">
defineProps<{
  teamName: string
}>()
</script>

<template>
  <div class="inline-flex items-center gap-1 rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-900">
    <span>🏆</span>
    <span>{{ teamName }}</span>
  </div>
</template>
