<script lang="ts">
import CoachLayout from '@/Layouts/CoachLayout.vue'

export default {
  layout: CoachLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import SportBadge from '@/Components/SportBadge.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const props = defineProps<{
  team: {
    id: number
    name: string
    description: string | null
    sport_id: number
    sport: { id: number; name: string }
    athletes: Array<{
      id: number
      name: string
      year_level: string
      status: string
      photo: string | null
      photo_url: string | null
      program: { id: number; name: string; department_id: number; department: { id: number; name: string } | null } | null
    }>
  }
  sports: Array<{ id: number; name: string }>
  athletes: Array<any>
  availableAthletes: Array<{
    id: number
    name: string
    year_level: string
    program: { id: number; name: string } | null
  }>
}>()

const form = useForm({
  name: props.team.name,
  sport_id: props.team.sport_id,
  description: props.team.description || '',
})

const addAthleteForm = useForm({
  athlete_id: '' as string | number,
})

const showRemoveModal = ref(false)
const athleteToRemove = ref<{ id: number; name: string } | null>(null)

const submitUpdate = () => {
  form.put(route('coach.team.update', props.team.id))
}

const addAthlete = () => {
  if (!addAthleteForm.athlete_id) return
  addAthleteForm.post(route('coach.team.addAthlete', props.team.id), {
    preserveScroll: true,
    onSuccess: () => {
      addAthleteForm.reset()
    },
  })
}

const confirmRemoveAthlete = (athlete: { id: number; name: string }) => {
  athleteToRemove.value = athlete
  showRemoveModal.value = true
}

const removeAthlete = () => {
  if (!athleteToRemove.value) return
  router.delete(route('coach.team.removeAthlete', [props.team.id, athleteToRemove.value.id]), {
    preserveScroll: true,
    onSuccess: () => {
      showRemoveModal.value = false
      athleteToRemove.value = null
    },
  })
}
</script>

<template>
  <Head :title="`Edit Team - ${team.name}`" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Edit Team</h1>
      <Link :href="route('coach.team.index')" class="text-blue-600 hover:text-blue-900">
        &larr; Back
      </Link>
    </div>

    <!-- Team Details Form -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Team Details</h2>
      <form @submit.prevent="submitUpdate" class="space-y-4">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Team Name</label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          />
          <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
        </div>

        <div>
          <label for="sport_id" class="block text-sm font-medium text-gray-700">Sport</label>
          <select
            id="sport_id"
            v-model="form.sport_id"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          >
            <option value="">Select a sport</option>
            <option v-for="sport in sports" :key="sport.id" :value="sport.id">
              {{ sport.name }}
            </option>
          </select>
          <div v-if="form.errors.sport_id" class="mt-1 text-sm text-red-600">{{ form.errors.sport_id }}</div>
        </div>

        <div>
          <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
          <textarea
            id="description"
            v-model="form.description"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            rows="3"
          />
          <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
        </div>

        <button
          type="submit"
          :disabled="form.processing"
          class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50"
        >
          {{ form.processing ? 'Saving...' : 'Save Changes' }}
        </button>
      </form>
    </div>

    <!-- Roster Management -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">Roster</h2>
        <span class="rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-800">
          {{ team.athletes.length }} athlete{{ team.athletes.length !== 1 ? 's' : '' }}
        </span>
      </div>

      <!-- Add Athlete -->
      <div v-if="availableAthletes.length > 0" class="mb-6 flex items-end gap-3 rounded-lg border border-gray-200 bg-gray-50 p-4">
        <div class="flex-1">
          <label for="add_athlete" class="block text-sm font-medium text-gray-700">Add Athlete from Your Program</label>
          <select
            id="add_athlete"
            v-model="addAthleteForm.athlete_id"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
          >
            <option value="">Select an athlete</option>
            <option v-for="athlete in availableAthletes" :key="athlete.id" :value="athlete.id">
              {{ athlete.name }} ({{ athlete.year_level }}) {{ athlete.program ? `- ${athlete.program.name}` : '' }}
            </option>
          </select>
        </div>
        <button
          type="button"
          @click="addAthlete"
          :disabled="!addAthleteForm.athlete_id || addAthleteForm.processing"
          class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50"
        >
          {{ addAthleteForm.processing ? 'Adding...' : 'Add' }}
        </button>
      </div>
      <div v-else class="mb-6 rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-500">
        No available athletes from your program to add.
      </div>

      <!-- Current Roster -->
      <div v-if="team.athletes.length === 0" class="py-8 text-center text-sm text-gray-500">
        No athletes on this team yet. Add athletes from the dropdown above.
      </div>

      <div v-else class="overflow-x-auto">
        <table class="w-full text-left">
          <thead class="border-b border-gray-200 bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-sm font-semibold text-gray-900">Athlete</th>
              <th class="px-4 py-3 text-sm font-semibold text-gray-900">Program</th>
              <th class="px-4 py-3 text-sm font-semibold text-gray-900">Year Level</th>
              <th class="px-4 py-3 text-sm font-semibold text-gray-900">Status</th>
              <th class="px-4 py-3 text-sm font-semibold text-gray-900">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="athlete in team.athletes" :key="athlete.id" class="hover:bg-gray-50">
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <div v-if="athlete.photo_url" class="h-9 w-9 overflow-hidden rounded-full">
                    <img :src="athlete.photo_url" :alt="athlete.name" class="h-full w-full object-cover" />
                  </div>
                  <div v-else class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700">
                    {{ athlete.name.charAt(0).toUpperCase() }}
                  </div>
                  <span class="text-sm font-medium text-gray-900">{{ athlete.name }}</span>
                </div>
              </td>
              <td class="px-4 py-3 text-sm text-gray-600">
                {{ athlete.program?.name || '—' }}
                <span v-if="athlete.program?.department" class="text-xs text-gray-400"> ({{ athlete.program.department.name }})</span>
              </td>
              <td class="px-4 py-3 text-sm text-gray-600">{{ athlete.year_level || '—' }}</td>
              <td class="px-4 py-3 text-sm">
                <span
                  :class="[
                    'inline-flex rounded-full px-2 py-1 text-xs font-medium',
                    athlete.status === 'approved' ? 'bg-green-100 text-green-700' :
                    athlete.status === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                    'bg-gray-100 text-gray-600'
                  ]"
                >
                  {{ athlete.status }}
                </span>
              </td>
              <td class="px-4 py-3">
                <button
                  type="button"
                  @click="confirmRemoveAthlete(athlete)"
                  class="text-sm text-red-600 hover:text-red-900"
                >
                  Remove
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Remove Athlete Confirm Modal -->
    <ConfirmModal
      :isOpen="showRemoveModal"
      title="Remove Athlete"
      :message="`Are you sure you want to remove ${athleteToRemove?.name} from this team?`"
      confirmLabel="Remove"
      @confirmed="removeAthlete"
      @cancelled="showRemoveModal = false"
    />
  </div>
</template>
