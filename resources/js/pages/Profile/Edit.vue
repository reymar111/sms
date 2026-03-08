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
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps<{
    mustVerifyEmail: boolean;
    status?: string;
}>();
</script>

<template>
    <Head title="Profile" />

    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Profile</h1>
            <p class="mt-2 text-gray-600">Manage your account information and password</p>
        </div>

        <div class="space-y-6">
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <UpdateProfileInformationForm
                    :must-verify-email="mustVerifyEmail"
                    :status="status"
                    class="max-w-xl"
                />
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <UpdatePasswordForm class="max-w-xl" />
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <DeleteUserForm class="max-w-xl" />
            </div>
        </div>
    </div>
</template>
