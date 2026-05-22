<script lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue'

export default {
  layout: PublicLayout,
}
</script>

<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { ref } from 'vue'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

interface MedalSlot {
  department_id: number
  department_name: string
}

interface SportTally {
  sport_id: number
  sport_name: string
  gold: MedalSlot | null
  silver: MedalSlot | null
  bronze: MedalSlot | null
  fourth: MedalSlot | null
}

interface ScoreDept {
  id: number
  name: string
  total: number
}

interface ScoreSport {
  id: number
  name: string
}

interface ScoreMatrix {
  sports: ScoreSport[]
  departments: ScoreDept[]
  matrix: Record<number, Record<number, number>>
  totals: Record<number, number>
}

const props = defineProps<{
  perSportTally: SportTally[]
  scoreMatrix: ScoreMatrix
  schoolYears: Array<{ id: number; name: string; is_active: boolean }>
  filters: {
    school_year_id: number | null
    event_type: string | null
  }
}>()

const getScore = (sportId: number, deptId: number): number => {
  return props.scoreMatrix.matrix?.[sportId]?.[deptId] ?? 0
}

const selectedSchoolYearId = ref<number | string>(props.filters.school_year_id || '')

const applyFilter = () => {
  router.get(route('public.tallyBoard'), {
    school_year_id: selectedSchoolYearId.value || undefined,
  }, { preserveState: true, replace: true })
}

const formatMedal = (slot: MedalSlot | null): string => {
  return slot?.department_name || '—'
}
</script>

<template>
  <Head title="Tally Board" />

  <div class="space-y-6">
    <!-- Header -->
    <div class="rounded-lg bg-gradient-to-r from-amber-500 via-yellow-500 to-amber-600 p-6 text-white shadow">
      <h1 class="text-3xl font-bold">🏅 Tally Board</h1>
      <p class="mt-2 text-amber-50">
        Per-sport medal results — gold, silver, bronze, and fourth place winners by sport.
      </p>
    </div>

    <!-- Filter -->
    <div class="rounded-lg bg-white p-4 shadow">
      <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <label class="text-sm font-medium text-gray-700" for="schoolYear">School Year:</label>
        <select
          id="schoolYear"
          v-model="selectedSchoolYearId"
          @change="applyFilter"
          class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none"
        >
          <option value="">All</option>
          <option v-for="sy in schoolYears" :key="sy.id" :value="sy.id">
            {{ sy.name }} <span v-if="sy.is_active">(Active)</span>
          </option>
        </select>
      </div>
    </div>

    <!-- Score Matrix Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow">
      <div class="border-b border-gray-200 bg-gray-50 px-6 py-3">
        <h2 class="text-base font-semibold text-gray-900">Score Summary by Department</h2>
        <p class="mt-0.5 text-xs text-gray-500">Points earned per game/sport by each department</p>
      </div>

      <div v-if="scoreMatrix.sports.length === 0" class="px-6 py-12 text-center text-sm text-gray-500">
        No score data available.
      </div>

      <div v-else class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="border-b border-gray-200 bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left font-semibold text-gray-900 whitespace-nowrap">Games</th>
              <th
                v-for="dept in scoreMatrix.departments"
                :key="dept.id"
                class="px-4 py-3 text-center font-semibold text-gray-900 whitespace-nowrap"
              >
                {{ dept.name }}
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr
              v-for="sport in scoreMatrix.sports"
              :key="sport.id"
              class="hover:bg-gray-50"
            >
              <td class="px-6 py-3 font-medium text-gray-900 whitespace-nowrap">{{ sport.name }}</td>
              <td
                v-for="dept in scoreMatrix.departments"
                :key="dept.id"
                class="px-4 py-3 text-center"
              >
                <span
                  v-if="getScore(sport.id, dept.id) > 0"
                  class="inline-flex items-center justify-center rounded-full bg-amber-100 px-2.5 py-0.5 font-semibold text-amber-900"
                >
                  {{ getScore(sport.id, dept.id) }}
                </span>
                <span v-else class="text-gray-300">—</span>
              </td>
            </tr>
          </tbody>
          <tfoot class="border-t-2 border-gray-300 bg-amber-50">
            <tr>
              <td class="px-6 py-3 font-bold text-gray-900">Total</td>
              <td
                v-for="dept in scoreMatrix.departments"
                :key="dept.id"
                class="px-4 py-3 text-center font-bold text-amber-800"
              >
                {{ dept.total }}
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- Tally Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow">
      <table class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Sport</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">
              <span class="inline-flex items-center gap-1">🥇 Gold</span>
            </th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">
              <span class="inline-flex items-center gap-1">🥈 Silver</span>
            </th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">
              <span class="inline-flex items-center gap-1">🥉 Bronze</span>
            </th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">4th</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="sport in perSportTally" :key="sport.sport_id" class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ sport.sport_name }}</td>
            <td class="px-6 py-4">
              <span
                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-sm font-medium"
                :class="sport.gold ? 'bg-yellow-100 text-yellow-900' : 'text-gray-400'"
              >
                {{ formatMedal(sport.gold) }}
              </span>
            </td>
            <td class="px-6 py-4">
              <span
                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-sm font-medium"
                :class="sport.silver ? 'bg-gray-200 text-gray-900' : 'text-gray-400'"
              >
                {{ formatMedal(sport.silver) }}
              </span>
            </td>
            <td class="px-6 py-4">
              <span
                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-sm font-medium"
                :class="sport.bronze ? 'bg-orange-100 text-orange-900' : 'text-gray-400'"
              >
                {{ formatMedal(sport.bronze) }}
              </span>
            </td>
            <td class="px-6 py-4 text-sm text-gray-700">{{ formatMedal(sport.fourth) }}</td>
          </tr>
        </tbody>
      </table>
      <div v-if="perSportTally.length === 0" class="px-6 py-12 text-center text-sm text-gray-500">
        No sports configured yet.
      </div>
    </div>

    <!-- Legend -->
    <div class="rounded-lg bg-white p-4 text-xs text-gray-600 shadow">
      <p class="font-semibold text-gray-800">How to read this board:</p>
      <p class="mt-1">
        Each row shows one sport with its 1st (gold), 2nd (silver), 3rd (bronze) and 4th-place departments
        based on completed games. A dash (—) means the sport has not concluded yet for the selected school year.
      </p>
    </div>
  </div>
</template>
