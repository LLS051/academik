<script setup lang="ts">
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Clock,
    Eye,
    FileText,
    Pencil,
    Trash2,
    Upload,
    UserRound,
    Users,
} from '@lucide/vue';
import { computed, ref, watchEffect } from 'vue';
import CourseFormDialog from '@/components/admin/CourseFormDialog.vue';
import CourseStudents from '@/components/admin/CourseStudents.vue';
import DeleteDialog from '@/components/admin/DeleteDialog.vue';
import DocumentFormDialog from '@/components/admin/DocumentFormDialog.vue';
import CourseCover from '@/components/shared/CourseCover.vue';
import DataTable from '@/components/shared/DataTable.vue';
import DocumentPreviewDialog from '@/components/shared/DocumentPreviewDialog.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import FileTypeIcon from '@/components/shared/FileTypeIcon.vue';
import StatusBadge from '@/components/shared/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { formatDate, getFileTypeLabel } from '@/lib/formatters';
import { dashboard } from '@/routes/admin';
import {
    index as coursesIndex,
    show as showCourse,
} from '@/routes/admin/courses';
import { destroy as deleteDocument } from '@/routes/admin/documents';
import type {
    DataTableColumn,
    DemoCourse,
    DemoDocument,
    EnrolledStudent,
} from '@/types';

const props = defineProps<{
    course: DemoCourse;
    documents: DemoDocument[];
    categories: string[];
    documentCategories: string[];
    students: EnrolledStudent[];
    availableStudents: EnrolledStudent[];
}>();

watchEffect(() => {
    setLayoutProps({
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Cursos', href: coursesIndex() },
            { title: props.course.name, href: showCourse(props.course.slug) },
        ],
    });
});

const courseOptions = computed(() => ({
    [props.course.slug]: props.course.name,
}));

const publishedCount = computed(
    () =>
        props.documents.filter((document) => document.status === 'published')
            .length,
);

const columns: DataTableColumn[] = [
    { key: 'name', label: 'Documento', class: 'whitespace-normal' },
    { key: 'category', label: 'Categoría', class: 'hidden md:table-cell' },
    { key: 'updatedAt', label: 'Actualizado', class: 'hidden lg:table-cell' },
    { key: 'status', label: 'Estado', class: 'hidden sm:table-cell' },
    { key: 'actions', label: '', align: 'right', class: 'w-32' },
];

const isEditOpen = ref(false);
const isFormOpen = ref(false);
const isDeleteOpen = ref(false);
const selected = ref<DemoDocument | null>(null);
const isPreviewOpen = ref(false);
const previewDocument = ref<DemoDocument | null>(null);

function openPreview(document: DemoDocument): void {
    previewDocument.value = document;
    isPreviewOpen.value = true;
}
function openForm(document: DemoDocument | null): void {
    selected.value = document;
    isFormOpen.value = true;
}

function openDelete(document: DemoDocument): void {
    selected.value = document;
    isDeleteOpen.value = true;
}
</script>

