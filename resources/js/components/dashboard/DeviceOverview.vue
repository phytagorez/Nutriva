<script setup lang="ts">
import { Cpu, Power, Radio } from '@lucide/vue';
import DashboardPanel from '@/components/dashboard/DashboardPanel.vue';
import DashboardStatus from '@/components/dashboard/DashboardStatus.vue';
import { formatDashboardTime } from '@/lib/dashboard';
import type { DashboardOverview } from '@/types/dashboard';
defineProps<{
    device: DashboardOverview['device'];
    actuators: DashboardOverview['actuators'];
    timezone: string;
}>();
</script>

<template>
    <DashboardPanel id="perangkat" title="Perangkat & pompa"
        ><template #actions
            ><DashboardStatus
                :label="
                    !device
                        ? 'Belum terdaftar'
                        : device.online
                          ? 'Online'
                          : 'Offline'
                "
                :tone="device?.online ? 'positive' : 'neutral'"
        /></template>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span
                    class="flex size-10 items-center justify-center rounded-2xl bg-muted"
                    ><Cpu class="size-5 text-primary"
                /></span>
                <div>
                    <p class="text-sm font-semibold">
                        {{ device?.name ?? 'Belum ada perangkat' }}
                    </p>
                    <p class="mt-1 text-[11px] text-muted-foreground">
                        {{ device?.code ?? 'ESP32' }}
                    </p>
                </div>
            </div>
            <p class="text-xs text-muted-foreground">
                Mode
                <span class="ml-1 font-semibold text-foreground">{{
                    device?.mode === 'auto'
                        ? 'AUTO'
                        : device?.mode === 'manual'
                          ? 'MANUAL'
                          : '—'
                }}</span>
            </p>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div
                v-for="actuator in actuators"
                :key="actuator.key"
                class="rounded-2xl border border-border/70 p-3.5"
            >
                <Power
                    class="mb-3 size-4"
                    :class="
                        actuator.state === 'on'
                            ? 'text-primary'
                            : 'text-muted-foreground'
                    "
                />
                <p class="text-[11px] text-muted-foreground">
                    {{ actuator.label }}
                </p>
                <p class="mt-1.5 text-xs font-semibold">
                    {{
                        actuator.state === 'on'
                            ? 'Menyala'
                            : actuator.state === 'off'
                              ? 'Mati'
                              : 'Belum diketahui'
                    }}
                </p>
            </div>
        </div>
        <div
            class="mt-5 flex items-start gap-2 border-t border-border/60 pt-4 text-[11px] leading-5 text-muted-foreground"
        >
            <Radio class="mt-0.5 size-3.5 shrink-0" />
            <p v-if="device?.measuredAt">
                Status terakhir dilaporkan
                {{ formatDashboardTime(device.measuredAt, timezone, true) }} ({{
                    timezone
                }}).<span v-if="!device.online">
                    Perangkat offline; kondisi saat ini belum
                    terkonfirmasi.</span
                >
            </p>
            <p v-else>Belum ada status yang dilaporkan perangkat.</p>
        </div>
    </DashboardPanel>
</template>
