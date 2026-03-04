<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'
import RosterCard from '@/Components/RosterCard.vue'
import SportBadge from '@/Components/SportBadge.vue'
import { defineOptions } from 'vue'

defineOptions({
  layout: PublicLayout,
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
    coach: {
      id: number
      name: string
    } | null
    athletes: Array<any>
  }
}>()
</script>

<template>
  <Head :title="team.name" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">{{ team.name }}</h1>
      <Link :href="route('public.teams')" class="text-blue-600 hover:text-blue-900">
        ← Back to Teams
      </Link>
    </div>

    <!-- Team Info -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
      <div class="lg:col-span-2">
        <div class="bg-white p-6 shadow sm:rounded-lg">
          <div class="space-y-4">
            <div>
              <dt class="text-sm font-medium text-gray-500">Sport</dt>
              <dd class="mt-1">
                <SportBadge :name="team.sport.name" />
              </dd>
            </div>
            <div v-if="team.coach">
              <dt class="text-sm font-medium text-gray-500">Coach</dt>
              <dd class="text-base text-gray-900">{{ team.coach.name }}</dd>
            </div>
            <div v-if="team.description">
              <dt class="text-sm font-medium text-gray-500">Description</dt>
              <dd class="text-base text-gray-900">{{ team.description }}</dd>
            </div>
          </div>
        </div>
      </div>

      <div class="lg:col-span-1">
        <div class="bg-white p-6 shadow sm:rounded-lg">
          <h3 class="text-lg font-semibold text-gray-900">Roster</h3>
          <div class="mt-4 text-sm text-gray-600">
            <div class="font-medium">{{ team.athletes.length }} athletes</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Roster -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Team Members</h2>

      <div class="space-y-3">
        <div v-if="team.athletes.length === 0" class="py-6 text-center text-sm text-gray-600">
          No athletes on this team yet.
        </div>
        <RosterCard v-for="athlete in team.athletes" :key="athlete.id" :athlete="athlete" :show-remove="false" />
      </div>
    </div>
  </div>
</template>
