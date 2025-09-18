<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { LoaderCircle, SearchIcon } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref, watch } from 'vue';

import { Dialog, DialogContent } from './ui/dialog';
import { Input } from './ui/input';

let idleTimeout: ReturnType<typeof setTimeout> | null = null;

const isOpen = ref(false);
const query = ref('');

const handleKeyPress = (event: KeyboardEvent) => {
    if (!isOpen.value) return;
    if (query.value.trim() === '') return;

    if (event.key === 'Enter') {
        if (idleTimeout) clearTimeout(idleTimeout);
        isOpen.value = false;

        router.visit(`/artikel/?search=${encodeURIComponent(query.value)}`);
    }
};

const openDialog = () => {
    isOpen.value = true;
};

const closeDialog = () => {
    isOpen.value = false;
    query.value = '';
};

onMounted(() => {
    window.addEventListener('keypress', handleKeyPress);
});

onUnmounted(() => {
    window.removeEventListener('keypress', handleKeyPress);
    if (idleTimeout) clearTimeout(idleTimeout);
});

watch(query, (newQuery) => {
    if (idleTimeout) clearTimeout(idleTimeout);

    if (newQuery.length > 3) {
        idleTimeout = setTimeout(() => {
            if (idleTimeout) clearTimeout(idleTimeout);
            isOpen.value = false;

            router.visit(`/artikel/?search=${encodeURIComponent(newQuery)}`);
        }, 2000);
    }
});
</script>

<template>
    <div class="flex-shrink-0">
        <button @click="openDialog" class="cursor-pointer rounded-full bg-transparent p-2 transition hover:bg-gray-100 dark:hover:bg-gray-700">
            <SearchIcon class="h-5 w-5 text-gray-600 dark:text-gray-300" />
        </button>
    </div>
    <Dialog :open="isOpen" @update:open="closeDialog">
        <DialogContent class="p-0 pt-1 pb-2 sm:max-w-[425px]">
            <div>
                <LoaderCircle v-if="query.length > 3" class="absolute top-[47%] left-3 h-5 w-5 -translate-y-1/2 animate-spin text-gray-500" />
                <SearchIcon v-else class="absolute top-[47%] left-3 h-5 w-5 -translate-y-1/2 text-gray-500" />
                <Input placeholder="Cari artikel..." v-model="query" class="shadow-none border-0 pl-12 focus-visible:border-0 focus-visible:ring-0" />
            </div>
        </DialogContent>
    </Dialog>
</template>
