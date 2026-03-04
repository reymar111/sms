<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AthleteLayout from '@/Layouts/AthleteLayout.vue'
import StatusBadge from '@/Components/StatusBadge.vue'
// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineOptions({
  layout: AthleteLayout,
})

defineProps<{
  athlete: {
    id: number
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
}>()
</script>

<template>
  <Head title="My Profile" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
      <Link :href="route('athlete.profile.edit')" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
        Edit Profile
      </Link>
    </div>

    <!-- Profile Card -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
      <!-- Left: Photo -->
      <div class="lg:col-span-1">
        <div class="bg-white p-6 shadow sm:rounded-lg">
          <img
            v-if="athlete.photo"
            :src="athlete.photo"
            :alt="user.name"
            class="h-64 w-full rounded-lg object-cover"
          />
          <div v-else class="flex h-64 items-center justify-center rounded-lg bg-gray-100">
            <span class="text-gray-400">No photo</span>
          </div>
        </div>
      </div>

      <!-- Right: Details -->
      <div class="lg:col-span-2">
        <div class="bg-white p-6 shadow sm:rounded-lg">
          <h2 class="mb-4 text-xl font-semibold text-gray-900">Profile Information</h2>
          <dl class="space-y-4">
            <div>
              <dt class="text-sm font-medium text-gray-500">Name</dt>
              <dd class="text-base text-gray-900">{{ user.name }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Email</dt>
              <dd class="text-base text-gray-900">{{ user.email }}</dd>
            </div>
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
              <dt class="text-sm font-medium text-gray-500">Sport</dt>
              <dd class="text-base text-gray-900">{{ athlete.sport?.name ?? '—' }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Status</dt>
              <dd class="text-base">
                <StatusBadge :status="athlete.status" />
              </dd>
            </div>
          </dl>
        </div>
      </div>
    </div>
  </div>
</template>
