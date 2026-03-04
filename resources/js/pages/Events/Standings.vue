<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StandingsTable from '@/Components/Tables/StandingsTable.vue'
import BracketTree from '@/Components/Events/BracketTree.vue'
import EventStatusBadge from '@/Components/EventStatusBadge.vue'
import FormatBadge from '@/Components/FormatBadge.vue'
import { defineOptions } from 'vue'

defineOptions({
  layout: AdminLayout,
})

const props = defineProps<{
  event: {
    id: number
    name: string
    format: string
    status: string
    sport: { id: number; name: string }
  }
  standings: Array<any>
  gamesByRound: Array<any>
}>()
</script>

<template>
  <Head :title="`${event.name} - Standings`" />

  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">{{ event.name }}</h1>
        <div class="mt-2 flex gap-2">
          <EventStatusBadge :status="event.status" />
          <FormatBadge :format="event.format" />
        </div>
      </div>
      <Link :href="route('admin.events.show', event.id)" class="text-blue-600 hover:text-blue-900">
        ← Back to Event
      </Link>
    </div>

    <!-- Standings Content -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">
        {{ event.format === 'single_elimination' ? 'Bracket' : 'Standings' }}
      </h2>

      <!-- Round Robin Standings -->
      <div v-if="event.format === 'round_robin'">
        <StandingsTable :standings="standings" />
      </div>

      <!-- Single Elimination Bracket -->
      <div v-else>
        <BracketTree :games-by-round="gamesByRound" />
      </div>
    </div>
  </div>
</template>
