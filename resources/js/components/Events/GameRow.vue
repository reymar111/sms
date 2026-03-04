<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineProps<{
  game: {
    id: number
    round: number
    status: string
    homeTeam: {
      id: number
      name: string
    } | null
    awayTeam: {
      id: number
      name: string
    } | null
    scheduled_at: string | null
    venue: string | null
    result?: {
      score_home: number
      score_away: number
    } | null
  }
  showScoreLink?: boolean
}>()
</script>

<template>
  <tr class="border-b border-gray-200 hover:bg-gray-50">
    <td class="px-6 py-4 text-sm font-medium text-gray-900">Round {{ game.round }}</td>
    <td class="px-6 py-4 text-sm text-gray-900">{{ game.homeTeam?.name || 'BYE' }}</td>
    <td class="px-6 py-4 text-sm text-gray-600 text-center font-medium">
      <span v-if="game.status === 'completed' && game.result">
        {{ game.result.score_home }} - {{ game.result.score_away }}
      </span>
      <span v-else class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-800">
        {{ game.status }}
      </span>
    </td>
    <td class="px-6 py-4 text-sm text-gray-900">{{ game.awayTeam?.name || 'BYE' }}</td>
    <td class="px-6 py-4 text-sm text-gray-600">{{ game.scheduled_at || '—' }}</td>
    <td class="px-6 py-4 text-sm text-gray-600">{{ game.venue || '—' }}</td>
    <td v-if="showScoreLink" class="px-6 py-4 text-sm">
      <Link :href="route('admin.games.score', game.id)" class="text-blue-600 hover:text-blue-900">
        {{ game.status === 'scheduled' ? 'Enter Score' : 'View Score' }}
      </Link>
    </td>
  </tr>
</template>