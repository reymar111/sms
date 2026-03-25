<script setup lang="ts">
defineProps<{
  scoreHome: number | null
  scoreAway: number | null
  homeTeam: string
  awayTeam: string
}>()
</script>

<template>
  <div class="text-center">
    <div class="text-2xl font-bold text-gray-900">
      <span :class="{ 'font-bold text-green-600': scoreHome !== null && scoreHome > scoreAway }">
        {{ homeTeam }}
      </span>
      <span class="text-gray-600 mx-2">{{ scoreHome ?? '—' }} - {{ scoreAway ?? '—' }}</span>
      <span :class="{ 'font-bold text-green-600': scoreAway !== null && scoreAway > scoreHome }">
        {{ awayTeam }}
      </span>
    </div>
  </div>
</template>
