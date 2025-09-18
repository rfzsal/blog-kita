<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Category, type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import ListKategori from './ListKategori.vue';

interface Props {
    data: Category[];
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
    <Head title="Semua Kategori" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <ListKategori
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
