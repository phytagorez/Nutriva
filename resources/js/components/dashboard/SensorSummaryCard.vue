<script setup lang="ts">
import { Droplets, FlaskConical, Thermometer, Waves } from '@lucide/vue';
import DashboardStatus from '@/components/dashboard/DashboardStatus.vue';
import { formatDataAge, formatReading } from '@/lib/dashboard';
import type { SensorSummary } from '@/types/dashboard';
defineProps<{ sensor: SensorSummary }>();
const icons = {
    ph: Droplets,
    tds: FlaskConical,
    level: Waves,
    temperature: Thermometer,
};
const qualityLabels = {
    valid: 'Valid',
    invalid: 'Tidak valid',
    stale: 'Data lama',
    missing: 'Belum ada data',
};
</script>

<template>
    <article class="rounded-3xl border border-border/70 bg-card p-5 sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm text-muted-foreground">{{ sensor.label }}</p>
            <component :is="icons[sensor.key]" class="size-4 text-primary" />
        </div>
        <p class="mt-4 flex items-baseline gap-2">
            <span class="text-4xl font-semibold tracking-tight tabular-nums">{{
                formatReading(sensor.value)
            }}</span
            ><span class="text-sm text-muted-foreground">{{
                sensor.unit
            }}</span>
        </p>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
            <DashboardStatus
                :label="qualityLabels[sensor.quality]"
                :tone="
                    sensor.quality === 'valid'
                        ? 'positive'
                        : sensor.quality === 'invalid'
                          ? 'danger'
                          : sensor.quality === 'stale'
                            ? 'warning'
                            : 'neutral'
                "
            /><span
                v-if="sensor.ageSeconds !== null"
                class="text-[11px] text-muted-foreground"
                >{{ formatDataAge(sensor.ageSeconds) }}</span
            >
        </div>
        <p
            v-if="sensor.key === 'tds'"
            class="mt-2 text-[10px] text-muted-foreground"
        >
            {{
                sensor.tdsFactor === null
                    ? 'Skala TDS belum tercatat'
                    : `Skala TDS ${formatReading(sensor.tdsFactor, 2)}`
            }}
        </p>
    </article>
</template>
