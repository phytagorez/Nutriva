<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import AuthLink from '@/components/auth/AuthLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineProps<{ canResetPassword: boolean }>();

const remember = ref(false);
</script>

<template>
    <Form
        invalidate-cache-tags="auth-pages"
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="space-y-5"
    >
        <div class="space-y-2">
            <Label for="email">Email</Label>
            <Input
                id="email"
                v-focus
                type="email"
                name="email"
                required
                autocomplete="username"
                placeholder="nama@email.com"
                class="h-12 rounded-xl bg-background shadow-none"
                :aria-invalid="!!errors.email"
                :aria-describedby="errors.email ? 'email-error' : undefined"
            />
            <InputError id="email-error" :message="errors.email" role="alert" />
        </div>
        <div class="space-y-2">
            <Label for="password">Kata sandi</Label>
            <PasswordInput
                id="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                class="h-12 rounded-xl bg-background shadow-none"
                :aria-invalid="!!errors.password"
                :aria-describedby="
                    errors.password ? 'password-error' : undefined
                "
            />
            <InputError
                id="password-error"
                :message="errors.password"
                role="alert"
            />
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
            <Label
                for="remember"
                class="-ml-2 min-h-11 cursor-pointer touch-manipulation gap-2.5 rounded-lg px-2 font-normal"
            >
                <Checkbox
                    id="remember"
                    v-model="remember"
                    name="remember"
                    value="1"
                    class="size-5 cursor-pointer touch-manipulation"
                />
                <span>Ingat saya</span>
            </Label>
            <AuthLink
                v-if="canResetPassword"
                :href="request()"
                class="text-sm text-foreground decoration-foreground/40"
                >Lupa kata sandi?</AuthLink
            >
        </div>
        <Button
            type="submit"
            class="h-12 w-full rounded-xl font-semibold shadow-none"
            :disabled="processing"
            :aria-busy="processing"
            data-test="login-button"
        >
            {{ processing ? 'Memproses...' : 'Masuk' }}
        </Button>
    </Form>
</template>
