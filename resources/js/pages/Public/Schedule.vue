<script lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue'

export default {
  layout: PublicLayout,
}
</script>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head } from '@inertiajs/vue3'


interface Match {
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

interface Game {
  id: number
  name: string
  format: string
  sport: Sport
  matches: Match[]
}

const props = defineProps<{
  games: Game[]
}>()

const selectedSportId = ref<number | null>(null)

const uniqueSports = computed(() => {
  const sports = new Map<number, Sport>()
  props.games.forEach((game: Game) => {
    if (!sports.has(game.sport.id)) {
      sports.set(game.sport.id, game.sport)
    }
  })
  return Array.from(sports.values())
})

const gamesBySport = computed(() => {
  if (!selectedSportId.value) return []
  return props.games.filter((g: Game) => g.sport.id === selectedSportId.value)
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

    <!-- Games for Selected Sport -->
    <div v-if="gamesBySport.length > 0" class="space-y-6">
      <div v-for="game in gamesBySport" :key="game.id" class="overflow-x-auto rounded-lg bg-white shadow">
        <h2 class="border-b border-gray-200 px-6 py-3 text-lg font-semibold text-gray-900">{{ game.name }}</h2>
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
            <tr v-for="match in game.matches" :key="match.id" class="border-b border-gray-200 hover:bg-gray-50">
              <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ match.home_team?.name || '' }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">vs</td>
              <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ match.away_team?.name || '' }}</td>
              <td class="px-6 py-4 text-sm text-center font-medium">
                <span v-if="match.status === 'completed' && match.result">
                  {{ match.result.score_home }} - {{ match.result.score_away }}
                </span>
                <span v-else class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-800">
                  {{ match.status }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm font-medium text-gray-900">
                <span v-if="match.result?.score_home !== undefined && match.result?.score_away !== undefined" class="inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                  <span v-if="match.result.score_home > match.result.score_away">{{ match.home_team?.name }}</span>
                  <span v-else-if="match.result.score_away > match.result.score_home">{{ match.away_team?.name }}</span>
                  <span v-else>Draw</span>
                </span>
                <span v-else class="text-gray-400">-</span>
              </td>
            </tr>
          </tbody>
        </table>
        <div v-if="game.matches.length === 0" class="py-12 text-center text-gray-500">
          No matches scheduled for this game.
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="rounded-lg border border-gray-200 bg-gray-50 p-8 text-center text-gray-600">
      <p>No scheduled games for this sport</p>
    </div>
  </div>
</template>
