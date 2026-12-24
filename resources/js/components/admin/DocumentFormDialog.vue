<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import FileDropzone from '@/components/shared/FileDropzone.vue';
import FileTypeIcon from '@/components/shared/FileTypeIcon.vue';
import StatusBadge from '@/components/shared/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogFooter,
    DialogHeader,
    DialogDescription,
    DialogScrollContent,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import {
    fileTypeFromName,
    formatFileSize,
    getFileTypeLabel,
} from '@/lib/formatters';
import {
    store as storeDocument,
    update as updateDocument,
} from '@/routes/admin/documents';
import type { DemoDocument, PublicationStatus, SelectedFile } from '@/types';

const props = withDefaults(
    defineProps<{
        courses: Record<string, string>;
        categories: string[];
        defaultCourse?: string;
        document?: DemoDocument | null;
    }>(),
    {
        defaultCourse: undefined,
        document: null,
    },
);

const open = defineModel<boolean>('open', { required: true });

const form = useForm<{
    name: string;
    course: string;
    category: string;
    status: PublicationStatus;
    file: File | null;
}>({
    name: '',
    course: '',
    category: '',
    status: 'published',
    file: null,
});

const files = ref<SelectedFile[]>([]);

const selectedFile = computed<SelectedFile | undefined>(() => files.value[0]);
const fileType = computed(() =>
    selectedFile.value || !props.document
        ? fileTypeFromName(selectedFile.value?.name ?? 'documento.pdf')
        : props.document.fileType,
);

watch(open, (isOpen) => {
    if (!isOpen) {
        return;
    }

    form.name = props.document?.name ?? '';
    form.course =
        props.document?.courseSlug ??
        props.defaultCourse ??
        Object.keys(props.courses)[0] ??
        '';
    form.category = props.document?.category ?? props.categories[0] ?? '';
    form.status = props.document?.status ?? 'published';
    files.value = [];
    form.clearErrors();
});

watch(selectedFile, (file) => {
    if (file && form.name.trim() === '') {
        form.name = file.name.replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' ');
    }
});

function submit(): void {
    const target = props.document
        ? updateDocument.form(props.document.id)
        : storeDocument.form();

    form.file = selectedFile.value?.file ?? null;
    form.transform(({ file, ...data }) =>
        file || !props.document ? { ...data, file } : data,
    ).post(target.action, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            open.value = false;
        },
    });
}
</script>

<template>
    <Dialog v-model:open="open">
        <DialogScrollContent class="sm:max-w-3xl">
            <DialogHeader>
                <DialogTitle>
                    {{ document ? 'Editar documento' : 'Subir documento' }}
                </DialogTitle>
                <DialogDescription>
                    Solo lo verán los alumnos agregados al curso que elijas.
                </DialogDescription>
            </DialogHeader>

            <form
                class="grid gap-6 md:grid-cols-[1fr_15rem]"
                novalidate
                @submit.prevent="submit"
            >
                <div class="grid content-start gap-4">
                    <div class="grid gap-2">
                        <FileDropzone
                            v-model="files"
                            :multiple="false"
                            hint="PDF, Word, Excel, PowerPoint, imágenes o video · máx. 50 MB"
                        />
                        <p
                            v-if="document"
                            class="text-xs text-muted-foreground"
                        >
                            <template v-if="document.isSample">
                                Es una muestra de la demo. Si le subís un
                                archivo, pasa a ser un documento real para los
                                alumnos del curso.
                            </template>
                            <template v-else>
                                Subí un archivo solo si querés reemplazar el
                                actual, que se borra al guardar.
                            </template>
                        </p>
                        <InputError :message="form.errors.file" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="document-name">Nombre del documento</Label>
                        <Input
                            id="document-name"
                            v-model="form.name"
                            placeholder="Ej. Guía de acabados"
                            :aria-invalid="Boolean(form.errors.name)"
                        />
                        <InputError :message="form.errors.name" />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="grid min-w-0 gap-2">
                            <Label for="document-course">Curso</Label>
                            <Select v-model="form.course">
                                <SelectTrigger
                                    id="document-course"
                                    class="w-full min-w-0 [&>span]:truncate"
                                >
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-for="(name, slug) in courses"
                                        :key="slug"
                                        :value="slug"
                                    >
                                        {{ name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <div class="grid min-w-0 gap-2">
                            <Label for="document-category">Categoría</Label>
                            <Select v-model="form.category">
                                <SelectTrigger
                                    id="document-category"
                                    class="w-full min-w-0 [&>span]:truncate"
                                >
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-for="category in categories"
                                        :key="category"
                                        :value="category"
                                    >
                                        {{ category }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-between gap-4 rounded-lg border p-3"
                    >
                        <div>
                            <Label for="document-status">
                                Visible para alumnos
                            </Label>
                            <p class="text-xs text-muted-foreground">
                                Desactívalo para guardarlo como borrador.
                            </p>
                        </div>
                        <Switch
                            id="document-status"
                            :model-value="form.status === 'published'"
                            @update:model-value="
                                form.status = $event ? 'published' : 'draft'
                            "
                        />
                    </div>
                </div>

                <aside class="space-y-2">
                    <p
                        class="text-xs font-semibold tracking-wide text-muted-foreground uppercase"
                    >
                        Vista previa
                    </p>
                    <div class="overflow-hidden rounded-xl border bg-muted/40">
                        <div
                            class="flex aspect-[4/3] items-center justify-center border-b bg-card"
                        >
                            <FileTypeIcon :type="fileType" size="lg" />
                        </div>
                        <div class="space-y-2 p-3">
                            <p
                                class="line-clamp-2 text-sm font-medium text-foreground"
                            >
                                {{ form.name || 'Nombre del documento' }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{ courses[form.course] }}
                            </p>
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="rounded-full bg-accent px-2 py-0.5 text-xs font-medium text-accent-foreground"
                                >
                                    {{ form.category }}
                                </span>
                                <StatusBadge :status="form.status" />
                            </div>
                            <p class="text-xs text-muted-foreground">
                                {{ getFileTypeLabel(fileType) }}
                                <template v-if="selectedFile">
                                    · {{ formatFileSize(selectedFile.size) }}
                                </template>
                                <template v-else-if="document">
                                    · {{ document.sizeLabel }}
                                </template>
                            </p>
                        </div>
                    </div>
                </aside>

                <DialogFooter class="gap-2 md:col-span-2">
                    <Button
                        type="button"
                        variant="outline"
                        @click="open = false"
                    >
                        Cancelar
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        {{
                            form.progress
                                ? `Subiendo ${form.progress.percentage ?? 0}%`
                                : document
                                  ? 'Guardar cambios'
                                  : 'Subir documento'
                        }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogScrollContent>
    </Dialog>
</template>
