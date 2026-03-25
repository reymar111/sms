<script lang="ts">
import CoachLayout from '@/Layouts/CoachLayout.vue'

export default {
  layout: CoachLayout,
}
</script>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps<{
  matches: Array<{
    id: number
    game_id: number
    round: number | null
    scheduled_at: string | null
    venue: string | null
    status: string
    home_team: { id: number; name: string } | null
    away_team: { id: number; name: string } | null
    game: { id: number; name: string; sport?: { id: number; name: string } }
    result: {
      score_home: number
      score_away: number
      winner_team_id: number | null
    } | null
  }>
  sports: Array<{
    id: number
    name: string
  }>
}>()

const selectedSportId = ref<number | ''>('')

const filteredMatches = computed(() => {
  if (!selectedSportId.value) return props.matches
  const selectedId = Number(selectedSportId.value)
  return props.matches.filter((match: typeof props.matches[number]) => match.game?.sport?.id === selectedId)
})
</script>

<template>
  <Head title="Standings" />

  <div class="space-y-6">
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Standings</h1>
      <p class="mt-2 text-gray-600">View standings and matches for your teams.</p>
    </div>

    <!-- Sport Filter -->
    <div v-if="sports.length > 0" class="bg-white p-4 shadow sm:rounded-lg">
      <label for="sport_filter" class="block text-sm font-medium text-gray-700">Filter by Sport</label>
      <select
        id="sport_filter"
        v-model="selectedSportId"
        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 sm:w-64"
      >
        <option value="">All Sports</option>
        <option v-for="sport in sports" :key="sport.id" :value="sport.id">
          {{ sport.name }}
        </option>
      </select>
    </div>

    <!-- No Matches -->
    <div v-if="filteredMatches.length === 0" class="rounded-lg bg-white p-12 text-center shadow">
      <p class="text-sm text-gray-500">No matches found for your teams.</p>
    </div>

    <!-- Matches Table -->
    <div v-else class="overflow-x-auto rounded-lg bg-white shadow">
      <table class="w-full text-left">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-sm font-semibold text-gray-900">Sport</th>
            <th class="px-4 py-3 text-sm font-semibold text-gray-900">Competing Teams</th>
            <th class="px-4 py-3 text-sm font-semibold text-gray-900">Result</th>
            <th class="px-4 py-3 text-sm font-semibold text-gray-900">Venue</th>
            <th class="px-4 py-3 text-sm font-semibold text-gray-900">Schedule</th>
            <th class="px-4 py-3 text-sm font-semibold text-gray-900">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="match in filteredMatches" :key="match.id" class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ match.game?.sport?.name || '—' }}</td>
            <td class="px-4 py-3 text-sm text-gray-900">
              <span
                class="font-semibold"
                :class="match.result && match.result.winner_team_id === match.home_team?.id ? 'text-green-700' : 'text-gray-900'"
              >
                {{ match.home_team?.name || 'TBD' }}
              </span>
              <span class="text-gray-400"> vs </span>
              <span
                class="font-semibold"
                :class="match.result && match.result.winner_team_id === match.away_team?.id ? 'text-green-700' : 'text-gray-900'"
              >
                {{ match.away_team?.name || 'TBD' }}
              </span>
            </td>

            <td class="px-4 py-3 text-sm font-medium text-gray-900">
              <template v-if="match.result">
                <span class="rounded bg-gray-100 px-2 py-1 font-bold">
                  {{ match.result.score_home }} - {{ match.result.score_away }}
                </span>
              </template>
              <template v-else>
                <span class="text-gray-400">—</span>
              </template>
            </td>
            <td class="px-4 py-3 text-sm text-gray-600">{{ match.venue || '—' }}</td>
            <td class="px-4 py-3 text-sm text-gray-600">{{ match.scheduled_at ? new Date(match.scheduled_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : 'TBD' }}</td>
            <td class="px-4 py-3">
              <span
                :class="[
                  'inline-flex rounded-full px-2 py-1 text-xs font-medium',
                  match.status === 'completed' ? 'bg-green-100 text-green-800' :
                  match.status === 'scheduled' ? 'bg-yellow-100 text-yellow-800' :
                  match.status === 'cancelled' ? 'bg-red-100 text-red-800' :
                  'bg-blue-100 text-blue-800'
                ]"
              >
                {{ match.status }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
