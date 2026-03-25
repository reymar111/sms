<script setup lang="ts">
defineProps<{
  matchesByRound: Array<any>
}>()
</script>

<template>
  <div class="overflow-x-auto">
    <div class="flex gap-8 rounded-lg bg-gray-50 p-6" style="min-width: max-content">
      <div v-for="roundGroup in matchesByRound" :key="roundGroup.round" class="flex flex-col justify-center gap-4">
        <h3 class="mb-2 text-center text-sm font-semibold text-gray-900">Round {{ roundGroup.round }}</h3>
        <div v-for="match in roundGroup.matches" :key="match.id" class="flex w-48 flex-col rounded-lg border border-gray-300 bg-white p-3 shadow-sm">
          <div class="text-sm font-medium text-gray-900">
            {{ match.homeTeam?.name || 'BYE' }}
          </div>
          <div v-if="match.status === 'completed' && match.result" class="my-2 text-center text-lg font-bold text-gray-900">
            {{ match.result.score_home }} - {{ match.result.score_away }}
          </div>
          <div v-else class="my-2 text-center text-xs font-semibold text-gray-500">vs</div>
          <div class="text-sm font-medium text-gray-900">
            {{ match.awayTeam?.name || 'BYE' }}
          </div>
          <div v-if="match.status === 'completed' && match.result" class="mt-3 border-t border-gray-200 pt-2 text-center text-xs font-semibold text-green-600">
            Final
          </div>
        </div>
      </div>
    </div>

    <div v-if="matchesByRound.length === 0" class="py-12 text-center text-gray-500">
      No matches scheduled yet.
    </div>
  </div>
</template>
