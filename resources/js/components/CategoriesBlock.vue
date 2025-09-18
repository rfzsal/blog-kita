<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface Props {
    categories: string[];
}

defineProps<Props>();

const tailwindColors = [
    'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-100',
    'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-100',
    'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-100',
    'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-100',
    'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-100',
    'bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-100',
    'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-100',
];

const imageColors = [
    'from-blue-400 to-blue-600',
    'from-green-400 to-green-600',
    'from-yellow-400 to-yellow-600',
    'from-red-400 to-red-600',
    'from-purple-400 to-purple-600',
    'from-pink-400 to-pink-600',
    'from-indigo-400 to-indigo-600',
];

const getColorClass = (category: string) => {
    let hash = 0;
    for (let i = 0; i < category.length; i++) {
        hash = category.charCodeAt(i) + ((hash << 5) - hash);
    }
    return tailwindColors[Math.abs(hash) % tailwindColors.length];
};

const c = (category: string) => {
    let hash = 0;
    for (let i = 0; i < category.length; i++) {
        hash = category.charCodeAt(i) + ((hash << 5) - hash);
    }
    return imageColors[Math.abs(hash) % imageColors.length];
};
</script>

<template>
    <div class="flex flex-wrap justify-center gap-2 md:justify-normal">
        <Link
            :href="`/artikel?category=${category}`"
            v-for="category in categories"
            :key="category"
            :class="`inline-flex cursor-pointer items-center gap-2 rounded-full px-3 py-1.5 ${getColorClass(category)}`"
        >
            <span
                class="inline-flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold text-white"
                :class="`bg-gradient-to-br ${c(category)}`"
            >
                {{ category.charAt(0).toUpperCase() }}
            </span>
            {{
                category
                    .split(' ')
                    .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                    .join(' ')
            }}
        </Link>
    </div>
</template>
