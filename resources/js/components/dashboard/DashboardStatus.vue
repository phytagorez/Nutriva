<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
withDefaults(
    defineProps<{
        label: string;
        tone?: 'neutral' | 'positive' | 'warning' | 'danger';
    }>(),
    { tone: 'neutral' },
);
</script>

<template>
    <Badge
        variant="outline"
        class="gap-1.5 rounded-full border-transparent px-2.5 py-1 text-[11px] font-medium"
        :class="{
            'bg-secondary text-foreground': tone === 'neutral',
            'bg-accent text-foreground': tone === 'positive',
            'bg-amber-50 text-amber-900': tone === 'warning',
            'bg-red-50 text-red-800': tone === 'danger',
        }"
        ><span
            class="size-1.5 shrink-0 rounded-full bg-current"
            aria-hidden="true"
        ></span
        >{{ label }}</Badge
    >
</template>
