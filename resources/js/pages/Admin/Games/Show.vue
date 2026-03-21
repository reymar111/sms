<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

// Format date with timezone support
const formatDate = (dateString: string | null) => {
  if (!dateString) return ''
  try {
    // Parse ISO string and convert to local timezone
    const date = new Date(dateString)
    return date.toLocaleString('en-US', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      hour12: true
    })
  } catch (e) {
    return dateString
  }
}


const props = defineProps<{
  game: {
    id: number
    name: string
    start_date: string
    end_date: string
    venue: string
    sport: {
      id: number
      name: string
    }
    winner_team_id: number | null
    winner_declared_at: string | null
    formatted_start_date: string
    formatted_end_date: string
    winner_team?: {
      id: number
      name: string
    } | null
  }
  matchesByRound: Array<any>
}>()

const hasMatches = props.matchesByRound.length > 0
const showWinnerModal = ref(false)

// Extract the two competing teams from matches
const competingTeams = ref<Array<any>>([])
if (hasMatches && props.matchesByRound.length > 0) {
  const firstMatch = props.matchesByRound[0]?.matches?.[0]
  if (firstMatch) {
    if (firstMatch.homeTeam) competingTeams.value.push(firstMatch.homeTeam)
    if (firstMatch.awayTeam) competingTeams.value.push(firstMatch.awayTeam)
  }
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

const closeWinnerModal = () => {
  showWinnerModal.value = false
}
</script>

<template>
  <Head :title="game.name" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">{{ game.name }}</h1>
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
      <dl class="space-y-4">
        <div>
          <dt class="text-sm font-medium text-gray-500">Sport</dt>
          <dd class="text-base text-gray-900">{{ game.sport.name }}</dd>
        </div>
        <div>
          <dt class="text-sm font-medium text-gray-500">Dates</dt>
          <dd class="text-base text-gray-900">{{ game.formatted_start_date }} to {{ game.formatted_end_date }}</dd>
        </div>
        <div>
          <dt class="text-sm font-medium text-gray-500">Venue</dt>
          <dd class="text-base text-gray-900">{{ game.venue }}</dd>
        </div>
      </dl>
    </div>

    <!-- Schedule -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Match</h2>

      <div v-if="!hasMatches" class="space-y-4 py-6 text-center text-gray-600">
        <p>No schedule generated yet.</p>
        <Link :href="route('admin.games.enrollTeams', game.id)" class="inline-block rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
          Enroll Teams & Generate Schedule
        </Link>
      </div>

      <div v-else-if="competingTeams.length === 2" class="space-y-4">
        <!-- Match Card -->
        <div class="rounded-lg border border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50 p-6">
          <div class="flex items-center justify-center gap-8">
            <div class="flex-1 text-center">
              <p class="text-sm font-medium text-gray-600">Team 1</p>
              <p class="mt-2 text-3xl font-bold text-gray-900">{{ competingTeams[0].name }}</p>
            </div>
            <div class="text-2xl font-semibold text-gray-400">vs</div>
            <div class="flex-1 text-center">
              <p class="text-sm font-medium text-gray-600">Team 2</p>
              <p class="mt-2 text-3xl font-bold text-gray-900">{{ competingTeams[1].name }}</p>
            </div>
          </div>
        </div>

        <div v-if="matchesByRound.length > 0 && matchesByRound[0].matches" class="space-y-3">
          <div v-for="match in matchesByRound[0].matches" :key="match.id" class="space-y-3">
            <div class="flex items-center justify-between gap-4">
              <div class="flex-1 text-right">
                <p class="text-gray-900">{{ match.homeTeam?.name || '-' }}</p>
              </div>
              <div class="flex items-center gap-2">
                <Link
                  v-if="match.status === 'scheduled'"
                  :href="route('admin.matches.score', match.id)"
                  class="rounded-md bg-blue-600 px-3 py-1 text-sm font-medium text-white hover:bg-blue-700"
                >
                  Enter Score
                </Link>
                <Link
                  v-else
                  :href="route('admin.matches.score', match.id)"
                  class="rounded-md bg-gray-200 px-3 py-1 text-sm font-medium text-gray-900 hover:bg-gray-300"
                >
                  View Score
                </Link>
              </div>
              <div class="flex-1">
                <p class="text-gray-900">{{ match.awayTeam?.name || '-' }}</p>
              </div>
            </div>
          </div>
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
        <p class="text-lg font-semibold text-green-900">{{ game.winner_team.name }}</p>
        <p v-if="game.winner_declared_at" class="mt-1 text-sm text-green-700">
          Declared at: {{ game.winner_declared_at }}
        </p>
      </div>
      <div v-else class="mt-4 text-gray-600">
        <p>No winner declared yet.</p>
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
            <option v-for="team in competingTeams" :key="team.id" :value="team.id">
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
            @click="closeWinnerModal"
            class="flex-1 rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300"
          >
            Cancel
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
