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
  programs: Array<{ id: number; name: string; department: { id: number; name: string } }>
  departments: Array<{ id: number; name: string }>
  filters: { department_id?: string }
}>()

const departmentFilter = ref(props.filters?.department_id || '')

const applyFilter = () => {
  const params: any = {}
  if (departmentFilter.value) params.department_id = departmentFilter.value
  router.get(route('admin.programs.index'), params)
}

const addForm = useForm({ name: '', department_id: departmentFilter.value || '' })
const editingId = ref<number | null>(null)
const editForm = useForm({ name: '', department_id: '' })

const startEdit = (prog: { id: number; name: string; department: { id: number; name: string } }) => {
  editingId.value = prog.id
  editForm.name = prog.name
  editForm.department_id = String(prog.department.id)
}

const cancelEdit = () => {
  editingId.value = null
  editForm.reset()
}

const submitAdd = () => {
  addForm.post(route('admin.programs.store'), {
    onSuccess: () => addForm.reset('name'),
  })
}

const submitEdit = (id: number) => {
  editForm.put(route('admin.programs.update', id), {
    onSuccess: () => cancelEdit(),
  })
}

const deleteProg = (id: number) => {
  if (confirm('Delete this program?')) {
    router.delete(route('admin.programs.destroy', id))
  }
}
</script>

<template>
  <Head title="Programs" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Programs</h1>
      <Link :href="route('admin.departments.index')" class="text-sm text-blue-600 hover:text-blue-800">
        ← Departments
      </Link>
    </div>

    <!-- Add Program Form -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Add Program</h2>
      <form @submit.prevent="submitAdd" class="flex gap-3">
        <select
          v-model="addForm.department_id"
          class="rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
          required
        >
          <option value="" disabled>Select department</option>
          <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
        </select>
        <input
          v-model="addForm.name"
          type="text"
          placeholder="Program name (e.g. BSIT)"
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
      <div v-if="addForm.errors.department_id" class="mt-2 text-sm text-red-600">{{ addForm.errors.department_id }}</div>
    </div>

    <!-- Filter -->
    <div class="flex items-center gap-3">
      <select
        v-model="departmentFilter"
        @change="applyFilter"
        class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none"
      >
        <option value="">All Departments</option>
        <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
      </select>
    </div>

    <!-- Programs Table -->
    <div class="bg-white shadow sm:rounded-lg">
      <div v-if="programs.length === 0" class="px-6 py-12 text-center text-sm text-gray-500">
        No programs found.
      </div>
      <table v-else class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Program</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Department</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="prog in programs" :key="prog.id" class="hover:bg-gray-50">
            <td class="px-6 py-4">
              <template v-if="editingId === prog.id">
                <input
                  v-model="editForm.name"
                  type="text"
                  class="w-full rounded-md border border-gray-300 px-3 py-1.5 focus:border-blue-500 focus:outline-none"
                />
                <div v-if="editForm.errors.name" class="mt-1 text-sm text-red-600">{{ editForm.errors.name }}</div>
              </template>
              <span v-else class="text-sm font-medium text-gray-900">{{ prog.name }}</span>
            </td>
            <td class="px-6 py-4">
              <template v-if="editingId === prog.id">
                <select
                  v-model="editForm.department_id"
                  class="rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:border-blue-500 focus:outline-none"
                >
                  <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                </select>
                <div v-if="editForm.errors.department_id" class="mt-1 text-sm text-red-600">{{ editForm.errors.department_id }}</div>
              </template>
              <span v-else class="text-sm text-gray-600">{{ prog.department.name }}</span>
            </td>
            <td class="px-6 py-4">
              <template v-if="editingId === prog.id">
                <div class="flex gap-2">
                  <button
                    type="button"
                    @click="submitEdit(prog.id)"
                    :disabled="editForm.processing"
                    class="text-sm font-medium text-green-600 hover:text-green-800 disabled:opacity-50"
                  >Save</button>
                  <button type="button" @click="cancelEdit" class="text-sm text-gray-500 hover:text-gray-700">Cancel</button>
                </div>
              </template>
              <template v-else>
                <div class="flex gap-3">
                  <button type="button" @click="startEdit(prog)" class="text-sm text-blue-600 hover:text-blue-800">Edit</button>
                  <button type="button" @click="deleteProg(prog.id)" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                </div>
              </template>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
