<script setup lang="ts">
import { ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()
const showingNavigationDropdown = ref(false)

const navLinks = [
  { label: 'Dashboard', route: 'admin.dashboard' },
  { label: 'Athletes', route: 'admin.athletes.index' },
  { label: 'Teams', route: 'admin.teams.index' },
  { label: 'Events', route: 'admin.events.index' },
  { label: 'Equipment', route: 'admin.equipment.index' },
  { label: 'Reports', route: 'admin.reports.index' },
  { label: 'Announcements', route: 'admin.announcements.index' },
  { label: 'Users', route: 'admin.users.index' },
]
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Top Navbar -->
    <nav class="border-b border-gray-200 bg-white shadow-sm">
      <div class="mx-auto max-w-full px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
          <!-- LEFT: System Name -->
          <div class="shrink-0">
            <Link :href="route('admin.dashboard')" class="flex items-center">
              <span class="text-xl font-bold text-gray-900">SLCB Sports</span>
            </Link>
          </div>

          <!-- CENTER: Nav Links (hidden on mobile) -->
          <div class="hidden space-x-8 sm:flex">
            <Link
              v-for="link in navLinks"
              :key="link.route"
              :href="route(link.route)"
              class="inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium"
              :class="
                route().current(link.route)
                  ? 'border-blue-500 text-gray-900'
                  : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'
              "
            >
              {{ link.label }}
            </Link>
          </div>

          <!-- RIGHT: User Menu -->
          <div class="flex items-center space-x-4">
            <!-- User name + role badge -->
            <div class="hidden sm:flex sm:items-center sm:space-x-3">
              <span class="text-sm font-medium text-gray-900">{{ page.props.auth.user.name }}</span>
              <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800">
                {{ page.props.auth.user.role }}
              </span>
            </div>

            <!-- Notification Bell (placeholder) -->
            <button class="relative inline-flex text-gray-500 hover:text-gray-700">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
              </svg>
            </button>

            <!-- Logout Button -->
            <Link
              :href="route('logout')"
              method="post"
              as="button"
              class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700"
            >
              Logout
            </Link>

            <!-- Hamburger (mobile) -->
            <button
              @click="showingNavigationDropdown = !showingNavigationDropdown"
              class="inline-flex sm:hidden items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500"
            >
              <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path
                  :class="showingNavigationDropdown ? 'hidden' : 'inline-flex'"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 6h16M4 12h16M4 18h16"
                />
                <path
                  :class="showingNavigationDropdown ? 'inline-flex' : 'hidden'"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M6 18L18 6M6 6l12 12"
                />
              </svg>
            </button>
          </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div v-if="showingNavigationDropdown" class="space-y-1 border-t border-gray-200 pb-3 pt-2 sm:hidden">
          <Link
            v-for="link in navLinks"
            :key="link.route"
            :href="route(link.route)"
            class="block border-l-4 px-4 py-2 text-base font-medium"
            :class="
              route().current(link.route)
                ? 'border-blue-500 bg-blue-50 text-blue-700'
                : 'border-transparent text-gray-600 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-800'
            "
          >
            {{ link.label }}
          </Link>
        </div>
      </div>
    </nav>

    <!-- Page Content -->
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
      <slot />
    </main>
  </div>
</template>
