<script lang="ts">
import CoachLayout from '@/Layouts/CoachLayout.vue'

export default {
  layout: CoachLayout,
}
</script>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import StatCard from '@/Components/StatCard.vue'
import SportBadge from '@/Components/SportBadge.vue'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const props = defineProps<{
  teams: Array<{
    id: number
    name: string
    sport: { id: number; name: string }
    athletes_count: number
  }>
  totalAthletes: number
  totalTeams: number
  upcomingGames: Array<any>
  recentResults: Array<any>
  activeEvents: Array<{
    id: number
    name: string
    status: string
    sport: { id: number; name: string }
  }>
}>()

const formatDate = (date: string | null) => {
  if (!date) return 'TBD'
  return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}
</script>

<template>
  <Head title="Coach Dashboard" />

  <div class="space-y-6">
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
      <p class="mt-2 text-gray-600">Welcome back, Coach. Here's an overview of your teams.</p>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <StatCard label="My Teams" :value="totalTeams" />
      <StatCard label="Total Athletes" :value="totalAthletes" />
      <StatCard label="Active Events" :value="activeEvents.length" />
    </div>

    <!-- My Teams -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">My Teams</h2>
        <Link :href="route('coach.team.create')" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
          + Create Team
        </Link>
      </div>

      <div v-if="teams.length === 0" class="py-8 text-center text-sm text-gray-500">
        You have no teams yet. Create one to get started.
      </div>

      <div v-else class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div v-for="team in teams" :key="team.id" class="rounded-lg border border-gray-200 p-4 hover:bg-gray-50">
          <div class="flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">{{ team.name }}</h3>
            <SportBadge :name="team.sport.name" />
          </div>
          <p class="mt-2 text-sm text-gray-600">{{ team.athletes_count }} athlete{{ team.athletes_count !== 1 ? 's' : '' }}</p>
          <div class="mt-3">
            <Link :href="route('coach.team.edit', team.id)" class="text-sm text-blue-600 hover:text-blue-900">
              Manage
            </Link>
          </div>
        </div>
      </div>
    </div>

    <!-- Upcoming Games -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Upcoming Games</h2>

      <div v-if="upcomingGames.length === 0" class="py-6 text-center text-sm text-gray-500">
        No upcoming games scheduled.
      </div>

      <div v-else class="space-y-3">
        <div v-for="game in upcomingGames" :key="game.id" class="flex items-center justify-between rounded-lg border border-gray-200 p-4">
          <div class="flex-1">
            <p class="text-sm font-medium text-gray-900">
              {{ game.home_team?.name || 'TBD' }} vs {{ game.away_team?.name || 'TBD' }}
            </p>
            <p class="text-xs text-gray-500">{{ game.event?.name }}</p>
          </div>
          <div class="text-right">
            <p class="text-sm text-gray-600">{{ formatDate(game.scheduled_at) }}</p>
            <span class="inline-flex rounded-full bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-800">Upcoming</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Results -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Recent Results</h2>

      <div v-if="recentResults.length === 0" class="py-6 text-center text-sm text-gray-500">
        No completed games yet.
      </div>

      <div v-else class="space-y-3">
        <div v-for="game in recentResults" :key="game.id" class="flex items-center justify-between rounded-lg border border-gray-200 p-4">
          <div class="flex-1">
            <p class="text-sm font-medium text-gray-900">
              {{ game.home_team?.name || 'TBD' }}
              <span v-if="game.result" class="mx-2 font-bold">{{ game.result.score_home }} - {{ game.result.score_away }}</span>
              {{ game.away_team?.name || 'TBD' }}
            </p>
            <p class="text-xs text-gray-500">{{ game.event?.name }}</p>
          </div>
          <span class="inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">Completed</span>
        </div>
      </div>
    </div>

    <!-- Quick Links -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Quick Links</h2>
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <Link :href="route('coach.team.index')" class="rounded-lg bg-green-50 p-4 text-center hover:bg-green-100">
          <p class="text-sm font-medium text-green-900">My Teams</p>
        </Link>
        <Link :href="route('coach.schedule')" class="rounded-lg bg-blue-50 p-4 text-center hover:bg-blue-100">
          <p class="text-sm font-medium text-blue-900">View Schedule</p>
        </Link>
        <Link :href="route('coach.standings')" class="rounded-lg bg-purple-50 p-4 text-center hover:bg-purple-100">
          <p class="text-sm font-medium text-purple-900">View Standings</p>
        </Link>
      </div>
    </div>
  </div>
</template>
