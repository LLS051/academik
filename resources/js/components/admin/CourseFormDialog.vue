<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ImageUp, X } from '@lucide/vue';
import { computed, onBeforeUnmount, ref, useTemplateRef, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogDescription,
    DialogFooter,
    DialogHeader,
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
import { Textarea } from '@/components/ui/textarea';
import {
    store as storeCourse,
    update as updateCourse,
} from '@/routes/admin/courses';
import type { DemoCourse, PublicationStatus } from '@/types';

const props = defineProps<{
    course: DemoCourse | null;
    categories: string[];
}>();

const open = defineModel<boolean>('open', { required: true });

const form = useForm({
    name: '',
    certificateName: '',
    description: '',
    category: '',
    status: 'draft' as PublicationStatus,
    instructor: '',
    durationHours: 24 as number | string,
    cover: null as File | null,
    removeCover: false,
});

const statusHints: Record<PublicationStatus, string> = {
    published: 'Lo ven los alumnos inscritos.',
    draft: 'Los alumnos todavía no lo ven.',
    archived: 'Los alumnos dejan de verlo. No se borra nada.',
};

const fileInput = useTemplateRef<HTMLInputElement>('fileInput');
const selectedCoverUrl = ref<string | null>(null);

const coverUrl = computed(() => {
    if (selectedCoverUrl.value) {
        return selectedCoverUrl.value;
    }

    return form.removeCover ? null : (props.course?.coverImage ?? null);
});

const canRemoveCover = computed(
    () =>
        form.cover !== null ||
        (props.course?.hasCustomCover === true && !form.removeCover),
);

function clearSelectedCover(): void {
    if (selectedCoverUrl.value) {
        URL.revokeObjectURL(selectedCoverUrl.value);
    }

    selectedCoverUrl.value = null;
    form.cover = null;
}

function selectCover(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    input.value = '';

    if (!file) {
        return;
    }

    clearSelectedCover();
    form.clearErrors('cover');
    form.cover = file;
    form.removeCover = false;
    selectedCoverUrl.value = URL.createObjectURL(file);
}

function removeCover(): void {
    form.clearErrors('cover');

    if (form.cover !== null) {
        clearSelectedCover();

        return;
    }

    form.removeCover = true;
}

watch(open, (isOpen) => {
    clearSelectedCover();

    if (!isOpen) {
        return;
    }

    form.name = props.course?.name ?? '';
    form.certificateName = props.course?.certificateName ?? '';
    form.description = props.course?.description ?? '';
    form.category = props.course?.category ?? '';
    form.status = props.course?.status ?? 'draft';
    form.instructor = props.course?.instructor ?? '';
    form.durationHours = props.course?.durationHours ?? 24;
    form.removeCover = false;
    form.clearErrors();
});

function submit(): void {
    const target = props.course
        ? updateCourse.form(props.course.slug)
        : storeCourse.form();

    form.post(target.action, {
        preserveScroll: true,
        onSuccess: () => {
            open.value = false;
        },
    });
}

onBeforeUnmount(clearSelectedCover);
</script>

<template>
    <Dialog v-model:open="open">
        <DialogScrollContent class="sm:max-w-2xl">
            <DialogHeader>
                <DialogTitle>
                    {{ course ? 'Editar curso' : 'Agregar curso' }}
                </DialogTitle>
                <DialogDescription>
                    {{
                        course
                            ? 'Los cambios se ven enseguida en el portal de los alumnos.'
                            : 'Después de crearlo podrás agregarle documentos y alumnos.'
                    }}
                </DialogDescription>
            </DialogHeader>

            <form class="grid gap-5" novalidate @submit.prevent="submit">
                <div class="grid gap-2">
                    <Label for="course-name">Nombre del curso</Label>
                    <Input
                        id="course-name"
                        v-model="form.name"
                        maxlength="100"
                        placeholder="Ej. Fotografía de producto"
                        :aria-invalid="Boolean(form.errors.name)"
                    />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="course-description">Descripción</Label>
                    <Textarea
                        id="course-description"
                        v-model="form.description"
                        rows="3"
                        maxlength="600"
                        placeholder="¿Qué aprenderán los alumnos en este curso?"
                        :aria-invalid="Boolean(form.errors.description)"
                    />
                    <InputError :message="form.errors.description" />
                </div>

                <div class="grid items-start gap-5 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="course-instructor">Docente</Label>
                        <Input
                            id="course-instructor"
                            v-model="form.instructor"
                            maxlength="100"
                            placeholder="Nombre de quien lo imparte"
                            :aria-invalid="Boolean(form.errors.instructor)"
                        />
                        <InputError :message="form.errors.instructor" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="course-hours">Duración (horas)</Label>
                        <Input
                            id="course-hours"
                            v-model="form.durationHours"
                            type="number"
                            min="1"
                            max="1000"
                            :aria-invalid="Boolean(form.errors.durationHours)"
                        />
                        <InputError :message="form.errors.durationHours" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="course-category">Categoría</Label>
                        <Input
                            id="course-category"
                            v-model="form.category"
                            list="course-categories"
                            maxlength="40"
                            placeholder="Elegí una o escribí otra"
                            autocomplete="off"
                            :aria-invalid="Boolean(form.errors.category)"
                        />
                        <datalist id="course-categories">
                            <option
                                v-for="category in categories"
                                :key="category"
                                :value="category"
                            />
                        </datalist>
                        <InputError :message="form.errors.category" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="course-status">Estado</Label>
                        <Select v-model="form.status">
                            <SelectTrigger id="course-status" class="w-full">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="published">
                                    Publicado
                                </SelectItem>
                                <SelectItem value="draft">Borrador</SelectItem>
                                <SelectItem value="archived">
                                    Archivado
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <p class="text-xs text-muted-foreground">
                            {{ statusHints[form.status] }}
                        </p>
                        <InputError :message="form.errors.status" />
                    </div>
                </div>

                <div class="grid gap-2">
                    <Label for="course-certificate-name">
                        Nombre en el certificado (opcional)
                    </Label>
                    <Input
                        id="course-certificate-name"
                        v-model="form.certificateName"
                        maxlength="100"
                        placeholder="Si es distinto al nombre del curso"
                        :aria-invalid="Boolean(form.errors.certificateName)"
                    />
                    <InputError :message="form.errors.certificateName" />
                </div>

                <div class="grid gap-2">
                    <Label for="course-cover">Foto del curso (opcional)</Label>
                    <div class="flex flex-wrap items-center gap-4">
                        <img
                            v-if="coverUrl"
                            :src="coverUrl"
                            alt="Foto actual del curso"
                            class="h-20 max-w-full rounded-lg border object-contain"
                        />
                        <div class="flex flex-wrap gap-2">
                            <Button
                                type="button"
                                variant="outline"
                                @click="fileInput?.click()"
                            >
                                <ImageUp />
                                {{ coverUrl ? 'Cambiar foto' : 'Subir foto' }}
                            </Button>
                            <Button
                                v-if="canRemoveCover"
                                type="button"
                                variant="ghost"
                                @click="removeCover"
                            >
                                <X />
                                Quitar
                            </Button>
                        </div>
                    </div>
                    <input
                        id="course-cover"
                        ref="fileInput"
                        type="file"
                        class="hidden"
                        accept="image/jpeg,image/png,image/webp"
                        @change="selectCover"
                    />
                    <p class="text-xs text-muted-foreground">
                        JPG, PNG o WebP de hasta 5 MB. Ideal: horizontal, de
                        1600 × 670 px, con lo importante a la derecha.
                    </p>
                    <InputError :message="form.errors.cover" />
                </div>

                <DialogFooter class="gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        @click="open = false"
                    >
                        Cancelar
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        {{ course ? 'Guardar cambios' : 'Crear curso' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogScrollContent>
    </Dialog>
</template>
