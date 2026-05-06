<script setup lang="ts">
import { ref, computed } from 'vue'
import { Link } from '@inertiajs/vue3'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }

const showingNavigationDropdown = ref(false)

const navLinks = [
  { label: 'Home', routeName: 'public.home' },
  { label: 'Schedule', routeName: 'public.schedule' },
  { label: 'Leaderboard', routeName: 'public.standings' },
  { label: 'Tally Board', routeName: 'public.tallyBoard' },
  { label: 'Teams', routeName: 'public.teams' },
]

// Helper functions for route
const getRoute = (name: string) => routeFunc(name)
const isCurrentRoute = (name: string) => routeFunc().current(name)
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Top Navbar -->
    <nav class="border-b border-gray-200 bg-white shadow-sm">
      <div class="mx-auto max-w-full px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
          <!-- LEFT: System Name -->
          <div class="shrink-0">
            <Link :href="getRoute('public.home')" class="flex items-center">
              <span class="text-xl font-bold text-gray-900">SLCB Sports</span>
            </Link>
          </div>

          <!-- CENTER: Nav Links (hidden on mobile) -->
          <div class="hidden space-x-8 sm:flex">
            <Link
              v-for="link in navLinks"
              :key="link.routeName"
              :href="getRoute(link.routeName)"
              class="inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium"
              :class="
                isCurrentRoute(link.routeName)
                  ? 'border-blue-500 text-gray-900'
                  : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'
              "
            >
              {{ link.label }}
            </Link>
          </div>

          <!-- RIGHT: Login Button (no auth) -->
          <div class="flex items-center space-x-4">
            <Link
              :href="getRoute('login')"
              class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
            >
              Login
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
            :key="link.routeName"
            :href="getRoute(link.routeName)"
            class="block border-l-4 px-4 py-2 text-base font-medium"
            :class="
              isCurrentRoute(link.routeName)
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
