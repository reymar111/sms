<script setup lang="ts">
defineProps<{
  athlete: {
    id: number
    name: string
    athleteProfile?: {
      photo?: string
      year_level?: string
      program?: {
        name: string
        department?: {
          name: string
        }
      }
    }
  }
  showRemove?: boolean
}>()

const emit = defineEmits<{
  remove: []
}>()
</script>

<template>
  <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white p-4">
    <div class="flex items-center gap-4">
      <img
        v-if="athlete.athleteProfile?.photo"
        :src="athlete.athleteProfile.photo"
        :alt="athlete.name"
        class="h-12 w-12 rounded-full object-cover"
      />
      <div v-else class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
        <span class="text-xs text-gray-400">No photo</span>
      </div>
      <div>
        <div class="font-medium text-gray-900">{{ athlete.name }}</div>
        <div class="text-sm text-gray-600">
          {{ athlete.athleteProfile?.year_level }} • {{ athlete.athleteProfile?.program?.department?.name }}
        </div>
      </div>
    </div>
    <button
      v-if="showRemove"
      type="button"
      @click="emit('remove')"
      class="text-red-600 hover:text-red-900"
    >
      Remove
    </button>
  </div>
</template>
