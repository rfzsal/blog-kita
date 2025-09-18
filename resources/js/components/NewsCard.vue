<script lang="ts" setup>
import { Link } from '@inertiajs/vue3';

interface Props {
    title: string;
    slug: string;
    excerpt: string;
    image: string | null;
    category: string;
    publishedAt: string;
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
        <div class="group mb-4 aspect-video overflow-hidden rounded-lg hover:cursor-pointer">
            <img v-if="image" :src="image" :alt="title" class="h-auto w-full object-cover transition-transform duration-700 group-hover:scale-110" />
        </div>
        <div>
            <span :class="'inline-block rounded-full px-2 py-1 text-xs font-medium ' + getColorClass(category)">
                {{
                    category
                        .split(' ')
                        .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                        .join(' ')
                }}
            </span>
            <p class="mt-1 mb-1 text-2xl font-semibold hover:cursor-pointer">{{ title }}</p>
            <p class="mb-4 line-clamp-3 text-gray-600 dark:text-gray-300">
                {{ excerpt }}
            </p>
            <div class="mt-2 flex items-center text-sm text-gray-500 dark:text-gray-400">
                <span class="flex items-center gap-1 font-semibold">
                    <span>
                        <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                            <circle cx="10" cy="10" r="5.29412" fill="white"></circle>
                            <path
                                d="M16.6375 7.10082C16.6567 6.95582 16.6667 6.81082 16.6667 6.66666C16.6667 4.68416 14.8809 3.09332 12.8992 3.36249C12.3217 2.33499 11.2217 1.66666 10 1.66666C8.77835 1.66666 7.67835 2.33499 7.10085 3.36249C5.11502 3.09332 3.33335 4.68416 3.33335 6.66666C3.33335 6.81082 3.34335 6.95582 3.36252 7.10082C2.33502 7.67916 1.66669 8.77916 1.66669 9.99999C1.66669 11.2208 2.33502 12.3208 3.36252 12.8992C3.3433 13.0431 3.33355 13.1881 3.33335 13.3333C3.33335 15.3158 5.11502 16.9025 7.10085 16.6375C7.67835 17.665 8.77835 18.3333 10 18.3333C11.2217 18.3333 12.3217 17.665 12.8992 16.6375C14.8809 16.9025 16.6667 15.3158 16.6667 13.3333C16.6667 13.1892 16.6567 13.0442 16.6375 12.8992C17.665 12.3208 18.3334 11.2208 18.3334 9.99999C18.3334 8.77916 17.665 7.67916 16.6375 7.10082ZM9.12919 13.68L6.07335 10.585L7.26002 9.41499L9.14085 11.32L12.7467 7.74166L13.92 8.92499L9.12919 13.68V13.68Z"
                                fill="#568AF5"
                            ></path>
                        </svg>
                    </span>
                    <span>Admin</span>
                </span>
                <span class="mx-2 inline-block h-1 w-1 rounded-full bg-gray-400"></span>
                <span>{{ publishedAt }}</span>
            </div>
        </div>
    </Link>
</template>
