<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StatCard from '@/Components/StatCard.vue'
import BarChart from '@/Components/Charts/BarChart.vue'
import LineChart from '@/Components/Charts/LineChart.vue'
import PieChart from '@/Components/Charts/PieChart.vue'
import { defineOptions } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string) => routeFunc(name)

defineOptions({
  layout: AdminLayout,
})

const props = defineProps<{
  totalAthletes: number
  totalTeams: number
  activeEvents: number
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
      <StatCard label="Active Events" :value="activeEvents" icon="📅" />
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

    <!-- Quick Links -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Quick Links</h2>
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <Link :href="route('admin.athletes.index')" class="rounded-lg bg-blue-50 p-4 text-center hover:bg-blue-100">
          <p class="text-sm font-medium text-blue-900">Manage Athletes</p>
        </Link>
        <Link :href="route('admin.events.index')" class="rounded-lg bg-green-50 p-4 text-center hover:bg-green-100">
          <p class="text-sm font-medium text-green-900">View Events</p>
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
