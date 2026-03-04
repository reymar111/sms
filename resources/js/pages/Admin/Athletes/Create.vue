<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import PhotoUpload from '@/Components/PhotoUpload.vue'
import { computed, watch } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineOptions({ layout: AdminLayout })

const props = defineProps<{
  sports: Array<{ id: number; name: string }>
  departments: Array<{ id: number; name: string }>
  programs: Array<{ id: number; name: string; department_id: number }>
}>()

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  department_id: '',
  program_id: '',
  year_level: '',
  sport_id: '',
  status: 'approved',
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
  form.post(route('admin.athletes.store'), { forceFormData: true })
}
</script>

<template>
  <Head title="Create Athlete" />

  <div class="space-y-6">
    <div class="flex items-center gap-4">
      <Link :href="route('admin.athletes.index')" class="text-blue-600 hover:text-blue-900">← Back</Link>
      <h1 class="text-3xl font-bold text-gray-900">Create Athlete</h1>
    </div>

    <form @submit.prevent="submit" class="space-y-6">
      <!-- Account Information -->
      <div class="bg-white p-6 shadow sm:rounded-lg">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Account Information</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
            <input id="name" v-model="form.name" type="text"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required />
            <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
          </div>
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" v-model="form.email" type="email"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required />
            <div v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</div>
          </div>
          <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input id="password" v-model="form.password" type="password"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required />
            <div v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</div>
          </div>
          <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
            <input id="password_confirmation" v-model="form.password_confirmation" type="password"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required />
          </div>
        </div>
      </div>

      <!-- Profile Information -->
      <div class="bg-white p-6 shadow sm:rounded-lg">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Profile Information</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <!-- Department -->
          <div>
            <label for="department_id" class="block text-sm font-medium text-gray-700">Department</label>
            <select id="department_id" v-model="form.department_id"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required>
              <option value="" disabled>Select department</option>
              <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
            </select>
            <div v-if="form.errors.department_id" class="mt-1 text-sm text-red-600">{{ form.errors.department_id }}</div>
          </div>

          <!-- Program (filtered by department) -->
          <div>
            <label for="program_id" class="block text-sm font-medium text-gray-700">Program / Course</label>
            <select id="program_id" v-model="form.program_id"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
              :disabled="!form.department_id" required>
              <option value="" disabled>{{ form.department_id ? 'Select program' : 'Select department first' }}</option>
              <option v-for="prog in filteredPrograms" :key="prog.id" :value="prog.id">{{ prog.name }}</option>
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

          <!-- Sport -->
          <div>
            <label for="sport_id" class="block text-sm font-medium text-gray-700">Sport</label>
            <select id="sport_id" v-model="form.sport_id"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required>
              <option value="" disabled>Select a sport</option>
              <option v-for="sport in sports" :key="sport.id" :value="sport.id">{{ sport.name }}</option>
            </select>
            <div v-if="form.errors.sport_id" class="mt-1 text-sm text-red-600">{{ form.errors.sport_id }}</div>
          </div>

          <!-- Status -->
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" v-model="form.status"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none" required>
              <option value="approved">Approved</option>
              <option value="pending">Pending</option>
              <option value="rejected">Rejected</option>
              <option value="inactive">Inactive</option>
            </select>
            <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
          </div>
        </div>
      </div>

      <!-- Photo Upload -->
      <div class="bg-white p-6 shadow sm:rounded-lg">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Profile Photo <span class="text-sm font-normal text-gray-400">(optional)</span></h2>
        <PhotoUpload v-model="form.photo" />
        <div v-if="form.errors.photo" class="mt-2 text-sm text-red-600">{{ form.errors.photo }}</div>
      </div>

      <!-- Form Actions -->
      <div class="flex gap-3">
        <button type="submit" :disabled="form.processing"
          class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
          {{ form.processing ? 'Creating...' : 'Create Athlete' }}
        </button>
        <Link :href="route('admin.athletes.index')"
          class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">
          Cancel
        </Link>
      </div>
    </form>
  </div>
</template>
