<script setup lang="ts">
import { ref, computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

// Access Ziggy route helper
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string) => routeFunc(name)

const page = usePage()
const showingNavigationDropdown = ref(false)
const showSettingsDropdown = ref(false)

const flashSuccess = computed(() => (page.props.flash as any)?.success)
const flashError = computed(() => (page.props.flash as any)?.error)

const navLinks = [
  { label: 'Dashboard', route: 'admin.dashboard' },
  { label: 'Games', route: 'admin.games.index' },
  { label: 'Leaderboard', route: 'admin.leaderboard.index' },
  { label: 'Announcements', route: 'admin.announcements.index' },
  { label: 'Reports', route: 'admin.reports.index' },
  { label: 'Teams', route: 'admin.teams.index' },
  { label: 'Equipment', route: 'admin.equipment.index' },
]

const settingsDropdown = [
  { label: 'School Years', route: 'admin.school-years.index' },
  { label: 'Athletes', route: 'admin.athletes.index' },
  { label: 'Departments', route: 'admin.departments.index' },
  { label: 'Programs', route: 'admin.programs.index' },
  { label: 'Sports', route: 'admin.sports.index' },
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
            <!-- Regular links -->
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

            <!-- Settings Dropdown -->
            <div class="relative">
              <button
                @click="showSettingsDropdown = !showSettingsDropdown"
                class="inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700"
              >
                Settings
                <svg
                  class="ml-1 h-4 w-4 transition-transform"
                  :class="showSettingsDropdown ? 'rotate-180' : ''"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
              </button>

              <!-- Dropdown Menu -->
              <div
                v-if="showSettingsDropdown"
                class="absolute left-0 mt-0 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50"
              >
                <Link
                  v-for="item in settingsDropdown"
                  :key="item.route"
                  :href="route(item.route)"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 first:rounded-t-md last:rounded-b-md"
                  :class="
                    route().current(item.route)
                      ? 'bg-blue-50 text-blue-700'
                      : ''
                  "
                  @click="showSettingsDropdown = false"
                >
                  {{ item.label }}
                </Link>
              </div>
            </div>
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
          <!-- Regular links -->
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

          <!-- Settings Dropdown (Mobile) -->
          <div class="border-l-4 border-transparent">
            <button
              @click="showSettingsDropdown = !showSettingsDropdown"
              class="w-full text-left px-4 py-2 text-base font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-800 flex items-center justify-between"
            >
              Settings
              <svg
                class="h-4 w-4 transition-transform"
                :class="showSettingsDropdown ? 'rotate-180' : ''"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
              </svg>
            </button>

            <!-- Dropdown Items (Mobile) -->
            <div v-if="showSettingsDropdown" class="bg-gray-50">
              <Link
                v-for="item in settingsDropdown"
                :key="item.route"
                :href="route(item.route)"
                class="block px-4 py-2 text-base font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-800 pl-8"
                :class="
                  route().current(item.route)
                    ? 'bg-blue-50 text-blue-700'
                    : ''
                "
                @click="showSettingsDropdown = false"
              >
                {{ item.label }}
              </Link>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Flash Messages -->
    <div v-if="flashSuccess || flashError" class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
      <div v-if="flashSuccess" class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
        {{ flashSuccess }}
      </div>
      <div v-if="flashError" class="rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
        {{ flashError }}
      </div>
    </div>

    <!-- Page Content -->
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
      <slot />
    </main>
  </div>
</template>
