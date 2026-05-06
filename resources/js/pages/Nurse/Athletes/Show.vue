<script lang="ts">
import NurseLayout from '@/Layouts/NurseLayout.vue'

export default {
  layout: NurseLayout,
}
</script>

<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3'

const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

const props = defineProps<{
  athlete: {
    id: number
    name: string
    photo_url: string | null
    year_level: string
    program: {
      id: number
      name: string
      department: { id: number; name: string } | null
    } | null
    sports: Array<{ id: number; name: string }>
  }
  record: {
    id: number
    blood_type: string
    height_cm: string | null
    weight_kg: string | null
    allergies: string | null
    medical_conditions: string | null
    emergency_contact_name: string | null
    emergency_contact_phone: string | null
    clearance_status: string
    clearance_notes: string | null
    last_checkup_at: string | null
    updated_at: string | null
    nurse_name: string | null
    documents: Array<{
      id: number
      label: string
      file_url: string | null
      mime_type: string
      file_size: number
      created_at: string
    }>
  }
}>()

const form = useForm({
  blood_type: props.record.blood_type,
  height_cm: props.record.height_cm,
  weight_kg: props.record.weight_kg,
  allergies: props.record.allergies,
  medical_conditions: props.record.medical_conditions,
  emergency_contact_name: props.record.emergency_contact_name,
  emergency_contact_phone: props.record.emergency_contact_phone,
  clearance_status: props.record.clearance_status,
  clearance_notes: props.record.clearance_notes,
  last_checkup_at: props.record.last_checkup_at,
})

const submit = () => {
  form.put(route('nurse.medical-records.update', props.athlete.id))
}

const docForm = useForm({
  label: '',
  document: null as File | null,
})

const onFileChange = (e: Event) => {
  const target = e.target as HTMLInputElement
  if (target.files && target.files.length > 0) {
    docForm.document = target.files[0]
  }
}

const submitDoc = () => {
  docForm.post(route('nurse.medical-records.documents.store', props.athlete.id), {
    forceFormData: true,
    onSuccess: () => docForm.reset(),
  })
}

const deleteDoc = (docId: number) => {
  if (confirm('Delete this document? This cannot be undone.')) {
    router.delete(route('nurse.medical-records.documents.destroy', docId))
  }
}

