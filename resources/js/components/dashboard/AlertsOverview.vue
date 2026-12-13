<script setup lang="ts">
import { BellOff, TriangleAlert } from '@lucide/vue';
import DashboardPanel from '@/components/dashboard/DashboardPanel.vue';
import DashboardStatus from '@/components/dashboard/DashboardStatus.vue';
import { formatDashboardTime } from '@/lib/dashboard';
import type { DashboardOverview } from '@/types/dashboard';
defineProps<{ alerts: DashboardOverview['alerts']; timezone: string }>();
</script>

<template>
    <DashboardPanel id="peringatan" title="Peringatan"
        ><template #actions
            ><DashboardStatus
                :label="`${alerts.activeCount} aktif`"
                :tone="alerts.activeCount ? 'warning' : 'neutral'"
        /></template>
        <ul v-if="alerts.items.length" class="divide-y divide-border/60">
            <li
                v-for="alert in alerts.items"
                :key="alert.id"
                class="flex gap-3 py-3 first:pt-0"
            >
                <TriangleAlert
                    class="mt-0.5 size-4 shrink-0"
                    :class="
                        alert.severity === 'critical'
                            ? 'text-destructive'
                            : 'text-amber-700'
                    "
                />
                <div>
                    <p class="text-xs leading-5">{{ alert.message }}</p>
                    <p class="mt-1 text-[10px] text-muted-foreground">
                        {{
                            alert.severity === 'critical'
                                ? 'Kritis'
                                : 'Peringatan'
                        }}
                        ·
                        {{
                            formatDashboardTime(
                                alert.occurredAt,
                                timezone,
                                true,
                            )
                        }}
                    </p>
                </div>
            </li>
        </ul>
        <div v-else class="dashboard-empty min-h-57">
            <BellOff class="mb-3 size-6 text-primary/65" />
            <p>Tidak ada peringatan aktif.</p>
        </div>
    </DashboardPanel>
</template>
