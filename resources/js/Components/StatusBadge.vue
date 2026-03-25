<script setup lang="ts">
defineProps<{
  status: 'pending' | 'approved' | 'rejected' | 'inactive' | 'disqualified'
}>()

const statusColors = {
  pending: 'bg-yellow-100 text-yellow-800',
  approved: 'bg-green-100 text-green-800',
  rejected: 'bg-red-100 text-red-800',
  inactive: 'bg-gray-100 text-gray-800',
  disqualified: 'bg-gray-100 text-gray-800',
}
</script>

<template>
  <span :class="['inline-flex items-center rounded-full px-3 py-1 text-xs font-medium', statusColors[status]]">
    {{ status }}
  </span>
</template>
