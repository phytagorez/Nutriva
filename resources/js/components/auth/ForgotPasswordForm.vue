<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { email } from '@/routes/password';
</script>

<template>
    <Form
        invalidate-cache-tags="auth-pages"
        v-bind="email.form()"
        v-slot="{ errors, processing }"
        class="space-y-6"
    >
        <div class="space-y-2">
            <Label for="email">Email</Label>
            <Input
                id="email"
                v-focus
                type="email"
                name="email"
                required
                autocomplete="email"
                placeholder="nama@email.com"
                class="h-12 rounded-xl bg-background shadow-none"
                :aria-invalid="!!errors.email"
                :aria-describedby="errors.email ? 'email-error' : undefined"
            />
            <InputError id="email-error" :message="errors.email" role="alert" />
        </div>
        <Button
            type="submit"
            class="h-12 w-full rounded-xl font-semibold shadow-none"
            :disabled="processing"
            :aria-busy="processing"
            data-test="email-password-reset-link-button"
        >
            {{ processing ? 'Mengirim...' : 'Kirim tautan reset' }}
        </Button>
    </Form>
</template>
