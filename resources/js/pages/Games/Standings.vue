<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import BracketTree from '@/components/Games/BracketTree.vue'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const props = defineProps<{
  game: {
    id: number
    name: string
    sport: { id: number; name: string }
  }
  standings: Array<any>
  matchesByRound: Array<any>
}>()
</script>

<template>
  <Head :title="`${game.name} - Standings`" />

  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">{{ game.name }}</h1>
      </div>
      <Link :href="route('admin.games.show', game.id)" class="text-blue-600 hover:text-blue-900">
        &larr; Back to Game
      </Link>
    </div>

    <!-- Standings Content -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Bracket</h2>
      <BracketTree :games-by-round="matchesByRound" />
    </div>
  </div>
</template>
