<script setup lang="ts">
import BlobBackground from '@/components/BlobBackground.vue';
import CategoriesBlock from '@/components/CategoriesBlock.vue';
import HomeNav from '@/components/HomeNav.vue';
import NewsCardHorizontal from '@/components/NewsCardHorizontal.vue';
import NewsCardVertical from '@/components/NewsCardVertical.vue';
import { formatDate } from '@/lib/date';
import { Post } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

interface Props {
    blogPost: Post;
    tags: string[];
    categories: string[];
    popularPosts: Post[];
    relatedPosts: Post[];
}

const props = defineProps<Props>();

const formatedPopularPosts = props.popularPosts.map((item) => {
    return {
        ...item,
        id: item.post.id,
        title: item.post.title,
        slug: item.post.slug,
        image: item.post.image ? item.post.image : 'https://placehold.co/1920x1080/jpg?text=No+Image',
        category: item.category.name,
    };
});

const formatedRelatedPosts = props.relatedPosts.map((item) => {
    return {
        ...item,
        id: item.post.id,
        title: item.post.title,
        slug: item.post.slug,
        image: item.post.image ? item.post.image : 'https://placehold.co/1920x1080/jpg?text=No+Image',
    };
});
</script>

<template>
    <Head>
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <div class="relative flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 lg:justify-center lg:p-8 dark:bg-[#0a0a0a]">
        <BlobBackground />

        <HomeNav />

        <section class="z-10 mt-24 flex max-w-7xl flex-col gap-16 md:mt-40 lg:flex-row">
            <div class="w-full">
                <p class="mb-1 text-2xl font-semibold">{{ blogPost.post.title }}</p>
                <div class="mt-2 mb-4 flex items-center gap-2 text-gray-600 dark:text-gray-300">
                    <span class="flex items-center gap-1 font-semibold">
                        <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                            <circle cx="10" cy="10" r="5.29412" fill="white"></circle>
                            <path
                                d="M16.6375 7.10082C16.6567 6.95582 16.6667 6.81082 16.6667 6.66666C16.6667 4.68416 14.8809 3.09332 12.8992 3.36249C12.3217 2.33499 11.2217 1.66666 10 1.66666C8.77835 1.66666 7.67835 2.33499 7.10085 3.36249C5.11502 3.09332 3.33335 4.68416 3.33335 6.66666C3.33335 6.81082 3.34335 6.95582 3.36252 7.10082C2.33502 7.67916 1.66669 8.77916 1.66669 9.99999C1.66669 11.2208 2.33502 12.3208 3.36252 12.8992C3.3433 13.0431 3.33355 13.1881 3.33335 13.3333C3.33335 15.3158 5.11502 16.9025 7.10085 16.6375C7.67835 17.665 8.77835 18.3333 10 18.3333C11.2217 18.3333 12.3217 17.665 12.8992 16.6375C14.8809 16.9025 16.6667 15.3158 16.6667 13.3333C16.6667 13.1892 16.6567 13.0442 16.6375 12.8992C17.665 12.3208 18.3334 11.2208 18.3334 9.99999C18.3334 8.77916 17.665 7.67916 16.6375 7.10082ZM9.12919 13.68L6.07335 10.585L7.26002 9.41499L9.14085 11.32L12.7467 7.74166L13.92 8.92499L9.12919 13.68V13.68Z"
                                fill="#568AF5"
                            ></path>
                        </svg>
                        <span>Admin</span>
                    </span>
                    <span class="inline-block h-1 w-1 rounded-full bg-gray-400"></span>
                    <span>{{ formatDate(blogPost.published_at, 'dd MMMM yyyy') }}</span>
                </div>

                <div class="group mb-4 overflow-hidden rounded-lg">
                    <img
                        :src="blogPost.post.image ? blogPost.post.image : 'https://placehold.co/1920x1080/jpg?text=No+Image'"
                        :alt="blogPost.post.title"
                        class="h-auto w-full object-cover transition-transform duration-700 group-hover:scale-110"
                    />
                </div>

                <div class="prose max-w-none dark:prose-invert">
                    <div v-html="blogPost.post.content"></div>
                </div>

                <div class="mt-8">
                    <p class="mb-4 text-xl font-semibold">Tag Artikel</p>
                    <div class="flex flex-wrap gap-2">
                        <Link
                            :href="`/artikel?tag=${tag}`"
                            v-for="tag in tags"
                            :key="tag"
                            class="inline-block cursor-pointer rounded-full bg-gray-200 px-3 py-1 text-sm font-medium text-gray-700 dark:bg-gray-700 dark:text-gray-200"
                        >
                            {{
                                tag
                                    .split(' ')
                                    .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                                    .join(' ')
                            }}
                        </Link>
                    </div>
                </div>

                <div class="mt-16">
                    <p class="mb-4 text-xl font-semibold">Artikel Terkait</p>
                    <div class="grid w-full grid-cols-2 gap-6 md:grid-cols-3 md:gap-8">
                        <NewsCardVertical
                            v-for="post in formatedRelatedPosts"
                            :key="post.id"
                            :title="post.title"
                            :slug="post.slug"
                            :image="post.image"
                        />
                    </div>
                </div>
            </div>

            <div
                v-if="categories.length > 0 && formatedPopularPosts.length > 0"
                class="top-32 hidden w-full self-start lg:sticky lg:block lg:w-[640px]"
            >
                <div>
                    <p class="mb-4 text-center text-xl font-semibold md:text-left">Kategori</p>
                    <CategoriesBlock :categories="categories" />
                </div>

                <div class="mt-8 hidden lg:block">
                    <p class="mb-4 text-xl font-semibold">Artikel Populer</p>
                    <NewsCardHorizontal
                        v-for="post in formatedPopularPosts"
                        :key="post.id"
                        :title="post.title"
                        :slug="post.slug"
                        :image="post.image"
                        :category="post.category"
                    />
                </div>
            </div>
        </section>

        <footer class="z-10 mx-auto mt-24 w-full max-w-7xl pb-[64px] text-center text-sm text-gray-500 md:mt-32 md:pb-0 dark:text-gray-400">
            &copy; {{ new Date().getFullYear() }} Blog Kita. All rights reserved.
        </footer>
    </div>
</template>
