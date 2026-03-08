<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import PhotoUpload from '@/Components/PhotoUpload.vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  athlete: {
    id: number
    name: string
    email: string
    program_id: number | null
    year_level: string
    status: string
    photo: string | null
    program: { id: number; name: string; department: { id: number; name: string } } | null
    sports: Array<{ id: number; name: string }>
  }
  sports: Array<{ id: number; name: string }>
  programs: Array<{ id: number; name: string; department_id: number }>
}>()

const form = useForm({
  name: props.athlete.name,
  email: props.athlete.email,
  program_id: props.athlete.program_id?.toString() || '',
  year_level: props.athlete.year_level,
  status: props.athlete.status,
  sport_ids: props.athlete.sports.map(s => s.id),
  photo: null as File | null,
})

const submit = () => {
  form.put(route('admin.athletes.update', props.athlete.id), { forceFormData: true })
}
</script>

<template>
  <Head title="Edit Athlete" />

  <div class="space-y-6">
    <div class="flex items-center gap-4">
      <Link :href="route('admin.athletes.index')" class="text-blue-600 hover:text-blue-900">← Back</Link>
      <h1 class="text-3xl font-bold text-gray-900">Edit Athlete</h1>
    </div>

    <form @submit.prevent="submit">
      <!-- Athlete Form -->
      <div class="bg-white p-6 shadow sm:rounded-lg space-y-6">
        <!-- Full Name -->
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
          <input id="name" v-model="form.name" type="text"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required />
          <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
        </div>

        <!-- Email -->
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
          <input id="email" v-model="form.email" type="email"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required />
          <div v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</div>
        </div>

        <!-- Program / Course -->
        <div>
          <label for="program_id" class="block text-sm font-medium text-gray-700">Program / Course</label>
          <select id="program_id" v-model="form.program_id"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required>
            <option value="" disabled>Select program</option>
            <option v-for="prog in programs" :key="prog.id" :value="prog.id">{{ prog.name }}</option>
          </select>
          <div v-if="form.errors.program_id" class="mt-1 text-sm text-red-600">{{ form.errors.program_id }}</div>
        </div>

        <!-- Year Level -->
        <div>
          <label for="year_level" class="block text-sm font-medium text-gray-700">Year Level</label>
          <select id="year_level" v-model="form.year_level"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required>
            <option value="" disabled>Select year level</option>
            <option value="1st">1st Year</option>
            <option value="2nd">2nd Year</option>
            <option value="3rd">3rd Year</option>
            <option value="4th">4th Year</option>
          </select>
          <div v-if="form.errors.year_level" class="mt-1 text-sm text-red-600">{{ form.errors.year_level }}</div>
        </div>

        <!-- Status -->
        <div>
          <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
          <select id="status" v-model="form.status"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
            <option value="inactive">Inactive</option>
            <option value="disqualified">Disqualified</option>
          </select>
          <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
        </div>

        <!-- Sports (Multi-select) -->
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
          <button type="submit" :disabled="form.processing"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
            {{ form.processing ? 'Updating...' : 'Update Athlete' }}
          </button>
          <Link :href="route('admin.athletes.index')"
            class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">
            Cancel
          </Link>
        </div>
      </div>
    </form>
  </div>
</template>