<template>
    <Head :title="course.name" />

    <div>
        <Button variant="ghost" size="sm" class="-ml-2" as-child>
            <Link :href="coursesIndex()">
                <ArrowLeft />
                Volver a cursos
            </Link>
        </Button>
    </div>

    <section
        class="grid overflow-hidden rounded-xl border bg-card shadow-xs md:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]"
    >
        <CourseCover
            :name="course.name"
            :category="course.category"
            :tone="course.coverTone"
            :image="course.coverImage"
            class="aspect-auto h-full min-h-44"
        />
        <div class="flex flex-col gap-4 p-5 lg:p-6">
            <div class="flex flex-wrap items-center gap-2">
                <StatusBadge :status="course.status" />
            </div>
            <div class="space-y-2">
                <h1
                    class="text-2xl font-semibold tracking-tight text-foreground"
                >
                    {{ course.name }}
                </h1>
                <p class="text-sm text-muted-foreground">
                    {{ course.description }}
                </p>
            </div>
            <dl class="grid grid-cols-2 gap-4 border-t pt-4 sm:grid-cols-4">
                <div>
                    <dt
                        class="flex items-center gap-1.5 text-xs text-muted-foreground"
                    >
                        <UserRound class="size-3.5" /> Docente
                    </dt>
                    <dd class="mt-1 text-sm font-medium text-foreground">
                        {{ course.instructor }}
                    </dd>
                </div>
                <div>
                    <dt
                        class="flex items-center gap-1.5 text-xs text-muted-foreground"
                    >
                        <Users class="size-3.5" /> Alumnos
                    </dt>
                    <dd class="mt-1 text-sm font-medium text-foreground">
                        {{ course.studentsCount }}
                    </dd>
                </div>
                <div>
                    <dt
                        class="flex items-center gap-1.5 text-xs text-muted-foreground"
                    >
                        <Clock class="size-3.5" /> Duración
                    </dt>
                    <dd class="mt-1 text-sm font-medium text-foreground">
                        {{ course.durationHours }} horas
                    </dd>
                </div>
                <div>
                    <dt
                        class="flex items-center gap-1.5 text-xs text-muted-foreground"
                    >
                        <FileText class="size-3.5" /> Documentos
                    </dt>
                    <dd class="mt-1 text-sm font-medium text-foreground">
                        {{ documents.length }}
                        <span class="font-normal text-muted-foreground">
                            ({{ publishedCount }} publicados)
                        </span>
                    </dd>
                </div>
            </dl>
            <div class="mt-auto flex flex-wrap gap-2">
                <Button @click="openForm(null)">
                    <Upload />
                    Subir documento
                </Button>
                <Button variant="outline" @click="isEditOpen = true">
                    <Pencil />
                    Editar curso
                </Button>
            </div>
        </div>
    </section>

    <section class="space-y-3">
        <h2 class="text-base font-semibold text-foreground">
            Documentación del curso
        </h2>
        <DataTable
            :columns="columns"
            :rows="documents"
            :row-key="(document) => document.id"
        >
            <template #cell-name="{ row }">
                <button
                    type="button"
                    class="group flex min-w-0 items-center gap-3 text-left"
                    @click="openPreview(row)"
                >
                    <FileTypeIcon :type="row.fileType" size="sm" />
                    <span class="min-w-0">
                        <span
                            class="block font-medium text-foreground group-hover:text-primary"
                        >
                            {{ row.name }}
                        </span>
                        <span class="block text-xs text-muted-foreground">
                            {{ getFileTypeLabel(row.fileType) }} ·
                            {{ row.sizeLabel }}
                            <template v-if="row.isSample">
                                · Muestra, solo se ve en la demo
                            </template>
                        </span>
                        <StatusBadge
                            :status="row.status"
                            class="mt-1 sm:hidden"
                        />
                    </span>
                </button>
            </template>
            <template #cell-category="{ row }">
                <span class="text-muted-foreground">{{ row.category }}</span>
            </template>
            <template #cell-updatedAt="{ row }">
                <span class="text-muted-foreground tabular-nums">
                    {{ formatDate(row.updatedAt) }}
                </span>
            </template>
            <template #cell-status="{ row }">
                <StatusBadge :status="row.status" />
            </template>
            <template #cell-actions="{ row }">
                <Button
                    variant="ghost"
                    size="icon-sm"
                    :aria-label="`Vista previa de ${row.name}`"
                    @click="openPreview(row)"
                >
                    <Eye />
                </Button>
                <Button
                    variant="ghost"
                    size="icon-sm"
                    :aria-label="`Editar ${row.name}`"
                    @click="openForm(row)"
                >
                    <Pencil />
                </Button>
                <Button
                    variant="ghost"
                    size="icon-sm"
                    :aria-label="`Eliminar ${row.name}`"
                    @click="openDelete(row)"
                >
                    <Trash2 />
                </Button>
            </template>
            <template #empty>
                <EmptyState
                    :icon="FileText"
                    title="Este curso aún no tiene documentos"
                    description="Sube la primera guía o plantilla para los alumnos."
                >
                    <Button size="sm" @click="openForm(null)">
                        <Upload />
                        Subir documento
                    </Button>
                </EmptyState>
            </template>
        </DataTable>
    </section>

    <CourseStudents
        :course="course"
        :students="students"
        :available-students="availableStudents"
    />

    <CourseFormDialog
        v-model:open="isEditOpen"
        :course="course"
        :categories="categories"
    />

    <DocumentFormDialog
        v-model:open="isFormOpen"
        :document="selected"
        :courses="courseOptions"
        :categories="documentCategories"
        :default-course="course.slug"
    />

    <DocumentPreviewDialog
        v-model:open="isPreviewOpen"
        :document="previewDocument"
    />

    <DeleteDialog
        v-if="selected"
        v-model:open="isDeleteOpen"
        :name="selected.name"
        description="Se borra también el archivo y no se puede recuperar. Si solo querés ocultarlo, archivalo."
        :action="deleteDocument(selected.id)"
    />
</template>
