<script lang="ts">
import CoachLayout from '@/Layouts/CoachLayout.vue'

export default {
  layout: CoachLayout,
}
</script>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import SportBadge from '@/Components/SportBadge.vue'


defineProps<{
  team: {
    id: number
    name: string
    description: string | null
    sport: { id: number; name: string }
    athletes: Array<{
      id: number
      name: string
      athlete_profile: {
        department: string
        year_level: string
        status: string
        photo: string | null
      } | null
    }>
  } | null
}>()
</script>

<template>
  <Head title="My Team" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">My Team</h1>
    </div>

    <!-- No team assigned -->
    <div v-if="!team" class="rounded-lg bg-white p-12 text-center shadow sm:rounded-lg">
      <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gray-100">
        <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
      </div>
      <h2 class="mb-2 text-lg font-semibold text-gray-700">No Team Assigned</h2>
      <p class="text-sm text-gray-500">You have not been assigned to a team yet. Please contact the administrator.</p>
    </div>

    <!-- Team Info -->
    <template v-else>
      <div class="bg-white p-6 shadow sm:rounded-lg">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Team Information</h2>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <dt class="text-sm font-medium text-gray-500">Team Name</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ team.name }}</dd>
          </div>
          <div>
            <dt class="text-sm font-medium text-gray-500">Sport</dt>
            <dd class="mt-1">
              <SportBadge :name="team.sport.name" />
            </dd>
          </div>
          <div v-if="team.description" class="sm:col-span-2">
            <dt class="text-sm font-medium text-gray-500">Description</dt>
            <dd class="mt-1 text-base text-gray-900">{{ team.description }}</dd>
          </div>
        </dl>
      </div>

      <!-- Roster -->
      <div class="bg-white p-6 shadow sm:rounded-lg">
        <div class="mb-4 flex items-center justify-between">
          <h2 class="text-lg font-semibold text-gray-900">Roster</h2>
          <span class="rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-800">
            {{ team.athletes.length }} athlete{{ team.athletes.length !== 1 ? 's' : '' }}
          </span>
        </div>

        <div v-if="team.athletes.length === 0" class="py-8 text-center text-sm text-gray-500">
          No athletes on this team yet.
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left">
            <thead class="border-b border-gray-200 bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-sm font-semibold text-gray-900">Athlete</th>
                <th class="px-4 py-3 text-sm font-semibold text-gray-900">Department</th>
                <th class="px-4 py-3 text-sm font-semibold text-gray-900">Year Level</th>
                <th class="px-4 py-3 text-sm font-semibold text-gray-900">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="athlete in team.athletes" :key="athlete.id" class="hover:bg-gray-50">
                <td class="px-4 py-3">
                  <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700">
                      {{ athlete.name.charAt(0).toUpperCase() }}
                    </div>
                    <span class="text-sm font-medium text-gray-900">{{ athlete.name }}</span>
                  </div>
                </td>
                <td class="px-4 py-3 text-sm text-gray-600">{{ athlete.athlete_profile?.department || '—' }}</td>
                <td class="px-4 py-3 text-sm text-gray-600">{{ athlete.athlete_profile?.year_level || '—' }}</td>
                <td class="px-4 py-3 text-sm">
                  <span
                    :class="[
                      'inline-flex rounded-full px-2 py-1 text-xs font-medium',
                      athlete.athlete_profile?.status === 'approved' ? 'bg-green-100 text-green-700' :
                      athlete.athlete_profile?.status === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                      'bg-gray-100 text-gray-600'
                    ]"
                  >
                    {{ athlete.athlete_profile?.status || 'N/A' }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </template>
  </div>
</template>