const formatBytes = (bytes: number): string => {
  if (bytes < 1024) return `${bytes} B`
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`
  return `${(bytes / (1024 * 1024)).toFixed(2)} MB`
}
</script>

<template>
  <Head :title="athlete.name" />

  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <img
          v-if="athlete.photo_url"
          :src="athlete.photo_url"
          :alt="athlete.name"
          class="h-16 w-16 rounded-full object-cover"
        />
        <div v-else class="flex h-16 w-16 items-center justify-center rounded-full bg-teal-100 text-2xl font-bold text-teal-700">
          {{ athlete.name.charAt(0) }}
        </div>
        <div>
          <h1 class="text-2xl font-bold text-gray-900">{{ athlete.name }}</h1>
          <p class="text-sm text-gray-600">
            {{ athlete.year_level }}
            <span v-if="athlete.program"> · {{ athlete.program.name }}</span>
            <span v-if="athlete.program?.department"> · {{ athlete.program.department.name }}</span>
          </p>
          <p v-if="athlete.sports.length > 0" class="text-xs text-gray-500">
            Sports: {{ athlete.sports.map(s => s.name).join(', ') }}
          </p>
        </div>
      </div>
      <Link :href="route('nurse.athletes.index')" class="text-sm text-teal-600 hover:text-teal-800">
        ← Back to Athletes
      </Link>
    </div>

    <!-- Medical Record Form -->
    <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
      <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">Medical Profile</h2>
        <p v-if="record.updated_at" class="text-xs text-gray-500">
          Last updated {{ record.updated_at }} <span v-if="record.nurse_name">by {{ record.nurse_name }}</span>
        </p>
      </div>

      <!-- Vitals -->
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
          <label class="block text-sm font-medium text-gray-700">Blood Type</label>
          <select
            v-model="form.blood_type"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
          >
            <option value="unknown">Unknown</option>
            <option v-for="bt in ['A+','A-','B+','B-','AB+','AB-','O+','O-']" :key="bt" :value="bt">{{ bt }}</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Height (cm)</label>
          <input
            v-model="form.height_cm"
            type="number"
            step="0.1"
            min="0"
            max="300"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Weight (kg)</label>
          <input
            v-model="form.weight_kg"
            type="number"
            step="0.1"
            min="0"
            max="500"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
          />
        </div>
      </div>

      <!-- Allergies & Conditions -->
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label class="block text-sm font-medium text-gray-700">Allergies</label>
          <textarea
            v-model="form.allergies"
            rows="3"
            placeholder="Known allergies (e.g., penicillin, peanuts)"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Medical Conditions</label>
          <textarea
            v-model="form.medical_conditions"
            rows="3"
            placeholder="Asthma, diabetes, etc."
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
          />
        </div>
      </div>

      <!-- Emergency Contact -->
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label class="block text-sm font-medium text-gray-700">Emergency Contact Name</label>
          <input
            v-model="form.emergency_contact_name"
            type="text"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Emergency Contact Phone</label>
          <input
            v-model="form.emergency_contact_phone"
            type="text"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
          />
        </div>
      </div>

      <!-- Clearance -->
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label class="block text-sm font-medium text-gray-700">Clearance Status</label>
          <select
            v-model="form.clearance_status"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
          >
            <option value="pending">Pending</option>
            <option value="cleared">Cleared to compete</option>
            <option value="restricted">Restricted</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Last Checkup Date</label>
          <input
            v-model="form.last_checkup_at"
            type="date"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
          />
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Clearance Notes</label>
        <textarea
          v-model="form.clearance_notes"
          rows="2"
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
        />
      </div>

      <div v-if="Object.keys(form.errors).length > 0" class="rounded-md bg-red-50 p-3 text-sm text-red-700">
        <p v-for="(err, key) in form.errors" :key="key">{{ err }}</p>
      </div>

      <div class="flex justify-end">
        <button
          type="submit"
          :disabled="form.processing"
          class="rounded-md bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700 disabled:opacity-50"
        >
          {{ form.processing ? 'Saving...' : 'Save Medical Record' }}
        </button>
      </div>
    </form>

    <!-- Document Upload -->
    <div class="space-y-4 rounded-lg bg-white p-6 shadow">
      <h2 class="text-lg font-semibold text-gray-900">Documents</h2>

      <form @submit.prevent="submitDoc" class="flex flex-col gap-3 rounded-md border border-gray-200 bg-gray-50 p-4 sm:flex-row sm:items-end">
        <div class="flex-1">
          <label class="block text-sm font-medium text-gray-700">Label</label>
          <input
            v-model="docForm.label"
            type="text"
            placeholder="e.g., Medical Certificate 2026"
            required
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
          />
        </div>
        <div class="flex-1">
          <label class="block text-sm font-medium text-gray-700">File (PDF/JPG/PNG, max 5MB)</label>
          <input
            type="file"
            accept=".pdf,.jpg,.jpeg,.png"
            required
            @change="onFileChange"
            class="mt-1 block w-full text-sm text-gray-700"
          />
        </div>
        <button
          type="submit"
          :disabled="docForm.processing || !docForm.document || !docForm.label"
          class="rounded-md bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700 disabled:opacity-50"
        >
          {{ docForm.processing ? 'Uploading...' : 'Upload' }}
        </button>
      </form>

      <div v-if="docForm.errors.document" class="text-sm text-red-600">{{ docForm.errors.document }}</div>
      <div v-if="docForm.errors.label" class="text-sm text-red-600">{{ docForm.errors.label }}</div>

      <div v-if="record.documents.length === 0" class="py-6 text-center text-sm text-gray-500">
        No documents uploaded yet.
      </div>
      <ul v-else class="divide-y divide-gray-200">
        <li v-for="doc in record.documents" :key="doc.id" class="flex items-center justify-between py-3">
          <div>
            <p class="text-sm font-medium text-gray-900">{{ doc.label }}</p>
            <p class="text-xs text-gray-500">
              {{ doc.mime_type }} · {{ formatBytes(doc.file_size) }} · uploaded {{ doc.created_at }}
            </p>
          </div>
          <div class="flex items-center gap-3">
            <a
              v-if="doc.file_url"
              :href="doc.file_url"
              target="_blank"
              class="text-sm text-teal-600 hover:text-teal-800"
            >
              Download
            </a>
            <button
              type="button"
              @click="deleteDoc(doc.id)"
              class="text-sm text-red-600 hover:text-red-800"
            >
              Delete
            </button>
          </div>
        </li>
      </ul>
    </div>
  </div>
</template>
