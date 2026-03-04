<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'
import { defineOptions } from 'vue'
import EventStatusBadge from '@/Components/EventStatusBadge.vue'
import RoundRobinTable from '@/Components/Events/RoundRobinTable.vue'
import BracketTree from '@/Components/Events/BracketTree.vue'

defineOptions({
  layout: PublicLayout,
})

interface Game {
  id: number
  round?: number
  status: string
  homeTeam?: { id: number; name: string } | null
  awayTeam?: { id: number; name: string } | null
  scheduled_at?: string | null
  venue?: string | null
  result?: { score_home: number; score_away: number } | null
}

interface Event {
  id: number
  name: string
  status: string
  format: string
  sport: { name: string }
  games: Game[]
}

const props = defineProps<{
  events: Event[]
}>()

const selectedEventId = ref<number | null>(props.events?.[0]?.id ?? null)

const selectedEvent = computed(() => {
  if (!selectedEventId.value) return null
  return props.events.find((e) => e.id === selectedEventId.value) ?? null
})

const groupedGames = computed(() => {
  if (!selectedEvent.value) return []

  const grouped: { [key: number]: Game[] } = {}
  selectedEvent.value.games.forEach((game) => {
    const round = game.round ?? 1
    if (!grouped[round]) {
      grouped[round] = []
    }
    grouped[round].push(game)
  })

  return Object.entries(grouped)
    .map(([round, games]) => ({
      round: parseInt(round),
      games,
    }))
    .sort((a, b) => a.round - b.round)
})
</script>

<template>
  <div>
    <Head title="Schedule" />

    <!-- Header -->
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-900">Schedule</h1>
      <p class="mt-2 text-gray-600">View all games and upcoming matches</p>
    </div>

    <!-- Events Tabs -->
    <div v-if="events.length > 0" class="mb-8 overflow-x-auto">
      <div class="flex gap-2 pb-2">
        <button
          v-for="event in events"
          :key="event.id"
          @click="selectedEventId = event.id"
          :class="[
            'whitespace-nowrap rounded-full px-4 py-2 text-sm font-medium transition',
            selectedEventId === event.id
              ? 'bg-blue-600 text-white'
              : 'bg-gray-200 text-gray-700 hover:bg-gray-300',
          ]"
        >
          {{ event.name }}
          <EventStatusBadge :status="event.status" />
        </button>
      </div>
    </div>

    <!-- Games Display -->
    <div v-if="selectedEvent" class="bg-white rounded-lg shadow">
      <!-- Single Elimination Bracket -->
      <div v-if="selectedEvent.format === 'single_elimination'">
        <div class="p-6">
          <h2 class="mb-6 text-xl font-semibold text-gray-900">{{ selectedEvent.name }} - Bracket</h2>
          <BracketTree :games-by-round="groupedGames" />
        </div>
      </div>

      <!-- Round Robin Schedule -->
      <div v-else>
        <div class="p-6">
          <h2 class="mb-6 text-xl font-semibold text-gray-900">{{ selectedEvent.name }} - Schedule</h2>
          <RoundRobinTable :games-by-round="groupedGames" :show-score-link="false" />
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="rounded-lg border border-gray-200 bg-gray-50 p-8 text-center text-gray-600">
      <p>No scheduled events at this time</p>
    </div>
  </div>
</template>
