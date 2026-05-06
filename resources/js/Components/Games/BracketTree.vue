<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineProps<{
  matchesByRound: Array<any>
}>()

const scoreDisplay = (match: any): string => {
  if (!match.result) return ''
  return `${match.result.score_home} – ${match.result.score_away}`
}

const roundLabel = (round: number, totalRounds: number): string => {
  if (round === totalRounds) return 'Final'
  if (round === totalRounds - 1) return 'Semifinals'
  return `Round ${round}`
}
</script>

<template>
  <div class="overflow-x-auto">
    <div class="flex gap-8 rounded-lg bg-gray-50 p-6" style="min-width: max-content">
      <div
        v-for="roundGroup in matchesByRound"
        :key="roundGroup.round"
        class="flex flex-col justify-center gap-4"
      >
        <h3 class="mb-2 text-center text-sm font-semibold text-gray-900">
          {{ roundLabel(roundGroup.round, matchesByRound.length) }}
        </h3>
        <div
          v-for="match in roundGroup.matches"
          :key="match.id"
          class="flex w-56 flex-col rounded-lg border border-gray-300 bg-white p-3 shadow-sm"
        >
          <div class="flex items-center justify-between text-xs text-gray-500">
            <span>Match {{ match.match_number }}</span>
            <span
              v-if="match.status === 'pending'"
              class="rounded-full bg-gray-100 px-2 py-0.5 text-xs text-gray-600"
            >Pending</span>
            <span
              v-else-if="match.status === 'completed'"
              class="rounded-full bg-green-100 px-2 py-0.5 text-xs text-green-700"
            >Completed</span>
            <span
              v-else
              class="rounded-full bg-blue-100 px-2 py-0.5 text-xs text-blue-700"
            >Scheduled</span>
          </div>

          <div class="mt-2 text-sm font-medium text-gray-900">
            {{ match.homeTeam?.name || 'TBD' }}
          </div>

          <div
            v-if="match.status === 'completed' && match.result"
            class="my-2 text-center text-lg font-bold text-gray-900"
          >
            {{ scoreDisplay(match) }}
          </div>
          <div v-else class="my-2 text-center text-xs font-semibold text-gray-500">vs</div>

          <div class="text-sm font-medium text-gray-900">
            {{ match.awayTeam?.name || 'TBD' }}
          </div>

          <div class="mt-3 border-t border-gray-200 pt-2">
            <Link
              v-if="match.status === 'scheduled' && match.homeTeam && match.awayTeam"
              :href="route('admin.matches.score', match.id)"
              class="block text-center text-xs font-semibold text-blue-600 hover:text-blue-800"
            >
              Enter Score
            </Link>
            <Link
              v-else-if="match.status === 'completed'"
              :href="route('admin.matches.score', match.id)"
              class="block text-center text-xs font-semibold text-gray-600 hover:text-gray-800"
            >
              View Score
            </Link>
            <span
              v-else
              class="block text-center text-xs italic text-gray-400"
            >
              Awaiting prior match
            </span>
          </div>
        </div>
      </div>
    </div>

    <div v-if="matchesByRound.length === 0" class="py-12 text-center text-gray-500">
      No matches scheduled yet.
    </div>
  </div>
</template>
