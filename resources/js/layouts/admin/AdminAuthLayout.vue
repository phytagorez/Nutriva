<script setup lang="ts">
import { onMounted } from 'vue';
import NutrivaBrand from '@/components/brand/NutrivaBrand.vue';

onMounted(() => {
    void Promise.allSettled([
        import('@/pages/admin/auth/Login.vue'),
        import('@/pages/admin/auth/ForgotPassword.vue'),
    ]);
});
</script>

<template>
    <div class="nutriva-theme nutriva-login-background">
        <main class="nutriva-auth-shell">
            <aside
                class="nutriva-auth-visual"
                aria-label="Kebun hidroponik Nutriva"
            >
                <img
                    src="/images/auth/hydroponic-garden-pistachio.webp"
                    alt=""
                    width="1254"
                    height="1254"
                    fetchpriority="high"
                    class="nutriva-auth-illustration"
                />
                <div class="nutriva-auth-brand"><NutrivaBrand /></div>
            </aside>
            <svg
                class="nutriva-auth-divider"
                viewBox="0 0 1120 660"
                fill="none"
                preserveAspectRatio="none"
                aria-hidden="true"
            >
                <path
                    d="M530 0C453 116 659 209 582 364C531 467 463 548 485 660H1120V0H530Z"
                    fill="var(--card)"
                />
            </svg>
            <section class="nutriva-auth-form">
                <div class="nutriva-auth-content">
                    <slot />
                </div>
            </section>
        </main>
    </div>
</template>
