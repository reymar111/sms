<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  departments: Array<{ id: number; name: string; programs_count: number }>
}>()

const addForm = useForm({ name: '' })
const editingId = ref<number | null>(null)
const editForm = useForm({ name: '' })

const startEdit = (dept: { id: number; name: string }) => {
  editingId.value = dept.id
  editForm.name = dept.name
}

const cancelEdit = () => {
  editingId.value = null
  editForm.reset()
}

const submitAdd = () => {
  addForm.post(route('admin.departments.store'), {
    onSuccess: () => addForm.reset(),
  })
}

const submitEdit = (id: number) => {
  editForm.put(route('admin.departments.update', id), {
    onSuccess: () => cancelEdit(),
  })
}

const deleteDept = (id: number) => {
  if (confirm('Delete this department?')) {
    router.delete(route('admin.departments.destroy', id))
  }
}
</script>

<template>
  <Head title="Departments" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Departments</h1>
      <Link :href="route('admin.programs.index')" class="text-sm text-blue-600 hover:text-blue-800">
        Manage Programs →
      </Link>
    </div>

    <!-- Add Department Form -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Add Department</h2>
      <form @submit.prevent="submitAdd" class="flex gap-3">
        <input
          v-model="addForm.name"
          type="text"
          placeholder="Department name"
          class="flex-1 rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
          required
        />
        <button
          type="submit"
          :disabled="addForm.processing"
          class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
        >
          Add
        </button>
      </form>
      <div v-if="addForm.errors.name" class="mt-2 text-sm text-red-600">{{ addForm.errors.name }}</div>
    </div>

    <!-- Departments Table -->
    <div class="bg-white shadow sm:rounded-lg">
      <div v-if="departments.length === 0" class="px-6 py-12 text-center text-sm text-gray-500">
        No departments yet. Add one above.
      </div>
      <table v-else class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Department Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Programs</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="dept in departments" :key="dept.id" class="hover:bg-gray-50">
            <td class="px-6 py-4">
              <template v-if="editingId === dept.id">
                <input
                  v-model="editForm.name"
                  type="text"
                  class="w-full rounded-md border border-gray-300 px-3 py-1.5 focus:border-blue-500 focus:outline-none"
                />
                <div v-if="editForm.errors.name" class="mt-1 text-sm text-red-600">{{ editForm.errors.name }}</div>
              </template>
              <span v-else class="text-sm font-medium text-gray-900">{{ dept.name }}</span>
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ dept.programs_count }}</td>
            <td class="px-6 py-4">
              <template v-if="editingId === dept.id">
                <div class="flex gap-2">
                  <button
                    type="button"
                    @click="submitEdit(dept.id)"
                    :disabled="editForm.processing"
                    class="text-sm font-medium text-green-600 hover:text-green-800 disabled:opacity-50"
                  >Save</button>
                  <button type="button" @click="cancelEdit" class="text-sm text-gray-500 hover:text-gray-700">Cancel</button>
                </div>
              </template>
              <template v-else>
                <div class="flex gap-3">
                  <button type="button" @click="startEdit(dept)" class="text-sm text-blue-600 hover:text-blue-800">Edit</button>
                  <button
                    type="button"
                    @click="deleteDept(dept.id)"
                    class="text-sm text-red-600 hover:text-red-800"
                    :title="dept.programs_count > 0 ? 'Has programs — delete programs first' : 'Delete'"
                  >Delete</button>
                </div>
              </template>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
