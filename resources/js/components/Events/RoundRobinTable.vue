<script setup lang="ts">
import GameRow from '@/Components/Events/GameRow.vue'

defineProps<{
  gamesByRound: Array<any>
  showScoreLink?: boolean
}>()
</script>

<template>
  <div class="space-y-6">
    <div v-for="roundGroup in gamesByRound" :key="roundGroup.round" class="overflow-x-auto rounded-lg bg-white shadow">
      <h3 class="border-b border-gray-200 px-6 py-3 text-sm font-semibold text-gray-900">Round {{ roundGroup.round }}</h3>
      <table class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Home Team</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Away Team</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Date</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Venue</th>
            <th v-if="showScoreLink" class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <GameRow v-for="game in roundGroup.games" :key="game.id" :game="game" :show-score-link="showScoreLink" />
        </tbody>
      </table>
    </div>

    <div v-if="gamesByRound.length === 0" class="py-12 text-center text-gray-500">
      No games scheduled yet.
    </div>
  </div>
</template>
