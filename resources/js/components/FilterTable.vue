<script setup lang="ts">
import { formatDate } from '@/lib/date';
import {
    ArrowDownIcon,
    ArrowUpDownIcon,
    ArrowUpIcon,
    ChevronDownIcon,
    DatabaseIcon,
    DownloadCloudIcon,
    FilterIcon,
    SearchIcon,
    XIcon,
} from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';
import { Badge } from './ui/badge';
import { Button } from './ui/button';
import { Checkbox } from './ui/checkbox';
import { Input } from './ui/input';
import { Popover, PopoverContent, PopoverTrigger } from './ui/popover';
import { Separator } from './ui/separator';

export interface FilterTableHeader {
    label: string;
    value: string;
    component?: any;
    subtitle?: string;
    align: 'left' | 'right' | 'center';
    number?: boolean;
    date?: boolean;
    dateWithTime?: boolean;
    prefix?: string;
    suffix?: string;
    image?: boolean;
    badge?: Array<{
        label: string;
        color: 'default' | 'secondary' | 'destructive';
    }>;
    sort?: 'asc' | 'desc' | 'none';
    width?: 'w-11/12' | 'w-4/5' | 'w-12/12';
    counter?: boolean;
}

export interface FilterTableData {
    [key: string]: string | number | boolean | null | undefined | object;
}

export interface FilterTableFilter {
    label: string;
    value: string;
    data: string;
    checked: boolean;
    hidden?: boolean;
}

interface Props {
    headers: FilterTableHeader[];
    data: FilterTableData[];
    groupBy?: string;
    filters?: FilterTableFilter[];
    search?: string;
    total?: number;
    currentPage?: number;
    lastPage?: number;
    pagination?: string[];
    disableSelect?: boolean;
    disableFooter?: boolean;
    disableHeader?: boolean;
    disableDownload?: boolean;
    disableSort?: boolean;
    disabled?: boolean;
    searchPlaceholder?: string;
}

const props = defineProps<Props>();
const emit = defineEmits(['filter', 'sort', 'search', 'page', 'item', 'delete', 'download']);

const itemData = ref<FilterTableData[]>(props.data.map((item) => ({ ...item, checked: false })));

const groupedData = computed(() => {
    if (!props.groupBy) return {};
    const groups: Record<string, FilterTableData[]> = {};
    itemData.value.forEach((row) => {
        const key = String(row[props.groupBy as string] ?? 'Other');
        if (!groups[key]) groups[key] = [];
        groups[key].push(row);
    });
    return groups;
});

const checked = computed(() => {
    return itemData.value.filter((item) => item.checked).map((item) => item.id);
});

const checkedAll = ref(false);

const checkAll = (value: boolean | 'indeterminate') => {
    const booleanValue = value === true;
    itemData.value.slice(0, 10).forEach((item) => {
        item.checked = booleanValue;
    });
};

const smartPagination = computed(() => {
    if (props.currentPage && props.lastPage) {
        return useSmartPagination(props.currentPage, props.lastPage);
    }
    return [];
});

const searchQuery = ref(props.search || '');
const searchToggle = ref(props.search ? true : false);

const toggleSearch = (toggle: boolean) => {
    searchToggle.value = toggle;
    searchQuery.value = '';

    if (!toggle) {
        emit('filter', {
            label: '',
            value: 'all',
            data: '',
            checked: true,
        });
    }
};

const emitFilter = (filter: FilterTableFilter) => {
    emit('filter', filter);
};

const emitSort = (header: FilterTableHeader, changeSort: boolean = true) => {
    if (!changeSort) {
        header.sort = 'desc';
    }

    emit('sort', header);
};

