<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import BracketTree from '@/Components/Events/BracketTree.vue'


const props = defineProps<{
  event: {
    id: number
    name: string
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
      </div>
      <Link :href="route('admin.events.show', event.id)" class="text-blue-600 hover:text-blue-900">
        ← Back to Event
      </Link>
    </div>

    <!-- Standings Content -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Bracket</h2>
      <BracketTree :games-by-round="gamesByRound" />
    </div>
  </div>
</template>
