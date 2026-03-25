<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineProps<{
  match: {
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
    <td class="px-6 py-4 text-sm font-medium text-gray-900">Round {{ match.round }}</td>
    <td class="px-6 py-4 text-sm text-gray-900">{{ match.homeTeam?.name || 'BYE' }}</td>
    <td class="px-6 py-4 text-sm text-gray-600 text-center font-medium">
      <span v-if="match.status === 'completed' && match.result">
        {{ match.result.score_home }} - {{ match.result.score_away }}
      </span>
      <span v-else class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-800">
        {{ match.status }}
      </span>
    </td>
    <td class="px-6 py-4 text-sm text-gray-900">{{ match.awayTeam?.name || 'BYE' }}</td>
    <td class="px-6 py-4 text-sm text-gray-600">{{ match.scheduled_at || '—' }}</td>
    <td class="px-6 py-4 text-sm text-gray-600">{{ match.venue || '—' }}</td>
    <td v-if="showScoreLink" class="px-6 py-4 text-sm">
      <Link :href="route('admin.matches.score', match.id)" class="text-blue-600 hover:text-blue-900">
        {{ match.status === 'scheduled' ? 'Enter Score' : 'View Score' }}
      </Link>
    </td>
  </tr>
</template>
