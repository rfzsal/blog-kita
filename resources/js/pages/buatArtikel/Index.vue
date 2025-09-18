<script setup lang="ts">
import ArticleEditor from '@/components/ArticleEditor.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { TagsInput, TagsInputInput, TagsInputItem, TagsInputItemText } from '@/components/ui/tags-input';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { Editor } from '@tiptap/vue-3';
import { computed, nextTick, onMounted, reactive, ref, watch } from 'vue';

interface Props {
    post?: {
        id: number;
        title: string;
        slug: string;
        content: string;
        imageUrl: string | null;
        category: string[];
        tags: string[];
    };
    flash: {
        success?: string;
        error?: string;
    };
}

const props = defineProps<Props>();

const FORM_URL = props.post ? `/app/artikel/ubah/${props.post.id}` : '/app/artikel/buat';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Semua Artikel',
        href: '/app/artikel',
    },
    {
        title: props.post ? 'Ubah Artikel' : 'Buat Artikel',
        href: props.post ? `/app/artikel/ubah/${props.post.slug}` : '/app/artikel/buat',
    },
];

const editorInput = ref<{ editor: Editor } | null>(null);
const slugInput = ref<HTMLInputElement | null>(null);

const isEditingSlug = ref(false);
const toggleEditingSlug = () => {
    if (isEditingSlug.value) {
        if (!formData.slug.trim()) {
            formData.slug = formData.title
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        formData.slug = formData.slug
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-+|-+$/g, '');
    } else {
        nextTick(() => {
            nextTick(() => {
                slugInput.value?.focus();
                slugInput.value?.setSelectionRange(formData.slug.length, formData.slug.length);
            });
        });
    }
    isEditingSlug.value = !isEditingSlug.value;
};

const imagePreview = ref<string | null>(null);
const contentWords = ref(0);
const contentSentences = ref(0);

const formData = reactive({
    title: props.post?.title || '',
    slug: props.post?.slug || '',
    content: props.post?.content || '',
    image: null as File | null,
    category: props.post?.category ? [...props.post.category] : [],
    tags: props.post?.tags ? [...props.post.tags] : [],
});

if (props.post?.imageUrl) {
    imagePreview.value = props.post.imageUrl;
}

const formErrors = reactive({
    title: '',
    slug: '',
    content: '',
    image: '',
    category: '',
    tags: '',
});

const formatedCategories = computed(() => {
    return formData.category.map((cat: string) => {
        const trimmed = cat.trim();
        return trimmed.charAt(0).toUpperCase() + trimmed.slice(1).toLowerCase();
    });
});

const formatedTags = computed(() => {
    return formData.tags.map((tag: string) => {
        const trimmed = tag.trim();
        return trimmed.toLowerCase().replace(/\b\w/g, (char) => char.toUpperCase());
    });
});

const resetErrors = (field: keyof typeof formErrors) => {
    formErrors[field] = '';
};

const resetImages = () => {
    formData.image = null;
    imagePreview.value = props.post?.imageUrl || null;
};

const onChangeImages = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files ? target.files[0] : null;
    if (file) {
        formErrors.image = '';

        formData.image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    } else {
        formData.image = null;
        imagePreview.value = props.post?.imageUrl || null;
    }
};

