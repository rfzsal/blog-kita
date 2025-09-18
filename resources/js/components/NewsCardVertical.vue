<script lang="ts" setup>
import { Link } from '@inertiajs/vue3';

interface Props {
    title: string;
    slug: string;
    image: string | null;
}

defineProps<Props>();
</script>

<template>
    <Link :href="`/artikel/${slug}`" class="block">
        <div class="flex flex-col items-start gap-4">
            <div class="group flex aspect-video h-auto shrink-0 items-center overflow-hidden rounded-lg hover:cursor-pointer">
                <img
                    v-if="image"
                    :src="image"
                    :alt="title"
                    class="h-auto max-h-[240px] w-full object-cover transition-transform duration-500 group-hover:scale-110"
                />
            </div>
            <p class="text-normal line-clamp-2 leading-6 font-semibold hover:cursor-pointer lg:line-clamp-3 lg:text-lg">{{ title }}</p>
        </div>
    </Link>
</template>
