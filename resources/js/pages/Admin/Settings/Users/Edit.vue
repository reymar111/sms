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


interface ProgramOption {
  id: number
  name: string
  department: { id: number; name: string }
}

interface User {
  id: number
  name: string
  email: string
  role: 'admin' | 'coach'
  status: 'active' | 'inactive'
  sports: Array<{ id: number; name: string }>
  programs: ProgramOption[]
}

interface Props {
  user: User
  sports: Array<{ id: number; name: string }>
  programs: ProgramOption[]
}

const props = defineProps<Props>()

const form = useForm({
  name: props.user.name,
  email: props.user.email,
  password: '',
  password_confirmation: '',
  role: props.user.role,
  status: props.user.status,
  sport_ids: props.user.sports.map((s: any) => s.id) as number[],
  program_ids: props.user.programs.map((p: any) => p.id) as number[],
})

const submit = () => {
  form.put(route('admin.users.update', props.user.id))
}
</script>

<template>
  <Head :title="`Edit User - ${props.user.name}`" />

  <div class="mx-auto max-w-2xl">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Edit User</h1>
      <p class="mt-2 text-gray-600">Update user account details</p>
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

      <!-- Password (optional) -->
      <div class="border-t pt-6">
        <h3 class="text-sm font-medium text-gray-700">Change Password (Optional)</h3>
        <p class="mt-1 text-xs text-gray-600">Leave blank to keep the current password</p>
        
        <div class="mt-4 space-y-4">
          <!-- New Password -->
          <div>
            <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            />
            <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
          </div>

          <!-- Confirm Password -->
          <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
            <input
              id="password_confirmation"
              v-model="form.password_confirmation"
              type="password"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            />
          </div>
        </div>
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
          <label class="flex items-center">
            <input
              v-model="form.role"
              type="radio"
              value="nurse"
              class="rounded"
            />
            <span class="ml-2 text-gray-700">Nurse</span>
            <span class="ml-2 text-xs text-gray-500">— manages athlete medical records</span>
          </label>
        </div>
      </fieldset>

      <!-- Sports (for coaches) -->
      <div v-if="form.role === 'coach'">
        <label class="block text-sm font-medium text-gray-700 mb-2">Sports</label>
        <div class="space-y-2 border border-gray-300 rounded-md p-3 bg-gray-50">
          <div v-for="sport in sports" :key="sport.id" class="flex items-center">
            <input
              :id="`sport_${sport.id}`"
              type="checkbox"
              :value="sport.id"
              v-model.number="form.sport_ids"
              class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
            />
            <label :for="`sport_${sport.id}`" class="ml-2 text-sm text-gray-700">{{ sport.name }}</label>
          </div>
        </div>
        <p v-if="form.errors.sport_ids" class="mt-1 text-sm text-red-600">{{ form.errors.sport_ids }}</p>
      </div>

      <!-- Programs (for coaches) -->
      <div v-if="form.role === 'coach'">
        <label class="block text-sm font-medium text-gray-700 mb-2">Programs</label>
        <div class="space-y-2 border border-gray-300 rounded-md p-3 bg-gray-50 max-h-48 overflow-y-auto">
          <div v-for="program in programs" :key="program.id" class="flex items-center">
            <input
              :id="`program_${program.id}`"
              type="checkbox"
              :value="program.id"
              v-model.number="form.program_ids"
              class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
            />
            <label :for="`program_${program.id}`" class="ml-2 text-sm text-gray-700">
              {{ program.name }}
              <span class="text-gray-400 text-xs">({{ program.department.name }})</span>
            </label>
          </div>
        </div>
        <p v-if="form.errors.program_ids" class="mt-1 text-sm text-red-600">{{ form.errors.program_ids }}</p>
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
          {{ form.processing ? 'Updating...' : 'Update User' }}
        </button>
      </div>
    </form>
  </div>
</template>
