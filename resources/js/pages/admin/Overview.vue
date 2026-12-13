<script setup lang="ts">
import { Head, router, usePoll } from '@inertiajs/vue3';
import { MapPin, RefreshCw } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import AlertsOverview from '@/components/dashboard/AlertsOverview.vue';
import DashboardStatus from '@/components/dashboard/DashboardStatus.vue';
import DeviceOverview from '@/components/dashboard/DeviceOverview.vue';
import RecentActivity from '@/components/dashboard/RecentActivity.vue';
import SensorSummaryCard from '@/components/dashboard/SensorSummaryCard.vue';
import SensorTrendPanel from '@/components/dashboard/SensorTrendPanel.vue';
import WeatherOverview from '@/components/dashboard/WeatherOverview.vue';
import { Button } from '@/components/ui/button';
import { formatDashboardTime } from '@/lib/dashboard';
import { dashboard } from '@/routes';
import type { DashboardOverview, MetricKey } from '@/types/dashboard';

const props = defineProps<{ overview: DashboardOverview }>();
const loading = ref(false);
const timezone = computed(
    () => props.overview.site?.timezone ?? 'Asia/Jakarta',
);
const { start, stop } = usePoll(
    5000,
    { only: ['overview'] },
    { autoStart: false, background: 'pause', mode: 'rest' },
);
watch(
    () => props.overview.device?.id,
    (id) => (id ? start() : stop()),
    { immediate: true },
);
function changeTrend(metric: MetricKey, range: '24h' | '7d') {
    if (loading.value) return;
    loading.value = true;
    router.get(
        dashboard().url,
        { metric, range },
        {
            only: ['overview'],
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onFinish: () => (loading.value = false),
        },
    );
}
function refresh() {
    if (loading.value) return;
    loading.value = true;
    router.reload({
        only: ['overview'],
        onFinish: () => (loading.value = false),
    });
}
</script>

<template>
    <Head title="Overview" />
    <section class="dashboard-hero">
        <img
            src="/images/auth/hydroponic-garden-pistachio.webp"
            alt=""
            width="1254"
            height="1254"
            class="dashboard-hero-art"
        />
        <div class="relative z-10 max-w-145">
            <div class="mb-4 flex flex-wrap items-center gap-3 text-xs">
                <span class="flex items-center gap-1.5 text-muted-foreground"
                    ><MapPin class="size-3.5" />{{
                        overview.site?.name ?? 'Kebun belum diatur'
                    }}</span
                ><DashboardStatus
                    :label="
                        !overview.device
                            ? 'Belum ada perangkat'
                            : overview.device.online
                              ? 'Perangkat online'
                              : 'Perangkat offline'
                    "
                    :tone="overview.device?.online ? 'positive' : 'neutral'"
                />
            </div>
            <h1 class="text-4xl font-semibold tracking-[-0.045em] sm:text-5xl">
                Overview
            </h1>
            <p class="mt-4 text-xs leading-6 text-muted-foreground">
                {{
                    overview.device?.measuredAt
                        ? `Pembacaan terakhir ${formatDashboardTime(overview.device.measuredAt, timezone, true)} · ${timezone}`
                        : 'Belum ada pembacaan sensor.'
                }}
            </p>
            <Button
                variant="outline"
                size="sm"
                class="mt-5 h-9 rounded-full border-primary/25 bg-card/60 text-xs"
                :disabled="loading"
                @click="refresh"
                ><RefreshCw
                    class="size-3.5"
                    :class="{ 'animate-spin': loading }"
                />Perbarui</Button
            >
        </div>
    </section>
    <section aria-label="Ringkasan sensor" class="dashboard-sensors">
        <SensorSummaryCard
            v-for="sensor in overview.sensors"
            :key="sensor.key"
            :sensor="sensor"
        />
    </section>
    <div class="dashboard-primary-grid mt-5">
        <SensorTrendPanel
            :trend="overview.trend"
            :timezone="timezone"
            :loading="loading"
            @change="changeTrend"
        /><AlertsOverview
            :alerts="overview.alerts"
            :timezone="timezone"
        /><WeatherOverview
            :weather="overview.weather"
            :site="overview.site"
            :timezone="timezone"
        />
    </div>
    <div class="dashboard-secondary-grid mt-5">
        <DeviceOverview
            :device="overview.device"
            :actuators="overview.actuators"
            :timezone="timezone"
        /><RecentActivity :activity="overview.activity" :timezone="timezone" />
    </div>
    <footer
        class="mt-6 flex flex-wrap justify-between gap-2 px-1 text-[10px] text-muted-foreground"
    >
        <span>Nutriva</span
        ><span
            >Diperbarui
            {{ formatDashboardTime(overview.generatedAt, timezone) }} ·
            {{ timezone }}</span
        >
    </footer>
</template>
