<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  announcements: {
    data: Array<{
      id: number
      title: string
      created_by: number
      published_at: string
      creator: {
        name: string
      }
    }>
    links: any
    meta: any
  }
}>()

const confirmDelete = ref<number | null>(null)
const form = ref<{ method: string; action: string }>({
  method: 'DELETE',
  action: '',
})
</script>

<template>
  <div>
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Announcements</h1>
        <p class="mt-2 text-gray-600">Manage system announcements</p>
      </div>
      <Link
        :href="route('admin.announcements.create')"
        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
      >
        New Announcement
      </Link>
    </div>

    <!-- Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
              Title
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
              Author
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
              Published
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
              Actions
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="announcement in props.announcements.data" :key="announcement.id" class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">
              {{ announcement.title }}
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ announcement.creator.name }}
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ new Date(announcement.published_at).toLocaleDateString() }}
            </td>
            <td class="space-x-3 px-6 py-4 text-sm">
              <Link
                :href="route('admin.announcements.edit', announcement.id)"
                class="font-medium text-blue-600 hover:text-blue-900"
              >
                Edit
              </Link>
              <button
                @click="confirmDelete = announcement.id"
                class="font-medium text-red-600 hover:text-red-900"
              >
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="props.announcements.links" class="mt-6 flex justify-center gap-2">
      <template v-for="link in props.announcements.links" :key="link.label">
        <Link
          v-if="link.url"
          :href="link.url"
          :class="[
            'rounded px-3 py-1 text-sm',
            link.active ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50',
          ]"
          v-html="link.label"
        />
        <span
          v-else
          :class="[
            'rounded px-3 py-1 text-sm',
            link.active ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-400',
          ]"
          v-html="link.label"
        />
      </template>
    </div>

    <!-- Delete Confirmation Modal -->
    <ConfirmModal
      v-if="confirmDelete !== null"
      title="Delete Announcement"
      message="Are you sure you want to delete this announcement? This action cannot be undone."
      confirm-label="Delete"
      @confirmed="
        () => {
          $inertia.delete(route('admin.announcements.destroy', confirmDelete))
          confirmDelete = null
        }
      "
      @cancelled="confirmDelete = null"
    />
  </div>
</template>
