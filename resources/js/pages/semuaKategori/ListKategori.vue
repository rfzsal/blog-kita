<script setup lang="ts">
import FilterTable, { FilterTableFilter, FilterTableHeader } from '@/components/FilterTable.vue';
import { Category } from '@/types';
import { router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import UbahKategori from './UbahKategori.vue';

interface Props {
    data: Category[];
    total: number;
    currentPage: number;
    lastPage: number;
    pagination: string[];
    queries: Record<string, any>;
}

const props = defineProps<Props>();

const PAGE_URL = '/app/kategori';

const formattedData = computed(() => {
    return props.data.map((item) => {
        return {
            ...item,
            name: item.name
                .split(' ')
                .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                .join(' '),
        };
    });
});

const disableTable = ref(false);
const selectedItem = ref<Category | null>(null);

const sortBy = computed(() => {
    const sort = props.queries.sort;
    const direction = props.queries.direction;
    return { sort, direction };
});

const headers = ref<FilterTableHeader[]>([
    {
        label: 'Kategori',
        value: 'name',
        align: 'left',
        width: 'w-12/12',
        sort: sortBy.value.sort === 'name' ? sortBy.value.direction : 'none',
    },
    {
        label: 'Jumlah Artikel',
        value: 'post_metadatas_count',
        align: 'center',
        sort: sortBy.value.sort === 'post_metadatas_count' ? sortBy.value.direction : 'none',
    },
]);

const filters = ref<FilterTableFilter[]>([
    {
        label: 'Semua Kategori',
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
        PAGE_URL,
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
        PAGE_URL,
        {
            ...props.queries,
            search: '',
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
        PAGE_URL,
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
        PAGE_URL,
        {
            ...props.queries,
            page: pageNumber,
        },
        {
            preserveScroll: true,
        },
    );
};

const handleDelete = (ids: number[]) => {
    if (ids.length === 0) {
        return;
    }

    if (!confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
        return;
    }

    disableTable.value = true;

    router.post(
        PAGE_URL + '/hapus',
        {
            ids,
        },
        {
            onFinish: () => {
                disableTable.value = false;
            },
        },
    );
};

const handleSelectItem = (category: Category) => {
    selectedItem.value = category;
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
    <UbahKategori :category="selectedItem" @close="selectedItem = null" />

    <div class="w-full rounded-lg border bg-background p-4">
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
            disable-sort
            @search="handleSearch"
            @filter="handleChangeFilter"
            @sort="handleChangeSort"
            @page="handleChangePage"
            @delete="handleDelete"
            @item="handleSelectItem"
        />
    </div>
</template>
