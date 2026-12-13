<script setup lang="ts">
import { CloudSun, Droplets, Wind } from '@lucide/vue';
import DashboardPanel from '@/components/dashboard/DashboardPanel.vue';
import DashboardStatus from '@/components/dashboard/DashboardStatus.vue';
import { formatDashboardTime, formatReading } from '@/lib/dashboard';
import type { DashboardOverview } from '@/types/dashboard';
defineProps<{
    weather: DashboardOverview['weather'];
    site: DashboardOverview['site'];
    timezone: string;
}>();
</script>

<template>
    <DashboardPanel id="cuaca" title="Prakiraan cuaca"
        ><template #actions
            ><a
                href="https://data.bmkg.go.id/prakiraan-cuaca/"
                target="_blank"
                rel="noopener noreferrer"
                class="text-[11px] text-muted-foreground underline underline-offset-4"
                >BMKG</a
            ></template
        >
        <div v-if="weather">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs text-muted-foreground">
                        {{
                            weather.upcoming
                                ? 'Periode berikutnya'
                                : 'Periode saat ini'
                        }}
                    </p>
                    <p class="mt-3 text-4xl font-semibold tracking-tight">
                        {{ formatReading(weather.temperature)
                        }}<span class="text-xl"> °C</span>
                    </p>
                    <p class="mt-2 text-sm">{{ weather.condition }}</p>
                </div>
                <CloudSun class="size-13 text-primary" />
            </div>
            <div
                class="mt-5 flex flex-wrap gap-5 text-xs text-muted-foreground"
            >
                <span class="flex items-center gap-1.5"
                    ><Droplets class="size-3.5" />{{
                        formatReading(weather.humidity)
                    }}%</span
                ><span class="flex items-center gap-1.5"
                    ><Wind class="size-3.5" />{{
                        formatReading(weather.windSpeed)
                    }}
                    km/jam</span
                >
            </div>
            <div
                class="mt-5 border-t border-border/60 pt-4 text-[10px] leading-5 text-muted-foreground"
            >
                <p>
                    Berlaku
                    {{
                        formatDashboardTime(weather.startsAt, timezone, true)
                    }}–{{ formatDashboardTime(weather.endsAt, timezone) }}
                </p>
                <p>
                    Produksi
                    {{
                        formatDashboardTime(weather.producedAt, timezone, true)
                    }}
                </p>
                <p>
                    Sinkronisasi
                    {{ formatDashboardTime(weather.fetchedAt, timezone, true) }}
                </p>
                <p>{{ timezone }} · Sumber: BMKG</p>
            </div>
            <DashboardStatus
                v-if="weather.stale || weather.syncFailed"
                class="mt-3"
                :label="
                    weather.syncFailed
                        ? 'Sinkronisasi terakhir gagal'
                        : 'Prakiraan lama'
                "
                tone="warning"
            />
        </div>
        <div v-else class="dashboard-empty min-h-57">
            <CloudSun class="mb-3 size-7 text-primary/65" />
            <p>
                {{
                    site?.hasLocation
                        ? 'Prakiraan belum tersedia.'
                        : 'Lokasi kebun belum diatur.'
                }}
            </p>
            <span class="mt-2 text-[11px]"
                >Prakiraan 3 hari · Sumber: BMKG</span
            >
        </div>
    </DashboardPanel>
</template>
