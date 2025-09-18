<script setup lang="ts">
import BlobBackground from '@/components/BlobBackground.vue';
import FilterTable, { FilterTableFilter, FilterTableHeader } from '@/components/FilterTable.vue';
import HomeNav from '@/components/HomeNav.vue';
import { Post } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

interface Props {
    data: Post[];
    total: number;
    currentPage: number;
    lastPage: number;
    pagination: string[];
    queries: Record<string, any>;
}

const props = defineProps<Props>();

const formattedData = computed(() => {
    return props.data.map((item) => {
        return {
            ...item,
            title: item.post.title,
        };
    });
});

const disableTable = ref(false);

const sortBy = computed(() => {
    const sort = props.queries.sort;
    const direction = props.queries.direction;
    return { sort, direction };
});

const headers = ref<FilterTableHeader[]>([
    {
        label: 'Judul Artikel',
        value: 'title',
        align: 'left',
        width: 'w-12/12',
        sort: sortBy.value.sort === 'title' ? sortBy.value.direction : 'none',
    },
    {
        label: 'Jumlah View',
        value: 'view_count',
        align: 'center',
        sort: sortBy.value.sort === 'view' ? sortBy.value.direction : 'none',
    },
]);

const filters = ref<FilterTableFilter[]>([
    {
        label: 'Artikel Populer',
        value: 'all',
        data: 'status',
        checked: !props.queries?.status,
    },
]);

const handleChangeSort = (header: FilterTableHeader) => {
    headers.value.forEach((h) => {
        if (h.sort) {
            if (h.value === header.value) {
                h.sort = header.sort === 'asc' ? 'desc' : 'asc';
            } else {
                h.sort = 'none';
            }
        }
    });

    router.get(
        '/kunjungan',
        {
            ...props.queries,
            sort: header.value,
            direction: header.sort,
        },
        {
            preserveScroll: true,
            preserveState: true,
        },
    );
};

const handleChangeFilter = (filter: FilterTableFilter) => {
    filters.value.forEach((f) => {
        f.checked = f.value === filter.value;
    });

    const statusValue = filter.value === 'all' ? undefined : filter.value;

    router.get(
        '/kunjungan',
        {
            ...props.queries,
            status: statusValue,
        },
        {
            preserveScroll: true,
            preserveState: true,
        },
    );
};

const handleSearch = (search: string) => {
    router.get(
        '/kunjungan',
        {
            ...props.queries,
            search,
        },
        {
            preserveScroll: true,
        },
    );
};

const handleChangePage = (page: string) => {
    const pageNumber = parseInt(page.split('page=')[1], 10);

    router.get(
        '/kunjungan',
        {
            ...props.queries,
            page: pageNumber,
        },
        {
            preserveScroll: true,
        },
    );
};

const handleSelectItem = ({ post }: Post) => {
    router.visit(`/artikel/${post.slug}`);
};

watch(
    () => props.queries,
    (newQueries) => {
        headers.value.forEach((h) => {
            if (h.sort) {
                h.sort = h.value === newQueries.sort ? newQueries.direction : 'none';
            }
        });

        filters.value.forEach((f) => {
            if (newQueries.status) {
                f.checked = f.value === newQueries.status;
            } else {
                f.checked = f.value === 'all';
            }
        });
    },
    { immediate: true },
);
</script>

<template>
    <Head>
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <div class="relative flex min-h-screen flex-col bg-[#FDFDFC] p-6 lg:p-8 dark:bg-[#0a0a0a]">
        <BlobBackground />

        <HomeNav />

        <section class="z-10 mx-auto mt-24 flex w-full max-w-7xl flex-1 gap-16 md:mt-40">
            <div class="w-full rounded-lg border bg-background p-8 pt-4">
                <FilterTable
                    :data="formattedData"
                    :search="queries.search || ''"
                    :headers="headers"
                    :filters="filters"
                    :total="total"
                    :current-page="currentPage"
                    :last-page="lastPage"
                    :pagination="pagination"
                    :disabled="disableTable"
                    disable-download
                    disable-select
                    disable-sort
                    disable-footer
                    @search="handleSearch"
                    @filter="handleChangeFilter"
                    @sort="handleChangeSort"
                    @page="handleChangePage"
                    @item="handleSelectItem"
                />
            </div>
        </section>

        <footer class="z-10 mx-auto mt-24 w-full max-w-7xl pb-[64px] text-center text-sm text-gray-500 md:mt-32 md:pb-0 dark:text-gray-400">
            &copy; {{ new Date().getFullYear() }} Blog Kita. All rights reserved.
        </footer>
    </div>
</template>
