<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import CoachLayout from '@/Layouts/CoachLayout.vue'
import RosterCard from '@/Components/RosterCard.vue'
import SportBadge from '@/Components/SportBadge.vue'
import { defineOptions } from 'vue'

defineOptions({
  layout: CoachLayout,
})

const props = defineProps<{
  team: {
    id: number
    name: string
    description: string | null
    sport: {
      id: number
      name: string
    }
    athletes: Array<any>
  }
}>()
</script>

<template>
  <Head title="My Team" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">My Team</h1>
    </div>

    <!-- Team Info -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <div class="space-y-4">
        <div>
          <dt class="text-sm font-medium text-gray-500">Team Name</dt>
          <dd class="text-base text-gray-900">{{ team.name }}</dd>
        </div>
        <div>
          <dt class="text-sm font-medium text-gray-500">Sport</dt>
          <dd class="text-base">
            <SportBadge :name="team.sport.name" />
          </dd>
        </div>
        <div v-if="team.description">
          <dt class="text-sm font-medium text-gray-500">Description</dt>
          <dd class="text-base text-gray-900">{{ team.description }}</dd>
        </div>
      </div>
    </div>

    <!-- Roster -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Roster</h2>

      <div class="space-y-3">
        <div v-if="team.athletes.length === 0" class="py-6 text-center text-sm text-gray-600">
          No athletes on this team yet.
        </div>
        <RosterCard v-for="athlete in team.athletes" :key="athlete.id" :athlete="athlete" :show-remove="false" />
      </div>
    </div>
  </div>
</template>
