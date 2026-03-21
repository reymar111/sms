<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  activeTab?: 'athletes' | 'results' | 'equipment'
  athletes: any
  sports: Array<any>
  games: Array<any>
  equipment: Array<any>
  filters: {
    sport_id?: string | number
    status?: string
    condition?: string
    game_id?: string | number
  }
  selectedGame?: any
  matches?: Array<any>
}>()

let filters = { ...props.filters }
const currentTab = ref<'athletes' | 'results' | 'equipment'>(props.activeTab || 'athletes')

const tabs: Array<{ id: 'athletes' | 'results' | 'equipment'; label: string; icon: string }> = [
  { id: 'athletes', label: 'Athletes', icon: '👥' },
  { id: 'results', label: 'Match Results', icon: '🎮' },
  { id: 'equipment', label: 'Equipment', icon: '📦' },
]

const updateFilter = (section: string) => {
  if (section === 'athletes') {
    router.get(route('admin.reports.index'), {
      sport_id: filters.sport_id,
      status: filters.status,
    })
  } else if (section === 'equipment') {
    router.get(route('admin.reports.equipment'), {
      condition: filters.condition,
    })
  } else if (section === 'results') {
    router.get(route('admin.reports.results'), {
      game_id: filters.game_id,
    })
  }
}

const truncate = (text: string | null, length: number) => {
  if (!text) return ''
  return text.length > length ? text.substring(0, length) + '...' : text
}
</script>

<template>
  <Head title="Reports" />

  <div class="space-y-6">
    <!-- Header -->
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Reports</h1>
      <p class="mt-2 text-gray-600">View and export reports for athletes, match results, and equipment</p>
    </div>

    <!-- Tabs Navigation -->
    <div class="border-b border-gray-200 bg-white">
      <div class="flex space-x-8 px-6">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          @click="currentTab = tab.id"
          :class="[
            'border-b-2 px-1 py-4 text-sm font-medium transition-colors',
            currentTab === tab.id
              ? 'border-blue-500 text-blue-600'
              : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'
          ]"
        >
          <span class="mr-2">{{ tab.icon }}</span>{{ tab.label }}
        </button>
      </div>
    </div>

    <!-- Tab Content -->
    <div class="space-y-6">
      <!-- Tab 1: Athlete Report -->
      <div v-if="currentTab === 'athletes'" class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Athlete Report</h2>

      <!-- No filters currently available for athletes -->

      <!-- Athletes Table -->
      <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Name</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Department</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Program</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Year</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Sports</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="athlete in athletes.data" :key="athlete.id" class="hover:bg-gray-50">
              <td class="px-6 py-3 text-sm text-gray-900">{{ athlete.name }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ athlete.program?.department?.name || '—' }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ athlete.program?.name || '—' }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ athlete.year_level }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">
                <div v-if="athlete.sports && athlete.sports.length > 0" class="flex flex-wrap gap-1">
                  <span v-for="sport in athlete.sports" :key="sport.id" class="inline-block rounded-full bg-blue-100 px-2 py-1 text-xs text-blue-800">
                    {{ sport.name }}
                  </span>
                </div>
                <span v-else>—</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Export Buttons -->
      <div class="mt-4 flex gap-2">
        <a :href="route('admin.reports.athletes.pdf')" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
          Export PDF
        </a>
        <!-- <a :href="route('admin.reports.athletes.excel')" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
          Export Excel
        </a> -->
      </div>
      </div>

      <!-- Tab 2: Match Results Report -->
      <div v-if="currentTab === 'results'" class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Match Results Report</h2>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Game</label>
        <select
          v-model="filters.game_id"
          @change="updateFilter('results')"
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
        >
          <option v-for="game in games" :key="game.id" :value="game.id">
            {{ game.name }}
          </option>
        </select>
      </div>

      <!-- Matches Table -->
      <div v-if="matches && matches.length > 0" class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">#</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Team 1</th>
              <th></th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Team 2</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Venue</th>
              <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Score</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Winner</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="(match, index) in matches" :key="match.id" class="hover:bg-gray-50">
              <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ index + 1 }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ match.home_team?.name || '' }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">vs</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ match.away_team?.name || '' }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ match.venue || '' }}</td>
              <td class="px-6 py-3 text-center text-sm font-semibold text-gray-900">
                {{ match.result ? `${match.result.score_home} - ${match.result.score_away}` : '' }}
              </td>
              <td class="px-6 py-3 text-sm">
                <span v-if="match.result?.winner_team_id" class="inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                  {{ match.result.winner_team_id === match.home_team?.id ? match.home_team?.name : match.away_team?.name }}
                </span>
                <span v-else class="text-gray-400">—</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-else class="rounded-lg bg-gray-50 p-4 text-center text-gray-500">
        No matches found for this game.
      </div>

      <!-- Export Button -->
      <div class="mt-4">
        <a
          v-if="filters.game_id"
          :href="route('admin.reports.results.pdf', filters.game_id)"
          class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700"
        >
          Export PDF
        </a>
        <button
          v-else
          disabled
          class="rounded-md bg-gray-300 px-4 py-2 text-sm font-medium text-gray-500 cursor-not-allowed"
        >
          Export PDF (Select game first)
        </button>
      </div>
      </div>

      <!-- Tab 3: Equipment Inventory -->
      <div v-if="currentTab === 'equipment'" class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Equipment Inventory</h2>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Condition</label>
        <select
          v-model="filters.condition"
          @change="updateFilter('equipment')"
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 sm:w-64"
        >
          <option value="">All Conditions</option>
          <option value="good">Good</option>
          <option value="fair">Fair</option>
          <option value="damaged">Damaged</option>
        </select>
      </div>

      <!-- Equipment Table -->
      <div v-if="equipment && equipment.length > 0" class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Name</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Sport</th>
              <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Quantity</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Condition</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Description</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="item in equipment" :key="item.id" class="hover:bg-gray-50">
              <td class="px-6 py-3 text-sm text-gray-900">{{ item.name }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ item.sport?.name || 'General' }}</td>
              <td class="px-6 py-3 text-center text-sm text-gray-600">{{ item.quantity }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ item.condition }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ truncate(item.description, 40) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-else class="rounded-lg bg-gray-50 p-4 text-center text-gray-500">
        No equipment found.
      </div>

      <!-- Export Buttons -->
      <div class="mt-4 flex gap-2">
        <a :href="route('admin.reports.equipment.pdf')" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
          Export PDF
        </a>
        <!-- <a :href="route('admin.reports.equipment.excel')" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
          Export Excel
        </a> -->
      </div>
      </div>
    </div>
  </div>
</template>
