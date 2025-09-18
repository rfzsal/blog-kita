<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { CpuIcon, HomeIcon, Users2Icon } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';
import SearchDialog from './SearchDialog.vue';

const page = usePage();

const isScrolled = ref(false);

const handleScroll = () => {
    isScrolled.value = window.scrollY > 32;
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <nav
        :class="[
            'fixed top-0 left-1/2 z-50 w-full -translate-x-1/2 py-4 transition-colors duration-300',
            isScrolled ? 'bg-background/50 shadow backdrop-blur-lg' : 'bg-transparent',
            'px-4 md:px-8',
        ]"
    >
        <div class="mx-auto w-full max-w-7xl">
            <div class="flex w-full items-center justify-between gap-4 py-0 md:py-2">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <Link href="/" class="flex items-center">
                        <img src="/images/logo.png" alt="Logo" class="h-10 w-auto md:h-14" />
                    </Link>
                </div>
                <!-- Menus (centered) -->
                <div class="hidden flex-1 justify-center md:flex">
                    <div class="flex items-center gap-12">
                        <Link
                            href="/"
                            class="text-lg font-semibold text-gray-600 transition hover:text-blue-600"
                            :class="{ active: page.url === '/' || page.url.includes('artikel') }"
                        >
                            Artikel
                        </Link>
                        <Link
                            href="/kunjungan"
                            class="text-lg font-semibold text-gray-600 transition hover:text-blue-600"
                            :class="{ active: page.url.includes('kunjungan') }"
                            >Kunjungan</Link
                        >
                        <Link href="/app" class="text-lg font-semibold text-gray-600 transition hover:text-blue-600">Admin</Link>
                    </div>
                </div>
                <!-- Search Button -->
                <SearchDialog />
            </div>
        </div>
    </nav>

    <nav
        class="fixed bottom-0 left-0 z-50 flex w-full items-center justify-around border-t bg-background/50 px-2 py-2 shadow backdrop-blur-lg md:hidden"
    >
        <Link
            href="/"
            class="flex flex-1 flex-col items-center"
            :class="{
                'text-blue-600': page.url === '/' || page.url.includes('artikel'),
                'text-gray-500': !(page.url === '/' || page.url.includes('artikel')),
            }"
        >
            <HomeIcon class="mb-0.5 h-6 w-6" />
            <span class="text-xs">Artikel</span>
        </Link>
        <Link
            href="/kunjungan"
            class="flex flex-1 flex-col items-center"
            :class="{ 'text-blue-600': page.url.includes('kunjungan'), 'text-gray-500': !page.url.includes('kunjungan') }"
        >
            <Users2Icon class="mb-0.5 h-6 w-6" />
            <span class="text-xs">Kunjungan</span>
        </Link>
        <Link href="/app" class="flex flex-1 flex-col items-center text-gray-500">
            <CpuIcon class="mb-0.5 h-6 w-6" />
            <span class="text-xs">Admin</span>
        </Link>
    </nav>
</template>

<style scoped>
.active {
    color: var(--color-blue-600);
    border-color: var(--color-blue-600);
    border-bottom-style: var(--tw-border-style);
    border-bottom-width: 2px;
}
</style>
