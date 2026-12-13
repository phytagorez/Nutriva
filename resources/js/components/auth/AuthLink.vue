<script setup lang="ts">
import type { LinkComponentBaseProps } from '@inertiajs/core';
import TextLink from '@/components/TextLink.vue';

defineProps<{ href: LinkComponentBaseProps['href'] }>();
</script>

<template>
    <TextLink
        :href="href"
        prefetch="mount"
        cache-for="15s"
        cache-tags="auth-pages"
        :view-transition="false"
    >
        <slot />
    </TextLink>
</template>
