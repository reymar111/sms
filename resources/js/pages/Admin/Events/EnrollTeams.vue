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
  event: {
    id: number
    name: string
    start_date: string
    end_date: string
    venue: string
  }
  teams: Array<any>
  hasGames: boolean
}>()

const form = useForm({
  teams: [null, null] as (number | null)[],
})

const confirmModal = ref<any>(null)

const isFormValid = () => {
  return form.teams[0] && form.teams[1] && form.teams[0] !== form.teams[1]
}

const submit = () => {
  if (isFormValid()) {
    confirmModal.value?.openModal()
  }
}

const confirmSubmit = () => {
  if (isFormValid()) {
    const filteredTeams = form.teams.filter((t: number | null) => t !== null) as number[]
    const submitForm = useForm({
      teams: filteredTeams,
    })
    submitForm.post(route('admin.events.generateSchedule', props.event.id))
  }
}
</script>

<template>
  <Head title="Enroll Teams" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Enroll Teams</h1>
      <Link :href="route('admin.events.index')" class="text-blue-600 hover:text-blue-900">
        ← Back
      </Link>
    </div>

    <!-- Event Info -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">{{ props.event.name }}</h2>
      <div class="space-y-2 text-sm text-gray-600">
        <div>Dates: {{ props.event.start_date }} to {{ props.event.end_date }}</div>
        <div>Venue: {{ props.event.venue }}</div>
      </div>
    </div>

    <!-- Teams Selection -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Select 2 Teams</h2>

      <div v-if="hasGames" class="rounded-md bg-amber-50 p-4 text-sm text-amber-800">
        Schedule already generated for this event. You can view the schedule on the event page.
      </div>

      <div v-else class="space-y-4">
        <div>
          <label for="team1" class="block text-sm font-medium text-gray-700">Team 1</label>
          <select
            id="team1"
            v-model.number="form.teams[0]"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
          >
            <option value="">Select a team</option>
            <option v-for="team in teams" :key="team.id" :value="team.id">
              {{ team.name }}
              <span v-if="team.coach">(Coach: {{ team.coach.name }})</span>
            </option>
          </select>
        </div>

        <div>
          <label for="team2" class="block text-sm font-medium text-gray-700">Team 2</label>
          <select
            id="team2"
            v-model.number="form.teams[1]"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
          >
            <option value="">Select a team</option>
            <option v-for="team in teams" :key="team.id" :value="team.id">
              {{ team.name }}
              <span v-if="team.coach">(Coach: {{ team.coach.name }})</span>
            </option>
          </select>
        </div>

        <div v-if="teams.length === 0" class="py-6 text-center text-sm text-gray-600">
          No teams available for this sport.
        </div>

        <div class="border-t border-gray-200 pt-4">
          <button
            type="button"
            @click="submit"
            :disabled="!isFormValid() || form.processing"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Generating...' : 'Generate Schedule' }}
          </button>
          <p v-if="!isFormValid()" class="mt-2 text-sm text-red-600">
            Select 2 different teams to generate a schedule.
          </p>
        </div>
      </div>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      ref="confirmModal"
      title="Generate Schedule"
      message="This will create the match between the 2 selected teams. You won't be able to change the teams after this."
      confirm-label="Generate Schedule"
      confirm-button-class="bg-blue-600 hover:bg-blue-700"
      @confirmed="confirmSubmit"
    />
  </div>
</template>
