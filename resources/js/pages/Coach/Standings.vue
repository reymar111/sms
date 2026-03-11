<script lang="ts">
import CoachLayout from '@/Layouts/CoachLayout.vue'

export default {
  layout: CoachLayout,
}
</script>

<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const props = defineProps<{
  events: Array<{
    id: number
    name: string
    status: string
    sport: { id: number; name: string }
  }>
  selectedEvent: {
    id: number
    name: string
    format: string
    sport: { id: number; name: string }
  } | null
  standings: Array<{
    id: number
    team: { id: number; name: string }
    played: number
    wins: number
    losses: number
    draws: number
    points: number
    goals_for: number
    goals_against: number
  }>
  gamesByRound: Array<{
    round: number
    games: Array<{
      id: number
      status: string
      home_team: { id: number; name: string } | null
      away_team: { id: number; name: string } | null
      result: {
        score_home: number
        score_away: number
        winner_team_id: number | null
      } | null
    }>
  }>
  filters: {
    event_id: number | null
  }
}>()

const onEventChange = (eventId: string) => {
  router.get(route('coach.standings'), { event_id: eventId }, { preserveState: true })
}
</script>

<template>
  <Head title="Standings" />

  <div class="space-y-6">
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Standings</h1>
      <p class="mt-2 text-gray-600">View standings for events involving your teams.</p>
    </div>

    <!-- Event Selector -->
    <div class="bg-white p-4 shadow sm:rounded-lg">
      <label for="event_select" class="block text-sm font-medium text-gray-700">Select Event</label>
      <select
        id="event_select"
        :value="filters.event_id || ''"
        @change="onEventChange(($event.target as HTMLSelectElement).value)"
        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 sm:w-64"
      >
        <option value="">Select an event</option>
        <option v-for="event in events" :key="event.id" :value="event.id">
          {{ event.name }} ({{ event.sport.name }}) - {{ event.status }}
        </option>
      </select>
    </div>

    <!-- No Event Selected -->
    <div v-if="!selectedEvent" class="rounded-lg bg-white p-12 text-center shadow">
      <p class="text-sm text-gray-500">Select an event to view standings.</p>
    </div>

    <!-- Event Info & Standings -->
    <template v-else>
      <!-- Event Header -->
      <div class="rounded-lg bg-white p-6 shadow">
        <h2 class="text-lg font-semibold text-gray-900">{{ selectedEvent.name }}</h2>
        <p class="mt-1 text-sm text-gray-600">{{ selectedEvent.sport.name }} &middot; {{ selectedEvent.format === 'round_robin' ? 'Round Robin' : 'Single Elimination' }}</p>
      </div>

      <!-- Standings Table (Round Robin) -->
      <div v-if="standings.length > 0" class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="w-full text-left">
          <thead class="border-b border-gray-200 bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-sm font-semibold text-gray-900">#</th>
              <th class="px-4 py-3 text-sm font-semibold text-gray-900">Team</th>
              <th class="px-4 py-3 text-center text-sm font-semibold text-gray-900">P</th>
              <th class="px-4 py-3 text-center text-sm font-semibold text-gray-900">W</th>
              <th class="px-4 py-3 text-center text-sm font-semibold text-gray-900">L</th>
              <th class="px-4 py-3 text-center text-sm font-semibold text-gray-900">D</th>
              <th class="px-4 py-3 text-center text-sm font-semibold text-gray-900">GF</th>
              <th class="px-4 py-3 text-center text-sm font-semibold text-gray-900">GA</th>
              <th class="px-4 py-3 text-center text-sm font-semibold text-gray-900">GD</th>
              <th class="px-4 py-3 text-center text-sm font-semibold text-gray-900">Pts</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr
              v-for="(standing, index) in standings"
              :key="standing.id"
              :class="index === 0 ? 'bg-yellow-50' : 'hover:bg-gray-50'"
            >
              <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ index + 1 }}</td>
              <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ standing.team.name }}</td>
              <td class="px-4 py-3 text-center text-sm text-gray-600">{{ standing.played }}</td>
              <td class="px-4 py-3 text-center text-sm text-gray-600">{{ standing.wins }}</td>
              <td class="px-4 py-3 text-center text-sm text-gray-600">{{ standing.losses }}</td>
              <td class="px-4 py-3 text-center text-sm text-gray-600">{{ standing.draws }}</td>
              <td class="px-4 py-3 text-center text-sm text-gray-600">{{ standing.goals_for }}</td>
              <td class="px-4 py-3 text-center text-sm text-gray-600">{{ standing.goals_against }}</td>
              <td class="px-4 py-3 text-center text-sm text-gray-600">{{ standing.goals_for - standing.goals_against }}</td>
              <td class="px-4 py-3 text-center text-sm font-bold text-gray-900">{{ standing.points }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Bracket View (Single Elimination) -->
      <div v-if="gamesByRound.length > 0" class="space-y-4">
        <div v-for="roundData in gamesByRound" :key="roundData.round" class="rounded-lg bg-white p-6 shadow">
          <h3 class="mb-4 text-sm font-semibold text-gray-700">Round {{ roundData.round }}</h3>
          <div class="space-y-3">
            <div v-for="game in roundData.games" :key="game.id" class="flex items-center justify-between rounded-lg border border-gray-200 p-4">
              <div class="flex-1">
                <div class="flex items-center gap-3">
                  <span
                    class="text-sm font-semibold"
                    :class="game.result && game.result.winner_team_id === game.home_team?.id ? 'text-green-700' : 'text-gray-900'"
                  >
                    {{ game.home_team?.name || 'TBD' }}
                  </span>
                  <template v-if="game.result">
                    <span class="rounded bg-gray-100 px-2 py-1 text-sm font-bold text-gray-900">
                      {{ game.result.score_home }} - {{ game.result.score_away }}
                    </span>
                  </template>
                  <template v-else>
                    <span class="text-sm text-gray-400">vs</span>
                  </template>
                  <span
                    class="text-sm font-semibold"
                    :class="game.result && game.result.winner_team_id === game.away_team?.id ? 'text-green-700' : 'text-gray-900'"
                  >
                    {{ game.away_team?.name || 'TBD' }}
                  </span>
                </div>
              </div>
              <span
                :class="[
                  'inline-flex rounded-full px-2 py-1 text-xs font-medium',
                  game.status === 'completed' ? 'bg-green-100 text-green-800' :
                  game.status === 'scheduled' ? 'bg-yellow-100 text-yellow-800' :
                  'bg-gray-100 text-gray-600'
                ]"
              >
                {{ game.status }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- No Data -->
      <div v-if="standings.length === 0 && gamesByRound.length === 0" class="rounded-lg bg-white p-12 text-center shadow">
        <p class="text-sm text-gray-500">No standings or bracket data available for this event yet.</p>
      </div>
    </template>
  </div>
</template>
