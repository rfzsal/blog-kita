<script lang="ts" setup>
import { Link } from '@inertiajs/vue3';

interface Props {
    title: string;
    slug: string;
    image: string | null;
    category: string;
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

const getColorClass = (category: string) => {
    let hash = 0;
    for (let i = 0; i < category.length; i++) {
        hash = category.charCodeAt(i) + ((hash << 5) - hash);
    }
    return tailwindColors[Math.abs(hash) % tailwindColors.length];
};
</script>

<template>
    <Link :href="`/artikel/${slug}`" class="block">
        <div class="mb-2 flex items-start gap-4">
            <div class="group mb-4 flex aspect-video h-24 max-w-32 shrink-0 items-center overflow-hidden rounded-lg hover:cursor-pointer">
                <img
                    v-if="image"
                    :src="image"
                    :alt="title"
                    class="h-24 w-full object-cover transition-transform duration-500 group-hover:scale-110"
                />
            </div>
            <div class="-mt-[2px]">
                <span class="mr-2 inline-block rounded-full px-2 py-1 text-xs font-medium" :class="getColorClass(category)">
                    {{
                        category
                            .split(' ')
                            .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                            .join(' ')
                    }}
                </span>
                <p class="mt-1 line-clamp-3 text-lg leading-6 font-semibold hover:cursor-pointer">
                    {{ title }}
                </p>
            </div>
        </div>
    </Link>
</template>
