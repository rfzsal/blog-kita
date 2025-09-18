<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Tag, type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import ListTag from './ListTag.vue';

interface Props {
    data: Tag[];
    total: number;
    currentPage: number;
    lastPage: number;
    pagination: string[];
    queries: Record<string, any>;
    flash?: {
        success?: string;
        error?: string;
        warning?: string;
        info?: string;
    };
    categories: { id: number; name: string }[];
}

defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Semua Kategori',
        href: '/semua-kategori',
    },
];
</script>

<template>
    <Head title="Semua Tag" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <ListTag
                :data="data"
                :total="total"
                :current-page="currentPage"
                :last-page="lastPage"
                :pagination="pagination"
                :queries="queries"
                :categories="categories"
            />
        </div>
    </AppLayout>
</template>