const submitForm = () => {
    formErrors.title = '';
    formErrors.slug = '';
    formErrors.content = '';
    formErrors.image = '';
    formErrors.category = '';
    formErrors.tags = '';

    const contentText = editorInput?.value?.editor.getText() || '';

    let hasError = false;

    if (!formData.title.trim()) {
        formErrors.title = 'Judul artikel wajib diisi.';
        hasError = true;
    }
    if (!formData.slug.trim()) {
        formErrors.slug = 'Slug artikel wajib diisi.';
        hasError = true;
    }
    if (!contentText.trim()) {
        formErrors.content = 'Konten artikel wajib diisi.';
        hasError = true;
    }
    if (!formData.category.length) {
        formErrors.category = 'Kategori wajib diisi.';
        hasError = true;
    }
    if (!formData.tags.length) {
        formErrors.tags = 'Minimal satu tag wajib diisi.';
        hasError = true;
    }
    if (!formData.image && !props.post?.imageUrl) {
        formErrors.image = 'Gambar cover wajib diisi.';
        hasError = true;
    } else if (formData.image && formData.image.size > 2048 * 1024) {
        formErrors.image = 'Ukuran gambar maksimal 2MB.';
        hasError = true;
    }

    if (hasError) {
        return;
    }

    const form = useForm({
        title: formData.title,
        slug: formData.slug,
        content: formData.content,
        excerpt: contentText.substring(0, 200),
        image: formData.image,
        category: formData.category,
        tags: formData.tags,
    });

    form.post(FORM_URL, {
        onError: (errors) => {
            console.log('Validation errors:', errors);
            for (const key in errors) {
                if (key in formErrors) {
                    formErrors[key as keyof typeof formErrors] = errors[key][0];
                }
            }
        },
    });
};

