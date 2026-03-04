<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { defineOptions } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineOptions({
  layout: AdminLayout,
})

const props = defineProps<{
  event?: {
    id: number
    name: string
    sport_id: number
    format: string
    start_date: string
    end_date: string
    venue: string
  }
  sports: Array<any>
}>()

const isEditing = !!props.event

const form = useForm({
  name: props.event?.name || '',
  sport_id: props.event?.sport_id || '',
  format: props.event?.format || 'single_elimination',
  start_date: props.event?.start_date || '',
  end_date: props.event?.end_date || '',
  venue: props.event?.venue || '',
})

const submit = () => {
  if (isEditing) {
    form.put(route('admin.events.update', props.event!.id))
  } else {
    form.post(route('admin.events.store'))
  }
}
</script>

<template>
  <Head :title="isEditing ? 'Edit Event' : 'Create Event'" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">
        {{ isEditing ? 'Edit Event' : 'Create Event' }}
      </h1>
      <Link :href="route('admin.events.index')" class="text-blue-600 hover:text-blue-900">
        ← Back
      </Link>
    </div>

    <div class="bg-white p-6 shadow sm:rounded-lg">
      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Event Name</label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          />
          <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">
            {{ form.errors.name }}
          </div>
        </div>

        <div>
          <label for="sport_id" class="block text-sm font-medium text-gray-700">Sport</label>
          <select
            id="sport_id"
            v-model="form.sport_id"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          >
            <option value="">Select a sport</option>
            <option v-for="sport in sports" :key="sport.id" :value="sport.id">
              {{ sport.name }}
            </option>
          </select>
          <div v-if="form.errors.sport_id" class="mt-1 text-sm text-red-600">
            {{ form.errors.sport_id }}
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Format</label>
          <div class="mt-2 space-y-2">
            <label class="flex items-center">
              <input
                v-model="form.format"
                type="radio"
                value="single_elimination"
                class="rounded border-gray-300 text-blue-600"
              />
              <span class="ml-2 text-sm text-gray-700">Single Elimination</span>
            </label>
            <label class="flex items-center">
              <input
                v-model="form.format"
                type="radio"
                value="round_robin"
                class="rounded border-gray-300 text-blue-600"
              />
              <span class="ml-2 text-sm text-gray-700">Round Robin</span>
            </label>
          </div>
          <div v-if="form.errors.format" class="mt-1 text-sm text-red-600">
            {{ form.errors.format }}
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
            <input
              id="start_date"
              v-model="form.start_date"
              type="date"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              required
            />
            <div v-if="form.errors.start_date" class="mt-1 text-sm text-red-600">
              {{ form.errors.start_date }}
            </div>
          </div>

          <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
            <input
              id="end_date"
              v-model="form.end_date"
              type="date"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              required
            />
            <div v-if="form.errors.end_date" class="mt-1 text-sm text-red-600">
              {{ form.errors.end_date }}
            </div>
          </div>
        </div>

        <div>
          <label for="venue" class="block text-sm font-medium text-gray-700">Venue</label>
          <input
            id="venue"
            v-model="form.venue"
            type="text"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          />
          <div v-if="form.errors.venue" class="mt-1 text-sm text-red-600">
            {{ form.errors.venue }}
          </div>
        </div>

        <div class="flex gap-3 pt-4">
          <button
            type="submit"
            :disabled="form.processing"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Saving...' : isEditing ? 'Update Event' : 'Create Event' }}
          </button>
          <Link :href="route('admin.events.index')" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">
            Cancel
          </Link>
        </div>
      </form>
    </div>
  </div>
</template>
