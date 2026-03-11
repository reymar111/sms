<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  athlete: {
    id: number
    name: string
    program_id: number | null
    year_level: string
    photo: string | null
    photo_url: string | null
    created_at: string
    program: { id: number; name: string; department: { id: number; name: string } } | null
    sports: Array<{ id: number; name: string }>
  }
}>()
</script>

<template>
  <Head :title="`${athlete.name} - Athlete`" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <Link :href="route('admin.athletes.index')" class="text-blue-600 hover:text-blue-900">← Back</Link>
        <h1 class="text-3xl font-bold text-gray-900">{{ athlete.name }}</h1>
      </div>
    </div>

    <!-- Profile Card -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
      <!-- Left: Photo -->
      <div class="lg:col-span-1">
        <div class="bg-white p-6 shadow sm:rounded-lg">
          <img
            v-if="athlete.photo_url"
            :src="athlete.photo_url"
            :alt="athlete.name"
            class="h-64 w-full rounded-lg object-cover"
          />
          <div v-else class="flex h-64 items-center justify-center rounded-lg bg-gray-100">
            <span class="text-gray-400">No photo</span>
          </div>
        </div>
      </div>

      <!-- Right: Details -->
      <div class="lg:col-span-2 space-y-6">
        <div class="bg-white p-6 shadow sm:rounded-lg">
          <h2 class="mb-4 text-xl font-semibold text-gray-900">Profile Information</h2>
          <dl class="space-y-4">
            <div>
              <dt class="text-sm font-medium text-gray-500">Department</dt>
              <dd class="text-base text-gray-900">{{ athlete.program?.department?.name ?? '—' }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Program</dt>
              <dd class="text-base text-gray-900">{{ athlete.program?.name ?? '—' }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Year Level</dt>
              <dd class="text-base text-gray-900">{{ athlete.year_level }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Sports</dt>
              <dd class="text-base text-gray-900">
                <div v-if="athlete.sports && athlete.sports.length > 0" class="flex flex-wrap gap-2">
                  <span v-for="sport in athlete.sports" :key="sport.id" class="inline-block rounded-full bg-blue-100 px-3 py-1 text-sm text-blue-800">
                    {{ sport.name }}
                  </span>
                </div>
                <span v-else>—</span>
              </dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Registered</dt>
              <dd class="text-base text-gray-900">{{ new Date(athlete.created_at).toLocaleDateString() }}</dd>
            </div>
          </dl>
        </div>

        <!-- Actions -->
        <div class="bg-white p-6 shadow sm:rounded-lg">
          <h2 class="mb-4 text-xl font-semibold text-gray-900">Actions</h2>
          <div class="flex gap-3">
            <Link
              :href="route('admin.athletes.edit', athlete.id)"
              class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
            >
              Edit
            </Link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
