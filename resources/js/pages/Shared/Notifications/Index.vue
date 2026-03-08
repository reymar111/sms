<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'
import CoachLayout from '@/Layouts/CoachLayout.vue'

export default {
  layout: (h: any, page: any) => {
    const role = page.props.auth?.user?.role
    const LayoutComponent = role === 'admin' ? AdminLayout : CoachLayout
    return h(LayoutComponent, () => page)
  },
}
</script>

<script setup lang="ts">
import { usePage, Link } from '@inertiajs/vue3'

const page = usePage()

const props = defineProps<{
  notifications: {
    data: Array<{
      id: string
      type: string
      notifiable_type: string
      notifiable_id: number
      data: {
        type: string
        message: string
        title?: string
        link?: string
      }
      read_at: string | null
      created_at: string
    }>
    links: any
    meta: any
  }
}>()

const formatTimeAgo = (date: string): string => {
  const now = new Date()
  const notificationDate = new Date(date)
  const seconds = Math.floor((now.getTime() - notificationDate.getTime()) / 1000)

  if (seconds < 60) return 'just now'
  if (seconds < 3600) return `${Math.floor(seconds / 60)} minutes ago`
  if (seconds < 86400) return `${Math.floor(seconds / 3600)} hours ago`
  return `${Math.floor(seconds / 86400)} days ago`
}

const markAsRead = async (notificationId: string) => {
  if (!notificationId) return
  try {
    await fetch(route('notifications.markRead', notificationId), {
      method: 'PUT',
    })
    window.location.reload()
  } catch (error) {
    console.error('Failed to mark notification as read:', error)
  }
}

const markAllAsRead = async () => {
  try {
    await fetch(route('notifications.markAllRead'), {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
      },
    })
    window.location.reload()
  } catch (error) {
    console.error('Failed to mark all as read:', error)
  }
}
</script>

<template>
  <div>
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Notifications</h1>
        <p class="mt-2 text-gray-600">View and manage your notifications</p>
      </div>
      <button
        v-if="props.notifications.data.some(n => !n.read_at)"
        @click="markAllAsRead"
        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
      >
        Mark All as Read
      </button>
    </div>

    <!-- Notifications List -->
    <div v-if="props.notifications.data.length > 0" class="space-y-3">
      <div
        v-for="notification in props.notifications.data"
        :key="notification.id"
        :class="[
          'rounded-lg border p-4 transition',
          notification.read_at
            ? 'border-gray-200 bg-white'
            : 'border-yellow-200 bg-yellow-50',
        ]"
      >
        <div class="flex items-start justify-between gap-4">
          <div class="flex-1">
            <!-- Icon + Content -->
            <div class="flex gap-3">
              <!-- Icon -->
              <div class="flex-shrink-0 pt-0.5">
                <svg
                  v-if="notification.data.type === 'game_scheduled'"
                  class="h-5 w-5 text-blue-600"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zm14 0H4v8h12V6z" />
                </svg>
                <svg
                  v-else-if="notification.data.type === 'score_posted'"
                  class="h-5 w-5 text-green-600"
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
                  class="h-5 w-5 text-purple-600"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path d="M2.5 3A1.5 1.5 0 001 4.5v.006c0 .564.224 1.077.591 1.449H17.5A2.5 2.5 0 0120 9.5h.006a.75.75 0 01-.75.75H.75a.75.75 0 01-.75-.75h-.006A2.5 2.5 0 002.5 7h-.909A1.5 1.5 0 012.5 3z" />
                </svg>
              </div>

              <!-- Text -->
              <div class="flex-1 min-w-0">
                <p
                  :class="[
                    'text-sm',
                    notification.read_at
                      ? 'text-gray-700'
                      : 'font-semibold text-gray-900',
                  ]"
                >
                  {{ notification.data.title || notification.data.message }}
                </p>
                <p v-if="notification.data.title && notification.data.message" class="mt-1 text-xs text-gray-600">
                  {{ notification.data.message }}
                </p>
                <p class="mt-2 text-xs text-gray-500">
                  {{ formatTimeAgo(notification.created_at) }}
                </p>
              </div>
            </div>
          </div>

          <!-- Mark Read Button -->
          <button
            v-if="!notification.read_at"
            @click="markAsRead(notification.id)"
            class="flex-shrink-0 rounded px-2 py-1 text-xs font-medium text-gray-600 hover:bg-gray-200"
          >
            Mark read
          </button>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="rounded-lg border border-gray-200 bg-gray-50 p-8 text-center">
      <p class="text-gray-600">No notifications yet</p>
    </div>

    <!-- Pagination -->
    <div v-if="props.notifications.links" class="mt-6 flex justify-center gap-2">
      <template v-for="link in props.notifications.links" :key="link.label">
        <Link
          v-if="link.url"
          :href="link.url"
          :class="[
            'rounded px-3 py-1 text-sm',
            link.active ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50',
          ]"
        >
          <span v-html="link.label" />
        </Link>
        <span
          v-else
          :class="[
            'rounded px-3 py-1 text-sm',
            link.active ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-400',
          ]"
          v-html="link.label"
        />
      </template>
    </div>
  </div>
</template>
