<script setup lang="ts">
import { Card } from '@/components/ui/card';
defineProps<{ title: string }>();
</script>

<template>
    <Card
        class="dashboard-panel gap-0 rounded-3xl border-border/70 py-0 shadow-none"
    >
        <div
            class="flex min-h-18 flex-wrap items-center justify-between gap-3 px-5 py-5 sm:px-6"
        >
            <h2 class="text-sm font-semibold">{{ title }}</h2>
            <slot name="actions" />
        </div>
        <div class="min-w-0 px-5 pb-6 sm:px-6"><slot /></div>
    </Card>
</template>
