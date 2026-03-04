<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import FormatBadge from '@/Components/FormatBadge.vue'
import { defineOptions, ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineOptions({
  layout: AdminLayout,
})

const props = defineProps<{
  event: {
    id: number
    name: string
    sport_id: number
    format: string
    start_date: string
    end_date: string
    venue: string
  }
  teams: Array<any>
  hasGames: boolean
}>()

const form = useForm({
  teams: [] as number[],
})

const confirmModal = ref<any>(null)

const toggleTeam = (teamId: number) => {
  const index = form.teams.indexOf(teamId)
  if (index > -1) {
    form.teams.splice(index, 1)
  } else {
    form.teams.push(teamId)
  }
}

const submit = () => {
  confirmModal.value?.openModal()
}

const confirmSubmit = () => {
  form.post(route('admin.events.generateSchedule', props.event.id))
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
        <div>Format: <FormatBadge :format="props.event.format" /></div>
        <div>Dates: {{ props.event.start_date }} to {{ props.event.end_date }}</div>
        <div>Venue: {{ props.event.venue }}</div>
      </div>
    </div>

    <!-- Teams Selection -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Select Teams</h2>

      <div v-if="hasGames" class="rounded-md bg-amber-50 p-4 text-sm text-amber-800">
        Schedule already generated for this event. You can view the schedule on the event page.
      </div>

      <div v-else class="space-y-3">
        <div v-for="team in teams" :key="team.id" class="flex items-center">
          <input
            :id="`team-${team.id}`"
            :checked="form.teams.includes(team.id)"
            type="checkbox"
            @change="toggleTeam(team.id)"
            class="rounded border-gray-300 text-blue-600"
          />
          <label :for="`team-${team.id}`" class="ml-3 text-sm text-gray-700">
            {{ team.name }}
            <span v-if="team.coach" class="text-gray-500">(Coach: {{ team.coach.name }})</span>
          </label>
        </div>

        <div v-if="teams.length === 0" class="py-6 text-center text-sm text-gray-600">
          No teams available for this sport.
        </div>

        <div class="border-t border-gray-200 pt-4">
          <button
            type="button"
            @click="submit"
            :disabled="form.teams.length < 2 || form.processing"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Generating...' : 'Generate Schedule' }}
          </button>
          <p v-if="form.teams.length < 2" class="mt-2 text-sm text-red-600">
            Select at least 2 teams to generate a schedule.
          </p>
        </div>
      </div>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      ref="confirmModal"
      :title="`Generate ${event.format === 'single_elimination' ? 'Single Elimination' : 'Round Robin'} Schedule`"
      message="This will create all games for the event. You won't be able to change the teams after this."
      confirm-label="Generate Schedule"
      confirm-button-class="bg-blue-600 hover:bg-blue-700"
      @confirmed="confirmSubmit"
    />
  </div>
</template>
