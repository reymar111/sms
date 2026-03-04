<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import EventStatusBadge from '@/Components/EventStatusBadge.vue'
import FormatBadge from '@/Components/FormatBadge.vue'
import BracketTree from '@/Components/Events/BracketTree.vue'
import RoundRobinTable from '@/Components/Events/RoundRobinTable.vue'
import { defineOptions } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineOptions({
  layout: AdminLayout,
})

const props = defineProps<{
  event: {
    id: number
    name: string
    format: string
    start_date: string
    end_date: string
    venue: string
    status: string
    sport: {
      id: number
      name: string
    }
  }
  gamesByRound: Array<any>
}>()

const hasGames = props.gamesByRound.length > 0
</script>

<template>
  <Head :title="event.name" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">{{ event.name }}</h1>
        <div class="mt-2 flex gap-2">
          <EventStatusBadge :status="event.status" />
          <FormatBadge :format="event.format" />
        </div>
      </div>
      <div class="flex gap-2">
        <Link :href="route('admin.events.edit', event.id)" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
          Edit
        </Link>
        <Link :href="route('admin.events.index')" class="text-blue-600 hover:text-blue-900">
          ← Back
        </Link>
      </div>
    </div>

    <!-- Event Details -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Event Details</h2>
      <dl class="space-y-4">
        <div>
          <dt class="text-sm font-medium text-gray-500">Sport</dt>
          <dd class="text-base text-gray-900">{{ event.sport.name }}</dd>
        </div>
        <div>
          <dt class="text-sm font-medium text-gray-500">Dates</dt>
          <dd class="text-base text-gray-900">{{ event.start_date }} to {{ event.end_date }}</dd>
        </div>
        <div>
          <dt class="text-sm font-medium text-gray-500">Venue</dt>
          <dd class="text-base text-gray-900">{{ event.venue }}</dd>
        </div>
      </dl>
    </div>

    <!-- Schedule/Bracket -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Schedule</h2>

      <div v-if="!hasGames" class="space-y-4 py-6 text-center text-gray-600">
        <p>No schedule generated yet.</p>
        <Link :href="route('admin.events.enrollTeams', event.id)" class="inline-block rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
          Enroll Teams & Generate Schedule
        </Link>
      </div>

      <div v-else>
        <div v-if="event.format === 'single_elimination'">
          <BracketTree :games-by-round="gamesByRound" />
        </div>
        <div v-else>
          <RoundRobinTable :games-by-round="gamesByRound" :show-score-link="true" />
        </div>
      </div>
    </div>
  </div>
</template>
