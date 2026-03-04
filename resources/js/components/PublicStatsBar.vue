<script setup lang="ts">
defineProps<{
  totalAthletes: number
  totalTeams: number
  activeEvents: number
}>()
</script>

<template>
  <div class="rounded-lg bg-white p-6 shadow">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
      <!-- Total Athletes -->
      <div class="text-center">
        <div class="flex justify-center">
          <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 10H9m6 4a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <p class="mt-2 text-sm text-gray-600">Total Athletes</p>
        <p class="text-3xl font-bold text-gray-900">{{ totalAthletes }}</p>
      </div>

      <!-- Total Teams -->
      <div class="text-center">
        <div class="flex justify-center">
          <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
          </svg>
        </div>
        <p class="mt-2 text-sm text-gray-600">Total Teams</p>
        <p class="text-3xl font-bold text-gray-900">{{ totalTeams }}</p>
      </div>

      <!-- Active Events -->
      <div class="text-center">
        <div class="flex justify-center">
          <svg class="h-8 w-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
        <p class="mt-2 text-sm text-gray-600">Active Events</p>
        <p class="text-3xl font-bold text-gray-900">{{ activeEvents }}</p>
      </div>
    </div>
  </div>
</template>
