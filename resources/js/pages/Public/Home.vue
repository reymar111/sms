<script lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue'

export default {
  layout: PublicLayout,
}
</script>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import EventCard from '@/Components/Events/EventCard.vue'
import AnnouncementCard from '@/Components/AnnouncementCard.vue'
import PublicStatsBar from '@/Components/PublicStatsBar.vue'


// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string) => routeFunc(name)

defineProps<{
  latestAnnouncements: Array<{
    id: number
    title: string
    body: string
    published_at: string
  }>
  ongoingEvents: Array<{
    id: number
    name: string
    format: string
    formatted_start_date: string
    formatted_end_date: string
    end_date: string
    status: string
    sport: {
      id: number
      name: string
    }
    standings: Array<{
      id: number
      team: {
        id: number
        name: string
      }
    }>
  }>
  stats: {
    totalAthletes: number
    totalTeams: number
    activeEvents: number
  }
}>()
</script>

<template>
  <div>
    <Head title="Home" />

    <!-- Hero Section -->
    <div class="mb-12 bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-16 text-white sm:px-8 lg:px-12">
      <div class="mx-auto max-w-3xl text-center">
        <h1 class="text-4xl font-bold">SLCB Sports Management System</h1>
        <p class="mt-4 text-lg text-blue-100">
          Discover Saint Louis College of Bulanao's athletic programs, schedules, standings, and more.
        </p>
        <Link
          :href="route('public.schedule')"
          class="mt-8 inline-block rounded-lg bg-white px-6 py-3 font-semibold text-blue-600 hover:bg-gray-100"
        >
          View Schedule
        </Link>
      </div>
    </div>

    <!-- Two Column Section: Ongoing Events & Latest Announcements -->
    <div class="mb-12 grid gap-12 lg:grid-cols-2">
      <!-- Ongoing Events Column -->
      <div>
        <h2 class="mb-6 text-2xl font-bold text-gray-900">Ongoing Events</h2>
        <div v-if="ongoingEvents.length > 0" class="space-y-4">
          <EventCard v-for="event in ongoingEvents" :key="event.id" :event="event" />
        </div>
        <div v-else class="rounded-lg bg-gray-50 p-8 text-center text-gray-600">
          <p>No events currently ongoing</p>
        </div>
      </div>

      <!-- Latest Announcements Column -->
      <div>
        <h2 class="mb-6 text-2xl font-bold text-gray-900">Latest Announcements</h2>
        <div v-if="latestAnnouncements.length > 0" class="space-y-4">
          <AnnouncementCard
            v-for="announcement in latestAnnouncements"
            :key="announcement.id"
            :title="announcement.title"
            :body="announcement.body"
            :date="announcement.published_at"
          />
        </div>
        <div v-else class="rounded-lg bg-gray-50 p-8 text-center text-gray-600">
          <p>No announcements at this time</p>
        </div>
      </div>
    </div>

    <!-- Stats Bar -->
    <PublicStatsBar
      :total-athletes="stats.totalAthletes"
      :total-teams="stats.totalTeams"
      :active-events="stats.activeEvents"
    />
  </div>
</template>
