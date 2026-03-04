<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import AthleteLayout from '@/Layouts/AthleteLayout.vue'
import PhotoUpload from '@/Components/PhotoUpload.vue'
import { computed, watch } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineOptions({
  layout: AthleteLayout,
})

const props = defineProps<{
  athlete: {
    id: number
    program_id: number | null
    year_level: string
    photo: string
    status: string
    sport: { id: number; name: string } | null
    program: { id: number; name: string; department: { id: number; name: string } } | null
  }
  user: {
    id: number
    name: string
    email: string
  }
  sports: Array<{ id: number; name: string }>
  departments: Array<{ id: number; name: string }>
  programs: Array<{ id: number; name: string; department_id: number }>
}>()

const form = useForm({
  department_id: String(props.athlete.program?.department?.id ?? ''),
  program_id: String(props.athlete.program_id ?? ''),
  year_level: props.athlete.year_level,
  sport_id: String(props.athlete.sport?.id ?? ''),
  photo: null as File | null,
})

const filteredPrograms = computed(() =>
  form.department_id
    ? props.programs.filter((p: { id: number; name: string; department_id: number }) => p.department_id === Number(form.department_id))
    : []
)

watch(() => form.department_id, () => {
  form.program_id = ''
})

const submit = () => {
  form.post(route('athlete.profile.update'), {
    _method: 'put',
    forceFormData: true,
  })
}
</script>

<template>
  <Head title="Edit Profile" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Edit Profile</h1>
      <Link :href="route('athlete.profile.show')" class="text-blue-600 hover:text-blue-900">← Back</Link>
    </div>

    <form @submit.prevent="submit" class="space-y-6">
      <!-- Photo Upload -->
      <div class="bg-white p-6 shadow sm:rounded-lg">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Photo</h2>
        <PhotoUpload v-model="form.photo" :current-photo="athlete.photo" />
        <div v-if="form.errors.photo" class="mt-2 text-sm text-red-600">{{ form.errors.photo }}</div>
      </div>

      <!-- Profile Form -->
      <div class="bg-white p-6 shadow sm:rounded-lg">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Profile Information</h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <!-- Department -->
          <div>
            <label for="department_id" class="block text-sm font-medium text-gray-700">Department</label>
            <select
              id="department_id"
              v-model="form.department_id"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
              required
            >
              <option value="" disabled>Select department</option>
              <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
            </select>
          </div>

          <!-- Program -->
          <div>
            <label for="program_id" class="block text-sm font-medium text-gray-700">Program / Course</label>
            <select
              id="program_id"
              v-model="form.program_id"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
              :disabled="!form.department_id"
              required
            >
              <option value="" disabled>{{ form.department_id ? 'Select program' : 'Select department first' }}</option>
              <option v-for="prog in filteredPrograms" :key="prog.id" :value="prog.id">{{ prog.name }}</option>
            </select>
            <div v-if="form.errors.program_id" class="mt-1 text-sm text-red-600">{{ form.errors.program_id }}</div>
          </div>

          <!-- Year Level -->
          <div>
            <label for="year_level" class="block text-sm font-medium text-gray-700">Year Level</label>
            <select
              id="year_level"
              v-model="form.year_level"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
              required
            >
              <option value="1st">1st Year</option>
              <option value="2nd">2nd Year</option>
              <option value="3rd">3rd Year</option>
              <option value="4th">4th Year</option>
            </select>
            <div v-if="form.errors.year_level" class="mt-1 text-sm text-red-600">{{ form.errors.year_level }}</div>
          </div>

          <!-- Sport -->
          <div>
            <label for="sport_id" class="block text-sm font-medium text-gray-700">Sport</label>
            <select
              id="sport_id"
              v-model="form.sport_id"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
              required
            >
              <option value="" disabled>Select a sport</option>
              <option v-for="sport in sports" :key="sport.id" :value="sport.id">{{ sport.name }}</option>
            </select>
            <div v-if="form.errors.sport_id" class="mt-1 text-sm text-red-600">{{ form.errors.sport_id }}</div>
          </div>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="flex gap-3">
        <button
          type="submit"
          :disabled="form.processing"
          class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
        >
          {{ form.processing ? 'Saving...' : 'Save Changes' }}
        </button>
        <Link :href="route('athlete.profile.show')" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">
          Cancel
        </Link>
      </div>
    </form>
  </div>
</template>
