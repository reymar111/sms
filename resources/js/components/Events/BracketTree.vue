<script setup lang="ts">
defineProps<{
  gamesByRound: Array<any>
}>()
</script>

<template>
  <div class="overflow-x-auto">
    <div class="flex gap-8 rounded-lg bg-gray-50 p-6" style="min-width: max-content">
      <div v-for="roundGroup in gamesByRound" :key="roundGroup.round" class="flex flex-col justify-center gap-4">
        <h3 class="mb-2 text-center text-sm font-semibold text-gray-900">Round {{ roundGroup.round }}</h3>
        <div v-for="game in roundGroup.games" :key="game.id" class="flex w-48 flex-col rounded-lg border border-gray-300 bg-white p-3 shadow-sm">
          <div class="text-sm font-medium text-gray-900">
            {{ game.homeTeam?.name || 'BYE' }}
          </div>
          <div v-if="game.status === 'completed' && game.result" class="my-2 text-center text-lg font-bold text-gray-900">
            {{ game.result.score_home }} - {{ game.result.score_away }}
          </div>
          <div v-else class="my-2 text-center text-xs font-semibold text-gray-500">vs</div>
          <div class="text-sm font-medium text-gray-900">
            {{ game.awayTeam?.name || 'BYE' }}
          </div>
          <div v-if="game.status === 'completed' && game.result" class="mt-3 border-t border-gray-200 pt-2 text-center text-xs font-semibold text-green-600">
            Final
          </div>
        </div>
      </div>
    </div>

    <div v-if="gamesByRound.length === 0" class="py-12 text-center text-gray-500">
      No games scheduled yet.
    </div>
  </div>
</template>
