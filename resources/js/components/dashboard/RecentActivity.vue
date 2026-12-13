<script setup lang="ts">
import { Clock3, Power } from '@lucide/vue';
import DashboardPanel from '@/components/dashboard/DashboardPanel.vue';
import { formatDashboardTime } from '@/lib/dashboard';
import type { DashboardOverview } from '@/types/dashboard';
defineProps<{ activity: DashboardOverview['activity']; timezone: string }>();
const actuatorLabels: Record<string, string> = {
    circulation: 'Sirkulasi',
    refill: 'Pengisian',
    dosing_a: 'Dosing A',
    dosing_b: 'Dosing B',
};
</script>

<template>
    <DashboardPanel title="Aktivitas terbaru"
        ><ol v-if="activity.length" class="divide-y divide-border/60">
            <li
                v-for="event in activity"
                :key="event.id"
                class="flex gap-3 py-3 first:pt-0"
            >
                <span
                    class="flex size-8 shrink-0 items-center justify-center rounded-full bg-muted"
                    ><Power class="size-3.5 text-primary"
                /></span>
                <div>
                    <p class="text-xs font-medium">
                        {{ actuatorLabels[event.actuator] ?? 'Aktuator' }} ·
                        {{
                            event.state === 'on'
                                ? 'Menyala'
                                : event.state === 'off'
                                  ? 'Mati'
                                  : 'Status diperbarui'
                        }}
                    </p>
                    <p class="mt-1 text-[10px] text-muted-foreground">
                        {{
                            event.source === 'manual'
                                ? 'Manual'
                                : event.source === 'automatic'
                                  ? 'Otomatis'
                                  : 'Sistem'
                        }}
                        ·
                        {{
                            formatDashboardTime(
                                event.occurredAt,
                                timezone,
                                true,
                            )
                        }}
                    </p>
                </div>
            </li>
        </ol>
        <div v-else class="dashboard-empty min-h-43">
            <Clock3 class="mb-3 size-6 text-primary/65" />
            <p>Belum ada aktivitas tercatat.</p>
        </div></DashboardPanel
    >
</template>
