<script lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue'

export default {
  layout: AdminLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { computed } from 'vue'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const formatDateTime = (dateString: string): string => {
  if (!dateString) return ''
  const match = dateString.match(/(\d{4})-(\d{2})-(\d{2})\s+(\d{2}):(\d{2})/)
  if (match) {
    return `${match[1]}-${match[2]}-${match[3]}T${match[4]}:${match[5]}`
  }
  const date = new Date(dateString)
  if (!isNaN(date.getTime())) {
    const year = date.getFullYear()
    const month = String(date.getMonth() + 1).padStart(2, '0')
    const day = String(date.getDate()).padStart(2, '0')
    const hours = String(date.getHours()).padStart(2, '0')
    const minutes = String(date.getMinutes()).padStart(2, '0')
    return `${year}-${month}-${day}T${hours}:${minutes}`
  }
  return ''
}

const props = defineProps<{
  game?: {
    id: number
    name: string
    sport_id: number
    event_type: string
    start_date: string
    end_date: string
    venue: string
  }
  sports: Array<{ id: number; name: string; format?: string }>
  teams?: Array<any>
  departments?: Array<any>
}>()

const selectedSport = computed(() => {
  if (!props.sports) return null
  return props.sports.find((s: any) => s.id === Number(form.sport_id)) || null
})

const selectedFormat = computed(() => selectedSport.value?.format || 'double_elimination')

const formatLabel = computed(() =>
  selectedFormat.value === 'single_elimination' ? 'Single Elimination' : 'Double Elimination'
)

const formatDescription = computed(() =>
  selectedFormat.value === 'single_elimination'
    ? '4 teams · 3 matches: 2 semifinals + 1 final'
    : '4 teams · up to 7 matches: winners + losers brackets + grand final'
)

const isEditing = !!props.game

const form = useForm({
  name: props.game?.name || '',
  sport_id: props.game?.sport_id ? Number(props.game.sport_id) : '',
  event_type: props.game?.event_type || 'intrams',
  start_date: formatDateTime(props.game?.start_date || ''),
  end_date: formatDateTime(props.game?.end_date || ''),
  venue: props.game?.venue || '',
  teams: [null, null, null, null] as (number | null)[],
})

// Filter teams by selected sport, grouped by department
const teamsForSport = computed(() => {
  if (!form.sport_id || !props.teams) return []
  return props.teams.filter((team: any) => team.sport_id === form.sport_id)
})

// Group teams by department for display
const teamsByDepartment = computed(() => {
  if (!props.departments) return []
  return props.departments.map((dept: any) => ({
    ...dept,
    teams: teamsForSport.value.filter((t: any) => t.department_id === dept.id),
  })).filter((d: any) => d.teams.length > 0)
})

const isFormValid = computed(() => {
  const selected = form.teams.filter((t: number | null) => t !== null)
  const unique = new Set(selected)
  return selected.length === 4 && unique.size === 4
})

const submit = () => {
  if (isEditing) {
    form.put(route('admin.games.update', props.game!.id))
  } else {
    form.post(route('admin.games.store'))
  }
}
</script>

<template>
  <Head :title="isEditing ? 'Edit Game' : 'Create Game'" />

  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold text-gray-900">
        {{ isEditing ? 'Edit Game' : 'Create Game' }}
      </h1>
      <Link :href="route('admin.games.index')" class="text-blue-600 hover:text-blue-900">
        ← Back
      </Link>
    </div>

    <div class="bg-white p-6 shadow sm:rounded-lg">
      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Game Name</label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          />
          <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
        </div>

        <!-- Event Type -->
        <div>
          <label class="block text-sm font-medium text-gray-700">Event Type</label>
          <div class="mt-2 flex gap-6">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="radio" v-model="form.event_type" value="intrams" class="text-blue-600" />
              <span class="text-sm text-gray-700">Intrams</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="radio" v-model="form.event_type" value="sportsfest" class="text-blue-600" />
              <span class="text-sm text-gray-700">Sportsfest</span>
            </label>
          </div>
          <div v-if="form.errors.event_type" class="mt-1 text-sm text-red-600">{{ form.errors.event_type }}</div>
        </div>

        <div>
          <label for="sport_id" class="block text-sm font-medium text-gray-700">Sport</label>
          <select
            id="sport_id"
            v-model.number="form.sport_id"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          >
            <option value="">Select a sport</option>
            <option v-for="sport in sports" :key="sport.id" :value="sport.id">
              {{ sport.name }}
            </option>
          </select>
          <div v-if="form.errors.sport_id" class="mt-1 text-sm text-red-600">{{ form.errors.sport_id }}</div>
        </div>

        <!-- Teams Selection (4 teams, one per slot, grouped by department) -->
        <div v-if="!isEditing && form.sport_id" class="space-y-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
          <div class="flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-900">Select 4 Teams ({{ formatLabel }})</h3>
            <span
              class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
              :class="selectedFormat === 'single_elimination' ? 'bg-amber-100 text-amber-800' : 'bg-purple-100 text-purple-800'"
            >
              {{ formatLabel }}
            </span>
          </div>
          <p class="text-xs text-gray-500">{{ formatDescription }}</p>
          <p class="text-xs text-gray-500">Select one team per slot. Ideally one team per department.</p>

          <div v-if="teamsForSport.length === 0" class="text-sm text-red-600">
            No teams found for the selected sport. Create teams first.
          </div>

          <div v-else class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div v-for="(_, index) in 4" :key="index">
              <label class="block text-sm font-medium text-gray-700">
                Team {{ index + 1 }}
                <span v-if="teamsByDepartment[index]" class="ml-1 text-xs text-gray-500">
                  ({{ teamsByDepartment[index]?.name }})
                </span>
              </label>
              <select
                v-model.number="form.teams[index]"
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              >
                <option :value="null">Select a team</option>
                <optgroup
                  v-for="dept in teamsByDepartment"
                  :key="dept.id"
                  :label="dept.name"
                >
                  <option
                    v-for="team in dept.teams"
                    :key="team.id"
                    :value="team.id"
                    :disabled="form.teams.includes(team.id) && form.teams[index] !== team.id"
                  >
                    {{ team.name }}
                  </option>
                </optgroup>
              </select>
            </div>
          </div>

          <p v-if="!isFormValid && form.teams.some(t => t !== null)" class="text-sm text-red-600">
            Please select 4 different teams.
          </p>
          <div v-if="form.errors.teams" class="mt-1 text-sm text-red-600">{{ form.errors.teams }}</div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date & Time</label>
            <input
              id="start_date"
              v-model="form.start_date"
              type="datetime-local"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              required
            />
            <div v-if="form.errors.start_date" class="mt-1 text-sm text-red-600">{{ form.errors.start_date }}</div>
          </div>
          <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date & Time</label>
            <input
              id="end_date"
              v-model="form.end_date"
              type="datetime-local"
              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
              required
            />
            <div v-if="form.errors.end_date" class="mt-1 text-sm text-red-600">{{ form.errors.end_date }}</div>
          </div>
        </div>

        <div>
          <label for="venue" class="block text-sm font-medium text-gray-700">Venue</label>
          <input
            id="venue"
            v-model="form.venue"
            type="text"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2"
            required
          />
          <div v-if="form.errors.venue" class="mt-1 text-sm text-red-600">{{ form.errors.venue }}</div>
        </div>

        <div class="flex gap-3 pt-4">
          <button
            type="submit"
            :disabled="form.processing || (!isEditing && !isFormValid)"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          >
            {{ form.processing ? 'Saving...' : isEditing ? 'Update Game' : 'Create Game' }}
          </button>
          <Link :href="route('admin.games.index')" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">
            Cancel
          </Link>
        </div>
      </form>
    </div>
  </div>
</template>
