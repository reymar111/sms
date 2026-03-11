<script lang="ts">
import CoachLayout from '@/Layouts/CoachLayout.vue'

export default {
  layout: CoachLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const props = defineProps<{
  sports: Array<{ id: number; name: string }>
  coachProgram: { id: number; name: string; department: { id: number; name: string } | null } | null
}>()

const form = useForm({
  name: '',
  sport_id: '',
  description: '',
})

const submit = () => {
  form.post(route('coach.team.store'))
}
</script>

<template>
  <Head title="Create Team" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Create Team</h1>
      <Link :href="route('coach.team.index')" class="text-blue-600 hover:text-blue-900">
        &larr; Back
      </Link>
    </div>

    <!-- Coach Program Info -->
    <div v-if="coachProgram" class="rounded-lg border border-blue-200 bg-blue-50 p-4">
      <p class="text-sm text-blue-800">
        You are creating a team under <strong>{{ coachProgram.name }}</strong>
        <span v-if="coachProgram.department"> ({{ coachProgram.department.name }})</span>.
        Only athletes from this program can be assigned to your teams.
      </p>
    </div>

    <div class="bg-white p-6 shadow sm:rounded-lg">
      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Team Name</label>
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
          <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
          <textarea
            id="description"
            v-model="form.description"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            rows="3"
          />
          <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">
            {{ form.errors.description }}
          </div>
        </div>

        <div class="flex gap-3">
          <button
            type="submit"
            :disabled="form.processing"
            class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Creating...' : 'Create Team' }}
          </button>
          <Link :href="route('coach.team.index')" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">
            Cancel
          </Link>
        </div>
      </form>
    </div>
  </div>
</template>
