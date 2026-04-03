<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  sports: Array<any>
  coaches: Array<any>
  departments: Array<any>
}>()

const form = useForm({
  name: '',
  sport_id: '',
  coach_id: '',
  department_id: '',
  description: '',
})

const submit = () => {
  form.post(route('admin.teams.store'))
}
</script>

<template>
  <Head title="Create Team" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Create Team</h1>
      <Link :href="route('admin.teams.index')" class="text-blue-600 hover:text-blue-900">
        ← Back
      </Link>
    </div>

    <div class="bg-white p-6 shadow sm:rounded-lg">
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

        <div class="flex gap-3">
          <button
            type="submit"
            :disabled="form.processing"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Creating...' : 'Create Team' }}
          </button>
          <Link :href="route('admin.teams.index')" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">
            Cancel
          </Link>
        </div>
      </form>
    </div>
  </div>
</template>
