<script lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue'

export default {
  layout: PublicLayout,
}
</script>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'


defineProps<{
  leaderboardsByProgram: Array<{
    program: {
      id: number
      name: string
      department_id: number
      department: {
        id: number
        name: string
      }
    }
    standings: Array<{
      team_id: number
      total_points: number
      total_wins: number
      total_losses: number
      total_draws: number
      total_played: number
      total_goals_for: number
      total_goals_against: number
      team: {
        id: number
        name: string
      }
    }>
  }>
}>()
</script>

<template>
  <Head title="Standings" />

  <div class="space-y-6">
    <!-- Header -->
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Leaderboard</h1>
      <p class="mt-2 text-gray-600">Cumulative rankings across all events</p>
    </div>

    <!-- Program Leaderboards -->
    <div v-if="leaderboardsByProgram.length > 0" class="space-y-8">
      <div v-for="leaderboard in leaderboardsByProgram" :key="leaderboard.program.id" class="bg-white shadow sm:rounded-lg overflow-hidden">
        <!-- Program Header -->
        <div class="p-6 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">{{ leaderboard.program.department.name }}</h2>
          <p class="mt-1 text-sm text-gray-600">{{ leaderboard.program.name }}</p>
        </div>

        <!-- Leaderboard -->
        <div class="divide-y">
          <div v-for="(standing, index) in leaderboard.standings" :key="standing.team.id"
               :class="[
                 'p-6 flex items-center justify-between hover:bg-gray-50 transition',
                 index === 0 ? 'bg-yellow-50' : index === 1 ? 'bg-gray-50' : index === 2 ? 'bg-orange-50' : 'bg-white'
               ]">
            <!-- Rank & Team Info -->
            <div class="flex items-center gap-4 flex-1">
              <div class="flex items-center justify-center w-12 h-12 rounded-full font-bold text-lg"
                   :class="[
                     index === 0 ? 'bg-yellow-400 text-white' :
                     index === 1 ? 'bg-gray-400 text-white' :
                     index === 2 ? 'bg-orange-400 text-white' :
                     'bg-gray-200 text-gray-700'
                   ]">
                {{ index + 1 }}
              </div>
              <div class="flex-1">
                <h3 class="font-semibold text-gray-900">{{ standing.team.name }}</h3>
                <p class="text-sm text-gray-600">{{ standing.total_played }} games played</p>
              </div>
            </div>

            <!-- Stats -->
            <div class="text-center">
              <p class="text-xs text-gray-600 uppercase font-semibold">Wins</p>
              <p class="text-2xl font-bold text-blue-600">{{ standing.total_wins }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="rounded-lg bg-gray-50 p-12 text-center text-gray-500">
      <p>No standings data available yet.</p>
    </div>
  </div>
</template>
