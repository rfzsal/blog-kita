<script setup lang="ts">
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { Post, type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { PencilIcon } from 'lucide-vue-next';
import ListArtikel from './ListArtikel.vue';

interface Props {
    data: Post[];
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
        title: 'Semua Artikel',
        href: '/semua-artikel',
    },
];
</script>

<template>
    <Head title="Semua Artikel" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div>
                <Link class="inline-block" href="/app/artikel/buat">
                    <Button class="flex w-full cursor-pointer items-center">
                        <span><PencilIcon class="h-4 w-4" /></span>
                        <span>Buat Artikel</span>
                    </Button>
                </Link>
            </div>
            <ListArtikel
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
