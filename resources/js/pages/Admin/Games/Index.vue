<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { ref, reactive } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  games: {
    data: Array<any>
    links: any
  }
  sports: Array<any>
  schoolYears: Array<any>
  activeSchoolYear: any
  filters: {
    sport_id: string
    school_year_id: string
  }
}>()

const confirmModal = ref<any>(null)
const selectedGameId = ref<number | null>(null)
const filters = reactive(props.filters)

const updateFilter = () => {
  router.get(route('admin.games.index'), {
    sport_id: filters.sport_id,
    school_year_id: filters.school_year_id,
  })
}

const handleDelete = (gameId: number) => {
  selectedGameId.value = gameId
  confirmModal.value?.openModal()
}

const confirmDelete = () => {
  if (selectedGameId.value) {
    router.delete(route('admin.games.destroy', selectedGameId.value), {
      onSuccess: () => {
        selectedGameId.value = null
      },
    })
  }
}
</script>

<template>
  <Head title="Games" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Games</h1>
      <Link :href="route('admin.games.create')" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
        Create Game
      </Link>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 shadow sm:rounded-lg">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
          <label class="block text-sm font-medium text-gray-700">School Year</label>
          <select v-model="filters.school_year_id" @change="updateFilter" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2">
            <option value="">All Years</option>
            <option v-for="year in schoolYears" :key="year.id" :value="year.id">
              {{ year.name }}
            </option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Sport</label>
          <select v-model="filters.sport_id" @change="updateFilter" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2">
            <option value="">All Sports</option>
            <option v-for="sport in sports" :key="sport.id" :value="sport.id">
              {{ sport.name }}
            </option>
          </select>
        </div>
      </div>
    </div>

    <!-- Games Table -->
    <div class="overflow-x-auto bg-white shadow sm:rounded-lg">
      <table class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Game Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Sport</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Dates</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Winner</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="game in games.data" :key="game.id" class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ game.name }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ game.sport.name }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ game.formatted_start_date }} to {{ game.formatted_end_date }}</td>
            <td class="px-6 py-4 text-sm">
              <span v-if="game.winner_team" class="inline-block rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
                {{ game.winner_team.name }}
              </span>
              <span v-else class="text-gray-400">—</span>
            </td>
            <td class="px-6 py-4 text-sm">
              <div class="flex gap-2">
                <Link :href="route('admin.games.show', game.id)" class="text-blue-600 hover:text-blue-900">
                  View
                </Link>
                <Link :href="route('admin.games.edit', game.id)" class="text-blue-600 hover:text-blue-900">
                  Edit
                </Link>
                <button
                  type="button"
                  @click="handleDelete(game.id)"
                  class="text-red-600 hover:text-red-900"
                >
                  Delete
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between">
      <div class="text-sm text-gray-600">
        Showing {{ games.data.length }} of results
      </div>
      <div class="flex gap-2">
        <template v-for="link in games.links" :key="link.label">
          <Link
            v-if="link.url"
            :href="link.url"
            :class="['px-3 py-1 rounded text-sm', link.active ? 'bg-blue-600 text-white' : 'text-blue-600 hover:bg-gray-100']"
          ><span v-html="link.label" /></Link>
          <span
            v-else
            class="px-3 py-1 rounded text-sm text-gray-400 cursor-not-allowed"
            v-html="link.label"
          />
        </template>
      </div>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      ref="confirmModal"
      title="Delete Game"
      message="Are you sure you want to delete this game?"
      confirm-label="Delete"
      confirm-button-class="bg-red-600 hover:bg-red-700"
      @confirmed="confirmDelete"
    />
  </div>
</template>
