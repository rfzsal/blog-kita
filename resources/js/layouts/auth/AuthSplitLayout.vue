<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="relative grid h-dvh flex-col items-start justify-center px-8 pt-16 sm:px-0 lg:max-w-none lg:grid-cols-2 lg:items-center lg:px-0 lg:pt-0"
    >
        <div class="relative z-50 hidden h-full flex-col bg-muted p-10 text-white lg:flex dark:border-r">
            <div class="bg absolute inset-0 bg-background" />
            <Link :href="route('home')" class="relative z-20 flex items-center text-lg font-medium">
                <img src="/images/logo.png" alt="Logo" class="h-14 w-auto" />
            </Link>
        </div>

        <div>
            <Link :href="route('home')" class="relative z-20 flex items-center justify-center text-lg font-medium lg:hidden">
                <img src="/images/logo.png" alt="Logo" class="h-14 w-auto" />
            </Link>
            <div class="mt-8 rounded-lg border p-8 lg:mt-0 lg:border-0">
                <div class="mb-10 flex flex-col space-y-2 text-center">
                    <h1 class="text-xl font-medium tracking-tight" v-if="title">{{ title }}</h1>
                    <p class="text-sm text-muted-foreground" v-if="description">{{ description }}</p>
                </div>
                <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[320px]">
                    <slot />
                </div>
            </div>
        </div>

        <div
            class="pointer-events-none fixed -top-155 right-72 z-0 h-[48rem] w-[48rem] rounded-full bg-[#c1e6ff] opacity-40 blur-3xl"
            style="filter: blur(160px)"
        ></div>
        <div
            class="pointer-events-none fixed -right-48 bottom-16 z-0 h-96 w-96 rounded-full bg-[#acbbff] opacity-40 blur-3xl"
            style="filter: blur(160px)"
        ></div>

        <ul id="bubble" class="fixed -bottom-100"></ul>
    </div>
</template>

<style scoped>
.bg {
    background-color: black;
    background-image: url('/images/bg-login.png');
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
}
</style>
