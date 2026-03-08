<script setup lang="ts">
import SportBadge from '@/Components/SportBadge.vue'

defineProps<{
  event: {
    id: number
    name: string
    formatted_start_date: string
    formatted_end_date: string
    end_date: string
    sport: {
      id: number
      name: string
    }
    standings: Array<{
      id: number
      team: {
        id: number
        name: string
      }
    }>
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

      <!-- Competing Teams -->
      <div v-if="event.standings && event.standings.length > 0" class="space-y-2">
        <div class="text-xs font-semibold text-gray-700 uppercase">Competing Teams</div>
        <div class="grid grid-cols-2 gap-2">
          <span
            v-for="standing in event.standings.slice(0, 4)"
            :key="standing.team.id"
            class="rounded-full bg-blue-50 px-2 py-1 text-center text-xs text-blue-700 truncate"
          >
            {{ standing.team.name }}
          </span>
          <span
            v-if="event.standings.length > 4"
            class="rounded-full bg-gray-100 px-2 py-1 text-center text-xs text-gray-600 col-span-2"
          >
            +{{ event.standings.length - 4 }} more
          </span>
        </div>
      </div>

      <div class="space-y-1 border-t border-gray-200 pt-3 text-sm text-gray-600">
        <div>{{ event.formatted_start_date }} to {{ event.formatted_end_date }}</div>
      </div>
    </div>
  </div>
</template>
