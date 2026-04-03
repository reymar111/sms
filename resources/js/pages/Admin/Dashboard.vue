<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import StatCard from '@/Components/StatCard.vue'
import BarChart from '@/Components/Charts/BarChart.vue'
import LineChart from '@/Components/Charts/LineChart.vue'
import PieChart from '@/Components/Charts/PieChart.vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string) => routeFunc(name)


const props = defineProps<{
  totalAthletes: number
  totalTeams: number
  totalEvents: number
  totalGamesPlayed: number
  athletesPerSport: {
    labels: string[]
    data: number[]
  }
  eventsPerMonth: {
    labels: string[]
    data: number[]
  }
  gamesByStatus: {
    labels: string[]
    data: number[]
  }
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
</script>

<template>
  <Head title="Dashboard" />

  <div class="space-y-6">
    <!-- Header -->
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
      <p class="mt-2 text-gray-600">Welcome back, Admin. Here's what's happening in your sports system.</p>
    </div>

    <!-- Statistics Row -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <StatCard label="Total Athletes" :value="totalAthletes" icon="👥" />
      <StatCard label="Total Teams" :value="totalTeams" icon="🏆" />
      <StatCard label="Total Games" :value="totalEvents" icon="📅" />
      <StatCard label="Games Played" :value="totalGamesPlayed" icon="🎮" />
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
      <BarChart
        :labels="props.athletesPerSport.labels"
        :data="props.athletesPerSport.data"
        title="Athletes per Sport"
      />
      <LineChart
        :labels="props.eventsPerMonth.labels"
        :data="props.eventsPerMonth.data"
        title="Events per Month"
      />
      <PieChart
        :labels="props.gamesByStatus.labels"
        :data="props.gamesByStatus.data"
        title="Games by Status"
      />
    </div>

    <!-- Overall Champion Banner -->
    <div v-if="overallChampion" class="rounded-lg border-2 border-yellow-400 bg-yellow-50 p-6 text-center shadow">
      <p class="text-sm font-medium uppercase tracking-wider text-yellow-600">Overall Champion</p>
      <p class="mt-1 text-3xl font-extrabold text-yellow-800">🏆 {{ overallChampion.department.name }}</p>
      <p class="mt-1 text-base font-semibold text-yellow-700">{{ overallChampion.total_points }} points</p>
    </div>

    <!-- Department Leaderboard Summary -->
    <div v-if="leaderboard.length > 0" class="bg-white p-6 shadow sm:rounded-lg">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">Department Leaderboard</h2>
        <Link :href="route('admin.leaderboard.index')" class="text-sm text-blue-600 hover:text-blue-900">View Full Leaderboard →</Link>
      </div>
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Rank</th>
            <th class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Department</th>
            <th class="px-4 py-2 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Total Points</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr
            v-for="(entry, index) in leaderboard.slice(0, 5)"
            :key="entry.department_id"
            :class="index === 0 ? 'bg-yellow-50' : ''"
          >
            <td class="px-4 py-2 text-sm font-bold text-gray-900">{{ index + 1 }}</td>
            <td class="px-4 py-2 text-sm font-semibold text-gray-900">{{ entry.department.name }}</td>
            <td class="px-4 py-2 text-center text-sm font-bold text-blue-700">{{ entry.total_points }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Quick Links -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Quick Links</h2>
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <Link :href="route('admin.athletes.index')" class="rounded-lg bg-blue-50 p-4 text-center hover:bg-blue-100">
          <p class="text-sm font-medium text-blue-900">Manage Athletes</p>
        </Link>
        <Link :href="route('admin.games.index')" class="rounded-lg bg-green-50 p-4 text-center hover:bg-green-100">
          <p class="text-sm font-medium text-green-900">View Games</p>
        </Link>
        <Link :href="route('admin.equipment.index')" class="rounded-lg bg-orange-50 p-4 text-center hover:bg-orange-100">
          <p class="text-sm font-medium text-orange-900">Equipment Inventory</p>
        </Link>
        <Link :href="route('admin.reports.index')" class="rounded-lg bg-purple-50 p-4 text-center hover:bg-purple-100">
          <p class="text-sm font-medium text-purple-900">View Reports</p>
        </Link>
      </div>
    </div>
  </div>
</template>
