<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import type { BreadcrumbItemType, NavItem } from '@/types';
import { BookOpenIcon, StarIcon, TagIcon } from 'lucide-vue-next';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

const mainNavItems: NavItem[] = [
    {
        title: 'Artikel',
    },
    {
        title: 'Semua Artikel',
        href: '/app/artikel',
        icon: BookOpenIcon,
    },
    {
        title: 'Semua Kategori',
        href: '/app/kategori',
        icon: StarIcon,
    },
    {
        title: 'Semua Tag',
        href: '/app/tag',
        icon: TagIcon,
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs" :sidebar-menus="mainNavItems">
        <slot />
    </AppLayout>
</template>
