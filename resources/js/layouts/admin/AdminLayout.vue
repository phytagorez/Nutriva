<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import AdminNavbar from '@/components/dashboard/AdminNavbar.vue';
import type { DashboardOverview } from '@/types/dashboard';
const page = usePage<{ overview?: DashboardOverview }>();
</script>

<template>
    <div class="nutriva-theme dashboard-shell min-h-svh text-foreground">
        <a
            href="#dashboard-content"
            class="sr-only fixed top-3 left-3 z-50 rounded-lg bg-card px-4 py-3 focus:not-sr-only"
            >Lewati navigasi</a
        >
        <AdminNavbar
            :alerts-count="page.props.overview?.alerts.activeCount ?? 0"
        />
        <main
            id="dashboard-content"
            class="dashboard-container pt-5 pb-10 sm:pt-7"
        >
            <slot />
        </main>
    </div>
</template>
