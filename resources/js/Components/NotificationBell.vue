<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { usePage, router } from '@inertiajs/vue3'

const page = usePage()
const isOpen = ref(false)
const localCount = ref(0)

const notifications = computed(() => page.props.notifications)
const unreadCount = computed(() => page.props.unreadCount)

onMounted(() => {
  localCount.value = unreadCount.value

  // Poll for unread count every 30 seconds
  setInterval(async () => {
    try {
      const response = await fetch(route('notifications.unreadCount'))
      const data = await response.json()
      localCount.value = data.count
    } catch (error) {
      console.error('Failed to fetch unread count:', error)
    }
  }, 30000)
})

const handleNotificationClick = async (notification: any) => {
  // Mark as read
  await fetch(route('notifications.markRead', notification.id), {
    method: 'PUT',
  })

  // Navigate to link
  if (notification.data.link) {
    router.visit(notification.data.link)
  }

  isOpen.value = false
  localCount.value = Math.max(0, localCount.value - 1)
}

const formatTimeAgo = (date: string): string => {
  const now = new Date()
  const notificationDate = new Date(date)
  const seconds = Math.floor((now.getTime() - notificationDate.getTime()) / 1000)

  if (seconds < 60) return 'just now'
  if (seconds < 3600) return `${Math.floor(seconds / 60)} minutes ago`
  if (seconds < 86400) return `${Math.floor(seconds / 3600)} hours ago`
  return `${Math.floor(seconds / 86400)} days ago`
}
</script>

<template>
  <div class="relative">
    <!-- Bell Icon -->
    <button
      @click="isOpen = !isOpen"
      class="relative p-1 text-gray-600 hover:text-gray-900 focus:outline-none"
      aria-label="Notifications"
    >
      <svg
        class="w-6 h-6"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
        />
      </svg>

      <!-- Badge -->
      <span
        v-if="localCount > 0"
        class="absolute top-0 right-0 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-600 rounded-full"
      >
        {{ localCount }}
      </span>
    </button>

    <!-- Dropdown -->
    <div
      v-if="isOpen"
      class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg z-50"
      @click.stop
    >
      <div class="p-4 border-b">
        <h3 class="font-semibold text-gray-900">Notifications</h3>
      </div>

      <div class="max-h-96 overflow-y-auto">
        <div v-if="notifications.length === 0" class="p-4 text-center text-gray-500">
          No notifications
        </div>

        <button
          v-for="notification in notifications"
          :key="notification.id"
          @click="handleNotificationClick(notification)"
          class="w-full p-3 text-left hover:bg-gray-50 border-b transition"
        >
          <div class="flex gap-2">
            <!-- Icon based on type -->
            <div class="flex-shrink-0">
              <svg
                v-if="notification.data.type === 'game_scheduled'"
                class="w-5 h-5 text-blue-600"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zm14 0H4v8h12V6z" />
              </svg>
              <svg
                v-else-if="notification.data.type === 'score_posted'"
                class="w-5 h-5 text-green-600"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                <path
                  fill-rule="evenodd"
                  d="M4 5a2 2 0 012-2 1 1 0 000 2H2a1 1 0 00-1 1v12a1 1 0 001 1h16a1 1 0 001-1V6a1 1 0 00-1-1h-4a1 1 0 000-2h4a2 2 0 012 2v12a2 2 0 01-2 2H2a2 2 0 01-2-2V5z"
                  clip-rule="evenodd"
                />
              </svg>
              <svg
                v-else
                class="w-5 h-5 text-purple-600"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path d="M2.5 3A1.5 1.5 0 001 4.5v.006c0 .564.224 1.077.591 1.449H17.5A2.5 2.5 0 0120 9.5h.006a.75.75 0 01-.75.75H.75a.75.75 0 01-.75-.75h-.006A2.5 2.5 0 002.5 7h-.909A1.5 1.5 0 012.5 3z" />
              </svg>
            </div>

            <div class="flex-1 min-w-0">
              <p
                class="text-sm font-medium text-gray-900"
                :class="{ 'font-bold': !notification.read_at }"
              >
                {{ notification.data.title || notification.data.message }}
              </p>
              <p
                v-if="notification.data.title && notification.data.message"
                class="text-xs text-gray-600 truncate"
              >
                {{ notification.data.message }}
              </p>
              <p class="text-xs text-gray-500 mt-1">
                {{ formatTimeAgo(notification.created_at) }}
              </p>
            </div>
          </div>
        </button>
      </div>

      <div class="p-3 border-t">
        <a
          :href="route('notifications.index')"
          class="block text-center text-sm text-blue-600 hover:text-blue-800 font-medium"
        >
          View all notifications
        </a>
      </div>
    </div>
  </div>
</template>
