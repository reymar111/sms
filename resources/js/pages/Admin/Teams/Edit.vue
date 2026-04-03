<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import RosterCard from '@/Components/RosterCard.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  team: {
    id: number
    name: string
    sport_id: number
    coach_id: number | null
    department_id: number | null
    description: string | null
    sport: { id: number; name: string }
    coach: { id: number; name: string } | null
    department: { id: number; name: string } | null
  }
  sports: Array<any>
  coaches: Array<any>
  departments: Array<any>
  athletes: Array<any>
  availableAthletes: Array<any>
}>()

const form = useForm({
  name: props.team.name,
  sport_id: props.team.sport_id,
  coach_id: props.team.coach_id,
  department_id: props.team.department_id || '',
  description: props.team.description || '',
})

const addAthleteForm = useForm({
  athlete_id: '',
})

const removeAthleteId = ref<number | null>(null)
const confirmModal = ref<any>(null)

const submit = () => {
  form.put(route('admin.teams.update', props.team.id))
}

const addAthlete = () => {
  if (!addAthleteForm.athlete_id) return
  addAthleteForm.post(route('admin.teams.addAthlete', props.team.id), {
    onSuccess: () => {
      addAthleteForm.reset()
    },
  })
}

const handleRemoveAthlete = (athleteId: number) => {
  removeAthleteId.value = athleteId
  confirmModal.value?.openModal()
}

const confirmRemoveAthlete = () => {
  if (removeAthleteId.value) {
    router.delete(route('admin.teams.removeAthlete', [props.team.id, removeAthleteId.value]), {
      onSuccess: () => {
        removeAthleteId.value = null
      },
    })
  }
}
</script>

<template>
  <Head title="Edit Team" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Edit Team</h1>
      <Link :href="route('admin.teams.index')" class="text-blue-600 hover:text-blue-900">
        ← Back
      </Link>
    </div>

    <!-- Team Form -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Team Information</h2>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Team Name</label>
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
            v-model="form.sport_id"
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

        <div>
          <label for="department_id" class="block text-sm font-medium text-gray-700">Department</label>
          <select
            id="department_id"
            v-model="form.department_id"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          >
            <option value="">Select a department</option>
            <option v-for="dept in departments" :key="dept.id" :value="dept.id">
              {{ dept.name }}
            </option>
          </select>
          <div v-if="form.errors.department_id" class="mt-1 text-sm text-red-600">
            {{ form.errors.department_id }}
          </div>
        </div>

        <div>
          <label for="coach_id" class="block text-sm font-medium text-gray-700">Coach</label>
          <select
            id="coach_id"
            v-model="form.coach_id"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          >
            <option value="">Select a coach</option>
            <option v-for="coach in coaches" :key="coach.id" :value="coach.id">
              {{ coach.name }}
            </option>
          </select>
          <div v-if="form.errors.coach_id" class="mt-1 text-sm text-red-600">
            {{ form.errors.coach_id }}
          </div>
        </div>

        <div>
          <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
          <textarea
            id="description"
            v-model="form.description"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            rows="3"
          />
          <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">
            {{ form.errors.description }}
          </div>
        </div>

        <button
          type="submit"
          :disabled="form.processing"
          class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
        >
          {{ form.processing ? 'Saving...' : 'Save Changes' }}
        </button>
      </form>
    </div>

    <!-- Roster Management -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Roster</h2>

      <!-- Add Athlete -->
      <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700">Add Athlete</label>
        <div class="mt-2 flex gap-2">
          <select
            v-model="addAthleteForm.athlete_id"
            class="block w-full rounded-md border border-gray-300 px-3 py-2"
          >
            <option value="">Select an athlete</option>
            <option v-for="athlete in availableAthletes" :key="athlete.id" :value="athlete.id">
              {{ athlete.name }}
            </option>
          </select>
          <button
            type="button"
            @click="addAthlete"
            :disabled="!addAthleteForm.athlete_id || addAthleteForm.processing"
            class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50"
          >
            Add
          </button>
        </div>
        <div v-if="addAthleteForm.errors.athlete_id" class="mt-1 text-sm text-red-600">
          {{ addAthleteForm.errors.athlete_id }}
        </div>
      </div>

      <!-- Athletes List -->
      <div class="space-y-3">
        <div v-if="athletes.length === 0" class="py-6 text-center text-sm text-gray-600">
          No athletes on this team yet.
        </div>
        <RosterCard
          v-for="athlete in athletes"
          :key="athlete.id"
          :athlete="athlete"
          :show-remove="true"
          @remove="handleRemoveAthlete(athlete.id)"
        />
      </div>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      ref="confirmModal"
      title="Remove Athlete"
      message="Are you sure you want to remove this athlete from the team?"
      confirm-label="Remove"
      confirm-button-class="bg-red-600 hover:bg-red-700"
      @confirmed="confirmRemoveAthlete"
    />
  </div>
</template>
