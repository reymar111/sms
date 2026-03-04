<script setup lang="ts">
import EventStatusBadge from '@/Components/EventStatusBadge.vue'
import FormatBadge from '@/Components/FormatBadge.vue'
import SportBadge from '@/Components/SportBadge.vue'

defineProps<{
  event: {
    id: number
    name: string
    format: string
    start_date: string
    end_date: string
    status: string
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
      <div class="flex items-start justify-between gap-2">
        <h3 class="text-lg font-semibold text-gray-900">{{ event.name }}</h3>
        <EventStatusBadge :status="event.status" />
      </div>

      <div class="flex gap-2">
        <SportBadge :name="event.sport.name" />
        <FormatBadge :format="event.format" />
      </div>

      <div class="space-y-1 border-t border-gray-200 pt-3 text-sm text-gray-600">
        <div>{{ event.start_date }} to {{ event.end_date }}</div>
      </div>
    </div>
  </div>
</template>
