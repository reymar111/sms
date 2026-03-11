<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { useForm } from '@inertiajs/vue3'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  programs: Array<{ id: number; name: string; department: { id: number; name: string } | null }>
}>()

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  role: 'coach',
  status: 'active',
  program_id: '' as string | number,
})

const submit = () => {
  form.post(route('admin.users.store'))
}
</script>

<template>
  <Head title="Create User" />

  <div class="mx-auto max-w-2xl">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Create User</h1>
      <p class="mt-2 text-gray-600">Add a new admin or coach user account</p>
    </div>

    <!-- Form -->
    <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
      <!-- Name -->
      <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
        <input
          id="name"
          v-model="form.name"
          type="text"
          required
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
        />
        <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
      </div>

      <!-- Email -->
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input
          id="email"
          v-model="form.email"
          type="email"
          required
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
        />
        <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
      </div>

      <!-- Password -->
      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input
          id="password"
          v-model="form.password"
          type="password"
          required
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
        />
        <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
      </div>

      <!-- Confirm Password -->
      <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
        <input
          id="password_confirmation"
          v-model="form.password_confirmation"
          type="password"
          required
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
        />
      </div>

      <!-- Role -->
      <fieldset>
        <legend class="block text-sm font-medium text-gray-700">Role</legend>
        <div class="mt-3 space-y-3">
          <label class="flex items-center">
            <input
              v-model="form.role"
              type="radio"
              value="admin"
              class="rounded"
            />
            <span class="ml-2 text-gray-700">Admin</span>
          </label>
          <label class="flex items-center">
            <input
              v-model="form.role"
              type="radio"
              value="coach"
              class="rounded"
            />
            <span class="ml-2 text-gray-700">Coach</span>
          </label>
        </div>
      </fieldset>

      <!-- Program (for coaches) -->
      <div v-if="form.role === 'coach'">
        <label for="program_id" class="block text-sm font-medium text-gray-700">Program</label>
        <select
          id="program_id"
          v-model="form.program_id"
          required
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
        >
          <option value="">Select a program</option>
          <option v-for="program in programs" :key="program.id" :value="program.id">
            {{ program.name }} {{ program.department ? `(${program.department.name})` : '' }}
          </option>
        </select>
        <p v-if="form.errors.program_id" class="mt-1 text-sm text-red-600">{{ form.errors.program_id }}</p>
      </div>

      <!-- Status -->
      <fieldset>
        <legend class="block text-sm font-medium text-gray-700">Status</legend>
        <div class="mt-3 space-y-3">
          <label class="flex items-center">
            <input
              v-model="form.status"
              type="radio"
              value="active"
              class="rounded"
            />
            <span class="ml-2 text-gray-700">Active</span>
          </label>
          <label class="flex items-center">
            <input
              v-model="form.status"
              type="radio"
              value="inactive"
              class="rounded"
            />
            <span class="ml-2 text-gray-700">Inactive</span>
          </label>
        </div>
      </fieldset>

      <!-- Form Errors -->
      <div v-if="form.errors" class="rounded-md bg-red-50 p-4">
        <div class="text-sm text-red-700">
          <p v-for="(error, key) in form.errors" :key="key">{{ error }}</p>
        </div>
      </div>

      <!-- Buttons -->
      <div class="flex justify-end space-x-4">
        <Link :href="route('admin.users.index')" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">
          Cancel
        </Link>
        <button
          type="submit"
          :disabled="form.processing"
          class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
        >
          {{ form.processing ? 'Creating...' : 'Create User' }}
        </button>
      </div>
    </form>
  </div>
</template>
