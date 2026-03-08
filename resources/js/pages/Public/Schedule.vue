<script lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue'

export default {
  layout: PublicLayout,
}
</script>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import GameRow from '@/Components/Events/GameRow.vue'


interface Game {
  id: number
  round?: number
  status: string
  home_team?: { id: number; name: string } | null
  away_team?: { id: number; name: string } | null
  scheduled_at?: string | null
  venue?: string | null
  result?: { score_home: number; score_away: number; winner_team_id?: number | null } | null
}

interface Sport {
  id: number
  name: string
}

interface Event {
  id: number
  name: string
  format: string
  sport: Sport
  games: Game[]
}

const props = defineProps<{
  events: Event[]
}>()

const selectedSportId = ref<number | null>(null)

const uniqueSports = computed(() => {
  const sports = new Map<number, Sport>()
  props.events.forEach((event: Event) => {
    if (!sports.has(event.sport.id)) {
      sports.set(event.sport.id, event.sport)
    }
  })
  return Array.from(sports.values())
})

const eventsBySport = computed(() => {
  if (!selectedSportId.value) return []
  return props.events.filter((e: Event) => e.sport.id === selectedSportId.value)
})

// Initialize selected sport to first sport
const initializeSport = () => {
  if (uniqueSports.value.length > 0) {
    selectedSportId.value = uniqueSports.value[0].id
  }
}

initializeSport()
</script>

<template>
  <div>
    <Head title="Schedule" />

    <!-- Header -->
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-900">Schedule</h1>
      <p class="mt-2 text-gray-600">View all games and upcoming matches</p>
    </div>

    <!-- Sports Chips -->
    <div v-if="uniqueSports.length > 0" class="mb-6">
      <h2 class="mb-3 text-sm font-semibold text-gray-700 uppercase">Select Sport</h2>
      <div class="overflow-x-auto">
        <div class="flex gap-2 pb-2">
          <button
            v-for="sport in uniqueSports"
            :key="sport.id"
            @click="selectedSportId = sport.id"
            :class="[
              'whitespace-nowrap rounded-full px-4 py-2 text-sm font-medium transition',
              selectedSportId === sport.id
                ? 'bg-blue-600 text-white'
                : 'bg-gray-200 text-gray-700 hover:bg-gray-300',
            ]"
          >
            {{ sport.name }}
          </button>
        </div>
      </div>
    </div>

    <!-- Events for Selected Sport -->
    <div v-if="eventsBySport.length > 0" class="space-y-6">
      <div v-for="event in eventsBySport" :key="event.id" class="overflow-x-auto rounded-lg bg-white shadow">
        <h2 class="border-b border-gray-200 px-6 py-3 text-lg font-semibold text-gray-900">{{ event.name }}</h2>
        <table class="w-full">
          <thead class="border-b border-gray-200 bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Team 1</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900"></th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Team 2</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Score</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Winner</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="game in event.games" :key="game.id" class="border-b border-gray-200 hover:bg-gray-50">
              <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ game.home_team?.name || '' }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">vs</td>
              <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ game.away_team?.name || '' }}</td>
              <td class="px-6 py-4 text-sm text-center font-medium">
                <span v-if="game.status === 'completed' && game.result">
                  {{ game.result.score_home }} - {{ game.result.score_away }}
                </span>
                <span v-else class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-800">
                  {{ game.status }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm font-medium text-gray-900">
                <span v-if="game.result?.score_home !== undefined && game.result?.score_away !== undefined" class="inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                  <span v-if="game.result.score_home > game.result.score_away">{{ game.home_team?.name }}</span>
                  <span v-else-if="game.result.score_away > game.result.score_home">{{ game.away_team?.name }}</span>
                  <span v-else>Draw</span>
                </span>
                <span v-else class="text-gray-400">—</span>
              </td>
            </tr>
          </tbody>
        </table>
        <div v-if="event.games.length === 0" class="py-12 text-center text-gray-500">
          No games scheduled for this event.
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="rounded-lg border border-gray-200 bg-gray-50 p-8 text-center text-gray-600">
      <p>No scheduled events for this sport</p>
    </div>
  </div>
</template>
