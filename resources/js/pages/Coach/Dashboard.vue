<script setup lang="ts">
import CoachLayout from '@/Layouts/CoachLayout.vue'
import { defineOptions } from 'vue'

defineOptions({
  layout: CoachLayout,
})
</script>

<template>
  <div>
    <h1 class="text-3xl font-bold text-gray-900">Welcome, Coach</h1>
    <p class="mt-2 text-gray-600">This is the coach dashboard. More features coming soon.</p>
  </div>
</template>
