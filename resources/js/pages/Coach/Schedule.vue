<script lang="ts">
import CoachLayout from '@/Layouts/CoachLayout.vue'

export default {
  layout: CoachLayout,
}
</script>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const props = defineProps<{
  games: Array<{
    id: number
    event_id: number
    round: number | null
    scheduled_at: string | null
    venue: string | null
    status: string
    home_team: { id: number; name: string } | null
    away_team: { id: number; name: string } | null
    event: { id: number; name: string }
    result: {
      score_home: number
      score_away: number
      winner_team_id: number | null
    } | null
  }>
  events: Array<{
    id: number
    name: string
  }>
}>()

const selectedEventId = ref<number | ''>(props.events.length > 0 ? props.events[0].id : '')

const filteredGames = computed(() => {
  if (!selectedEventId.value) return props.games
  return props.games.filter(game => game.event_id === selectedEventId.value)
})

const formatDate = (date: string | null) => {
  if (!date) return 'TBD'
  return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}
</script>

<template>
  <Head title="Schedule" />

  <div class="space-y-6">
    <div>
      <h1 class="text-3xl font-bold text-gray-900">My Schedule</h1>
      <p class="mt-2 text-gray-600">Games involving your teams.</p>
    </div>

    <!-- Event Filter -->
    <div v-if="events.length > 0" class="bg-white p-4 shadow sm:rounded-lg">
      <label for="event_filter" class="block text-sm font-medium text-gray-700">Filter by Event</label>
      <select
        id="event_filter"
        v-model="selectedEventId"
        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 sm:w-64"
      >
        <option value="">All Events</option>
        <option v-for="event in events" :key="event.id" :value="event.id">
          {{ event.name }}
        </option>
      </select>
    </div>

    <!-- Games List -->
    <div v-if="filteredGames.length === 0" class="rounded-lg bg-white p-12 text-center shadow">
      <p class="text-sm text-gray-500">No games found for your teams.</p>
    </div>

    <div v-else class="space-y-3">
      <div v-for="game in filteredGames" :key="game.id" class="rounded-lg bg-white p-4 shadow sm:rounded-lg">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <!-- Teams & Score -->
          <div class="flex-1">
            <p class="text-xs font-medium text-gray-500">{{ game.event?.name }} &middot; Round {{ game.round || '—' }}</p>
            <div class="mt-1 flex items-center gap-3">
              <span class="text-sm font-semibold text-gray-900">{{ game.home_team?.name || 'TBD' }}</span>
              <template v-if="game.result">
                <span class="rounded bg-gray-100 px-2 py-1 text-sm font-bold text-gray-900">
                  {{ game.result.score_home }} - {{ game.result.score_away }}
                </span>
              </template>
              <template v-else>
                <span class="text-sm text-gray-400">vs</span>
              </template>
              <span class="text-sm font-semibold text-gray-900">{{ game.away_team?.name || 'TBD' }}</span>
            </div>
          </div>

          <!-- Date & Status -->
          <div class="flex items-center gap-3">
            <div class="text-right">
              <p class="text-sm text-gray-600">{{ formatDate(game.scheduled_at) }}</p>
              <p v-if="game.venue" class="text-xs text-gray-400">{{ game.venue }}</p>
            </div>
            <span
              :class="[
                'inline-flex rounded-full px-2 py-1 text-xs font-medium',
                game.status === 'completed' ? 'bg-green-100 text-green-800' :
                game.status === 'scheduled' ? 'bg-yellow-100 text-yellow-800' :
                game.status === 'cancelled' ? 'bg-red-100 text-red-800' :
                'bg-blue-100 text-blue-800'
              ]"
            >
              {{ game.status }}
            </span>

            <!-- Score Entry Link -->
            <Link
              v-if="game.status === 'scheduled'"
              :href="route('coach.games.score', game.id)"
              class="rounded-md bg-blue-600 px-3 py-1 text-sm font-medium text-white hover:bg-blue-700"
            >
              Enter Score
            </Link>
            <Link
              v-else-if="game.status === 'completed'"
              :href="route('coach.games.score', game.id)"
              class="rounded-md bg-gray-200 px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-300"
            >
              View Score
            </Link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
