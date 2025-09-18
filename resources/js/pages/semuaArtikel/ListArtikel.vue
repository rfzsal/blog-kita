<script setup lang="ts">
import FilterTable, { FilterTableFilter, FilterTableHeader } from '@/components/FilterTable.vue';
import { Post } from '@/types';
import { router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import LinkPreview from './LinkPreview.vue';

interface Props {
    data: Post[];
    total: number;
    currentPage: number;
    lastPage: number;
    pagination: string[];
    queries: Record<string, any>;
    categories: { id: number; name: string }[];
}

const props = defineProps<Props>();

const PAGE_URL = '/app/artikel';

const formattedData = computed(() => {
    return props.data.map((item) => {
        return {
            ...item,
            title: item.post.title,
            image: item.post.image ? item.post.image : 'https://placehold.co/1920x1080/jpg?text=No+Image',
            slug: `https://blogkita.id/artikel/${item.post.slug}`,
            category_name: item.category
                ? item.category.name
                      .split(' ')
                      .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                      .join(' ')
                : 'Tanpa Kategori',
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
        label: 'Gambar',
        value: 'image',
        image: true,
        align: 'left',
    },
    {
        label: 'Judul Artikel',
        value: 'title',
        subtitle: 'category_name',
        align: 'left',
        width: 'w-11/12',
        sort: sortBy.value.sort === 'title' ? sortBy.value.direction : 'none',
    },
    {
        label: 'Preview',
        component: LinkPreview,
        value: 'slug',
        align: 'center',
    },
    {
        label: 'Jumlah View',
        value: 'view_count',
        align: 'center',
        sort: sortBy.value.sort === 'view' ? sortBy.value.direction : 'none',
    },
    {
        label: 'Waktu Terbit',
        value: 'published_at',
        align: 'center',
        dateWithTime: true,
        sort: sortBy.value.sort === 'published_at' ? sortBy.value.direction : 'none',
    },
]);

const filters = ref<FilterTableFilter[]>([
    {
        label: 'Semua Artikel',
        value: 'all',
        data: 'status',
        checked: !props.queries?.status,
    },
    ...props.categories.map((cat) => ({
        label: cat.name
            .split(' ')
            .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
            .join(' '),
        value: cat.id.toString(),
        data: 'status',
        checked: props.queries?.status === cat.id.toString(),
        hidden: true,
    })),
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

    if (!confirm('Apakah Anda yakin ingin menghapus artikel ini?')) {
        return;
    }

    disableTable.value = true;

    router.post(
        '/app/artikel/hapus',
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

const handleSelectItem = ({ post }: Post) => {
    router.visit(`/app/artikel/ubah/${post.slug}`, {});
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
