<script setup lang="ts">
import NavMain from '@/components/NavMain.vue';
import { Sidebar, SidebarContent, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import AppLogo from './AppLogo.vue';

interface Props {
    sidebarMenus?: NavItem[];
}

withDefaults(defineProps<Props>(), {
    sidebarMenus: () => [],
});
</script>

<template>
    <Sidebar collapsible="offcanvas" variant="floating">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton class="hover:bg-transparent active:bg-transparent" size="lg" as-child>
                        <Link :href="route('app')">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="sidebarMenus" />
        </SidebarContent>
    </Sidebar>
    <slot />
</template>
