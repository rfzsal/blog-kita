<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Tag } from '@/types';
import { useForm } from '@inertiajs/vue3';
import { reactive, watch } from 'vue';

interface Props {
    tag: Tag | null;
}

const props = defineProps<Props>();

const emits = defineEmits(['close']);

const formError = reactive({
    name: '',
});

const formData = reactive({
    name: '',
});

const handleClose = () => {
    formError.name = '';
    emits('close');
};

const handleSubmit = () => {
    if (!props.tag) return;

    const form = useForm({
        name: formData.name,
    });

    form.post(`/app/tag/ubah/${props.tag.id}`, {
        onSuccess: () => {
            handleClose();
        },
        onError: (errors) => {
            formError.name = errors.name ?? '';
        },
    });
};

watch(
    () => props.tag,
    (newTag) => {
        if (newTag) {
            formData.name = newTag.name;
        } else {
            formData.name = '';
        }
    },
    { immediate: true },
);
</script>

<template>
    <Dialog :open="tag !== null" @update:open="handleClose">
        <DialogContent class="sm:max-w-[425px]" @open-auto-focus.prevent="">
            <DialogHeader>
                <DialogTitle>Ubah Tag</DialogTitle>
                <DialogDescription> Ubah nama Tag. Klik simpan jika sudah selesai.</DialogDescription>
            </DialogHeader>
            <div class="grid gap-2 py-4">
                <Label for="name"> Nama </Label>
                <Input v-model="formData.name" id="name" />
                <p v-if="formError.name" class="text-sm text-red-600">{{ formError.name }}</p>
            </div>
            <DialogFooter>
                <Button @click="handleClose" variant="outline" class="cursor-pointer"> Batal </Button>
                <Button @click="handleSubmit" type="submit" class="cursor-pointer"> Simpan </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
