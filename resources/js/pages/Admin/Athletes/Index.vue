<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const page = usePage()
const flash = computed(() => (page.props as any).flash ?? {})

const props = defineProps<{
  athletes: {
    data: Array<any>
    links: any
  }
  sports: Array<any>
  schoolYears: Array<any>
  activeSchoolYear: any
  filters: {
    search: string
    sport_id: string
    school_year_id: string
  }
}>()

const filters = ref({
  search: props.filters?.search || '',
  sport_id: props.filters?.sport_id || '',
  school_year_id: props.filters?.school_year_id || '',
})

const sportNames = (sports: any[]) => sports?.length ? sports.map((s: any) => s.name).join(', ') : '—'

const submitFilters = () => {
  const cleanedFilters = Object.fromEntries(
    Object.entries(filters.value).filter(([, value]) => value !== null && value !== undefined && value !== '')
  )
  router.get(route('admin.athletes.index'), cleanedFilters)
}

// Delete handling
const confirmModal = ref<InstanceType<typeof ConfirmModal> | null>(null)
const athleteToDelete = ref<any>(null)

const openDeleteModal = (athlete: any) => {
  athleteToDelete.value = athlete
  confirmModal.value?.openModal()
}

const confirmDelete = () => {
  if (!athleteToDelete.value) return
  router.delete(route('admin.athletes.destroy', athleteToDelete.value.id), {
    preserveScroll: true,
    onFinish: () => { athleteToDelete.value = null },
  })
}
</script>

<template>
  <Head title="Athletes" />

  <ConfirmModal
    ref="confirmModal"
    title="Delete Athlete"
    :message="`Are you sure you want to delete &quot;${athleteToDelete?.name}&quot;? This action cannot be undone.`"
    confirm-label="Delete"
    confirm-button-class="bg-red-600 hover:bg-red-700"
    @confirmed="confirmDelete"
    @cancelled="athleteToDelete = null"
  />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Athletes</h1>
      <Link
        :href="route('admin.athletes.create')"
        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
      >
        + Create Athlete
      </Link>
    </div>

    <!-- Flash Messages -->
    <div v-if="flash.success" class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
      {{ flash.success }}
    </div>
    <div v-if="flash.error" class="rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
      {{ flash.error }}
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 shadow sm:rounded-lg">
      <form @submit.prevent="submitFilters" class="space-y-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
          <div>
            <label class="block text-sm font-medium text-gray-700">School Year</label>
            <select v-model="filters.school_year_id" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2">
              <option value="">All Years</option>
              <option v-for="year in schoolYears" :key="year.id" :value="year.id">
                {{ year.name }}
              </option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Search</label>
            <input
              v-model="filters.search"
              type="text"
              placeholder="Search by name"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Sport</label>
            <select v-model="filters.sport_id" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2">
              <option value="">All Sports</option>
              <option v-for="sport in sports" :key="sport.id" :value="sport.id">
                {{ sport.name }}
              </option>
            </select>
          </div>
        </div>
        <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
          Filter
        </button>
      </form>
    </div>

    <!-- Athletes Table -->
    <div class="overflow-x-auto bg-white shadow sm:rounded-lg">
      <table class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Program</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Year Level</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Sport</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="athlete in athletes.data" :key="athlete.id" class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ athlete.name }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ athlete.program?.name ?? '—' }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ athlete.year_level ?? '—' }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ sportNames(athlete.sports) }}</td>
            <td class="px-6 py-4 text-sm">
              <div class="flex gap-3">
                <Link :href="route('admin.athletes.show', athlete.id)" class="text-blue-600 hover:text-blue-900">
                  View
                </Link>
                <button
                  type="button"
                  @click="openDeleteModal(athlete)"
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

    <!-- Pagination -->
    <div class="flex items-center justify-between">
      <div class="text-sm text-gray-600">
        Showing {{ athletes.data.length }} of results
      </div>
      <div class="flex gap-2">
        <template v-for="link in athletes.links" :key="link.label">
          <Link
            v-if="link.url"
            :href="link.url"
            :class="[
              'px-3 py-1 rounded text-sm',
              link.active ? 'bg-blue-600 text-white' : 'text-blue-600 hover:bg-gray-100',
            ]"
          ><span v-html="link.label" /></Link>
          <span
            v-else
            class="px-3 py-1 rounded text-sm text-gray-400 cursor-not-allowed"
            v-html="link.label"
          />
        </template>
      </div>
    </div>
  </div>
</template>
