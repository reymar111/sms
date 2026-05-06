<script lang="ts">
import NurseLayout from '@/Layouts/NurseLayout.vue'

export default {
  layout: NurseLayout,
}
</script>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineProps<{
  stats: {
    totalAthletes: number
    cleared: number
    pending: number
    restricted: number
    unprofiled: number
  }
  recentUploads: Array<{
    id: number
    label: string
    athlete_name: string
    athlete_id: number | null
    mime_type: string
    created_at: string
  }>
}>()
</script>

<template>
  <Head title="Nurse Dashboard" />

  <div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-900">Medical Records Dashboard</h1>

    <!-- Stat Tiles -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
      <div class="rounded-lg bg-white p-5 shadow">
        <p class="text-sm font-medium text-gray-500">Total Athletes</p>
        <p class="mt-2 text-3xl font-bold text-gray-900">{{ stats.totalAthletes }}</p>
      </div>
      <div class="rounded-lg bg-white p-5 shadow">
        <p class="text-sm font-medium text-gray-500">Cleared</p>
        <p class="mt-2 text-3xl font-bold text-green-600">{{ stats.cleared }}</p>
      </div>
      <div class="rounded-lg bg-white p-5 shadow">
        <p class="text-sm font-medium text-gray-500">Pending</p>
        <p class="mt-2 text-3xl font-bold text-amber-600">{{ stats.pending }}</p>
      </div>
      <div class="rounded-lg bg-white p-5 shadow">
        <p class="text-sm font-medium text-gray-500">Restricted</p>
        <p class="mt-2 text-3xl font-bold text-red-600">{{ stats.restricted }}</p>
      </div>
      <div class="rounded-lg bg-white p-5 shadow">
        <p class="text-sm font-medium text-gray-500">Unprofiled</p>
        <p class="mt-2 text-3xl font-bold text-gray-600">{{ stats.unprofiled }}</p>
      </div>
    </div>

    <!-- Recent Uploads -->
    <div class="rounded-lg bg-white shadow">
      <div class="border-b border-gray-200 px-6 py-4">
        <h2 class="text-lg font-semibold text-gray-900">Recent Document Uploads</h2>
      </div>
      <div v-if="recentUploads.length === 0" class="px-6 py-8 text-center text-sm text-gray-500">
        No documents uploaded yet.
      </div>
      <ul v-else class="divide-y divide-gray-200">
        <li v-for="upload in recentUploads" :key="upload.id" class="flex items-center justify-between px-6 py-3">
          <div>
            <p class="text-sm font-medium text-gray-900">{{ upload.label }}</p>
            <p class="text-xs text-gray-500">
              <Link
                v-if="upload.athlete_id"
                :href="route('nurse.athletes.show', upload.athlete_id)"
                class="text-teal-600 hover:text-teal-800"
              >
                {{ upload.athlete_name }}
              </Link>
              <span v-else>{{ upload.athlete_name }}</span>
              · {{ upload.mime_type }}
            </p>
          </div>
          <span class="text-xs text-gray-500">{{ upload.created_at }}</span>
        </li>
      </ul>
    </div>

    <!-- Quick Link -->
    <div class="rounded-lg bg-teal-50 border border-teal-200 p-6">
      <h3 class="text-base font-semibold text-teal-900">Browse Athletes</h3>
      <p class="mt-1 text-sm text-teal-800">View athlete profiles and manage their medical records.</p>
      <Link
        :href="route('nurse.athletes.index')"
        class="mt-3 inline-block rounded-md bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700"
      >
        Go to Athletes →
      </Link>
    </div>
  </div>
</template>
