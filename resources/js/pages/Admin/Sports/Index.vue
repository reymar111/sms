<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'
import ConfirmModal from '@/components/ConfirmModal.vue'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  sports: Array<{
    id: number
    name: string
    description: string | null
    teams_count: number
  }>
}>()

const form = useForm({
  name: '',
  description: '',
})

const editingId = ref<number | null>(null)
const editForm = useForm({
  name: '',
  description: '',
})

const deletingId = ref<number | null>(null)
const confirmModal = ref<any>(null)

const startAdd = () => {
  editingId.value = null
  form.reset()
}

const submitAdd = () => {
  form.post(route('admin.sports.store'), {
    onSuccess: () => {
      form.reset()
    },
  })
}

const startEdit = (sport: any) => {
  editingId.value = sport.id
  editForm.name = sport.name
  editForm.description = sport.description || ''
}

const submitEdit = () => {
  editForm.put(route('admin.sports.update', editingId.value), {
    onSuccess: () => {
      editingId.value = null
    },
  })
}

const handleDelete = (id: number) => {
  deletingId.value = id
  confirmModal.value?.openModal()
}

const confirmDelete = () => {
  if (deletingId.value) {
    const form = useForm({})
    form.delete(route('admin.sports.destroy', deletingId.value), {
      onSuccess: () => {
        deletingId.value = null
      },
    })
  }
}
</script>

<template>
  <Head title="Sports" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Sports</h1>
    </div>

    <!-- Add/Edit Form -->
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h2 class="mb-4 text-lg font-semibold text-gray-900">
        {{ editingId ? 'Edit Sport' : 'Add New Sport' }}
      </h2>

      <form @submit.prevent="editingId ? submitEdit() : submitAdd()" class="space-y-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="block text-sm font-medium text-gray-700">Sport Name</label>
            <input
              :value="editingId ? editForm.name : form.name"
              @input="editingId ? (editForm.name = $event.target.value) : (form.name = $event.target.value)"
              type="text"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              placeholder="e.g., Basketball"
            />
            <div v-if="editingId ? editForm.errors.name : form.errors.name" class="mt-1 text-sm text-red-600">
              {{ editingId ? editForm.errors.name : form.errors.name }}
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <input
              :value="editingId ? editForm.description : form.description"
              @input="editingId ? (editForm.description = $event.target.value) : (form.description = $event.target.value)"
              type="text"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              placeholder="e.g., A team sport"
            />
          </div>
        </div>

        <div class="flex gap-3">
          <button
            type="submit"
            :disabled="editingId ? editForm.processing : form.processing"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          >
            {{ editingId ? 'Update Sport' : 'Add Sport' }}
          </button>
          <button
            v-if="editingId"
            type="button"
            @click="editingId = null"
            class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300"
          >
            Cancel
          </button>
        </div>
      </form>
    </div>

    <!-- Sports Table -->
    <div class="overflow-x-auto bg-white shadow sm:rounded-lg">
      <table class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Sport Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Description</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Teams</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="sport in sports" :key="sport.id" class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ sport.name }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ sport.description || '—' }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ sport.teams_count }}</td>
            <td class="px-6 py-4 text-sm">
              <div class="flex gap-3">
                <button
                  type="button"
                  @click="startEdit(sport)"
                  class="text-blue-600 hover:text-blue-900"
                >
                  Edit
                </button>
                <button
                  type="button"
                  @click="handleDelete(sport.id)"
                  class="text-red-600 hover:text-red-900"
                >
                  Delete
                </button>
              </div>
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
