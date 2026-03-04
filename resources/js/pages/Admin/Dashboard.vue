<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { defineOptions } from 'vue'

defineOptions({
  layout: AdminLayout,
})
</script>

<template>
  <div>
    <h1 class="text-3xl font-bold text-gray-900">Welcome, Admin</h1>
    <p class="mt-2 text-gray-600">This is the admin dashboard. More features coming soon.</p>
  </div>
</template>
