<script setup lang="ts">
import { ChartNoAxesCombined } from '@lucide/vue';
import { computed, defineAsyncComponent } from 'vue';
import DashboardPanel from '@/components/dashboard/DashboardPanel.vue';
import { Button } from '@/components/ui/button';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import type { DashboardOverview, MetricKey } from '@/types/dashboard';
const props = defineProps<{
    trend: DashboardOverview['trend'];
    timezone: string;
    loading: boolean;
}>();
const emit = defineEmits<{
    change: [metric: MetricKey, range: '24h' | '7d'];
}>();
const SensorTrendChart = defineAsyncComponent(
    () => import('./SensorTrendChart.vue'),
);
const hasData = computed(() =>
    props.trend.points.some((point) => point.value !== null),
);
function changeMetric(value: unknown) {
    if (value === 'ph' || value === 'tds' || value === 'level')
        emit('change', value, props.trend.range);
}
</script>

<template>
    <DashboardPanel id="riwayat" title="Tren sensor" :aria-busy="loading">
        <template #actions
            ><div class="flex flex-wrap items-center gap-2">
                <Select
                    :model-value="trend.metric"
                    :disabled="loading"
                    @update:model-value="changeMetric"
                    ><SelectTrigger
                        class="h-8 w-24 rounded-lg text-xs"
                        aria-label="Parameter grafik"
                        ><SelectValue /></SelectTrigger
                    ><SelectContent
                        ><SelectItem value="ph">pH</SelectItem
                        ><SelectItem value="tds">TDS</SelectItem
                        ><SelectItem value="level"
                            >Level air</SelectItem
                        ></SelectContent
                    ></Select
                >
                <div class="flex rounded-lg bg-muted p-0.5">
                    <Button
                        v-for="range in ['24h', '7d'] as const"
                        :key="range"
                        size="sm"
                        :variant="trend.range === range ? 'secondary' : 'ghost'"
                        class="h-7 px-2.5 text-[11px]"
                        :aria-pressed="trend.range === range"
                        :disabled="loading"
                        @click="emit('change', trend.metric, range)"
                        >{{ range === '24h' ? '24 jam' : '7 hari' }}</Button
                    >
                </div>
            </div></template
        >
        <SensorTrendChart
            v-if="hasData"
            :points="trend.points"
            :unit="trend.unit"
            :timezone="timezone"
            :range="trend.range"
        />
        <div v-else class="dashboard-empty min-h-57">
            <ChartNoAxesCombined class="mb-3 size-6 text-primary/65" />
            <p>
                Belum ada data dalam
                {{ trend.range === '24h' ? '24 jam' : '7 hari' }}.
            </p>
            <span class="mt-2 text-[11px]"
                >{{ trend.unit }} · {{ timezone }}</span
            >
        </div>
    </DashboardPanel>
</template>
