<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


defineProps<{
  schoolYears: Array<{
    id: number
    name: string
    start_year: number
    end_year: number
    is_active: boolean
    created_at: string
  }>
}>()

const showDeleteConfirm = ref<number | null>(null)

const form = useForm({
  start_year: '',
  end_year: '',
})

const submit = () => {
  if (!form.start_year || !form.end_year) return
  form.post(route('admin.school-years.store'), {
    onSuccess: () => {
      form.reset()
    },
  })
}

const deleteSchoolYear = (id: number) => {
  const f = useForm({})
  f.delete(route('admin.school-years.destroy', id), {
    onSuccess: () => {
      showDeleteConfirm.value = null
    },
  })
}

const setActive = (id: number) => {
  const f = useForm({})
  f.post(route('admin.school-years.setActive', id))
}
</script>

<template>
  <Head title="School Years" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">School Years</h1>
    </div>

    <!-- Create Form -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">New School Year</h2>
      <form @submit.prevent="submit" class="space-y-4">
        <div class="flex gap-4">
          <div class="flex-1">
            <label for="start_year" class="block text-sm font-medium text-gray-700">Start Year</label>
            <input
              id="start_year"
              v-model.number="form.start_year"
              type="number"
              min="2020"
              max="2100"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              placeholder="2025"
            />
            <p v-if="form.errors.start_year" class="mt-1 text-sm text-red-600">
              {{ form.errors.start_year }}
            </p>
          </div>

          <div class="flex-1">
            <label for="end_year" class="block text-sm font-medium text-gray-700">End Year</label>
            <input
              id="end_year"
              v-model.number="form.end_year"
              type="number"
              min="2020"
              max="2100"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              placeholder="2026"
            />
            <p v-if="form.errors.end_year" class="mt-1 text-sm text-red-600">
              {{ form.errors.end_year }}
            </p>
          </div>

          <div class="flex items-end">
            <button
              type="submit"
              :disabled="form.processing || !form.start_year || !form.end_year"
              class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
            >
              Create School Year
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- School Years Table -->
    <div class="bg-white shadow sm:rounded-lg">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">School Year</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Created</th>
            <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="year in schoolYears" :key="year.id" :class="year.is_active ? 'bg-green-50' : ''">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ year.name }}</td>
            <td class="px-6 py-4 text-sm">
              <span
                v-if="year.is_active"
                class="inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800"
              >
                Active
              </span>
              <span v-else class="inline-block rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-800">
                Inactive
              </span>
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ new Date(year.created_at).toLocaleDateString() }}
            </td>
            <td class="px-6 py-4 text-right text-sm">
              <div class="flex justify-end gap-2">
                <button
                  v-if="!year.is_active"
                  @click="setActive(year.id)"
                  class="text-blue-600 hover:text-blue-900"
                >
                  Set Active
                </button>
                <button
                 v-if="!year.is_active"
                  @click="showDeleteConfirm = year.id"
                  class="text-red-600 hover:text-red-900"
                >
                  Delete
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Delete Confirmation Modal -->
    <div
      v-if="showDeleteConfirm"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
    >
      <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-lg">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Delete School Year</h2>
        <p class="mb-6 text-gray-600">
          Are you sure you want to delete this school year? You cannot delete a school year if it has linked records.
        </p>
        <div class="flex gap-3">
          <button
            @click="deleteSchoolYear(showDeleteConfirm)"
            class="flex-1 rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700"
          >
            Delete
          </button>
          <button
            @click="showDeleteConfirm = null"
            class="flex-1 rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300"
          >
            Cancel
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
