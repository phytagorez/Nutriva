<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ResetPasswordForm from '@/components/auth/ResetPasswordForm.vue';
import AuthLink from '@/components/auth/AuthLink.vue';
import { login } from '@/routes';
import { request } from '@/routes/password';

defineProps<{ token: string; email: string | null; passwordRules: string }>();
</script>

<template>
    <Head title="Atur ulang kata sandi" />
    <h1 class="text-3xl font-semibold tracking-tight">Atur ulang kata sandi</h1>
    <p class="mt-3 mb-7 text-sm leading-6 text-muted-foreground">
        Buat kata sandi baru untuk akunmu.
    </p>
    <ResetPasswordForm
        v-if="email"
        :token="token"
        :email="email"
        :password-rules="passwordRules"
    />
    <div
        v-else
        role="alert"
        class="rounded-xl border border-input bg-muted p-4 text-sm leading-6"
    >
        Tautan tidak lengkap.
        <AuthLink :href="request()">Minta tautan reset baru</AuthLink>.
    </div>
    <div class="mt-6 text-center">
        <AuthLink
            :href="login()"
            class="text-sm text-foreground decoration-foreground/40"
            >Kembali ke login</AuthLink
        >
    </div>
</template>
