<script setup lang="ts">
import AthleteLayout from '@/Layouts/AthleteLayout.vue'
import { defineOptions } from 'vue'

defineOptions({
  layout: AthleteLayout,
})
</script>

<template>
  <div>
    <h1 class="text-3xl font-bold text-gray-900">Welcome, Athlete</h1>
    <p class="mt-2 text-gray-600">This is the athlete dashboard. More features coming soon.</p>
  </div>
</template>
