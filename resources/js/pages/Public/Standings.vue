<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'
import StandingsTable from '@/Components/Tables/StandingsTable.vue'
import BracketTree from '@/Components/Events/BracketTree.vue'
import FormatBadge from '@/Components/FormatBadge.vue'
import { defineOptions, ref } from 'vue'

defineOptions({
  layout: PublicLayout,
})

const props = defineProps<{
  events: Array<{ id: number; name: string; format: string }>
  selectedEventId?: number
  standings: Array<any>
  gamesByRound: Array<any>
  selectedEvent?: { name: string; format: string }
}>()

const selectedId = ref(props.selectedEventId || (props.events.length > 0 ? props.events[0].id : null))

const handleEventChange = () => {
  if (selectedId.value) {
    router.get(route('public.standings'), { event_id: selectedId.value })
  }
}
</script>

<template>
  <Head title="Standings" />

  <div class="space-y-6">
    <!-- Header -->
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Standings</h1>
      <p class="mt-2 text-gray-600">View tournament standings and brackets</p>
    </div>

    <!-- Event Selector -->
    <div class="bg-white p-4 shadow sm:rounded-lg">
      <div class="max-w-xs">
        <label class="block text-sm font-medium text-gray-700">Select Event</label>
        <select
          v-model="selectedId"
          @change="handleEventChange"
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
        >
          <option v-for="event in events" :key="event.id" :value="event.id">
            {{ event.name }}
          </option>
        </select>
      </div>
    </div>

    <!-- Standings Content -->
    <div v-if="selectedEvent" class="bg-white p-6 shadow sm:rounded-lg">
      <div class="mb-4 flex items-center gap-2">
        <h2 class="text-lg font-semibold text-gray-900">
          {{ selectedEvent.format === 'single_elimination' ? 'Bracket' : 'Standings' }}
        </h2>
        <FormatBadge :format="selectedEvent.format" />
      </div>

      <!-- Round Robin Standings -->
      <div v-if="selectedEvent.format === 'round_robin'">
        <StandingsTable :standings="standings" />
      </div>

      <!-- Single Elimination Bracket -->
      <div v-else>
        <BracketTree :games-by-round="gamesByRound" />
      </div>
    </div>

    <!-- No Events -->
    <div v-if="events.length === 0" class="rounded-lg bg-amber-50 p-4 text-center text-amber-800">
      No events available yet.
    </div>
  </div>
</template>
