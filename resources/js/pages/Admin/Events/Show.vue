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


const props = defineProps<{
  event: {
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
    winner_team?: {
      id: number
      name: string
    } | null
  }
  gamesByRound: Array<any>
}>()

const hasGames = props.gamesByRound.length > 0
const showWinnerModal = ref(false)

// Extract the two competing teams from games
const competingTeams = ref<Array<any>>([])
if (hasGames && props.gamesByRound.length > 0) {
  const firstGame = props.gamesByRound[0]?.games?.[0]
  if (firstGame) {
    if (firstGame.homeTeam) competingTeams.value.push(firstGame.homeTeam)
    if (firstGame.awayTeam) competingTeams.value.push(firstGame.awayTeam)
  }
}

const form = useForm({
  winner_team_id: props.event.winner_team_id || '',
})

const openWinnerModal = () => {
  form.winner_team_id = ''
  showWinnerModal.value = true
}

const submitWinner = () => {
  if (form.winner_team_id) {
    form.post(route('admin.events.winner', props.event.id), {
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
  <Head :title="event.name" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">{{ event.name }}</h1>
      </div>
      <div class="flex gap-2">
        <Link :href="route('admin.events.edit', event.id)" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
          Edit
        </Link>
        <Link :href="route('admin.events.index')" class="text-blue-600 hover:text-blue-900">
          ← Back
        </Link>
      </div>
    </div>

    <!-- Event Details -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Event Details</h2>
      <dl class="space-y-4">
        <div>
          <dt class="text-sm font-medium text-gray-500">Sport</dt>
          <dd class="text-base text-gray-900">{{ event.sport.name }}</dd>
        </div>
        <div>
          <dt class="text-sm font-medium text-gray-500">Dates</dt>
          <dd class="text-base text-gray-900">{{ event.start_date }} to {{ event.end_date }}</dd>
        </div>
        <div>
          <dt class="text-sm font-medium text-gray-500">Venue</dt>
          <dd class="text-base text-gray-900">{{ event.venue }}</dd>
        </div>
      </dl>
    </div>

    <!-- Schedule -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Match</h2>

      <div v-if="!hasGames" class="space-y-4 py-6 text-center text-gray-600">
        <p>No schedule generated yet.</p>
        <Link :href="route('admin.events.enrollTeams', event.id)" class="inline-block rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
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

        <div v-if="gamesByRound.length > 0 && gamesByRound[0].games" class="space-y-3">
          <div v-for="game in gamesByRound[0].games" :key="game.id" class="space-y-3">
            <div class="flex items-center justify-between gap-4">
              <div class="flex-1 text-right">
                <p class="text-gray-900">{{ game.homeTeam?.name || '-' }}</p>
              </div>
              <div class="flex items-center gap-2">
                <Link
                  v-if="game.status === 'scheduled'"
                  :href="route('admin.games.score', game.id)"
                  class="rounded-md bg-blue-600 px-3 py-1 text-sm font-medium text-white hover:bg-blue-700"
                >
                  Enter Score
                </Link>
                <Link
                  v-else
                  :href="route('admin.games.score', game.id)"
                  class="rounded-md bg-gray-200 px-3 py-1 text-sm font-medium text-gray-900 hover:bg-gray-300"
                >
                  View Score
                </Link>
              </div>
              <div class="flex-1">
                <p class="text-gray-900">{{ game.awayTeam?.name || '-' }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Event Winner -->
    <div v-if="hasGames" class="bg-white p-6 shadow sm:rounded-lg">
      <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">Event Winner</h2>
        <button
          type="button"
          @click="openWinnerModal"
          :class="event.winner_team_id ? 'text-sm text-blue-600 hover:text-blue-900' : 'rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700'"
        >
          {{ event.winner_team_id ? 'Change Winner' : 'Declare Winner' }}
        </button>
      </div>

      <div v-if="event.winner_team_id && event.winner_team" class="mt-4 border-l-4 border-green-500 bg-green-50 p-4">
        <p class="text-lg font-semibold text-green-900">{{ event.winner_team.name }}</p>
        <p v-if="event.winner_declared_at" class="mt-1 text-sm text-green-700">
          Declared at: {{ new Date(event.winner_declared_at).toLocaleString() }}
        </p>
      </div>
      <div v-else class="mt-4 text-gray-600">
        <p>No winner declared yet.</p>
      </div>
    </div>

    <!-- Declare Winner Modal -->
    <div v-if="showWinnerModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
      <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-lg">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Declare Event Winner</h2>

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
