<script lang="ts">
import CoachLayout from '@/Layouts/CoachLayout.vue'

export default {
  layout: CoachLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import PhotoUpload from '@/Components/PhotoUpload.vue'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

interface CoachProgram {
  id: number
  name: string
  department: { id: number; name: string }
}

const props = defineProps<{
  sports: Array<{ id: number; name: string }>
  schoolYears: Array<{ id: number; name: string }>
  activeSchoolYear: { id: number; name: string } | null
  coachPrograms: CoachProgram[]
}>()

const form = useForm({
  name: '',
  program_id: props.coachPrograms.length === 1 ? props.coachPrograms[0].id.toString() : '',
  year_level: '',
  sport_ids: [] as number[],
  photo: null as File | null,
})

const submit = () => {
  form.post(route('coach.athletes.store'), { forceFormData: true })
}
</script>

<template>
  <Head title="Create Athlete" />

  <div class="space-y-6">
    <div class="flex items-center gap-4">
      <Link :href="route('coach.team.index')" class="text-blue-600 hover:text-blue-900">&larr; Back</Link>
      <h1 class="text-3xl font-bold text-gray-900">Create Athlete</h1>
    </div>

    <form @submit.prevent="submit">
      <div class="bg-white p-6 shadow sm:rounded-lg space-y-6">
        <!-- Full Name -->
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
            required
          />
          <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
        </div>

        <!-- Program / Course -->
        <div>
          <label for="program_id" class="block text-sm font-medium text-gray-700">Program / Course</label>
          <div v-if="props.coachPrograms.length === 0" class="mt-1 text-sm text-red-600">No program assigned to your account</div>
          <div v-else-if="props.coachPrograms.length === 1" class="mt-1 block w-full rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-700">
            {{ props.coachPrograms[0].name }}
          </div>
          <select
            v-else
            id="program_id"
            v-model="form.program_id"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
            required
          >
            <option value="" disabled>Select a program</option>
            <option v-for="program in props.coachPrograms" :key="program.id" :value="program.id.toString()">
              {{ program.name }}
            </option>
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
            <option value="" disabled>Select year level</option>
            <option value="1st">1st Year</option>
            <option value="2nd">2nd Year</option>
            <option value="3rd">3rd Year</option>
            <option value="4th">4th Year</option>
          </select>
          <div v-if="form.errors.year_level" class="mt-1 text-sm text-red-600">{{ form.errors.year_level }}</div>
        </div>

        <!-- Sports (Multi-select Checkboxes) -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Sports</label>
          <div class="space-y-2 border border-gray-300 rounded-md p-3 bg-gray-50">
            <div v-for="sport in sports" :key="sport.id" class="flex items-center">
              <input
                :id="`sport_${sport.id}`"
                type="checkbox"
                :value="sport.id"
                v-model.number="form.sport_ids"
                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
              />
              <label :for="`sport_${sport.id}`" class="ml-2 text-sm text-gray-700">{{ sport.name }}</label>
            </div>
          </div>
          <div v-if="form.errors.sport_ids" class="mt-1 text-sm text-red-600">{{ form.errors.sport_ids }}</div>
        </div>

        <!-- Photo Upload -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Profile Photo <span class="text-xs font-normal text-gray-400">(optional)</span></label>
          <PhotoUpload v-model="form.photo" />
          <div v-if="form.errors.photo" class="mt-2 text-sm text-red-600">{{ form.errors.photo }}</div>
        </div>

        <!-- Form Actions -->
        <div class="flex gap-3 pt-4 border-t border-gray-200">
          <button
            type="submit"
            :disabled="form.processing"
            class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Creating...' : 'Create Athlete' }}
          </button>
          <Link
            :href="route('coach.team.index')"
            class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300"
          >
            Cancel
          </Link>
        </div>
      </div>
    </form>
  </div>
</template>
