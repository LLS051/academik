<script setup lang="ts">
import { CloudUpload, X } from '@lucide/vue';
import { ref } from 'vue';
import FileTypeIcon from '@/components/shared/FileTypeIcon.vue';
import { fileTypeFromName, formatFileSize } from '@/lib/formatters';
import { cn } from '@/lib/utils';
import type { SelectedFile } from '@/types';

const props = withDefaults(
    defineProps<{
        accept?: string;
        hint?: string;
        multiple?: boolean;
    }>(),
    {
        accept: '.pdf,.docx,.xlsx,.pptx,.png,.jpg,.jpeg,.webp,.mp4',
        hint: 'PDF, Word, Excel, PowerPoint, imágenes o video · máx. 50 MB',
        multiple: true,
    },
);

const files = defineModel<SelectedFile[]>({ required: true });
const isDragging = ref(false);
const fileInput = ref<HTMLInputElement | null>(null);

function addFiles(list: FileList | null): void {
    if (!list) {
        return;
    }

    const added = Array.from(list).map((file) => ({
        id: `${file.name}-${file.size}-${file.lastModified}`,
        name: file.name,
        size: file.size,
        file,
    }));

    files.value = props.multiple
        ? [...files.value, ...added]
        : added.slice(0, 1);
}

function onDrop(event: DragEvent): void {
    isDragging.value = false;
    addFiles(event.dataTransfer?.files ?? null);
}

function onSelect(event: Event): void {
    const input = event.target as HTMLInputElement;
    addFiles(input.files);
    input.value = '';
}

function removeFile(id: string): void {
    files.value = files.value.filter((file) => file.id !== id);
}
</script>

<template>
    <div class="space-y-3">
        <button
            type="button"
            :class="
                cn(
                    'flex w-full flex-col items-center justify-center rounded-xl border-2 border-dashed px-6 py-8 text-center transition-colors outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50',
                    isDragging
                        ? 'border-primary bg-accent'
                        : 'border-border bg-muted/30 hover:border-primary/40 hover:bg-accent/50',
                )
            "
            @click="fileInput?.click()"
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="onDrop"
        >
            <span
                class="mb-3 flex size-11 items-center justify-center rounded-full bg-card text-primary shadow-sm"
            >
                <CloudUpload class="size-5" />
            </span>
            <span class="text-sm font-medium text-foreground">
                Arrastra tus archivos aquí o
                <span class="text-primary">selecciónalos</span>
            </span>
            <span class="mt-1 text-xs text-muted-foreground">{{ hint }}</span>
        </button>
        <input
            ref="fileInput"
            type="file"
            class="hidden"
            :accept="accept"
            :multiple="multiple"
            @change="onSelect"
        />

        <ul v-if="files.length > 0" class="space-y-2">
            <li
                v-for="file in files"
                :key="file.id"
                class="flex items-center gap-3 rounded-lg border bg-card px-3 py-2"
            >
                <FileTypeIcon :type="fileTypeFromName(file.name)" size="sm" />
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium">{{ file.name }}</p>
                    <p class="text-xs text-muted-foreground">
                        {{ formatFileSize(file.size) }} · Listo para cargar
                    </p>
                </div>
                <button
                    type="button"
                    class="flex size-7 items-center justify-center rounded text-muted-foreground hover:bg-muted hover:text-foreground"
                    :aria-label="`Quitar ${file.name}`"
                    @click="removeFile(file.id)"
                >
                    <X class="size-4" />
                </button>
            </li>
        </ul>
    </div>
</template>
