<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import type { RouteDefinition } from '@/wayfinder';

const props = defineProps<{
    name: string;
    description: string;
    action: RouteDefinition<'delete'>;
}>();

const open = defineModel<boolean>('open', { required: true });

const isDeleting = ref(false);

function confirmDelete(): void {
    router.visit(props.action, {
        preserveScroll: true,
        preserveState: true,
        onStart: () => {
            isDeleting.value = true;
        },
        onFinish: () => {
            isDeleting.value = false;
            open.value = false;
        },
    });
}
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle>¿Eliminar {{ name }}?</DialogTitle>
                <DialogDescription>{{ description }}</DialogDescription>
            </DialogHeader>
            <DialogFooter class="gap-2">
                <Button variant="outline" @click="open = false">
                    Cancelar
                </Button>
                <Button
                    variant="destructive"
                    :disabled="isDeleting"
                    @click="confirmDelete"
                >
                    Eliminar
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
