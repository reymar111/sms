<script lang="ts">
import NurseLayout from '@/Layouts/NurseLayout.vue'

export default {
  layout: NurseLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const props = defineProps<{
  athletes: {
    data: Array<{
      id: number
      name: string
      year_level: string
      photo_url: string | null
      clearance_status: string | null
      program: { id: number; name: string; department?: { id: number; name: string } } | null
    }>
    links: Array<{ url: string | null; label: string; active: boolean }>
  }
  filters: {
    search?: string
    clearance_status?: string
  }
}>()

const search = ref(props.filters.search || '')
const clearanceStatus = ref(props.filters.clearance_status || '')

const applyFilters = () => {
  router.get(route('nurse.athletes.index'), {
    search: search.value || undefined,
    clearance_status: clearanceStatus.value || undefined,
  }, { preserveState: true, replace: true })
}

const statusBadgeClass = (status: string | null): string => {
  switch (status) {
    case 'cleared': return 'bg-green-100 text-green-800'
    case 'pending': return 'bg-amber-100 text-amber-800'
    case 'restricted': return 'bg-red-100 text-red-800'
    default: return 'bg-gray-100 text-gray-700'
  }
}

const statusLabel = (status: string | null): string => {
  return status || 'Unprofiled'
}
</script>

<template>
  <Head title="Athletes" />

  <div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-900">Athletes</h1>

    <!-- Filters -->
    <div class="rounded-lg bg-white p-4 shadow">
      <div class="flex flex-col gap-3 sm:flex-row">
        <input
          v-model="search"
          @keyup.enter="applyFilters"
          type="text"
          placeholder="Search by name..."
          class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none"
        />
        <select
          v-model="clearanceStatus"
          @change="applyFilters"
          class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none"
        >
          <option value="">All clearance statuses</option>
          <option value="cleared">Cleared</option>
          <option value="pending">Pending</option>
          <option value="restricted">Restricted</option>
          <option value="unprofiled">Unprofiled</option>
        </select>
        <button
          type="button"
          @click="applyFilters"
          class="rounded-md bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700"
        >
          Filter
        </button>
      </div>
    </div>

    <!-- Athletes Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow">
      <table v-if="athletes.data.length > 0" class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Athlete</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Year</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Department</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Clearance</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="athlete in athletes.data" :key="athlete.id" class="hover:bg-gray-50">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <img
                  v-if="athlete.photo_url"
                  :src="athlete.photo_url"
                  :alt="athlete.name"
                  class="h-10 w-10 rounded-full object-cover"
                />
                <div v-else class="flex h-10 w-10 items-center justify-center rounded-full bg-teal-100 text-sm font-bold text-teal-700">
                  {{ athlete.name.charAt(0) }}
                </div>
                <span class="font-medium text-gray-900">{{ athlete.name }}</span>
              </div>
            </td>
            <td class="px-6 py-4 text-sm text-gray-700">{{ athlete.year_level }}</td>
            <td class="px-6 py-4 text-sm text-gray-700">
              {{ athlete.program?.department?.name || '—' }}
            </td>
            <td class="px-6 py-4">
              <span
                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize"
                :class="statusBadgeClass(athlete.clearance_status)"
              >
                {{ statusLabel(athlete.clearance_status) }}
              </span>
            </td>
            <td class="px-6 py-4">
              <Link
                :href="route('nurse.athletes.show', athlete.id)"
                class="text-sm font-medium text-teal-600 hover:text-teal-800"
              >
                View Record →
              </Link>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-else class="px-6 py-12 text-center text-sm text-gray-500">
        No athletes found.
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="athletes.links.length > 3" class="flex flex-wrap gap-1">
      <Link
        v-for="(link, idx) in athletes.links"
        :key="idx"
        :href="link.url || ''"
        v-html="link.label"
        class="rounded-md px-3 py-1.5 text-sm"
        :class="
          link.active
            ? 'bg-teal-600 text-white'
            : link.url
              ? 'bg-white text-gray-700 hover:bg-gray-100'
              : 'cursor-not-allowed bg-gray-50 text-gray-400'
        "
      />
    </div>
  </div>
</template>
