<script lang="ts">
import CoachLayout from '@/Layouts/CoachLayout.vue'

export default {
  layout: CoachLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import SportBadge from '@/Components/SportBadge.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const page = usePage()
const flash = computed(() => (page.props as any).flash ?? {})

const props = defineProps<{
  teams: {
    data: Array<{
      id: number
      name: string
      description: string | null
      sport: { id: number; name: string }
      athletes_count: number
      athletes: Array<{
        id: number
        name: string
        year_level: string
        program: { id: number; name: string } | null
      }>
    }>
    links: Array<any>
  }
}>()

const confirmModal = ref<InstanceType<typeof ConfirmModal> | null>(null)
const teamToDelete = ref<{ id: number; name: string } | null>(null)

const openDeleteModal = (team: { id: number; name: string }) => {
  teamToDelete.value = team
  confirmModal.value?.openModal()
}

const confirmDelete = () => {
  if (!teamToDelete.value) return
  router.delete(route('coach.team.destroy', teamToDelete.value.id), {
    preserveScroll: true,
    onFinish: () => { teamToDelete.value = null },
  })
}
</script>

<template>
  <Head title="My Teams" />

  <ConfirmModal
    ref="confirmModal"
    title="Delete Team"
    :message="`Are you sure you want to delete &quot;${teamToDelete?.name}&quot;? This action cannot be undone.`"
    confirm-label="Delete"
    confirm-button-class="bg-red-600 hover:bg-red-700"
    @confirmed="confirmDelete"
    @cancelled="teamToDelete = null"
  />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">My Teams</h1>
      <Link :href="route('coach.team.create')" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
        + Create Team
      </Link>
    </div>

    <!-- Flash Messages -->
    <div v-if="flash.success" class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
      {{ flash.success }}
    </div>
    <div v-if="flash.error" class="rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
      {{ flash.error }}
    </div>

    <!-- No teams -->
    <div v-if="teams.data.length === 0" class="rounded-lg bg-white p-12 text-center shadow">
      <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gray-100">
        <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
      </div>
      <h2 class="mb-2 text-lg font-semibold text-gray-700">No Teams Yet</h2>
      <p class="text-sm text-gray-500">Create your first team to get started.</p>
    </div>

    <!-- Teams List -->
    <div v-else class="space-y-4">
      <div v-for="team in teams.data" :key="team.id" class="bg-white p-6 shadow sm:rounded-lg">
        <div class="flex items-start justify-between">
          <div>
            <div class="flex items-center gap-3">
              <h2 class="text-lg font-semibold text-gray-900">{{ team.name }}</h2>
              <SportBadge :name="team.sport.name" />
            </div>
            <p v-if="team.description" class="mt-1 text-sm text-gray-600">{{ team.description }}</p>
            <p class="mt-2 text-sm text-gray-500">{{ team.athletes_count }} athlete{{ team.athletes_count !== 1 ? 's' : '' }}</p>
          </div>
          <div class="flex gap-2">
            <Link :href="route('coach.team.edit', team.id)" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
              Manage
            </Link>
            <button
              type="button"
              @click="openDeleteModal(team)"
              class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700"
            >
              Delete
            </button>
          </div>
        </div>

        <!-- Roster Preview -->
        <div v-if="team.athletes && team.athletes.length > 0" class="mt-4 border-t pt-4">
          <h3 class="mb-2 text-sm font-medium text-gray-700">Roster</h3>
          <div class="flex flex-wrap gap-2">
            <span v-for="athlete in team.athletes" :key="athlete.id" class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
              <span class="flex h-5 w-5 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-700">
                {{ athlete.name.charAt(0).toUpperCase() }}
              </span>
              {{ athlete.name }}
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="teams.links && teams.links.length > 3" class="flex justify-center gap-1">
      <template v-for="link in teams.links" :key="link.label">
        <Link
          v-if="link.url"
          :href="link.url"
          class="rounded-md px-3 py-2 text-sm"
          :class="link.active ? 'bg-green-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'"
          v-html="link.label"
        />
        <span v-else class="rounded-md px-3 py-2 text-sm text-gray-400" v-html="link.label" />
      </template>
    </div>
  </div>
</template>
