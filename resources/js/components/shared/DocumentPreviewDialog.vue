<script setup lang="ts">
import { ExternalLink } from '@lucide/vue';
import { computed } from 'vue';
import DocumentDownloadButton from '@/components/shared/DocumentDownloadButton.vue';
import FileTypeIcon from '@/components/shared/FileTypeIcon.vue';
import StatusBadge from '@/components/shared/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { formatDate, getFileTypeLabel } from '@/lib/formatters';
import { file as documentFile } from '@/routes/documents';
import type { DemoDocument } from '@/types';

const props = withDefaults(
    defineProps<{
        document: DemoDocument | null;
        showStatus?: boolean;
    }>(),
    {
        showStatus: true,
    },
);

const open = defineModel<boolean>('open', { required: true });

const fileUrl = computed(() =>
    props.document?.hasFile ? documentFile.url(props.document.id) : null,
);
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent v-if="document" class="sm:max-w-3xl">
            <DialogHeader>
                <DialogTitle class="pr-6">{{ document.name }}</DialogTitle>
                <DialogDescription>{{ document.courseName }}</DialogDescription>
            </DialogHeader>

            <div class="overflow-hidden rounded-xl border bg-muted/40">
                <iframe
                    v-if="fileUrl && document.fileType === 'pdf'"
                    :src="fileUrl"
                    :title="document.name"
                    class="h-[55vh] w-full"
                />
                <img
                    v-else-if="fileUrl && document.fileType === 'image'"
                    :src="fileUrl"
                    :alt="document.name"
                    class="mx-auto max-h-[55vh] object-contain"
                />
                <video
                    v-else-if="fileUrl && document.fileType === 'video'"
                    :src="fileUrl"
                    controls
                    class="max-h-[55vh] w-full"
                />
                <div
                    v-else
                    class="flex flex-col items-center gap-3 px-6 py-12 text-center"
                >
                    <FileTypeIcon :type="document.fileType" size="lg" />
                    <p class="text-sm text-muted-foreground">
                        {{
                            fileUrl
                                ? 'Descargá el archivo para abrirlo en tu equipo.'
                                : 'Este documento de muestra aún no tiene archivo.'
                        }}
                    </p>
                </div>
            </div>

            <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-sm sm:grid-cols-4">
                <div>
                    <dt class="text-xs text-muted-foreground">Categoría</dt>
                    <dd class="font-medium text-foreground">
                        {{ document.category }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-muted-foreground">Formato</dt>
                    <dd class="font-medium text-foreground">
                        {{ getFileTypeLabel(document.fileType) }} ·
                        {{ document.sizeLabel }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-muted-foreground">Actualizado</dt>
                    <dd class="font-medium text-foreground tabular-nums">
                        {{ formatDate(document.updatedAt) }}
                    </dd>
                </div>
                <div v-if="showStatus">
                    <dt class="text-xs text-muted-foreground">Estado</dt>
                    <dd><StatusBadge :status="document.status" /></dd>
                </div>
            </dl>

            <DialogFooter class="gap-2">
                <Button variant="outline" @click="open = false">Cerrar</Button>
                <Button
                    v-if="
                        fileUrl &&
                        ['pdf', 'image', 'video'].includes(document.fileType)
                    "
                    variant="outline"
                    as-child
                >
                    <a :href="fileUrl" target="_blank" rel="noopener">
                        <ExternalLink />
                        Abrir
                    </a>
                </Button>
                <DocumentDownloadButton :document="document" />
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
