<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


interface User {
  id: number
  name: string
  email: string
  role: 'admin' | 'coach'
  status: 'active' | 'inactive'
  created_at: string
}

interface Props {
  users: {
    data: User[]
    links: any
    meta: any
  }
  filters: {
    search?: string
    role?: string
    status?: string
  }
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')
const selectedRole = ref(props.filters.role || '')
const selectedStatus = ref(props.filters.status || '')
const showDeleteConfirm = ref(false)
const userToDelete = ref<User | null>(null)

const applyFilters = () => {
  router.get(route('admin.users.index'), {
    search: search.value,
    role: selectedRole.value,
    status: selectedStatus.value,
  })
}

const confirmDelete = (user: User) => {
  userToDelete.value = user
  showDeleteConfirm.value = true
}

const deleteUser = () => {
  if (userToDelete.value) {
    router.delete(route('admin.users.destroy', userToDelete.value.id), {
      onSuccess: () => {
        showDeleteConfirm.value = false
        userToDelete.value = null
      },
    })
  }
}

const getRoleBadgeClass = (role: string) => {
  return role === 'admin'
    ? 'bg-blue-100 text-blue-800'
    : 'bg-green-100 text-green-800'
}

const getStatusBadgeClass = (status: string) => {
  return status === 'active'
    ? 'bg-green-100 text-green-800'
    : 'bg-gray-100 text-gray-800'
}
</script>

<template>
  <Head title="Users Management" />

  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Users</h1>
        <p class="mt-2 text-gray-600">Manage admin and coach user accounts</p>
      </div>
      <Link :href="route('admin.users.create')" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
        + Create User
      </Link>
    </div>

    <!-- Filters -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
          <label class="block text-sm font-medium text-gray-700">Search</label>
          <input
            v-model="search"
            @keyup.enter="applyFilters"
            type="text"
            placeholder="Name or email..."
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Role</label>
          <select
            v-model="selectedRole"
            @change="applyFilters"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
          >
            <option value="">All Roles</option>
            <option value="admin">Admin</option>
            <option value="coach">Coach</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Status</label>
          <select
            v-model="selectedStatus"
            @change="applyFilters"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
          >
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Users Table -->
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Email</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Role</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Created</th>
            <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="user in props.users.data" :key="user.id" class="hover:bg-gray-50">
            <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ user.name }}</td>
            <td class="px-6 py-3 text-sm text-gray-600">{{ user.email }}</td>
            <td class="px-6 py-3 text-sm">
              <span :class="['inline-flex items-center rounded-full px-3 py-1 text-xs font-medium', getRoleBadgeClass(user.role)]">
                {{ user.role }}
              </span>
            </td>
            <td class="px-6 py-3 text-sm">
              <span :class="['inline-flex items-center rounded-full px-3 py-1 text-xs font-medium', getStatusBadgeClass(user.status)]">
                {{ user.status }}
              </span>
            </td>
            <td class="px-6 py-3 text-sm text-gray-600">
              {{ new Date(user.created_at).toLocaleDateString() }}
            </td>
            <td class="px-6 py-3 text-right text-sm space-x-2">
              <Link :href="route('admin.users.edit', user.id)" class="text-blue-600 hover:text-blue-900">
                Edit
              </Link>
              <button
                @click="confirmDelete(user)"
                class="text-red-600 hover:text-red-900"
              >
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="props.users.links && props.users.meta" class="flex items-center justify-between">
      <div class="text-sm text-gray-600">
        Showing {{ props.users.meta.from }} to {{ props.users.meta.to }} of {{ props.users.meta.total }} users
      </div>
      <div class="space-x-2">
        <template v-for="link in props.users.links" :key="link.label">
          <Link
            v-if="link.url"
            :href="link.url"
            :class="[
              'inline-flex items-center rounded-md px-3 py-1 text-sm',
              link.active
                ? 'bg-blue-600 text-white'
                : 'bg-white text-gray-600 hover:bg-gray-100'
            ]"
          >
            <span v-html="link.label" />
          </Link>
          <span
            v-else
            :class="[
              'inline-flex items-center rounded-md px-3 py-1 text-sm',
              link.active ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-400'
            ]"
            v-html="link.label"
          />
        </template>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteConfirm" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
      <div class="rounded-lg bg-white p-6 shadow-lg">
        <h3 class="text-lg font-semibold text-gray-900">Delete User?</h3>
        <p class="mt-2 text-gray-600">
          Are you sure you want to delete <strong>{{ userToDelete?.name }}</strong>? This action cannot be undone.
        </p>
        <div class="mt-4 flex justify-end space-x-3">
          <button
            @click="showDeleteConfirm = false"
            class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300"
          >
            Cancel
          </button>
          <button
            @click="deleteUser"
            class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700"
          >
            Delete
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
