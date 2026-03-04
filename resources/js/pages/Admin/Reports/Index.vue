<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { defineOptions, ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineOptions({
  layout: AdminLayout,
})

const props = defineProps<{
  athletes: any
  sports: Array<any>
  events: Array<any>
  equipment: Array<any>
  filters: {
    sport_id?: string | number
    status?: string
    condition?: string
    event_id?: string | number
  }
  selectedEvent?: any
  games?: Array<any>
}>()

let filters = { ...props.filters }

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
      event_id: filters.event_id,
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
      <p class="mt-2 text-gray-600">View and export reports for athletes, game results, and equipment</p>
    </div>

    <!-- Section 1: Athlete Report -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Athlete Report</h2>

      <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label class="block text-sm font-medium text-gray-700">Sport</label>
          <select
            v-model="filters.sport_id"
            @change="updateFilter('athletes')"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
          >
            <option value="">All Sports</option>
            <option v-for="sport in sports" :key="sport.id" :value="sport.id">
              {{ sport.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Status</label>
          <select
            v-model="filters.status"
            @change="updateFilter('athletes')"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
          >
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
            <option value="inactive">Inactive</option>
            <option value="disqualified">Disqualified</option>
          </select>
        </div>
      </div>

      <!-- Athletes Table -->
      <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Name</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Email</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Department</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Year</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Sport</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="athlete in athletes.data" :key="athlete.id" class="hover:bg-gray-50">
              <td class="px-6 py-3 text-sm text-gray-900">{{ athlete.user.name }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ athlete.user.email }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ athlete.department }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ athlete.year_level }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ athlete.sport?.name || '—' }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ athlete.status }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Export Buttons -->
      <div class="mt-4 flex gap-2">
        <a :href="route('admin.reports.athletes.pdf')" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
          Export PDF
        </a>
        <a :href="route('admin.reports.athletes.excel')" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
          Export Excel
        </a>
      </div>
    </div>

    <!-- Section 2: Game Results Report -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Game Results Report</h2>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Event</label>
        <select
          v-model="filters.event_id"
          @change="updateFilter('results')"
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
        >
          <option v-for="event in events" :key="event.id" :value="event.id">
            {{ event.name }}
          </option>
        </select>
      </div>

      <!-- Games Table -->
      <div v-if="games && games.length > 0" class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Round</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Home Team</th>
              <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Score</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Away Team</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Venue</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="game in games" :key="game.id" class="hover:bg-gray-50">
              <td class="px-6 py-3 text-sm text-gray-900">{{ game.round || '—' }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ game.homeTeam?.name || 'BYE' }}</td>
              <td class="px-6 py-3 text-center text-sm font-semibold text-gray-900">
                {{ game.result ? `${game.result.score_home} - ${game.result.score_away}` : '—' }}
              </td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ game.awayTeam?.name || 'BYE' }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ game.venue || '—' }}</td>
              <td class="px-6 py-3 text-sm text-gray-600">{{ game.scheduled_at ? new Date(game.scheduled_at).toLocaleDateString() : '—' }}</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-else class="rounded-lg bg-gray-50 p-4 text-center text-gray-500">
        No games found for this event.
      </div>

      <!-- Export Button -->
      <div class="mt-4">
        <a
          :href="route('admin.reports.results.pdf', { event_id: filters.event_id })"
          class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700"
        >
          Export PDF
        </a>
      </div>
    </div>

    <!-- Section 3: Equipment Inventory -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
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
        <a :href="route('admin.reports.equipment.excel')" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
          Export Excel
        </a>
      </div>
    </div>
  </div>
</template>
