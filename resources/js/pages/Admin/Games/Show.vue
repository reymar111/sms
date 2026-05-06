<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import DoubleEliminationBracket from '@/Components/Games/DoubleEliminationBracket.vue'
import BracketTree from '@/Components/Games/BracketTree.vue'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const props = defineProps<{
  game: {
    id: number
    name: string
    event_type: string
    start_date: string
    end_date: string
    venue: string
    sport: {
      id: number
      name: string
      format?: 'single_elimination' | 'double_elimination'
    }
    winner_team_id: number | null
    winner_declared_at: string | null
    formatted_start_date: string
    formatted_end_date: string
    winner_team?: {
      id: number
      name: string
    } | null
    placements?: Array<{
      placement: number
      points: number
      department: { id: number; name: string }
    }>
  }
  matchesByBracket: {
    winners: Array<any>
    losers: Array<any>
    grand_final: Array<any>
  }
  matchesByRound: Array<any>
}>()

const hasMatches = computed(() =>
  props.matchesByBracket.winners.length > 0 ||
  props.matchesByBracket.losers.length > 0 ||
  props.matchesByBracket.grand_final.length > 0
)

const isSingleElim = computed(() => props.game.sport.format === 'single_elimination')

const bracketTitle = computed(() =>
  isSingleElim.value ? 'Single Elimination Bracket' : 'Double Elimination Bracket'
)

const showWinnerModal = ref(false)

// Collect all unique teams across all brackets
const allTeams = computed(() => {
  const teams = new Map<number, { id: number; name: string }>()
  const allMatches = [
    ...props.matchesByBracket.winners,
    ...props.matchesByBracket.losers,
    ...props.matchesByBracket.grand_final,
  ]
  for (const match of allMatches) {
    if (match.homeTeam) teams.set(match.homeTeam.id, match.homeTeam)
    if (match.awayTeam) teams.set(match.awayTeam.id, match.awayTeam)
  }
  return Array.from(teams.values())
})

const placementLabels: Record<number, string> = {
  1: '🥇 1st',
  2: '🥈 2nd',
  3: '🥉 3rd',
  4: '4th',
}

const form = useForm({
  winner_team_id: props.game.winner_team_id || '',
})

const openWinnerModal = () => {
  form.winner_team_id = ''
  showWinnerModal.value = true
}

const submitWinner = () => {
  if (form.winner_team_id) {
    form.post(route('admin.games.winner', props.game.id), {
      onSuccess: () => {
        showWinnerModal.value = false
      },
    })
  }
}
</script>

<template>
  <Head :title="game.name" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">{{ game.name }}</h1>
        <span class="mt-1 inline-block rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium capitalize text-blue-700">
          {{ game.event_type }}
        </span>
      </div>
      <div class="flex gap-2">
        <Link :href="route('admin.games.edit', game.id)" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
          Edit
        </Link>
        <Link :href="route('admin.games.index')" class="text-blue-600 hover:text-blue-900">
          ← Back
        </Link>
      </div>
    </div>

    <!-- Game Details -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Game Details</h2>
      <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
          <dt class="text-sm font-medium text-gray-500">Sport</dt>
          <dd class="text-base text-gray-900">{{ game.sport.name }}</dd>
        </div>
        <div>
          <dt class="text-sm font-medium text-gray-500">Dates</dt>
          <dd class="text-base text-gray-900">{{ game.formatted_start_date }} → {{ game.formatted_end_date }}</dd>
        </div>
        <div>
          <dt class="text-sm font-medium text-gray-500">Venue</dt>
          <dd class="text-base text-gray-900">{{ game.venue }}</dd>
        </div>
      </dl>
    </div>

    <!-- Bracket -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">{{ bracketTitle }}</h2>

      <div v-if="!hasMatches" class="space-y-4 py-6 text-center text-gray-600">
        <p>No schedule generated yet.</p>
        <Link :href="route('admin.games.enrollTeams', game.id)" class="inline-block rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
          Enroll Teams & Generate Schedule
        </Link>
      </div>

      <BracketTree
        v-else-if="isSingleElim"
        :matchesByRound="matchesByRound"
      />
      <DoubleEliminationBracket
        v-else
        :matchesByBracket="matchesByBracket"
        :gameId="game.id"
      />
    </div>

    <!-- Placements (if available) -->
    <div v-if="game.placements && game.placements.length > 0" class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Final Placements</h2>
      <div class="space-y-2">
        <div
          v-for="placement in game.placements.sort((a, b) => a.placement - b.placement)"
          :key="placement.placement"
          class="flex items-center justify-between rounded-lg border border-gray-200 px-4 py-3"
          :class="placement.placement === 1 ? 'bg-yellow-50 border-yellow-300' : ''"
        >
          <div class="flex items-center gap-3">
            <span class="text-lg">{{ placementLabels[placement.placement] }}</span>
            <span class="font-semibold text-gray-900">{{ placement.department.name }}</span>
          </div>
          <span class="rounded-full bg-blue-100 px-2 py-0.5 text-sm font-bold text-blue-700">
            {{ placement.points }} pts
          </span>
        </div>
      </div>
    </div>

    <!-- Game Winner -->
    <div v-if="hasMatches" class="bg-white p-6 shadow sm:rounded-lg">
      <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">Game Winner</h2>
        <button
          type="button"
          @click="openWinnerModal"
          :class="game.winner_team_id ? 'text-sm text-blue-600 hover:text-blue-900' : 'rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700'"
        >
          {{ game.winner_team_id ? 'Change Winner' : 'Declare Winner' }}
        </button>
      </div>

      <div v-if="game.winner_team_id && game.winner_team" class="mt-4 border-l-4 border-green-500 bg-green-50 p-4">
        <p class="text-lg font-semibold text-green-900">🏆 {{ game.winner_team.name }}</p>
        <p v-if="game.winner_declared_at" class="mt-1 text-sm text-green-700">
          Declared at: {{ game.winner_declared_at }}
        </p>
      </div>
      <div v-else class="mt-4 text-gray-600">
        <p>No winner declared yet. Complete the Grand Final to declare a winner.</p>
      </div>
    </div>

    <!-- Declare Winner Modal -->
    <div v-if="showWinnerModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
      <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-lg">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Declare Game Winner</h2>

        <div class="mb-4 space-y-2">
          <label for="winner_team_id" class="block text-sm font-medium text-gray-700">Select Winner</label>
          <select
            id="winner_team_id"
            v-model.number="form.winner_team_id"
            class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
          >
            <option value="">Choose a team...</option>
            <option v-for="team in allTeams" :key="team.id" :value="team.id">
              {{ team.name }}
            </option>
          </select>
          <p v-if="form.errors.winner_team_id" class="text-sm text-red-600">
            {{ form.errors.winner_team_id }}
          </p>
        </div>

        <div class="flex gap-3">
          <button
            type="button"
            @click="submitWinner"
            :disabled="!form.winner_team_id || form.processing"
            class="flex-1 rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Declaring...' : 'Declare Winner' }}
          </button>
          <button
            type="button"
            @click="showWinnerModal = false"
            class="flex-1 rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300"
          >
            Cancel
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
