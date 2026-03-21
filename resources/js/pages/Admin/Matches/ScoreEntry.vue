<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  match: {
    id: number
    round: number
    status: string
    home_team: { id: number; name: string } | null
    away_team: { id: number; name: string } | null
    game: { id: number; name: string }
    result?: {
      score_home: number
      score_away: number
      notes: string
    } | null
  }
}>()

const isEditing = !!props.match.result
const confirmModal = ref<any>(null)

const form = useForm({
  score_home: props.match.result?.score_home || 0,
  score_away: props.match.result?.score_away || 0,
  notes: props.match.result?.notes || '',
})

const viewMode = ref(!isEditing)

const submit = () => {
  confirmModal.value?.openModal()
}

const confirmSubmit = () => {
  form.post(route('admin.matches.storeScore', props.match.id))
}

const toggleEditMode = () => {
  viewMode.value = false
}

const getWinner = () => {
  if (form.score_home > form.score_away) return props.match.home_team?.name
  if (form.score_away > form.score_home) return props.match.away_team?.name
  return null
}
</script>

<template>
  <Head title="Enter Match Score" />

  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Enter Match Score</h1>
        <p class="mt-1 text-sm text-gray-600">{{ match.game.name }} - Round {{ match.round }}</p>
      </div>
      <Link :href="route('admin.games.show', match.game.id)" class="text-blue-600 hover:text-blue-900">
        ← Back to Game
      </Link>
    </div>

    <!-- Match Card -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <div class="space-y-6">
        <!-- Match Header -->
        <div class="border-b border-gray-200 pb-6">
          <div class="text-center">
            <div class="flex items-center justify-center gap-4">
              <div class="text-right">
                <p class="text-lg font-semibold text-gray-900">{{ match.home_team?.name || 'Home Team' }}</p>
              </div>
              <div class="text-2xl font-bold text-gray-400">vs</div>
              <div class="text-left">
                <p class="text-lg font-semibold text-gray-900">{{ match.away_team?.name || 'Away Team' }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- View Mode -->
        <div v-if="viewMode && match.result" class="space-y-6">
          <div class="bg-green-50 p-6 rounded-lg border border-green-200">
            <p class="text-sm font-medium text-green-800 mb-2">Score Recorded</p>
            <p class="text-4xl font-bold text-green-600 text-center">
              {{ match.result.score_home }} - {{ match.result.score_away }}
            </p>
          </div>
          <div v-if="match.result.notes" class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <p class="text-sm font-medium text-gray-900 mb-2">Notes</p>
            <p class="text-gray-700">{{ match.result.notes }}</p>
          </div>
          <button
            type="button"
            @click="toggleEditMode"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
          >
            Edit Score
          </button>
        </div>

        <!-- Edit Mode -->
        <div v-else class="space-y-6">
          <form @submit.prevent="submit" class="space-y-6">
            <!-- Score Inputs -->
            <div class="grid grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700">{{ match.home_team?.name || 'Home' }} Score</label>
                <input
                  v-model.number="form.score_home"
                  type="number"
                  min="0"
                  max="999"
                  class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-3xl font-bold text-center"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">{{ match.away_team?.name || 'Away' }} Score</label>
                <input
                  v-model.number="form.score_away"
                  type="number"
                  min="0"
                  max="999"
                  class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-3xl font-bold text-center"
                />
              </div>
            </div>

            <!-- Live Winner Preview -->
            <div v-if="getWinner()" class="rounded-lg bg-green-50 p-4 border border-green-200">
              <p class="text-sm font-medium text-green-800 mb-1">Projected Winner</p>
              <p class="text-lg font-bold text-green-600">{{ getWinner() }}</p>
            </div>
            <div v-else-if="form.score_home !== form.score_away" class="rounded-lg bg-amber-50 p-4 border border-amber-200">
              <p class="text-sm font-medium text-amber-800">Draw</p>
            </div>

            <!-- Notes -->
            <div>
              <label for="notes" class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
              <textarea
                id="notes"
                v-model="form.notes"
                rows="3"
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              />
            </div>

            <!-- Submit -->
            <button
              type="submit"
              :disabled="form.processing"
              class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
            >
              {{ form.processing ? 'Saving...' : 'Submit Score' }}
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      ref="confirmModal"
      :title="`Confirm Score: ${match.home_team?.name || 'Home'} ${form.score_home} - ${form.score_away} ${match.away_team?.name || 'Away'}`"
      :message="`Are you sure you want to record this score? Standings will be updated automatically.${getWinner() ? ' The game winner will be declared as ' + getWinner() : ''}`"
      confirm-label="Record Score"
      confirm-button-class="bg-green-600 hover:bg-green-700"
      @confirmed="confirmSubmit"
    />
  </div>
</template>
