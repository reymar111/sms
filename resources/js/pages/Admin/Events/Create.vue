<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { computed } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


// Helper to format datetime for datetime-local input
const formatDateTime = (dateString: string): string => {
  if (!dateString) return ''
  // Convert "2026-03-06 10:30:00" to "2026-03-06T10:30"
  const date = new Date(dateString)
  return date.toISOString().slice(0, 16)
}

const props = defineProps<{
  event?: {
    id: number
    name: string
    sport_id: number
    start_date: string
    end_date: string
    venue: string
  }
  sports: Array<any>
  teams?: Array<any>
}>()

const isEditing = !!props.event

const form = useForm({
  name: props.event?.name || '',
  sport_id: props.event?.sport_id ? Number(props.event.sport_id) : '',
  start_date: formatDateTime(props.event?.start_date || ''),
  end_date: formatDateTime(props.event?.end_date || ''),
  venue: props.event?.venue || '',
  teams: [null, null] as (number | null)[],
})

// Filter teams by selected sport
const teamsForSport = computed(() => {
  if (!form.sport_id || !props.teams) return []
  return props.teams.filter((team: any) => team.sport_id === form.sport_id)
})

const isFormValid = computed(() => {
  return form.teams[0] && form.teams[1] && form.teams[0] !== form.teams[1]
})

const submit = () => {
  if (isEditing) {
    form.put(route('admin.events.update', props.event!.id))
  } else {
    form.post(route('admin.events.store'))
  }
}
</script>

<template>
  <Head :title="isEditing ? 'Edit Event' : 'Create Event'" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">
        {{ isEditing ? 'Edit Event' : 'Create Event' }}
      </h1>
      <Link :href="route('admin.events.index')" class="text-blue-600 hover:text-blue-900">
        ← Back
      </Link>
    </div>

    <div class="bg-white p-6 shadow sm:rounded-lg">
      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Event Name</label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          />
          <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">
            {{ form.errors.name }}
          </div>
        </div>

        <div>
          <label for="sport_id" class="block text-sm font-medium text-gray-700">Sport</label>
          <select
            id="sport_id"
            v-model.number="form.sport_id"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          >
            <option value="">Select a sport</option>
            <option v-for="sport in sports" :key="sport.id" :value="sport.id">
              {{ sport.name }}
            </option>
          </select>
          <div v-if="form.errors.sport_id" class="mt-1 text-sm text-red-600">
            {{ form.errors.sport_id }}
          </div>
        </div>

        <!-- Teams Selection (Creation only) -->
        <div v-if="!isEditing && form.sport_id" class="space-y-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
          <h3 class="text-sm font-semibold text-gray-900">Select 2 Teams</h3>

          <div>
            <label for="team1" class="block text-sm font-medium text-gray-700">Team 1</label>
            <select
              id="team1"
              v-model.number="form.teams[0]"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            >
              <option value="">Select a team</option>
              <option v-for="team in teamsForSport" :key="team.id" :value="team.id">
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
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            >
              <option value="">Select a team</option>
              <option v-for="team in teamsForSport" :key="team.id" :value="team.id">
                {{ team.name }}
                <span v-if="team.coach">(Coach: {{ team.coach.name }})</span>
              </option>
            </select>
          </div>

          <p v-if="!isFormValid && (form.teams[0] || form.teams[1])" class="text-sm text-red-600">
            Select 2 different teams.
          </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date & Time</label>
            <input
              id="start_date"
              v-model="form.start_date"
              type="datetime-local"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              required
            />
            <div v-if="form.errors.start_date" class="mt-1 text-sm text-red-600">
              {{ form.errors.start_date }}
            </div>
          </div>

          <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date & Time</label>
            <input
              id="end_date"
              v-model="form.end_date"
              type="datetime-local"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              required
            />
            <div v-if="form.errors.end_date" class="mt-1 text-sm text-red-600">
              {{ form.errors.end_date }}
            </div>
          </div>
        </div>

        <div>
          <label for="venue" class="block text-sm font-medium text-gray-700">Venue</label>
          <input
            id="venue"
            v-model="form.venue"
            type="text"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          />
          <div v-if="form.errors.venue" class="mt-1 text-sm text-red-600">
            {{ form.errors.venue }}
          </div>
        </div>

        <div class="flex gap-3 pt-4">
          <button
            type="submit"
            :disabled="form.processing || (!isEditing && !isFormValid)"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Saving...' : isEditing ? 'Update Event' : 'Create Event' }}
          </button>
          <Link :href="route('admin.events.index')" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">
            Cancel
          </Link>
        </div>
      </form>
    </div>
  </div>
</template>
