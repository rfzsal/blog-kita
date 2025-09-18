<script setup lang="ts">
import { SidebarGroup, SidebarGroupLabel, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';

defineProps<{
    items: NavItem[];
}>();

const page = usePage();
</script>

<template>
    <SidebarGroup class="mt-4 gap-1 px-0 py-0">
        <template v-for="item in items" :key="item.title">
            <SidebarGroupLabel v-if="!item.href">{{ item.title }}</SidebarGroupLabel>
            <SidebarMenu v-else class="mb-2">
                <SidebarMenuItem>
                    <SidebarMenuButton variant="minimal" as-child :is-active="page.url.includes(item.href)" :tooltip="item.title">
                        <Link :href="item.href">
                            <component :is="item.icon" />
                            <span>{{ item.title }}</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </template>
    </SidebarGroup>
</template>
