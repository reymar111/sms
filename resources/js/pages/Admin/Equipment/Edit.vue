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
  equipment: {
    id: number
    name: string
    sport_id: number | null
    quantity: number
    condition: string
    description: string | null
  }
  sports: Array<any>
}>()

const form = useForm({
  name: props.equipment.name,
  sport_id: props.equipment.sport_id?.toString() || '',
  quantity: props.equipment.quantity,
  condition: props.equipment.condition,
  description: props.equipment.description || '',
})

const submit = () => {
  form.put(route('admin.equipment.update', props.equipment.id))
}
</script>

<template>
  <Head title="Edit Equipment" />

  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Edit Equipment</h1>
      <Link :href="route('admin.equipment.index')" class="text-blue-600 hover:text-blue-900">
        ← Back
      </Link>
    </div>

    <!-- Form -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <form @submit.prevent="submit" class="space-y-4">
        <!-- Name -->
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Equipment Name</label>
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

        <!-- Sport -->
        <div>
          <label for="sport_id" class="block text-sm font-medium text-gray-700">Sport</label>
          <select
            id="sport_id"
            v-model="form.sport_id"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
          >
            <option value="">General / All Sports</option>
            <option v-for="sport in sports" :key="sport.id" :value="sport.id">
              {{ sport.name }}
            </option>
          </select>
          <div v-if="form.errors.sport_id" class="mt-1 text-sm text-red-600">
            {{ form.errors.sport_id }}
          </div>
        </div>

        <!-- Quantity -->
        <div>
          <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
          <input
            id="quantity"
            v-model.number="form.quantity"
            type="number"
            min="0"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          />
          <div v-if="form.errors.quantity" class="mt-1 text-sm text-red-600">
            {{ form.errors.quantity }}
          </div>
        </div>

        <!-- Condition -->
        <div>
          <label class="block text-sm font-medium text-gray-700">Condition</label>
          <div class="mt-2 space-y-2">
            <label class="flex items-center">
              <input
                v-model="form.condition"
                type="radio"
                value="good"
                class="rounded border-gray-300 text-blue-600"
              />
              <span class="ml-2 text-sm text-gray-700">Good</span>
            </label>
            <label class="flex items-center">
              <input
                v-model="form.condition"
                type="radio"
                value="fair"
                class="rounded border-gray-300 text-blue-600"
              />
              <span class="ml-2 text-sm text-gray-700">Fair</span>
            </label>
            <label class="flex items-center">
              <input
                v-model="form.condition"
                type="radio"
                value="damaged"
                class="rounded border-gray-300 text-blue-600"
              />
              <span class="ml-2 text-sm text-gray-700">Damaged</span>
            </label>
          </div>
          <div v-if="form.errors.condition" class="mt-1 text-sm text-red-600">
            {{ form.errors.condition }}
          </div>
        </div>

        <!-- Description -->
        <div>
          <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
          <textarea
            id="description"
            v-model="form.description"
            rows="3"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
          />
          <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">
            {{ form.errors.description }}
          </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3 pt-4">
          <button
            type="submit"
            :disabled="form.processing"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Saving...' : 'Update Equipment' }}
          </button>
          <Link :href="route('admin.equipment.index')" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">
            Cancel
          </Link>
        </div>
      </form>
    </div>
  </div>
</template>
