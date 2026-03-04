<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'
import SportBadge from '@/Components/SportBadge.vue'
import { defineOptions } from 'vue'

defineOptions({
  layout: PublicLayout,
})

const props = defineProps<{
  teams: Array<{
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
    athletes_count: number
  }>
}>()
</script>

<template>
  <Head title="Teams" />

  <div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-900">Teams</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
      <Link
        v-for="team in teams"
        :key="team.id"
        :href="route('public.teams.show', team.id)"
        class="group rounded-lg border border-gray-200 bg-white p-6 shadow hover:shadow-lg"
      >
        <div class="space-y-3">
          <div class="flex items-start justify-between">
            <h3 class="text-lg font-semibold text-gray-900 group-hover:text-blue-600">{{ team.name }}</h3>
            <SportBadge :name="team.sport.name" />
          </div>

          <p v-if="team.description" class="text-sm text-gray-600">{{ team.description }}</p>

          <div class="space-y-2 border-t border-gray-200 pt-3 text-sm text-gray-600">
            <div v-if="team.coach">Coach: <span class="font-medium">{{ team.coach.name }}</span></div>
            <div>Athletes: <span class="font-medium">{{ team.athletes_count }}</span></div>
          </div>
        </div>
      </Link>
    </div>

    <div v-if="teams.length === 0" class="py-12 text-center text-gray-600">
      <p>No teams available yet.</p>
    </div>
  </div>
</template>