const openImage = (image: string) => {
    const base64Pattern = /^data:image\/[a-zA-Z]+;base64,/;
    if (!base64Pattern.test(image)) {
        return window.open(image, '_blank');
    }
    const base64 = image;

    // Split to get only base64 content (after comma)
    const [header, data] = base64.split(',');

    // Get MIME type from header
    const mimeMatch = header.match(/data:(.*);base64/);
    const mimeType = mimeMatch ? mimeMatch[1] : 'image/png';

    // Decode base64
    const byteString = atob(data);
    const byteNumbers = new Array(byteString.length).fill(0).map((_, i) => byteString.charCodeAt(i));
    const byteArray = new Uint8Array(byteNumbers);

    // Create a Blob
    const blob = new Blob([byteArray], { type: mimeType });

    // Create a blob URL
    const blobUrl = URL.createObjectURL(blob);

    // Open in a new tab
    window.open(blobUrl, '_blank');
};

const changeSort = (sort: 'asc' | 'desc') => {
    const sortedHeaders = props.headers.filter((header) => header.sort === sort);
    if (sortedHeaders.length > 0) {
        emit('sort', sortedHeaders[0]);
    }
};

const useSmartPagination = (current: number, total: number) => {
    const delta = 1;
    const range = Array.from({ length: total }, (_, i) => i + 1).filter(
        (i) => i === 1 || i === total || (i >= current - delta && i <= current + delta),
    );

    return range.reduce((acc: (number | string)[], i, idx) => {
        if (idx > 0 && i - range[idx - 1] > 1) acc.push('...');
        acc.push(i);
        return acc;
    }, []);
};

const downloadReportData = () => {
    emit('download');
};

watch(
    () => props.data,
    (newData) => {
        itemData.value = newData.map((item) => ({
            ...item,
            checked: false,
        }));
        checkedAll.value = false;
    },
    { deep: true },
);

watch(
    () => props.search,
    (newSearch) => {
        searchToggle.value = !!newSearch;
        searchQuery.value = newSearch || '';
    },
);

watch(checked, (newData) => {
    if (newData.length === 0) {
        checkedAll.value = false;
        return;
    }

    checkedAll.value = newData.length >= 10 || newData.length === itemData.value.length;
});
</script>

