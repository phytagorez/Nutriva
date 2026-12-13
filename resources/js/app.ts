import { createInertiaApp } from '@inertiajs/vue3';
import { initializeTheme } from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import AdminAuthLayout from '@/layouts/admin/AdminAuthLayout.vue';
import AdminLayout from '@/layouts/admin/AdminLayout.vue';
import { initializeFlashToast } from '@/lib/flashToast';

const appName = import.meta.env.VITE_APP_NAME || 'Nutriva';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name.startsWith('admin/auth/'):
                return AdminAuthLayout;
            case name.startsWith('admin/'):
                return AdminLayout;
            case name === 'Welcome':
                return null;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (
                    shouldFocus.value !== false &&
                    window.matchMedia('(hover: hover) and (pointer: fine)')
                        .matches
                ) {
                    el.focus({ preventScroll: true });
                }
            },
        });
    },
    progress: {
        color: '#688F4D',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

// This will listen for flash toast data from the server...
initializeFlashToast();
