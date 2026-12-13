<script setup lang="ts">
import { Form, Link, usePage } from '@inertiajs/vue3';
import {
    Bell,
    ChevronDown,
    LayoutDashboard,
    LogOut,
    Menu,
    UserRound,
} from '@lucide/vue';
import { ref } from 'vue';
import NutrivaBrand from '@/components/brand/NutrivaBrand.vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { getInitials } from '@/composables/useInitials';
import { dashboard, logout } from '@/routes';
import { edit } from '@/routes/profile';

withDefaults(defineProps<{ alertsCount?: number }>(), { alertsCount: 0 });
const page = usePage();
const menuOpen = ref(false);
const sections = [
    { label: 'Perangkat', anchor: 'perangkat' },
    { label: 'Riwayat', anchor: 'riwayat' },
    { label: 'Cuaca', anchor: 'cuaca' },
];
</script>

<template>
    <header class="dashboard-navbar">
        <div
            class="dashboard-container flex min-h-20 items-center justify-between gap-4"
        >
            <Link
                :href="dashboard()"
                aria-label="Nutriva, dashboard"
                class="shrink-0 rounded-lg focus-visible:outline-2 focus-visible:outline-ring"
                ><NutrivaBrand
            /></Link>
            <nav
                aria-label="Navigasi utama"
                class="hidden items-center gap-1 md:flex"
            >
                <Link
                    :href="dashboard()"
                    aria-current="page"
                    class="flex items-center gap-2 rounded-full bg-accent px-4 py-2.5 text-sm font-medium"
                    ><LayoutDashboard class="size-3.5" />Overview</Link
                >
                <a
                    v-for="section in sections"
                    :key="section.anchor"
                    :href="`#${section.anchor}`"
                    class="rounded-full px-4 py-2.5 text-sm text-muted-foreground hover:bg-muted hover:text-foreground"
                    >{{ section.label }}</a
                >
            </nav>
            <div class="flex items-center gap-2 sm:gap-3">
                <a
                    :href="'#peringatan'"
                    class="relative flex size-10 items-center justify-center rounded-full border border-border hover:bg-muted"
                    :aria-label="`Peringatan aktif: ${alertsCount}`"
                    ><Bell class="size-4" /><span
                        v-if="alertsCount"
                        class="absolute -top-1 -right-1 flex min-w-4 items-center justify-center rounded-full bg-primary px-1 text-[10px] text-primary-foreground"
                        >{{ alertsCount > 99 ? '99+' : alertsCount }}</span
                    ></a
                >
                <DropdownMenu>
                    <DropdownMenuTrigger as-child
                        ><button
                            class="flex min-h-11 items-center gap-2 rounded-full px-1 focus-visible:outline-2 focus-visible:outline-ring"
                            aria-label="Menu akun"
                        >
                            <span
                                class="flex size-9 items-center justify-center rounded-full bg-accent text-xs font-semibold"
                                >{{
                                    getInitials(page.props.auth.user.name)
                                }}</span
                            ><span
                                class="hidden max-w-30 truncate text-sm font-medium lg:inline"
                                >{{ page.props.auth.user.name }}</span
                            ><ChevronDown
                                class="hidden size-3 text-muted-foreground sm:block"
                            /></button
                    ></DropdownMenuTrigger>
                    <DropdownMenuContent
                        align="end"
                        class="w-60 rounded-2xl p-2"
                        ><DropdownMenuLabel class="font-normal"
                            ><p class="truncate text-sm font-medium">
                                {{ page.props.auth.user.name }}
                            </p>
                            <p
                                class="mt-1 truncate text-xs text-muted-foreground"
                            >
                                {{ page.props.auth.user.email }}
                            </p></DropdownMenuLabel
                        ><DropdownMenuSeparator /><DropdownMenuItem as-child
                            ><Link :href="edit()"
                                ><UserRound class="size-4" />Profil</Link
                            ></DropdownMenuItem
                        ><Form v-bind="logout.form()" v-slot="{ processing }"
                            ><DropdownMenuItem as-child
                                ><button
                                    type="submit"
                                    :disabled="processing"
                                    class="w-full"
                                >
                                    <LogOut class="size-4" />Keluar
                                </button></DropdownMenuItem
                            ></Form
                        ></DropdownMenuContent
                    >
                </DropdownMenu>
                <Sheet v-model:open="menuOpen"
                    ><SheetTrigger as-child
                        ><Button
                            variant="ghost"
                            size="icon"
                            class="md:hidden"
                            aria-label="Buka navigasi"
                            ><Menu class="size-5" /></Button></SheetTrigger
                    ><SheetContent class="w-72 bg-card"
                        ><SheetHeader
                            ><SheetTitle>Nutriva</SheetTitle
                            ><SheetDescription
                                >Navigasi dashboard</SheetDescription
                            ></SheetHeader
                        >
                        <nav
                            aria-label="Navigasi mobile"
                            class="mt-6 grid gap-2 px-4"
                        >
                            <Link
                                :href="dashboard()"
                                class="rounded-xl bg-accent px-4 py-3 text-sm font-medium"
                                @click="menuOpen = false"
                                >Overview</Link
                            ><a
                                v-for="section in [
                                    ...sections,
                                    {
                                        label: 'Peringatan',
                                        anchor: 'peringatan',
                                    },
                                ]"
                                :key="section.anchor"
                                :href="`#${section.anchor}`"
                                class="rounded-xl px-4 py-3 text-sm hover:bg-muted"
                                @click="menuOpen = false"
                                >{{ section.label }}</a
                            >
                        </nav></SheetContent
                    ></Sheet
                >
            </div>
        </div>
    </header>
</template>
