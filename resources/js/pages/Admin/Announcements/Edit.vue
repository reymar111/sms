<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { useForm, Link } from '@inertiajs/vue3'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  announcement: {
    id: number
    title: string
    body: string
  }
}>()

const form = useForm({
  title: props.announcement.title,
  body: props.announcement.body,
})

const submit = () => {
  form.put(route('admin.announcements.update', props.announcement.id))
}
</script>

<template>
  <div>
    <!-- Header -->
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-900">Edit Announcement</h1>
      <p class="mt-2 text-gray-600">Update announcement details</p>
    </div>

    <!-- Form Card -->
    <div class="mx-auto max-w-2xl rounded-lg bg-white shadow">
      <div class="px-6 py-8">
        <form @submit.prevent="submit" class="space-y-6">
          <!-- Title -->
          <div>
            <label for="title" class="block text-sm font-medium text-gray-700">
              Title
            </label>
            <input
              id="title"
              v-model="form.title"
              type="text"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
              placeholder="Enter announcement title"
              required
            />
            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">
              {{ form.errors.title }}
            </p>
          </div>

          <!-- Body -->
          <div>
            <label for="body" class="block text-sm font-medium text-gray-700">
              Content
            </label>
            <textarea
              id="body"
              v-model="form.body"
              rows="8"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
              placeholder="Enter announcement content"
              required
            />
            <p v-if="form.errors.body" class="mt-1 text-sm text-red-600">
              {{ form.errors.body }}
            </p>
          </div>

          <!-- Buttons -->
          <div class="flex gap-3">
            <button
              type="submit"
              :disabled="form.processing"
              class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
            >
              {{ form.processing ? 'Saving...' : 'Save Changes' }}
            </button>
            <Link
              :href="route('admin.announcements.index')"
              class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300"
            >
              Cancel
            </Link>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
