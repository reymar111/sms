<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  sports: Array<{
    id: number
    name: string
    description: string | null
    format: 'single_elimination' | 'double_elimination'
    teams_count: number
  }>
}>()

const addForm = useForm({
  name: '',
  description: '',
  format: 'double_elimination',
})

const editingId = ref<number | null>(null)
const editForm = useForm({
  name: '',
  description: '',
  format: 'double_elimination',
})

const deletingId = ref<number | null>(null)
const confirmModal = ref<any>(null)

const startEdit = (sport: { id: number; name: string; description: string | null; format: string }) => {
  editingId.value = sport.id
  editForm.name = sport.name
  editForm.description = sport.description || ''
  editForm.format = sport.format
}

const cancelEdit = () => {
  editingId.value = null
  editForm.reset()
}

const submitAdd = () => {
  addForm.post(route('admin.sports.store'), {
    onSuccess: () => addForm.reset(),
  })
}

const submitEdit = (id: number) => {
  editForm.put(route('admin.sports.update', id), {
    onSuccess: () => cancelEdit(),
  })
}

const handleDelete = (id: number) => {
  deletingId.value = id
  confirmModal.value?.openModal()
}

const confirmDelete = () => {
  if (deletingId.value) {
    router.delete(route('admin.sports.destroy', deletingId.value), {
      onSuccess: () => {
        deletingId.value = null
      },
    })
  }
}

const formatLabel = (format: string) => {
  return format === 'single_elimination' ? 'Single Elimination' : 'Double Elimination'
}
</script>

<template>
  <Head title="Sports" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Sports</h1>
    </div>

    <!-- Add Sport Form -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">Add Sport</h2>
      <form @submit.prevent="submitAdd" class="space-y-4">
        <div class="flex gap-3">
          <input
            v-model="addForm.name"
            type="text"
            placeholder="Sport name"
            class="flex-1 rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
            required
          />
          <input
            v-model="addForm.description"
            type="text"
            placeholder="Description (optional)"
            class="flex-1 rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
          />
        </div>
        <div class="flex items-center gap-6">
          <span class="text-sm font-medium text-gray-700">Tournament Format:</span>
          <label class="flex items-center gap-2 text-sm text-gray-700">
            <input type="radio" v-model="addForm.format" value="double_elimination" class="text-blue-600 focus:ring-blue-500" />
            Double Elimination (default)
          </label>
          <label class="flex items-center gap-2 text-sm text-gray-700">
            <input type="radio" v-model="addForm.format" value="single_elimination" class="text-blue-600 focus:ring-blue-500" />
            Single Elimination
          </label>
          <button
            type="submit"
            :disabled="addForm.processing"
            class="ml-auto rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          >
            Add Sport
          </button>
        </div>
      </form>
      <div v-if="addForm.errors.name" class="mt-2 text-sm text-red-600">{{ addForm.errors.name }}</div>
      <div v-if="addForm.errors.format" class="mt-2 text-sm text-red-600">{{ addForm.errors.format }}</div>
    </div>

    <!-- Sports Table -->
    <div class="bg-white shadow sm:rounded-lg">
      <div v-if="sports.length === 0" class="px-6 py-12 text-center text-sm text-gray-500">
        No sports yet. Add one above.
      </div>
      <table v-else class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Sport Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Description</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Format</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Teams</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="sport in sports" :key="sport.id" class="hover:bg-gray-50">
            <td class="px-6 py-4">
              <template v-if="editingId === sport.id">
                <input
                  v-model="editForm.name"
                  type="text"
                  class="w-full rounded-md border border-gray-300 px-3 py-1.5 focus:border-blue-500 focus:outline-none"
                />
                <div v-if="editForm.errors.name" class="mt-1 text-sm text-red-600">{{ editForm.errors.name }}</div>
              </template>
              <span v-else class="text-sm font-medium text-gray-900">{{ sport.name }}</span>
            </td>
            <td class="px-6 py-4">
              <template v-if="editingId === sport.id">
                <input
                  v-model="editForm.description"
                  type="text"
                  class="w-full rounded-md border border-gray-300 px-3 py-1.5 focus:border-blue-500 focus:outline-none"
                />
              </template>
              <span v-else class="text-sm text-gray-600">{{ sport.description || '—' }}</span>
            </td>
            <td class="px-6 py-4">
              <template v-if="editingId === sport.id">
                <select
                  v-model="editForm.format"
                  class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:border-blue-500 focus:outline-none"
                >
                  <option value="double_elimination">Double Elimination</option>
                  <option value="single_elimination">Single Elimination</option>
                </select>
              </template>
              <span
                v-else
                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                :class="
                  sport.format === 'double_elimination'
                    ? 'bg-purple-100 text-purple-800'
                    : 'bg-amber-100 text-amber-800'
                "
              >
                {{ formatLabel(sport.format) }}
              </span>
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ sport.teams_count }}</td>
            <td class="px-6 py-4">
              <template v-if="editingId === sport.id">
                <div class="flex gap-2">
                  <button
                    type="button"
                    @click="submitEdit(sport.id)"
                    :disabled="editForm.processing"
                    class="text-sm font-medium text-green-600 hover:text-green-800 disabled:opacity-50"
                  >Save</button>
                  <button type="button" @click="cancelEdit" class="text-sm text-gray-500 hover:text-gray-700">Cancel</button>
                </div>
              </template>
              <template v-else>
                <div class="flex gap-3">
                  <button type="button" @click="startEdit(sport)" class="text-sm text-blue-600 hover:text-blue-800">Edit</button>
                  <button
                    type="button"
                    @click="handleDelete(sport.id)"
                    class="text-sm text-red-600 hover:text-red-800"
                    :title="sport.teams_count > 0 ? 'Has teams — delete teams first' : 'Delete'"
                  >Delete</button>
                </div>
              </template>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      ref="confirmModal"
      title="Delete Sport"
      message="Are you sure you want to delete this sport?"
      confirm-label="Delete"
      confirm-button-class="bg-red-600 hover:bg-red-700"
      @confirmed="confirmDelete"
    />
  </div>
</template>
