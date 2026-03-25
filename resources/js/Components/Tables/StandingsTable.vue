<script setup lang="ts">
defineProps<{
  standings: Array<any>
}>()
</script>

<template>
  <div class="overflow-x-auto rounded-lg bg-white shadow">
    <table class="w-full">
      <thead class="border-b border-gray-200 bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">#</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Team</th>
          <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">P</th>
          <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">W</th>
          <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">L</th>
          <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">D</th>
          <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">GF</th>
          <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">GA</th>
          <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">GD</th>
          <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Pts</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
        <tr
          v-for="(standing, index) in standings"
          :key="standing.id"
          :class="[
            'hover:bg-gray-50',
            index === 0 ? 'bg-yellow-50' : ''
          ]"
        >
          <td :class="['px-6 py-4 text-sm font-medium', index === 0 ? 'text-yellow-900' : 'text-gray-900']">
            {{ index + 1 }}
          </td>
          <td class="px-6 py-4 text-sm font-medium text-gray-900">
            {{ standing.team.name }}
          </td>
          <td class="px-6 py-4 text-center text-sm text-gray-600">{{ standing.played }}</td>
          <td class="px-6 py-4 text-center text-sm text-gray-600">{{ standing.wins }}</td>
          <td class="px-6 py-4 text-center text-sm text-gray-600">{{ standing.losses }}</td>
          <td class="px-6 py-4 text-center text-sm text-gray-600">{{ standing.draws }}</td>
          <td class="px-6 py-4 text-center text-sm text-gray-600">{{ standing.goals_for }}</td>
          <td class="px-6 py-4 text-center text-sm text-gray-600">{{ standing.goals_against }}</td>
          <td class="px-6 py-4 text-center text-sm text-gray-600">
            {{ standing.goals_for - standing.goals_against }}
          </td>
          <td :class="['px-6 py-4 text-center text-sm font-semibold', index === 0 ? 'text-yellow-900' : 'text-gray-900']">
            {{ standing.points }}
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="standings.length === 0" class="py-12 text-center text-gray-500">
      No standings yet.
    </div>
  </div>
</template>
