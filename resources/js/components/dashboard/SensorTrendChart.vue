<script setup lang="ts">
import { VisAxis, VisLine, VisScatter, VisXYContainer } from '@unovis/vue';
import { computed } from 'vue';
import { ChartContainer } from '@/components/ui/chart';
import type { TrendPoint } from '@/types/dashboard';

const props = defineProps<{
    points: TrendPoint[];
    unit: string;
    timezone: string;
    range: '24h' | '7d';
}>();
const chartConfig = { value: { label: props.unit, color: 'var(--primary)' } };
const data = computed(() =>
    props.points.map((point) => ({
        ...point,
        value: point.value ?? Number.NaN,
    })),
);
const readable = computed(() =>
    props.points.filter((point) => point.value !== null),
);
function timeLabel(value: number): string {
    return new Intl.DateTimeFormat('id-ID', {
        timeZone: props.timezone,
        ...(props.range === '7d'
            ? ({ day: 'numeric', month: 'short' } as const)
            : ({ hour: '2-digit', minute: '2-digit' } as const)),
    }).format(new Date(value));
}
</script>

<template>
    <figure class="min-w-0">
        <ChartContainer
            :config="chartConfig"
            class="!aspect-auto h-49 w-full"
            role="img"
            :aria-label="`Grafik ${unit}, zona waktu ${timezone}`"
        >
            <VisXYContainer
                :data="data"
                :duration="0"
                :padding="{ top: 10, bottom: 5 }"
            >
                <VisLine
                    :x="(point: TrendPoint) => point.timestamp"
                    :y="(point: TrendPoint) => point.value ?? Number.NaN"
                    color="var(--primary)"
                    :line-width="2.5"
                    :fallback-value="undefined"
                    :duration="0"
                />
                <VisScatter
                    :x="(point: TrendPoint) => point.timestamp"
                    :y="(point: TrendPoint) => point.value ?? Number.NaN"
                    :size="5"
                    color="var(--primary)"
                    :duration="0"
                />
                <VisAxis
                    type="x"
                    :tick-format="timeLabel"
                    :num-ticks="4"
                    :grid-line="false"
                    :tick-line="false"
                    :domain-line="false"
                />
                <VisAxis
                    type="y"
                    :num-ticks="4"
                    :tick-line="false"
                    :domain-line="false"
                />
            </VisXYContainer>
        </ChartContainer>
        <figcaption
            class="mt-3 flex flex-wrap justify-between gap-2 text-[11px] text-muted-foreground"
        >
            <span>{{ unit }} · {{ timezone }}</span
            ><span>Jeda data tidak dihubungkan</span>
        </figcaption>
        <table class="sr-only">
            <caption>
                Data grafik
                {{ unit }}
            </caption>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="point in readable" :key="point.timestamp">
                    <td>{{ new Date(point.timestamp).toISOString() }}</td>
                    <td>{{ point.value }} {{ unit }}</td>
                </tr>
            </tbody>
        </table>
    </figure>
</template>
