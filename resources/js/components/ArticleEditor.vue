<script setup lang="ts">
import { CharacterCount } from '@tiptap/extensions';
import StarterKit from '@tiptap/starter-kit';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import { onUnmounted, ref, watch } from 'vue';

const emits = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

const content = ref('');

const editor = useEditor({
    content: '',
    extensions: [
        CharacterCount,
        StarterKit.configure({
            blockquote: false,
            bulletList: false,
            codeBlock: false,
            heading: false,
            horizontalRule: false,
            listItem: false,
            orderedList: false,
            bold: false,
            code: false,
            italic: false,
            strike: false,
            link: false,
            underline: false,
        }),
    ],
});

defineExpose({ editor });

watch(
    () => editor.value?.getHTML(),
    (newContent) => {
        emits('update:modelValue', newContent || '');
    },
);

onUnmounted(() => {
    editor.value?.destroy();
});
</script>

<template>
    <EditorContent v-model="content" :editor="editor" />
</template>

<style scoped>
:deep(.ProseMirror) {
    min-height: 480px;
    background-color: var(--input-bg, transparent);
    padding-inline: calc(var(--spacing) * 3);
    padding-block: calc(var(--spacing) * 1);
    font-size: var(--text-base);
    line-height: var(--tw-leading, var(--text-base--line-height));
    --tw-shadow: 0 1px 2px 0 var(--tw-shadow-color, rgb(0 0 0 / 0.05));
    box-shadow: var(--tw-inset-shadow), var(--tw-inset-ring-shadow), var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow);
    border: 1px solid var(--border-input, #e5e7eb);
    border-radius: 0.375rem;
    color: var(--foreground, #18181b);
    transition-property: color, box-shadow, border-color;
    transition-timing-function: var(--tw-ease, var(--default-transition-timing-function));
    transition-duration: var(--tw-duration, var(--default-transition-duration));
}

:deep(.ProseMirror-focused) {
    outline: none;
    border-color: var(--ring, hsl(0 0% 3.9%));
    box-shadow:
        0 0 0 3px var(--tw-ring-color, color-mix(in oklab, var(--ring) 50%, transparent)),
        var(--tw-inset-shadow),
        var(--tw-inset-ring-shadow),
        var(--tw-ring-offset-shadow),
        var(--tw-ring-shadow),
        var(--tw-shadow);
}
</style>
