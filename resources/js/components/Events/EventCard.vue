<script setup lang="ts">
import SportBadge from '@/Components/SportBadge.vue'

defineProps<{
  event: {
    id: number
    name: string
    start_date: string
    end_date: string
    sport: {
      id: number
      name: string
    }
  }
}>()
</script>

<template>
  <div class="rounded-lg border border-gray-200 bg-white p-6 shadow hover:shadow-lg">
    <div class="space-y-3">
      <h3 class="text-lg font-semibold text-gray-900">{{ event.name }}</h3>

      <div class="flex gap-2">
        <SportBadge :name="event.sport.name" />
      </div>

      <div class="space-y-1 border-t border-gray-200 pt-3 text-sm text-gray-600">
        <div>{{ event.start_date }} to {{ event.end_date }}</div>
      </div>
    </div>
  </div>
</template>
