<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ForgotPasswordForm from '@/components/auth/ForgotPasswordForm.vue';
import AuthLink from '@/components/auth/AuthLink.vue';
import { login } from '@/routes';

defineProps<{ status?: string }>();
</script>

<template>
    <Head title="Lupa kata sandi" />
    <h1 class="text-3xl font-semibold tracking-tight">Lupa kata sandi?</h1>
    <p class="mt-3 mb-8 text-sm leading-6 text-muted-foreground">
        Masukkan email akunmu untuk menerima tautan reset kata sandi.
    </p>
    <div
        v-if="status"
        role="status"
        class="mb-6 rounded-xl border border-input bg-muted p-4 text-sm leading-6"
    >
        {{ status }}
    </div>
    <ForgotPasswordForm />
    <div class="mt-7 text-center">
        <AuthLink
            :href="login()"
            class="text-sm text-foreground decoration-foreground/40"
            >Kembali ke login</AuthLink
        >
    </div>
</template>
