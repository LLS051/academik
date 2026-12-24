<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Calculator, Package } from '@lucide/vue';
import { computed } from 'vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import FilterSelect from '@/components/shared/FilterSelect.vue';
import MaterialCard from '@/components/shared/MaterialCard.vue';
import SearchInput from '@/components/shared/SearchInput.vue';
import TablePagination from '@/components/shared/TablePagination.vue';
import { Button } from '@/components/ui/button';
import { useTableFilters } from '@/composables/useTableFilters';
import { calculator } from '@/routes/student';
import type { DemoMaterial, FilterOption } from '@/types';

const props = defineProps<{
    materials: DemoMaterial[];
    categories: string[];
}>();

const categoryOptions = computed<FilterOption[]>(() =>
    props.categories.map((category) => ({ value: category, label: category })),
);

const availabilityOptions: FilterOption[] = [
    { value: 'in-stock', label: 'Disponible' },
    { value: 'low-stock', label: 'Pocas unidades' },
    { value: 'out-of-stock', label: 'Agotado' },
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
} = useTableFilters(() => props.materials, {
    searchFields: ['name', 'description', 'providerName'],
    filters: {
        category: (material) => material.category,
        availability: (material) => material.availability,
    },
    perPage: 12,
});
</script>

<template>
    <Head title="Materiales" />

    <PageHeader
        title="Materiales"
        description="Catálogo de referencia con precios en córdobas para planificar tus proyectos."
    >
        <template #actions>
            <Button variant="outline" as-child>
                <Link :href="calculator()">
                    <Calculator />
                    Abrir calculadora
                </Link>
            </Button>
        </template>
    </PageHeader>

    <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
        <SearchInput
            v-model="search"
            placeholder="Buscar materiales"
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
                v-model="filters.availability"
                :options="availabilityOptions"
                label="Disponibilidad"
                all-label="Cualquier disponibilidad"
            />
        </div>
    </div>

    <div
        v-if="paginatedItems.length > 0"
        class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
    >
        <MaterialCard
            v-for="material in paginatedItems"
            :key="material.id"
            :material="material"
        />
    </div>
    <div v-else class="rounded-xl border bg-card">
        <EmptyState
            :icon="Package"
            title="No encontramos materiales"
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
    </div>

    <div v-if="totalPages > 1" class="rounded-xl border bg-card shadow-xs">
        <TablePagination
            v-model:page="page"
            :total-pages="totalPages"
            :total="total"
            :range-start="rangeStart"
            :range-end="rangeEnd"
            item-label="materiales"
        />
    </div>
</template>
