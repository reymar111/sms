<script setup lang="ts">
import { Pie } from 'vue-chartjs'
import { Chart as ChartJS, ArcElement, Title, Tooltip, Legend } from 'chart.js'
import { computed } from 'vue'

ChartJS.register(ArcElement, Title, Tooltip, Legend)

const props = defineProps<{
  labels: string[]
  data: number[]
  title?: string
}>()

const colors = [
  'rgba(59, 130, 246, 0.8)',
  'rgba(34, 197, 94, 0.8)',
  'rgba(249, 115, 22, 0.8)',
  'rgba(239, 68, 68, 0.8)',
  'rgba(168, 85, 247, 0.8)',
  'rgba(14, 165, 233, 0.8)',
  'rgba(236, 72, 153, 0.8)',
  'rgba(251, 146, 60, 0.8)',
]

const chartData = computed(() => ({
  labels: props.labels,
  datasets: [
    {
      data: props.data,
      backgroundColor: colors.slice(0, props.data.length),
      borderColor: '#fff',
      borderWidth: 2,
    },
  ],
}))

const chartOptions = {
  responsive: true,
  maintainAspectRatio: true,
  plugins: {
    legend: {
      display: true,
      position: 'right',
    },
    title: {
      display: !!props.title,
      text: props.title,
    },
  },
}
</script>

<template>
  <div class="rounded-lg bg-white p-6 shadow">
    <Pie :data="chartData" :options="chartOptions" />
  </div>
</template>
