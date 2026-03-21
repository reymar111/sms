<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import ConditionBadge from '@/components/ConditionBadge.vue'
import SportBadge from '@/components/SportBadge.vue'
import ConfirmModal from '@/components/ConfirmModal.vue'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)


const props = defineProps<{
  equipment: {
    data: Array<any>
    links: any
  }
  sports: Array<any>
  schoolYears: Array<any>
  activeSchoolYear: any
  filters: {
    name: string
    sport_id: string
    condition: string
    school_year_id: string
  }
}>()

const confirmModal = ref<any>(null)
const selectedEquipmentId = ref<number | null>(null)

let filters = { ...props.filters }

const updateFilter = () => {
  router.get(route('admin.equipment.index'), {
    name: filters.name,
    sport_id: filters.sport_id,
    condition: filters.condition,
    school_year_id: filters.school_year_id,
  })
}

const handleDelete = (equipmentId: number) => {
  selectedEquipmentId.value = equipmentId
  confirmModal.value?.openModal()
}

const confirmDelete = () => {
  if (selectedEquipmentId.value) {
    router.delete(route('admin.equipment.destroy', selectedEquipmentId.value), {
      onSuccess: () => {
        selectedEquipmentId.value = null
      },
    })
  }
}

const truncate = (text: string | null, length: number) => {
  if (!text) return ''
  return text.length > length ? text.substring(0, length) + '...' : text
}
</script>

<template>
  <Head title="Equipment" />

  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Equipment</h1>
      <Link :href="route('admin.equipment.create')" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
        Add Equipment
      </Link>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 shadow sm:rounded-lg">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">School Year</label>
          <select v-model="filters.school_year_id" @change="updateFilter" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2">
            <option value="">All Years</option>
            <option v-for="year in schoolYears" :key="year.id" :value="year.id">
              {{ year.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Search by Name</label>
          <input
            v-model="filters.name"
            type="text"
            placeholder="Search..."
            @input="updateFilter"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Sport</label>
          <select v-model="filters.sport_id" @change="updateFilter" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2">
            <option value="">All Sports</option>
            <option value="">General / All Sports</option>
            <option v-for="sport in sports" :key="sport.id" :value="sport.id">
              {{ sport.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Condition</label>
          <select v-model="filters.condition" @change="updateFilter" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2">
            <option value="">All Conditions</option>
            <option value="good">Good</option>
            <option value="fair">Fair</option>
            <option value="damaged">Damaged</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Equipment Table -->
    <div class="overflow-x-auto bg-white shadow sm:rounded-lg">
      <table class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Sport</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Quantity</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Condition</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Description</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="item in equipment.data" :key="item.id" class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ item.name }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">
              <span v-if="item.sport">
                <SportBadge :name="item.sport.name" />
              </span>
              <span v-else class="text-gray-500">General</span>
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ item.quantity }}</td>
            <td class="px-6 py-4 text-sm">
              <ConditionBadge :condition="item.condition" />
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ truncate(item.description, 60) }}</td>
            <td class="px-6 py-4 text-sm">
              <div class="flex gap-2">
                <Link :href="route('admin.equipment.edit', item.id)" class="text-blue-600 hover:text-blue-900">
                  Edit
                </Link>
                <button
                  type="button"
                  @click="handleDelete(item.id)"
                  class="text-red-600 hover:text-red-900"
                >
                  Delete
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="equipment.data.length === 0" class="py-12 text-center text-gray-500">
        No equipment found. <Link :href="route('admin.equipment.create')" class="text-blue-600 hover:text-blue-900">Add one</Link>
      </div>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between">
      <div class="text-sm text-gray-600">
        Showing {{ equipment.data.length }} of results
      </div>
      <div class="flex gap-2">
        <template v-for="link in equipment.links" :key="link.label">
          <Link
            v-if="link.url"
            :href="link.url"
            :class="['px-3 py-1 rounded text-sm', link.active ? 'bg-blue-600 text-white' : 'text-blue-600 hover:bg-gray-100']"
          ><span v-html="link.label" /></Link>
          <span
            v-else
            class="px-3 py-1 rounded text-sm text-gray-400 cursor-not-allowed"
            v-html="link.label"
          />
        </template>
      </div>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      ref="confirmModal"
      title="Delete Equipment"
      message="Are you sure you want to delete this equipment?"
      confirm-label="Delete"
      confirm-button-class="bg-red-600 hover:bg-red-700"
      @confirmed="confirmDelete"
    />
  </div>
</template>
