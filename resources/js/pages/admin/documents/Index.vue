<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import {
    Archive,
    CircleCheck,
    Download,
    Eye,
    FileText,
    MoreHorizontal,
    Pencil,
    Trash2,
    Upload,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import DeleteDialog from '@/components/admin/DeleteDialog.vue';
import DocumentFormDialog from '@/components/admin/DocumentFormDialog.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import DataTable from '@/components/shared/DataTable.vue';
import DocumentPreviewDialog from '@/components/shared/DocumentPreviewDialog.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import FileTypeIcon from '@/components/shared/FileTypeIcon.vue';
import FilterSelect from '@/components/shared/FilterSelect.vue';
import SearchInput from '@/components/shared/SearchInput.vue';
import StatusBadge from '@/components/shared/StatusBadge.vue';
import TablePagination from '@/components/shared/TablePagination.vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useTableFilters } from '@/composables/useTableFilters';
import { formatDate, getFileTypeLabel } from '@/lib/formatters';
import { dashboard } from '@/routes/admin';
import {
    destroy as deleteDocument,
    index as documentsIndex,
    update as updateDocument,
} from '@/routes/admin/documents';
import { file as documentFile } from '@/routes/documents';
import type {
    DataTableColumn,
    DemoDocument,
    FilterOption,
    PublicationStatus,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Documentación', href: documentsIndex() },
        ],
    },
});

const props = defineProps<{
    documents: DemoDocument[];
    courses: Record<string, string>;
    categories: string[];
}>();

const categoryOptions = computed<FilterOption[]>(() =>
    props.categories.map((category) => ({ value: category, label: category })),
);

const courseOptions = computed<FilterOption[]>(() =>
    Object.entries(props.courses).map(([slug, name]) => ({
        value: slug,
        label: name,
    })),
);

const statusOptions: FilterOption[] = [
    { value: 'published', label: 'Publicado' },
    { value: 'draft', label: 'Borrador' },
    { value: 'archived', label: 'Archivado' },
];

const {
    search,
    filters,
    page,
    paginatedItems,
    total,
    totalPages,
    rangeStart,
    rangeEnd,
    hasActiveFilters,
    resetFilters,
} = useTableFilters(() => props.documents, {
    searchFields: ['name', 'courseName', 'category'],
    filters: {
        category: (document) => document.category,
        course: (document) => document.courseSlug,
        status: (document) => document.status,
    },
});

const columns: DataTableColumn[] = [
    { key: 'name', label: 'Documento', class: 'min-w-52 whitespace-normal' },
    { key: 'category', label: 'Categoría', class: 'hidden xl:table-cell' },
    {
        key: 'courseName',
        label: 'Curso',
        class: 'hidden lg:table-cell whitespace-normal',
    },
    { key: 'updatedAt', label: 'Actualizado', class: 'hidden md:table-cell' },
    { key: 'status', label: 'Estado', class: 'hidden sm:table-cell' },
    { key: 'actions', label: 'Acciones', align: 'right', class: 'w-20' },
];

const isFormOpen = ref(false);
const isDeleteOpen = ref(false);
const selected = ref<DemoDocument | null>(null);
const isPreviewOpen = ref(false);
const previewDocument = ref<DemoDocument | null>(null);

function openPreview(document: DemoDocument): void {
    previewDocument.value = document;
    isPreviewOpen.value = true;
}

function changeStatus(document: DemoDocument, status: PublicationStatus): void {
    router.visit(updateDocument(document.id), {
        data: { status },
        preserveScroll: true,
        preserveState: true,
    });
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
    <Head title="Documentación" />

    <PageHeader
        title="Documentación"
        description="Guías, manuales, plantillas y recursos de apoyo de cada curso."
    >
        <template #actions>
            <Button @click="openForm(null)">
                <Upload />
                Subir documento
            </Button>
        </template>
    </PageHeader>

    <DataTable
        :columns="columns"
        :rows="paginatedItems"
        :row-key="(document) => document.id"
    >
        <template #toolbar>
            <SearchInput
                v-model="search"
                placeholder="Buscar documentos"
                class="sm:max-w-xs sm:flex-1"
            />
            <div class="flex flex-wrap gap-2 sm:ml-auto">
                <FilterSelect
                    v-model="filters.course"
                    :options="courseOptions"
                    label="Curso"
                    all-label="Todos los cursos"
                />
                <FilterSelect
                    v-model="filters.category"
                    :options="categoryOptions"
                    label="Categoría"
                    all-label="Todas las categorías"
                />
                <FilterSelect
                    v-model="filters.status"
                    :options="statusOptions"
                    label="Estado"
                    all-label="Todos los estados"
                />
            </div>
        </template>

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
                    <StatusBadge :status="row.status" class="mt-1 sm:hidden" />
                </span>
            </button>
        </template>

        <template #cell-category="{ row }">
            <span
                class="rounded-full bg-accent px-2 py-0.5 text-xs font-medium text-accent-foreground"
            >
                {{ row.category }}
            </span>
        </template>

        <template #cell-courseName="{ row }">
            <span class="text-muted-foreground">
                {{ row.courseName }}
            </span>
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
            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <Button
                        variant="ghost"
                        size="icon-sm"
                        :aria-label="`Acciones para ${row.name}`"
                    >
                        <MoreHorizontal />
                    </Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end">
                    <DropdownMenuItem @select="openPreview(row)">
                        <Eye />
                        Vista previa
                    </DropdownMenuItem>
                    <DropdownMenuItem v-if="row.hasFile" as-child>
                        <a
                            :href="
                                documentFile.url(row.id, {
                                    query: { download: 1 },
                                })
                            "
                        >
                            <Download />
                            Descargar
                        </a>
                    </DropdownMenuItem>
                    <DropdownMenuItem @select="openForm(row)">
                        <Pencil />
                        Editar o reemplazar
                    </DropdownMenuItem>
                    <DropdownMenuItem
                        v-if="row.status !== 'published'"
                        @select="changeStatus(row, 'published')"
                    >
                        <CircleCheck />
                        Publicar
                    </DropdownMenuItem>
                    <DropdownMenuItem
                        v-if="row.status !== 'archived'"
                        @select="changeStatus(row, 'archived')"
                    >
                        <Archive />
                        Archivar
                    </DropdownMenuItem>
                    <DropdownMenuItem
                        variant="destructive"
                        @select="openDelete(row)"
                    >
                        <Trash2 />
                        Eliminar
                    </DropdownMenuItem>
                </DropdownMenuContent>
            </DropdownMenu>
        </template>

        <template #empty>
            <EmptyState
                :icon="FileText"
                title="No encontramos documentos"
                description="Prueba con otra búsqueda o ajusta los filtros."
            >
                <Button
                    v-if="hasActiveFilters"
                    variant="outline"
                    size="sm"
                    @click="resetFilters"
                >
                    Limpiar filtros
                </Button>
            </EmptyState>
        </template>

        <template #footer>
            <TablePagination
                v-model:page="page"
                :total-pages="totalPages"
                :total="total"
                :range-start="rangeStart"
                :range-end="rangeEnd"
                item-label="documentos"
            />
        </template>
    </DataTable>

    <DocumentFormDialog
        v-model:open="isFormOpen"
        :document="selected"
        :courses="courses"
        :categories="categories"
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
