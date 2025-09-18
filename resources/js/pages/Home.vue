<script setup lang="ts">
import BlobBackground from '@/components/BlobBackground.vue';
import CategoriesBlock from '@/components/CategoriesBlock.vue';
import HeroSection from '@/components/HeroSection.vue';
import HomeNav from '@/components/HomeNav.vue';
import NewsCard from '@/components/NewsCard.vue';
import NewsCardHorizontal from '@/components/NewsCardHorizontal.vue';
import { formatDate } from '@/lib/date';
import { Post } from '@/types';
import { Head } from '@inertiajs/vue3';

interface Props {
    blogPosts: Post[];
    categories: string[];
    popularPosts: Post[];
    queries: Record<string, any>;
}

const props = defineProps<Props>();

const formatedBlogPosts = props.blogPosts.map((item) => {
    return {
        ...item,
        id: item.post.id,
        title: item.post.title,
        slug: item.post.slug,
        excerpt: item.post.excerpt,
        image: item.post.image ? item.post.image : 'https://placehold.co/1920x1080/jpg?text=No+Image',
        category: item.category?.name || 'Tanpa Kategori',
        publishedAt: formatDate(item.published_at, 'dd MMMM yyyy'),
    };
});

const formatedPopularPosts = props.popularPosts.map((item) => {
    return {
        ...item,
        id: item.post.id,
        title: item.post.title,
        slug: item.post.slug,
        image: item.post.image ? item.post.image : 'https://placehold.co/1920x1080/jpg?text=No+Image',
        category: item.category?.name || 'Tanpa Kategori',
    };
});
</script>

<template>
    <Head>
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <div class="relative flex min-h-screen flex-col bg-[#FDFDFC] p-6 lg:p-8 dark:bg-[#0a0a0a]">
        <BlobBackground />

        <HomeNav />
        <HeroSection v-if="!queries.search && !queries.tag && !queries.category && formatedBlogPosts.length > 0" />

        <div
            v-if="formatedBlogPosts.length === 0"
            class="z-10 mx-auto my-16 mt-48 flex w-full max-w-3xl flex-col items-center justify-center gap-2 py-24 text-center"
        >
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">Tidak ada artikel ditemukan</h2>
            <p class="text-gray-500 dark:text-gray-400">Coba gunakan kata kunci atau filter lain untuk menemukan artikel yang Anda cari.</p>
        </div>

        <section
            :class="[
                'z-10 mx-auto flex w-full max-w-7xl flex-1 gap-16 lg:flex-row',
                !queries.search && !queries.tag && !queries.category ? 'mt-16 flex-col-reverse md:mt-32' : 'mt-25 flex-col md:mt-40',
            ]"
        >
            <div class="w-full" v-if="formatedBlogPosts.length > 0">
                <div
                    :class="[
                        'grid gap-8',
                        queries.search || queries.tag || queries.category
                            ? 'grid-cols-1 md:grid-cols-3'
                            : 'grid-cols-1 md:grid-cols-3 lg:grid-cols-2',
                    ]"
                >
                    <NewsCard
                        v-for="post in formatedBlogPosts"
                        :key="post.id"
                        :title="post.title"
                        :slug="post.slug"
                        :excerpt="post.excerpt"
                        :image="post.image"
                        :category="post.category"
                        :published-at="post.publishedAt"
                    />
                </div>
            </div>
            <div
                v-if="categories.length > 0 && formatedPopularPosts.length > 0 && !queries.search && !queries.tag && !queries.category"
                class="top-32 w-full self-start lg:sticky lg:w-[640px]"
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
