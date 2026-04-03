<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const props = defineProps<{
  leaderboard: Array<{
    department_id: number
    department: { id: number; name: string }
    total_points: number
    placements: Array<{
      sport: string
      placement: number
      points: number
    }>
  }>
  schoolYears: Array<{ id: number; start_year: number; end_year: number }>
  sports: Array<{ id: number; name: string }>
  filters: {
    school_year_id: number | null
    event_type: string | null
  }
}>()

const selectedSchoolYear = ref(props.filters.school_year_id ?? '')
const selectedEventType = ref(props.filters.event_type ?? '')

const applyFilter = () => {
  router.get(route('admin.leaderboard.index'), {
    school_year_id: selectedSchoolYear.value || undefined,
    event_type: selectedEventType.value || undefined,
  }, { preserveState: true })
}

// Collect all sports from leaderboard for column headers
const allSports = computed(() => {
  const sportSet = new Set<string>()
  props.leaderboard.forEach(entry => {
    entry.placements.forEach(p => sportSet.add(p.sport))
  })
  return Array.from(sportSet).sort()
})

const getPlacement = (entry: any, sport: string) => {
  const p = entry.placements.find((pl: any) => pl.sport === sport)
  if (!p) return '—'
  const labels: Record<number, string> = { 1: '🥇', 2: '🥈', 3: '🥉', 4: '4th' }
  return `${labels[p.placement] ?? p.placement} (${p.points}pts)`
}

const rankClass = (index: number): string => {
  if (index === 0) return 'bg-yellow-50 border-l-4 border-yellow-400'
  if (index === 1) return 'bg-gray-50 border-l-4 border-gray-400'
  if (index === 2) return 'bg-orange-50 border-l-4 border-orange-400'
  return ''
}
</script>

<template>
  <Head title="Department Leaderboard" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Department Leaderboard</h1>
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap items-end gap-4 rounded-lg bg-white p-4 shadow sm:rounded-lg">
      <div>
        <label class="block text-sm font-medium text-gray-700">School Year</label>
        <select
          v-model="selectedSchoolYear"
          class="mt-1 rounded-md border border-gray-300 px-3 py-2 text-sm"
        >
          <option value="">All Years</option>
          <option v-for="sy in schoolYears" :key="sy.id" :value="sy.id">
            {{ sy.start_year }}–{{ sy.end_year }}
          </option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Event Type</label>
        <select
          v-model="selectedEventType"
          class="mt-1 rounded-md border border-gray-300 px-3 py-2 text-sm"
        >
          <option value="">All Events</option>
          <option value="intrams">Intrams</option>
          <option value="sportsfest">Sportsfest</option>
        </select>
      </div>
      <button
        @click="applyFilter"
        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
      >
        Apply
      </button>
    </div>

    <!-- Overall Champion Banner -->
    <div v-if="leaderboard.length > 0" class="rounded-lg border-2 border-yellow-400 bg-yellow-50 p-6 text-center shadow">
      <p class="text-sm font-medium uppercase tracking-wider text-yellow-600">Overall Champion</p>
      <p class="mt-1 text-4xl font-extrabold text-yellow-800">🏆 {{ leaderboard[0].department.name }}</p>
      <p class="mt-1 text-lg font-semibold text-yellow-700">{{ leaderboard[0].total_points }} points</p>
    </div>

    <!-- Leaderboard Table -->
    <div class="overflow-x-auto rounded-lg bg-white shadow sm:rounded-lg">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Rank</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Department</th>
            <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Total Points</th>
            <th
              v-for="sport in allSports"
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
            :class="rankClass(index)"
          >
            <td class="px-4 py-3 text-sm font-bold text-gray-900">
              {{ index + 1 }}
            </td>
            <td class="px-4 py-3 text-sm font-semibold text-gray-900">
              {{ entry.department.name }}
            </td>
            <td class="px-4 py-3 text-center text-sm font-bold text-blue-700">
              {{ entry.total_points }}
            </td>
            <td
              v-for="sport in allSports"
              :key="sport"
              class="px-4 py-3 text-center text-sm text-gray-700"
            >
              {{ getPlacement(entry, sport) }}
            </td>
          </tr>
          <tr v-if="leaderboard.length === 0">
            <td :colspan="3 + allSports.length" class="px-4 py-8 text-center text-sm text-gray-500">
              No placement data yet. Complete games to populate the leaderboard.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
