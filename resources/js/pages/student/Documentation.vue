<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Eye, FileText } from '@lucide/vue';
import { computed, ref } from 'vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import DocumentDownloadButton from '@/components/shared/DocumentDownloadButton.vue';
import DocumentPreviewDialog from '@/components/shared/DocumentPreviewDialog.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import FileTypeIcon from '@/components/shared/FileTypeIcon.vue';
import FilterSelect from '@/components/shared/FilterSelect.vue';
import SearchInput from '@/components/shared/SearchInput.vue';
import { Button } from '@/components/ui/button';
import {
    ALL_FILTER_VALUE,
    useTableFilters,
} from '@/composables/useTableFilters';
import { formatDate, getFileTypeLabel } from '@/lib/formatters';
import { cn } from '@/lib/utils';
import type { DemoDocument, FilterOption } from '@/types';

const props = defineProps<{
    documents: DemoDocument[];
    categories: string[];
    courses: Record<string, string>;
}>();

const { search, filters, filteredItems, hasActiveFilters, resetFilters } =
    useTableFilters(() => props.documents, {
        searchFields: ['name', 'courseName', 'category'],
        filters: {
            category: (document) => document.category,
            course: (document) => document.courseSlug,
        },
        perPage: 100,
    });

const courseOptions = computed<FilterOption[]>(() => {
    const enrolled = new Set(
        props.documents.map((document) => document.courseSlug),
    );

    return Object.entries(props.courses)
        .filter(([slug]) => enrolled.has(slug))
        .map(([slug, name]) => ({ value: slug, label: name }));
});

const categoryTabs = computed(() => [
    {
        value: ALL_FILTER_VALUE,
        label: 'Todas',
        count: props.documents.length,
    },
    ...props.categories
        .map((category) => ({
            value: category,
            label: category,
            count: props.documents.filter(
                (document) => document.category === category,
            ).length,
        }))
        .filter((category) => category.count > 0),
]);

const isPreviewOpen = ref(false);
const previewDocument = ref<DemoDocument | null>(null);

function openPreview(document: DemoDocument): void {
    previewDocument.value = document;
    isPreviewOpen.value = true;
}
</script>

<template>
    <Head title="Biblioteca" />

    <PageHeader
        title="Biblioteca"
        description="Guías, manuales, plantillas y recursos de tus cursos."
    />

    <div class="space-y-3">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <SearchInput
                v-model="search"
                placeholder="Buscar documentos"
                class="sm:max-w-sm sm:flex-1"
            />
            <FilterSelect
                v-model="filters.course"
                :options="courseOptions"
                label="Curso"
                all-label="Todos mis cursos"
                class="sm:ml-auto"
            />
        </div>

        <div
            class="flex gap-2 overflow-x-auto pb-1"
            role="tablist"
            aria-label="Categorías de documentos"
        >
            <button
                v-for="category in categoryTabs"
                :key="category.value"
                type="button"
                role="tab"
                :aria-selected="filters.category === category.value"
                :class="
                    cn(
                        'inline-flex shrink-0 items-center gap-1.5 rounded-full border bg-card px-3 py-1.5 text-sm font-medium text-muted-foreground transition-colors hover:border-primary/40 hover:text-foreground',
                        filters.category === category.value &&
                            'border-primary bg-primary text-primary-foreground hover:text-primary-foreground',
                    )
                "
                @click="filters.category = category.value"
            >
                {{ category.label }}
                <span class="text-xs tabular-nums opacity-75">
                    {{ category.count }}
                </span>
            </button>
        </div>
    </div>

    <div
        v-if="filteredItems.length > 0"
        class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3"
    >
        <article
            v-for="document in filteredItems"
            :key="document.id"
            class="flex flex-col gap-4 rounded-xl border bg-card p-4 shadow-xs"
        >
            <div class="flex items-start gap-3">
                <FileTypeIcon :type="document.fileType" />
                <div class="min-w-0 flex-1">
                    <h3 class="line-clamp-2 font-medium text-foreground">
                        {{ document.name }}
                    </h3>
                    <p class="truncate text-xs text-muted-foreground">
                        {{ document.courseName }}
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span
                    class="rounded-full bg-accent px-2 py-0.5 font-medium text-accent-foreground"
                >
                    {{ document.category }}
                </span>
                <span class="text-muted-foreground">
                    {{ getFileTypeLabel(document.fileType) }} ·
                    {{ document.sizeLabel }} ·
                    {{ formatDate(document.updatedAt) }}
                </span>
            </div>
            <div class="mt-auto flex gap-2 border-t pt-3">
                <Button
                    variant="outline"
                    size="sm"
                    class="flex-1"
                    @click="openPreview(document)"
                >
                    <Eye />
                    Vista previa
                </Button>
                <DocumentDownloadButton
                    :document="document"
                    variant="ghost"
                    size="sm"
                />
            </div>
        </article>
    </div>

    <div v-else class="rounded-xl border bg-card">
        <EmptyState
            :icon="FileText"
            title="No encontramos documentos"
            description="Prueba con otra búsqueda o cambia la categoría."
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
    </div>

    <DocumentPreviewDialog
        v-model:open="isPreviewOpen"
        :document="previewDocument"
        :show-status="false"
    />
</template>
