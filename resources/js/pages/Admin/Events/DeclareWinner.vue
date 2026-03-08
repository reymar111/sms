<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  event: {
    id: number
    name: string
    sport: { name: string }
    winner_team_id: number | null
    winner_declared_at: string | null
  }
  teams: Array<any>
  standingsLeader: any
}>()

const form = useForm({
  winner_team_id: props.event.winner_team_id || '',
})

const submit = () => {
  form.post(route('admin.events.winner', props.event.id), {
    onSuccess: () => {
      form.reset()
    },
  })
}

const confirmAsWinner = () => {
  if (props.standingsLeader) {
    form.winner_team_id = props.standingsLeader.team.id
    submit()
  }
}

const clearWinner = () => {
  if (confirm('Are you sure you want to clear the declared winner?')) {
    const clearForm = useForm({})
    clearForm.delete(route('admin.events.winner', props.event.id))
  }
}
</script>

<template>
  <Head title="Declare Event Winner" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Declare Event Winner</h1>
      <Link :href="route('admin.events.show', event.id)" class="text-blue-600 hover:text-blue-900">
        ← Back to Event
      </Link>
    </div>

    <!-- Event Info -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Event: {{ event.name }}</h2>
      <p class="text-gray-600">{{ event.sport.name }}</p>
    </div>

    <!-- Current Winner (if declared) -->
    <div v-if="event.winner_team_id" class="bg-green-50 border border-green-200 rounded-lg p-6">
      <h3 class="mb-2 text-lg font-semibold text-green-900">Current Winner</h3>
      <p class="mb-4 text-green-700">
        <strong>{{ teams.find((t: any) => t.id === event.winner_team_id)?.name }}</strong>
      </p>
      <p v-if="event.winner_declared_at" class="text-sm text-green-600">
        Declared at: {{ new Date(event.winner_declared_at).toLocaleString() }}
      </p>
      <button @click="clearWinner" type="button" class="mt-4 rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
        Change Winner
      </button>
    </div>

    <!-- Standings Leader Section -->
    <div v-if="standingsLeader" class="bg-blue-50 border border-blue-200 rounded-lg p-6">
      <h3 class="mb-4 text-lg font-semibold text-blue-900">Current Standings Leader</h3>
      <div class="mb-4 p-4 bg-white rounded border border-blue-200">
        <p class="text-lg font-semibold text-gray-900">{{ standingsLeader.team.name }}</p>
        <dl class="mt-2 space-y-2 text-sm text-gray-600">
          <div>
            <dt class="font-medium">Points:</dt>
            <dd>{{ standingsLeader.points }}</dd>
          </div>
          <div>
            <dt class="font-medium">Played:</dt>
            <dd>{{ standingsLeader.played }}</dd>
          </div>
          <div>
            <dt class="font-medium">Wins/Draws/Losses:</dt>
            <dd>{{ standingsLeader.wins }} / {{ standingsLeader.draws }} / {{ standingsLeader.losses }}</dd>
          </div>
          <div>
            <dt class="font-medium">Goal Difference:</dt>
            <dd>{{ standingsLeader.goals_for - standingsLeader.goals_against }}</dd>
          </div>
        </dl>
      </div>
      <button @click="confirmAsWinner" type="button" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
        Confirm as Winner
      </button>
    </div>

    <!-- Override Winner Form -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h3 class="mb-4 text-lg font-semibold text-gray-900">Override Winner</h3>
      <form @submit.prevent="submit">
        <div>
          <label for="winner_team_id" class="block text-sm font-medium text-gray-700">
            Select Team as Winner
          </label>
          <select
            id="winner_team_id"
            v-model.number="form.winner_team_id"
            class="mt-2 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
            required
          >
            <option value="" disabled>Choose a team...</option>
            <option v-for="team in teams" :key="team.id" :value="team.id">
              {{ team.name }}
            </option>
          </select>
          <div v-if="form.errors.winner_team_id" class="mt-2 text-sm text-red-600">
            {{ form.errors.winner_team_id }}
          </div>
        </div>

        <div class="mt-6 flex gap-3">
          <button
            type="submit"
            :disabled="form.processing"
            class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Declaring...' : 'Override & Declare Winner' }}
          </button>
          <Link :href="route('admin.events.show', event.id)" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">
            Cancel
          </Link>
        </div>
      </form>
    </div>
  </div>
</template>