watch(
    () => formData.title,
    (newTitle) => {
        if (!isEditingSlug.value) {
            formData.slug = newTitle
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    },
);

watch(
    () => formData.content,
    () => {
        if (editorInput.value && editorInput.value?.editor) {
            const text = editorInput.value.editor.getText().replace(/\n/g, ' ').replace(/\s+/g, ' ').trim();
            if (text) {
                formErrors.content = '';
            }

            contentWords.value = text ? text.split(' ').length : 0;
            contentSentences.value = text ? text.split(/[.!?]+/).filter(Boolean).length : 0;
        }
    },
);

onMounted(() => {
    if (props.post?.content && editorInput.value && editorInput.value?.editor) {
        editorInput.value.editor.commands.setContent(props.post.content);

        const text = editorInput.value.editor.getText().replace(/\n/g, ' ').replace(/\s+/g, ' ').trim();
        contentWords.value = text ? text.split(' ').length : 0;
        contentSentences.value = text ? text.split(/[.!?]+/).filter(Boolean).length : 0;
    }
});
</script>

<template>
    <Head :title="post ? 'Ubah Artikel' : 'Buat Artikel'" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="flex flex-col gap-4 md:flex-row">
                <div class="w-full">
                    <div class="rounded-lg border bg-background p-4">
                        <div>
                            <p class="text-xl font-semibold">{{ post ? 'Ubah Artikel' : 'Buat artikel baru' }}</p>
                            <Input
                                @update:model-value="() => resetErrors('title')"
                                v-model="formData.title"
                                type="text"
                                placeholder="Isi judul artikel di sini..."
                                class="mt-2 w-full"
                            />
                            <Label v-if="formErrors.title" class="mt-1 text-sm text-destructive">{{ formErrors.title }}</Label>
                        </div>
                        <div class="-mt-1 flex items-center gap-2">
                            <div class="mt-2 flex items-center text-sm text-primary/75">
                                <span class="hidden h-4 md:block">https://blogkita.id/artikel</span>
                                <span class="h-4">/</span>

                                <div
                                    class="resize-container mt-1 max-w-[200px] sm:max-w-[520px] md:max-w-[240px] lg:max-w-[520px] xl:max-w-[720px]"
                                    v-if="isEditingSlug"
                                >
                                    <span class="resize-text" aria-hidden="true">{{ formData.slug }}</span>
                                    <input ref="slugInput" class="resize-input focus-visible:outline-0" v-model="formData.slug" />
                                </div>
                                <div v-else class="h-4 max-w-[200px] truncate sm:max-w-[520px] md:max-w-[240px] lg:max-w-[520px] xl:max-w-[720px]">
                                    <span>{{ formData.slug }}</span>
                                </div>
                            </div>

                            <button @click="toggleEditingSlug" class="mt-3 cursor-pointer text-sm whitespace-nowrap underline">
                                {{ isEditingSlug ? 'Simpan' : 'Ubah URL' }}
                            </button>
                        </div>

                        <div class="mt-6">
                            <label class="mb-1 block text-sm font-medium">Kategori</label>
                            <TagsInput @update:model-value="() => resetErrors('category')" class="tagsContainer" :max="1" v-model="formData.category">
                                <TagsInputItem v-for="item in formatedCategories" :key="item" :value="item">
                                    <TagsInputItemText />
                                </TagsInputItem>

                                <TagsInputInput class="tagsInput" :placeholder="formatedCategories.length == 0 ? 'Masukan kategori artikel' : ''" />
                            </TagsInput>
                            <Label v-if="formErrors.category" class="mt-1 text-sm text-destructive">{{ formErrors.category }}</Label>
                        </div>
                        <div class="mt-4">
                            <label class="mb-1 block text-sm font-medium">Tag</label>
                            <TagsInput @update:model-value="() => resetErrors('tags')" class="tagsContainer" v-model="formData.tags">
                                <TagsInputItem v-for="item in formatedTags" :key="item" :value="item">
                                    <TagsInputItemText />
                                </TagsInputItem>

                                <TagsInputInput class="tagsInput" placeholder="Masukan tag artikel" />
                            </TagsInput>
                            <Label v-if="formErrors.tags" class="mt-1 text-sm text-destructive">{{ formErrors.tags }}</Label>
                        </div>

                        <div class="mt-6">
                            <ArticleEditor ref="editorInput" @update:model-value="(val) => (formData.content = val)" />
                            <Label v-if="formErrors.content" class="mt-1 text-sm text-destructive">{{ formErrors.content }}</Label>
                        </div>
                    </div>
                </div>

                <div class="flex w-full flex-col gap-4 md:w-120">
                    <div class="rounded-lg border bg-background p-4">
                        <p class="font-semibold">Gambar Cover</p>
                        <div class="mt-2 flex flex-col items-center gap-2">
                            <Input @change="onChangeImages" @click="resetImages" type="file" accept="image/*" class="cursor-pointer" />
                            <div v-if="imagePreview" class="relative">
                                <img :src="imagePreview" alt="Preview Gambars" class="mt-2 w-full rounded object-cover" />
                            </div>
                        </div>
                        <Label v-if="formErrors.image" class="mt-1 text-sm text-destructive">{{ formErrors.image }}</Label>
                    </div>

                    <div class="rounded-lg border bg-background p-4">
                        <p class="font-semibold">Terbitkan Artikel</p>

                        <div class="mt-2">
                            <p>
                                Status: <span class="cursor-pointer font-semibold">{{ post ? 'Telah Terbit' : 'Belum Terbit' }}</span>
                            </p>
                        </div>

                        <div class="mt-4 flex gap-2">
                            <Button @click="submitForm" class="flex-1 cursor-pointer">{{ post ? 'Simpan Artikel' : 'Terbitkan Artikel' }}</Button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
:deep(.resize-container) {
    display: inline-block;
    position: relative;
}

:deep(.resize-input),
:deep(.resize-text) {
    margin: 0;
    padding: 0px;
    border: 0px;
    border-radius: 0px;
}

:deep(.resize-text) {
    padding-right: 8px;
    display: inline-block;
    visibility: hidden;
    white-space: pre;
}

:deep(.resize-input) {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
}

:deep(.tagsContainer) {
    transition-property: color, box-shadow, border-color;
    transition-timing-function: var(--tw-ease, var(--default-transition-timing-function));
    transition-duration: var(--tw-duration, var(--default-transition-duration));
}

:deep(.tagsContainer:focus-within) {
    box-shadow:
        0 0 0 3px var(--tw-ring-color, color-mix(in oklab, var(--ring) 50%, transparent)),
        var(--tw-inset-shadow),
        var(--tw-inset-ring-shadow),
        var(--tw-ring-offset-shadow),
        var(--tw-ring-shadow),
        var(--tw-shadow);
    border-color: var(--ring, hsl(0 0% 3.9%));
}
</style>
