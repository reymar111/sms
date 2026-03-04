<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import EventStatusBadge from '@/Components/EventStatusBadge.vue'
import FormatBadge from '@/Components/FormatBadge.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineOptions({
  layout: AdminLayout,
})

const props = defineProps<{
  events: {
    data: Array<any>
    links: any
  }
  sports: Array<any>
  filters: {
    sport_id: string
    status: string
  }
}>()

const confirmModal = ref<any>(null)
const selectedEventId = ref<number | null>(null)

const updateFilter = () => {
  router.get(route('admin.events.index'), {
    sport_id: filters.sport_id,
    status: filters.status,
  })
}

const handleDelete = (eventId: number) => {
  selectedEventId.value = eventId
  confirmModal.value?.openModal()
}

const confirmDelete = () => {
  if (selectedEventId.value) {
    router.delete(route('admin.events.destroy', selectedEventId.value), {
      onSuccess: () => {
        selectedEventId.value = null
      },
    })
  }
}

let filters = props.filters
</script>

<template>
  <Head title="Events" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Events</h1>
      <Link :href="route('admin.events.create')" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
        Create Event
      </Link>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 shadow sm:rounded-lg">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
          <label class="block text-sm font-medium text-gray-700">Sport</label>
          <select v-model="filters.sport_id" @change="updateFilter" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2">
            <option value="">All Sports</option>
            <option v-for="sport in sports" :key="sport.id" :value="sport.id">
              {{ sport.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Status</label>
          <select v-model="filters.status" @change="updateFilter" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2">
            <option value="">All Statuses</option>
            <option value="upcoming">Upcoming</option>
            <option value="ongoing">Ongoing</option>
            <option value="completed">Completed</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Events Table -->
    <div class="overflow-x-auto bg-white shadow sm:rounded-lg">
      <table class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Event Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Sport</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Format</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Dates</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Games</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="event in events.data" :key="event.id" class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ event.name }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ event.sport.name }}</td>
            <td class="px-6 py-4 text-sm">
              <FormatBadge :format="event.format" />
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ event.start_date }} to {{ event.end_date }}</td>
            <td class="px-6 py-4 text-sm">
              <EventStatusBadge :status="event.status" />
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ event.games_count }}</td>
            <td class="px-6 py-4 text-sm">
              <div class="flex gap-2">
                <Link :href="route('admin.events.show', event.id)" class="text-blue-600 hover:text-blue-900">
                  View
                </Link>
                <Link :href="route('admin.events.edit', event.id)" class="text-blue-600 hover:text-blue-900">
                  Edit
                </Link>
                <button
                  type="button"
                  @click="handleDelete(event.id)"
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
        Showing {{ events.data.length }} of results
      </div>
      <div class="flex gap-2">
        <template v-for="link in events.links" :key="link.label">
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
      title="Delete Event"
      message="Are you sure you want to delete this event?"
      confirm-label="Delete"
      confirm-button-class="bg-red-600 hover:bg-red-700"
      @confirmed="confirmDelete"
    />
  </div>
</template>
