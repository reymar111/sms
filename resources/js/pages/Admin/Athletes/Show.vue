<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StatusBadge from '@/Components/StatusBadge.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { ref } from 'vue'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

defineOptions({
  layout: AdminLayout,
})

const props = defineProps<{
  athlete: {
    id: number
    name: string
    email: string
    athlete_profile: {
      id: number
      year_level: string
      photo: string
      status: string
      sport: { id: number; name: string } | null
      program: { id: number; name: string; department: { id: number; name: string } } | null
    }
  }
}>()

const confirmModal = ref<any>(null)
const selectedAction = ref<string>('')

const handleAction = (action: string) => {
  selectedAction.value = action
  confirmModal.value?.openModal()
}

const confirmAction = () => {
  if (selectedAction.value === 'approve') {
    router.post(route('admin.athletes.approve', props.athlete.id))
  } else if (selectedAction.value === 'reject') {
    router.post(route('admin.athletes.reject', props.athlete.id))
  } else if (selectedAction.value === 'deactivate') {
    router.delete(route('admin.athletes.destroy', props.athlete.id))
  }
}
</script>

<template>
  <Head :title="`${athlete.name} - Athlete`" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <Link :href="route('admin.athletes.index')" class="text-blue-600 hover:text-blue-900">← Back</Link>
        <h1 class="text-3xl font-bold text-gray-900">{{ athlete.name }}</h1>
      </div>
    </div>

    <!-- Profile Card -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
      <!-- Left: Photo -->
      <div class="lg:col-span-1">
        <div class="bg-white p-6 shadow sm:rounded-lg">
          <img
            v-if="athlete.athlete_profile.photo"
            :src="athlete.athlete_profile.photo"
            :alt="athlete.name"
            class="h-64 w-full rounded-lg object-cover"
          />
          <div v-else class="flex h-64 items-center justify-center rounded-lg bg-gray-100">
            <span class="text-gray-400">No photo</span>
          </div>
        </div>
      </div>

      <!-- Right: Details -->
      <div class="lg:col-span-2 space-y-6">
        <div class="bg-white p-6 shadow sm:rounded-lg">
          <h2 class="mb-4 text-xl font-semibold text-gray-900">Profile Information</h2>
          <dl class="space-y-4">
            <div>
              <dt class="text-sm font-medium text-gray-500">Email</dt>
              <dd class="text-base text-gray-900">{{ athlete.email }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Department</dt>
              <dd class="text-base text-gray-900">{{ athlete.athlete_profile.program?.department?.name ?? '—' }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Program</dt>
              <dd class="text-base text-gray-900">{{ athlete.athlete_profile.program?.name ?? '—' }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Year Level</dt>
              <dd class="text-base text-gray-900">{{ athlete.athlete_profile.year_level }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Sport</dt>
              <dd class="text-base text-gray-900">{{ athlete.athlete_profile.sport?.name ?? '—' }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Status</dt>
              <dd class="text-base">
                <StatusBadge :status="athlete.athlete_profile.status" />
              </dd>
            </div>
          </dl>
        </div>

        <!-- Actions -->
        <div class="bg-white p-6 shadow sm:rounded-lg">
          <h2 class="mb-4 text-xl font-semibold text-gray-900">Actions</h2>
          <div class="flex gap-3">
            <button
              v-if="athlete.athlete_profile.status === 'pending'"
              type="button"
              @click="handleAction('approve')"
              class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700"
            >
              Approve
            </button>
            <button
              v-if="athlete.athlete_profile.status === 'pending'"
              type="button"
              @click="handleAction('reject')"
              class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700"
            >
              Reject
            </button>
            <button
              v-if="athlete.athlete_profile.status !== 'inactive'"
              type="button"
              @click="handleAction('deactivate')"
              class="rounded-md bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700"
            >
              Deactivate
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      ref="confirmModal"
      :title="`${selectedAction === 'approve' ? 'Approve' : selectedAction === 'reject' ? 'Reject' : 'Deactivate'} Athlete`"
      :message="`Are you sure you want to ${selectedAction} ${athlete.name}?`"
      :confirm-label="selectedAction === 'approve' ? 'Approve' : selectedAction === 'reject' ? 'Reject' : 'Deactivate'"
      :confirm-button-class="selectedAction === 'approve' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700'"
      @confirmed="confirmAction"
    />
  </div>
</template>
