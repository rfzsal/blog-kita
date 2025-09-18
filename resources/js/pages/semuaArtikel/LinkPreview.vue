<script setup lang="ts">
import { EyeIcon } from 'lucide-vue-next';

interface Props {
    data: string;
}

const props = defineProps<Props>();

const handleLinkClick = () => {
    window.open(props.data, '_blank');
    window.focus();
};
</script>

<template>
    <button @click.stop="handleLinkClick" class="flex w-full cursor-pointer items-center justify-center gap-2 px-2 py-1 hover:underline">
        <EyeIcon class="mt-0.5 h-4 w-4" />
        <span>Lihat Artikel</span>
    </button>
</template>
