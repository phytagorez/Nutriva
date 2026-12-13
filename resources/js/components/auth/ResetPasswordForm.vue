<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { update } from '@/routes/password';

defineProps<{ token: string; email: string; passwordRules: string }>();
</script>

<template>
    <Form
        invalidate-cache-tags="auth-pages"
        v-bind="update.form()"
        :transform="(data) => ({ ...data, token, email })"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="space-y-5"
    >
        <div class="space-y-2">
            <Label for="email">Email</Label>
            <Input
                id="email"
                type="email"
                :model-value="email"
                readonly
                autocomplete="username"
                class="h-12 rounded-xl bg-background text-muted-foreground shadow-none"
                :aria-invalid="!!errors.email"
                :aria-describedby="errors.email ? 'email-error' : undefined"
            />
            <InputError id="email-error" :message="errors.email" role="alert" />
        </div>
        <div class="space-y-2">
            <Label for="password">Kata sandi baru</Label>
            <PasswordInput
                id="password"
                name="password"
                required
                autofocus
                autocomplete="new-password"
                placeholder="Masukkan kata sandi baru"
                :passwordrules="passwordRules"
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
        <div class="space-y-2">
            <Label for="password_confirmation">Konfirmasi kata sandi</Label>
            <PasswordInput
                id="password_confirmation"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi kata sandi baru"
                :passwordrules="passwordRules"
                class="h-12 rounded-xl bg-background shadow-none"
                :aria-invalid="!!errors.password_confirmation"
                :aria-describedby="
                    errors.password_confirmation
                        ? 'confirmation-error'
                        : undefined
                "
            />
            <InputError
                id="confirmation-error"
                :message="errors.password_confirmation"
                role="alert"
            />
        </div>
        <Button
            type="submit"
            class="h-12 w-full rounded-xl font-semibold shadow-none"
            :disabled="processing"
            :aria-busy="processing"
            data-test="reset-password-button"
            >{{ processing ? 'Menyimpan...' : 'Simpan kata sandi' }}</Button
        >
    </Form>
</template>
