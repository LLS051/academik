<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { GraduationCap, Plus } from '@lucide/vue';
import { computed, ref } from 'vue';
import CourseFormDialog from '@/components/admin/CourseFormDialog.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import CourseCard from '@/components/shared/CourseCard.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import FilterSelect from '@/components/shared/FilterSelect.vue';
import SearchInput from '@/components/shared/SearchInput.vue';
import { Button } from '@/components/ui/button';
import { useTableFilters } from '@/composables/useTableFilters';
import { dashboard } from '@/routes/admin';
import {
    index as coursesIndex,
    show as showCourse,
} from '@/routes/admin/courses';
import type { DemoCourse, FilterOption } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Cursos', href: coursesIndex() },
        ],
    },
});

const props = defineProps<{
    courses: DemoCourse[];
    categories: string[];
}>();

const categoryOptions = computed<FilterOption[]>(() =>
    props.categories.map((category) => ({ value: category, label: category })),
);

const statusOptions: FilterOption[] = [
    { value: 'published', label: 'Publicado' },
    { value: 'draft', label: 'Borrador' },
    { value: 'archived', label: 'Archivado' },
];

const { search, filters, filteredItems, hasActiveFilters, resetFilters } =
    useTableFilters(() => props.courses, {
        searchFields: ['name', 'description', 'instructor'],
        filters: {
            category: (course) => course.category,
            status: (course) => course.status,
        },
        perPage: 100,
    });

const isFormOpen = ref(false);
</script>

<template>
    <Head title="Cursos" />

    <PageHeader
        title="Cursos"
        description="Programas de formación de Academia Colibrí y su documentación."
    >
        <template #actions>
            <Button @click="isFormOpen = true">
                <Plus />
                Agregar curso
            </Button>
        </template>
    </PageHeader>

    <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
        <SearchInput
            v-model="search"
            placeholder="Buscar por curso o docente"
            class="sm:max-w-xs sm:flex-1"
        />
        <div class="flex flex-wrap gap-2 sm:ml-auto">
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
    </div>

    <div
        v-if="filteredItems.length > 0"
        class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3"
    >
        <CourseCard
            v-for="course in filteredItems"
            :key="course.slug"
            :course="course"
            :href="showCourse(course.slug)"
        />
    </div>

    <div v-else class="rounded-xl border bg-card">
        <EmptyState
            :icon="GraduationCap"
            title="No hay cursos que coincidan"
            description="Prueba con otra búsqueda o cambia los filtros."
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

    <CourseFormDialog
        v-model:open="isFormOpen"
        :course="null"
        :categories="categories"
    />
</template>
