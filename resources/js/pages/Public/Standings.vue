<script lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue'

export default {
  layout: PublicLayout,
}
</script>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'

defineProps<{
  programLeaderboard: Array<{
    id: number
    name: string
    department: {
      id: number
      name: string
    }
    total_wins: number
    total_losses: number
    total_draws: number
    total_played: number
  }>
}>()
</script>

<template>
  <Head title="Leaderboard" />

  <div class="space-y-6">
    <!-- Header -->
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Leaderboard</h1>
      <p class="mt-2 text-gray-600">Programs ranked by total tournament wins across all sports</p>
    </div>

    <!-- Leaderboard Table -->
    <div v-if="programLeaderboard.length > 0" class="bg-white shadow sm:rounded-lg overflow-x-auto">
      <table class="w-full text-left">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-sm font-semibold text-gray-900">#</th>
            <th class="px-6 py-3 text-sm font-semibold text-gray-900">Program</th>
            <th class="px-6 py-3 text-sm font-semibold text-gray-900">Department</th>
            <th class="px-6 py-3 text-sm font-semibold text-gray-900">Wins</th>
            <th class="px-6 py-3 text-sm font-semibold text-gray-900">Losses</th>
            <th class="px-6 py-3 text-sm font-semibold text-gray-900">Draws</th>
            <th class="px-6 py-3 text-sm font-semibold text-gray-900">Games Played</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="(program, index) in programLeaderboard" :key="program.id"
              :class="[
                'hover:bg-gray-50 transition',
                index === 0 ? 'bg-yellow-50' : index === 1 ? 'bg-gray-50' : index === 2 ? 'bg-orange-50' : 'bg-white'
              ]">
            <td class="px-6 py-4">
              <div class="flex items-center justify-center w-8 h-8 rounded-full font-bold text-sm"
                   :class="[
                     index === 0 ? 'bg-yellow-400 text-white' :
                     index === 1 ? 'bg-gray-400 text-white' :
                     index === 2 ? 'bg-orange-400 text-white' :
                     'bg-gray-200 text-gray-700'
                   ]">
                {{ index + 1 }}
              </div>
            </td>
            <td class="px-6 py-4 font-semibold text-gray-900">{{ program.name }}</td>
            <td class="px-6 py-4 text-gray-600">{{ program.department.name }}</td>
            <td class="px-6 py-4 font-bold text-blue-600">{{ program.total_wins }}</td>
            <td class="px-6 py-4 text-gray-600">{{ program.total_losses }}</td>
            <td class="px-6 py-4 text-gray-600">{{ program.total_draws }}</td>
            <td class="px-6 py-4 text-gray-600">{{ program.total_played }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Empty State -->
    <div v-else class="rounded-lg bg-gray-50 p-12 text-center text-gray-500">
      <p>No standings data available yet.</p>
    </div>
  </div>
</template>
