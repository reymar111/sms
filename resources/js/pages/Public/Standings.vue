<script lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue'

export default {
  layout: PublicLayout,
}
</script>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'

defineProps<{
  leaderboard: Array<{
    department_id: number
    department: { id: number; name: string }
    total_points: number
    placements: Array<{ sport: string; placement: number; points: number }>
  }>
  overallChampion: {
    department: { id: number; name: string }
    total_points: number
  } | null
}>()

const getPlacementLabel = (placement: number): string => {
  const labels: Record<number, string> = { 1: '🥇', 2: '🥈', 3: '🥉', 4: '4th' }
  return labels[placement] ?? `${placement}th`
}

const allSports = (leaderboard: any[]): string[] => {
  const sportSet = new Set<string>()
  leaderboard.forEach(entry => {
    entry.placements.forEach((p: any) => sportSet.add(p.sport))
  })
  return Array.from(sportSet).sort()
}

const getPlacement = (entry: any, sport: string) => {
  return entry.placements.find((p: any) => p.sport === sport) ?? null
}
</script>

<template>
  <Head title="Leaderboard" />

  <div class="space-y-6">
    <!-- Header -->
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Department Leaderboard</h1>
      <p class="mt-2 text-gray-600">Departments ranked by total placement points across all sports</p>
    </div>

    <!-- Overall Champion Banner -->
    <div v-if="overallChampion" class="rounded-lg border-2 border-yellow-400 bg-yellow-50 p-6 text-center shadow">
      <p class="text-sm font-medium uppercase tracking-wider text-yellow-600">Overall Champion</p>
      <p class="mt-1 text-4xl font-extrabold text-yellow-800">🏆 {{ overallChampion.department.name }}</p>
      <p class="mt-1 text-lg font-semibold text-yellow-700">{{ overallChampion.total_points }} points</p>
    </div>

    <!-- Leaderboard Table -->
    <div v-if="leaderboard.length > 0" class="overflow-x-auto rounded-lg bg-white shadow sm:rounded-lg">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Rank</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Department</th>
            <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Total Points</th>
            <th
              v-for="sport in allSports(leaderboard)"
              :key="sport"
              class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500"
            >
              {{ sport }}
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr
            v-for="(entry, index) in leaderboard"
            :key="entry.department_id"
            :class="[
              index === 0 ? 'bg-yellow-50 border-l-4 border-yellow-400' :
              index === 1 ? 'bg-gray-50 border-l-4 border-gray-400' :
              index === 2 ? 'bg-orange-50 border-l-4 border-orange-400' : ''
            ]"
          >
            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{ index + 1 }}</td>
            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ entry.department.name }}</td>
            <td class="px-4 py-3 text-center text-sm font-bold text-blue-700">{{ entry.total_points }}</td>
            <td
              v-for="sport in allSports(leaderboard)"
              :key="sport"
              class="px-4 py-3 text-center text-sm text-gray-700"
            >
              <span v-if="getPlacement(entry, sport)">
                {{ getPlacementLabel(getPlacement(entry, sport).placement) }}
                ({{ getPlacement(entry, sport).points }}pts)
              </span>
              <span v-else class="text-gray-400">—</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Empty State -->
    <div v-else class="rounded-lg bg-gray-50 p-12 text-center text-gray-500">
      <p>No standings data available yet. Complete games to populate the leaderboard.</p>
    </div>

    <!-- Points Legend -->
    <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-xs text-gray-600">
      <p class="font-semibold text-gray-700">Placement Points</p>
      <div class="mt-1 flex gap-4">
        <span>🥇 1st — 10 pts</span>
        <span>🥈 2nd — 7 pts</span>
        <span>🥉 3rd — 4 pts</span>
        <span>4th — 1 pt</span>
      </div>
    </div>
  </div>
</template>