<template>
    <div class="relative">
        <div v-if="disabled" class="absolute inset-0 z-10 bg-gray-100 opacity-0 dark:bg-gray-700 dark:opacity-50"></div>

        <div class="flex h-full flex-col">
            <div v-if="!disableSelect" class="p-4 px-0" v-show="checked.length > 0">
                <div class="flex items-center gap-2">
                    <Button variant="outline" size="sm" @click="checkAll(false)" class="cursor-pointer rounded-none font-semibold">
                        {{ checked.length }} Terpilih <XIcon class="ml-1 h-3 w-3" />
                    </Button>

                    <div class="h-6">
                        <Separator orientation="vertical" />
                    </div>

                    <Button @click="emit('delete', checked)" variant="destructive" size="sm" class="cursor-pointer rounded-none font-semibold">
                        Hapus Data
                    </Button>
                </div>
            </div>
            <div class="p-4 px-0" v-if="!disableHeader" v-show="checked.length === 0">
                <div class="flex items-center justify-between">
                    <div v-if="!searchToggle" class="flex items-center gap-2 overflow-x-auto pr-2 md:pr-0">
                        <template v-for="(filter, index) in filters" :key="index">
                            <Button
                                v-show="filter.hidden !== true"
                                @click="emitFilter(filter)"
                                variant="ghost"
                                size="sm"
                                :class="[
                                    'cursor-pointer rounded-none border-b-2 font-semibold',
                                    filter.checked ? 'border-primary' : 'border-transparent',
                                ]"
                            >
                                {{ filter.label }}
                            </Button>
                        </template>
                    </div>
                    <div v-if="searchToggle" class="w-full pr-4 md:pr-0">
                        <form @submit.prevent="emit('search', searchQuery)">
                            <Input v-model="searchQuery" type="search" :placeholder="searchPlaceholder || 'Cari data...'" class="h-8 w-full" />
                        </form>
                    </div>
                    <div class="md:pl-o flex items-center gap-2 border-l border-sidebar-border/70 pl-4 md:border-l-0 dark:border-sidebar-border">
                        <Button class="cursor-pointer" v-if="searchToggle" variant="outline" size="sm" @click="toggleSearch(false)"> Cancel </Button>
                        <Button class="cursor-pointer" v-if="!searchToggle" variant="outline" size="sm" @click="toggleSearch(true)">
                            <SearchIcon class="h-4 w-4" />
                            <FilterIcon class="h-4 w-4" />
                        </Button>

                        <Popover v-if="!disableSort">
                            <PopoverTrigger>
                                <Button variant="outline" size="sm" class="cursor-pointer"> <ArrowUpDownIcon class="h-4 w-4" /> </Button
                            ></PopoverTrigger>
                            <PopoverContent align="end">
                                <div>
                                    <p class="text-sm">Sort by</p>
                                    <div class="mt-2 flex flex-col gap-1">
                                        <template v-for="(header, index) in headers" :key="index">
                                            <button
                                                @click="emitSort(header, false)"
                                                v-if="header.sort"
                                                class="group flex w-full items-center gap-2 p-2 text-sm text-gray-700 hover:cursor-pointer hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600"
                                            >
                                                <div class="flex items-center gap-2">
                                                    <div class="flex h-4 w-4 items-center justify-center rounded-full border border-primary">
                                                        <div
                                                            :class="[
                                                                'mt-[0.6px] ml-[0.6px] h-2 w-2 rounded-full',
                                                                header.sort !== 'none' ? 'bg-primary' : 'bg-none group-hover:bg-muted-foreground',
                                                            ]"
                                                        ></div>
                                                    </div>
                                                </div>
                                                {{ header.label }}
                                            </button>
                                        </template>
                                    </div>

                                    <Separator class="my-2" />

                                    <div class="flex flex-col gap-1">
                                        <button
                                            @click="changeSort('desc')"
                                            class="flex w-full items-center gap-2 rounded-sm p-2 text-sm text-gray-700 hover:cursor-pointer hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600"
                                            :class="{
                                                'bg-gray-200 dark:bg-gray-700': headers.some((header) => header.sort === 'asc'),
                                            }"
                                        >
                                            <ArrowUpIcon class="h-4 w-4" />
                                            {{ headers.some((header) => header.sort !== 'none' && header.date) ? 'Oldest first' : 'A - Z' }}
                                        </button>
                                        <button
                                            @click="changeSort('asc')"
                                            class="flex w-full items-center gap-2 p-2 text-sm text-gray-700 hover:cursor-pointer hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600"
                                            :class="{
                                                'bg-gray-200 dark:bg-gray-700': headers.some((header) => header.sort === 'desc'),
                                            }"
                                        >
                                            <ArrowDownIcon class="h-4 w-4" />
                                            {{ headers.some((header) => header.sort !== 'none' && header.date) ? 'Newest first' : 'Z - A' }}
                                        </button>
                                    </div>
                                </div>
                            </PopoverContent>
                        </Popover>

                        <Button v-if="!disableDownload" @click="downloadReportData" variant="outline" size="sm" class="cursor-pointer">
                            <DownloadCloudIcon class="h-4 w-4" />
                        </Button>
                    </div>
                </div>
                <div v-if="searchToggle && filters && filters.length > 1" class="mt-4 border-t pt-2">
                    <Popover>
                        <PopoverTrigger>
                            <Button
                                variant="outline"
                                size="sm"
                                class="mt-2 cursor-pointer"
                                :class="filters?.some((filter) => filter.value === 'all' && filter.checked) ? 'border' : 'border-dashed'"
                            >
                                <template v-if="filters?.some((filter) => filter.value !== 'all' && filter.checked)">
                                    Filter: {{ filters.find((filter) => filter.checked)?.label }}
                                </template>
                                <template v-else> Filter </template>

                                <ChevronDownIcon v-if="filters?.some((filter) => filter.value === 'all' && filter.checked)" class="ml-1 h-3 w-3" />

                                <button
                                    class="hover:cursor-pointer"
                                    @click.stop="
                                        emitFilter({
                                            label: '',
                                            value: 'all',
                                            data: '',
                                            checked: true,
                                        })
                                    "
                                    v-else
                                >
                                    <XIcon class="ml-1 h-3 w-3" />
                                </button>
                            </Button>
                        </PopoverTrigger>
                        <PopoverContent align="start">
                            <div>
                                <p class="text-sm">Filter by</p>
                                <div class="mt-2 flex flex-col gap-1">
                                    <template v-for="(filter, index) in filters" :key="index">
                                        <button
                                            @click="emitFilter(filter)"
                                            class="group flex w-full items-center gap-2 p-2 text-sm text-gray-700 hover:cursor-pointer hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600"
                                        >
                                            <div class="flex items-center gap-2">
                                                <div class="flex h-4 w-4 items-center justify-center rounded-full border border-primary">
                                                    <div
                                                        :class="[
                                                            'mt-[0.6px] ml-[0.6px] h-2 w-2 rounded-full',
                                                            filter.checked ? 'bg-primary' : 'bg-none group-hover:bg-muted-foreground',
                                                        ]"
                                                    ></div>
                                                </div>
                                            </div>
                                            {{ filter.label }}
                                        </button>
                                    </template>
                                </div>

                                <Separator class="my-2" />

                                <div class="flex flex-col gap-1">
                                    <Button
                                        class="cursor-pointer"
                                        @click="
                                            emitFilter({
                                                label: '',
                                                value: 'all',
                                                data: '',
                                                checked: true,
                                            })
                                        "
                                        variant="ghost"
                                        >Clear Filter</Button
                                    >
                                </div>
                            </div>
                        </PopoverContent>
                    </Popover>
                </div>
            </div>
            <div class="w-full overflow-x-auto">
                <table class="w-full table-auto border-collapse overflow-hidden">
                    <thead class="bg-gray-100 dark:bg-gray-800">
                        <tr>
                            <th v-if="!disableSelect" class="w-[20px] p-4 text-center">
                                <Checkbox v-model="checkedAll" @update:model-value="checkAll" />
                            </th>
                            <th
                                v-for="(header, index) in headers"
                                :key="index"
                                :class="[
                                    'p-4 text-sm font-semibold whitespace-nowrap text-gray-600 dark:text-gray-400',
                                    header.align === 'left' ? 'text-left' : header.align === 'right' ? 'text-right' : 'text-center',
                                    header.image ? 'w-1/12' : header.width,
                                ]"
                            >
                                <template v-if="header.sort">
                                    <button class="hover:cursor-pointer" @click="emitSort(header)">
                                        {{ header.label }}
                                        <ArrowDownIcon v-if="header.sort === 'desc'" class="ml-1 inline h-4 w-4" />
                                        <ArrowUpIcon v-if="header.sort === 'asc'" class="ml-1 inline h-4 w-4" />
                                        <ArrowUpDownIcon v-if="header.sort === 'none'" class="ml-1 inline h-4 w-4 text-muted-foreground/25" />
                                    </button>
                                </template>
                                <template v-else> {{ header.label }} </template>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="groupBy">
                            <template v-for="(groupRows, groupName) in groupedData" :key="String(groupName)">
                                <tr>
                                    <th
                                        :colspan="headers.length + (disableSelect ? 0 : 1)"
                                        class="border-b bg-gray-50 px-4 py-2 text-left text-sm font-semibold dark:bg-gray-700"
                                    >
                                        {{ groupName }}
                                    </th>
                                </tr>
                                <tr
                                    v-for="(row, rowIndex) in groupRows"
                                    :key="String(row.id ?? rowIndex)"
                                    class="border-b border-sidebar-border/70 hover:bg-gray-100 dark:border-sidebar-border dark:hover:bg-gray-600"
                                    :class="[row.checked ? 'bg-gray-100 dark:bg-gray-600' : '']"
                                >
                                    <td v-if="!disableSelect" class="p-4 text-center">
                                        <Checkbox v-model="row.checked as boolean" />
                                    </td>
                                    <td
                                        v-for="(header, colIndex) in headers"
                                        :key="colIndex"
                                        :class="[
                                            'p-4 text-sm whitespace-nowrap text-gray-700 dark:text-gray-300',
                                            header.align === 'left' ? 'text-left' : header.align === 'right' ? 'text-right' : 'text-center',
                                            colIndex === 0 ? 'group cursor-pointer' : '',
                                        ]"
                                        @click="emit('item', row)"
                                    >
                                        <template v-if="header.badge">
                                            <Badge :variant="header.badge.find((b) => b.label === row[header.value])?.color || 'default'">
                                                {{ row[header.value] }}
                                            </Badge>
                                        </template>
                                        <template v-else>
                                            <template v-if="header.component">
                                                <component :is="header.component" :data="row[header.value]" />
                                            </template>
                                            <template v-else-if="!header.image">
                                                <p class="font-medium group-hover:underline">
                                                    {{
                                                        (header.prefix ? header.prefix : '') +
                                                        (header.dateWithTime
                                                            ? formatDate(row[header.value] as string, 'dd MMMM yyyy, HH:mm')
                                                            : header.date
                                                              ? formatDate(row[header.value] as string, 'dd MMMM yyyy')
                                                              : header.number
                                                                ? Number(row[header.value]).toLocaleString()
                                                                : row[header.value]) +
                                                        (header.suffix ? header.suffix : '')
                                                    }}
                                                </p>
                                                <p v-if="header.subtitle" class="hover:no-underline">
                                                    {{ row[header.subtitle] }}
                                                </p>

                                                <div v-if="header.counter" class="mt-2 flex items-center gap-2">
                                                    <Button
                                                        variant="outline"
                                                        size="sm"
                                                        @click="row.counter = Math.max(1, (row.counter as number) - 1)"
                                                    >
                                                        -
                                                    </Button>
                                                    <Input
                                                        v-model="row.counter as number"
                                                        type="number"
                                                        class="max-w-24 text-center text-sm"
                                                        min="1"
                                                    />
                                                    <Button variant="outline" size="sm" @click="row.counter = (row.counter as number) + 1">
                                                        +
                                                    </Button>
                                                </div>
                                            </template>
                                            <template v-else>
                                                <div class="flex items-center justify-center">
                                                    <img
                                                        crossorigin="anonymous"
                                                        @click.stop="openImage(row[header.value] as string)"
                                                        :src="row[header.value] as string"
                                                        alt="ItemImage"
                                                        class="w-full cursor-pointer rounded-md object-cover"
                                                    />
                                                </div>
                                            </template>
                                        </template>
                                    </td>
                                </tr>
                            </template>
                            <tr v-if="data.length === 0">
                                <td
                                    :colspan="headers.length + (disableSelect ? 0 : 1)"
                                    class="px-4 py-8 text-center text-gray-500 dark:text-gray-400"
                                >
                                    <DatabaseIcon class="mx-auto mb-2 h-8 w-8 text-gray-500 dark:text-gray-400" />
                                    <p>No data</p>
                                </td>
                            </tr>
                        </template>
                        <template v-else>
                            <tr
                                v-for="(row, rowIndex) in data"
                                :key="rowIndex"
                                class="border-b border-sidebar-border/70 hover:bg-gray-100 dark:border-sidebar-border dark:hover:bg-gray-600"
                                :class="[itemData[rowIndex].checked ? 'bg-gray-100 dark:bg-gray-600' : '']"
                            >
                                <td v-if="!disableSelect" class="p-4 text-center">
                                    <Checkbox v-model="itemData[rowIndex].checked as boolean" />
                                </td>
                                <td
                                    v-for="(header, colIndex) in headers"
                                    :key="colIndex"
                                    :class="[
                                        'p-4 text-sm whitespace-nowrap text-gray-700 dark:text-gray-300',
                                        header.align === 'left' ? 'text-left' : header.align === 'right' ? 'text-right' : 'text-center',
                                        colIndex === 0 ? 'group cursor-pointer' : '',
                                        colIndex === 1 && headers[0]?.image ? 'group cursor-pointer' : '',
                                    ]"
                                    @click="emit('item', row)"
                                >
                                    <template v-if="header.badge">
                                        <Badge :variant="header.badge.find((b) => b.label === row[header.value])?.color || 'default'">
                                            {{ row[header.value] }}
                                        </Badge>
                                    </template>
                                    <template v-else>
                                        <template v-if="header.component">
                                            <component :is="header.component" :data="row[header.value]" />
                                        </template>
                                        <template v-else-if="!header.image">
                                            <p class="font-medium group-hover:underline">
                                                {{
                                                    (header.prefix ? header.prefix : '') +
                                                    (header.dateWithTime
                                                        ? formatDate(row[header.value] as string, 'dd MMMM yyyy, HH:mm')
                                                        : header.date
                                                          ? formatDate(row[header.value] as string, 'dd MMMM yyyy')
                                                          : header.number
                                                            ? Number(row[header.value]).toLocaleString()
                                                            : row[header.value]) +
                                                    (header.suffix ? header.suffix : '')
                                                }}
                                            </p>
                                            <p v-if="header.subtitle" class="hover:no-underline">
                                                {{ row[header.subtitle] }}
                                            </p>

                                            <div v-if="header.counter" class="mt-2 flex items-center gap-2">
                                                <Button
                                                    variant="outline"
                                                    size="sm"
                                                    @click="itemData[rowIndex].counter = Math.max(1, (itemData[rowIndex].counter as number) - 1)"
                                                >
                                                    -
                                                </Button>
                                                <Input
                                                    v-model="itemData[rowIndex].counter as number"
                                                    type="number"
                                                    class="max-w-24 text-center text-sm"
                                                    min="1"
                                                />
                                                <Button
                                                    variant="outline"
                                                    size="sm"
                                                    @click="itemData[rowIndex].counter = (itemData[rowIndex].counter as number) + 1"
                                                >
                                                    +
                                                </Button>
                                            </div>
                                        </template>
                                        <template v-else>
                                            <div class="flex items-center justify-center">
                                                <img
                                                    crossorigin="anonymous"
                                                    @click.stop="openImage(row[header.value] as string)"
                                                    :src="row[header.value] as string"
                                                    alt="ItemImage"
                                                    class="w-full cursor-pointer rounded-md object-cover"
                                                />
                                            </div>
                                        </template>
                                    </template>
                                </td>
                            </tr>
                            <tr v-if="data.length === 0">
                                <td colspan="100%" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                    <DatabaseIcon class="mx-auto mb-2 h-8 w-8 text-gray-500 dark:text-gray-400" />
                                    <p>No data</p>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="p-4" v-if="!disableFooter">
                <div class="flex items-center justify-between">
                    <p v-if="data.length" class="text-sm text-gray-600 dark:text-gray-400">
                        Showing <strong>{{ data.length }}</strong> data of <strong>{{ total }}</strong>
                    </p>

                    <div v-if="pagination && pagination.length > 1" class="flex items-center gap-2">
                        <Button
                            v-for="page in smartPagination"
                            :disabled="page === '...'"
                            :key="page"
                            :variant="page === currentPage ? 'default' : 'outline'"
                            size="sm"
                            @click="emit('page', pagination[Number(page) - 1])"
                        >
                            {{ page }}
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
