<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AdminLoginForm from '@/components/auth/AdminLoginForm.vue';

defineProps<{ status?: string; canResetPassword: boolean }>();
</script>

<template>
    <Head title="Masuk" />
    <h1 class="mb-8 text-3xl font-semibold tracking-tight">Masuk</h1>
    <div
        v-if="status"
        role="status"
        class="mb-5 rounded-md bg-muted p-3 text-sm"
    >
        {{ status }}
    </div>
    <AdminLoginForm :can-reset-password="canResetPassword" />
</template>
