<script lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue'

export default {
  layout: PublicLayout,
}
</script>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import SportBadge from '@/Components/SportBadge.vue'


interface Sport {
  id: number
  name: string
}

const props = defineProps<{
  teams: Array<{
    id: number
    name: string
    description: string | null
    sport: {
      id: number
      name: string
    }
    coach: {
      id: number
      name: string
    } | null
    athletes: Array<{
      id: number
      name: string
      year_level: string
      photo: string | null
      program: {
        id: number
        name: string
        department_id: number
        department: {
          id: number
          name: string
        }
      }
    }>
  }>
}>()

const selectedSportId = ref<number | null>(null)

const uniqueSports = computed(() => {
  const sports = new Map<number, Sport>()
  props.teams.forEach((team: typeof props.teams[0]) => {
    if (!sports.has(team.sport.id)) {
      sports.set(team.sport.id, team.sport)
    }
  })
  return Array.from(sports.values())
})

const teamsBySport = computed(() => {
  if (!selectedSportId.value) return []
  return props.teams.filter((t: typeof props.teams[0]) => t.sport.id === selectedSportId.value)
})

// Initialize selected sport to first sport
const initializeSport = () => {
  if (uniqueSports.value.length > 0) {
    selectedSportId.value = uniqueSports.value[0].id
  }
}

initializeSport()
</script>

<template>
  <Head title="Teams" />

  <div class="space-y-6">
    <!-- Header -->
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-900">Teams</h1>
    </div>

    <!-- Sports Chips -->
    <div v-if="uniqueSports.length > 0" class="mb-6">
      <h2 class="mb-3 text-sm font-semibold text-gray-700 uppercase">Select Sport</h2>
      <div class="overflow-x-auto">
        <div class="flex gap-2 pb-2">
          <button
            v-for="sport in uniqueSports"
            :key="sport.id"
            @click="selectedSportId = sport.id"
            :class="[
              'whitespace-nowrap rounded-full px-4 py-2 text-sm font-medium transition',
              selectedSportId === sport.id
                ? 'bg-blue-600 text-white'
                : 'bg-gray-200 text-gray-700 hover:bg-gray-300',
            ]"
          >
            {{ sport.name }}
          </button>
        </div>
      </div>
    </div>

    <!-- Teams List -->
    <div v-if="teamsBySport.length > 0" class="space-y-8">
      <div v-for="team in teamsBySport" :key="team.id" class="rounded-lg bg-white shadow overflow-hidden">
        <!-- Team Header -->
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
          <div class="flex items-start justify-between">
            <div>
              <h2 class="text-lg font-semibold text-gray-900">{{ team.name }}</h2>
              <p v-if="team.description" class="mt-1 text-sm text-gray-600">{{ team.description }}</p>
            </div>
            <SportBadge :name="team.sport.name" />
          </div>
          <div v-if="team.coach" class="mt-3 text-sm text-gray-600">
            Coach: <span class="font-medium">{{ team.coach.name }}</span>
          </div>
        </div>

        <!-- Athletes List -->
        <div v-if="team.athletes.length > 0">
          <table class="w-full">
            <thead class="border-b border-gray-200 bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Name</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Year Level</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Program</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Department</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="athlete in team.athletes" :key="athlete.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ athlete.name }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ athlete.year_level }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ athlete.program.name }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ athlete.program.department.name }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Empty State -->
        <div v-else class="px-6 py-12 text-center text-gray-500">
          <p>No athletes on this team.</p>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="rounded-lg border border-gray-200 bg-gray-50 p-8 text-center text-gray-600">
      <p>No teams available for this sport.</p>
    </div>
  </div>
</template>
