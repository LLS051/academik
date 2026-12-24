<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ChevronRight, MapPin, Plus, Truck } from '@lucide/vue';
import { computed, ref } from 'vue';
import ProviderFormDialog from '@/components/admin/ProviderFormDialog.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import DataTable from '@/components/shared/DataTable.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import FilterSelect from '@/components/shared/FilterSelect.vue';
import SearchInput from '@/components/shared/SearchInput.vue';
import TablePagination from '@/components/shared/TablePagination.vue';
import { Button } from '@/components/ui/button';
import { useTableFilters } from '@/composables/useTableFilters';
import { dashboard } from '@/routes/admin';
import {
    index as providersIndex,
    show as showProvider,
} from '@/routes/admin/providers';
import type { DataTableColumn, DemoProvider, FilterOption } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Proveedores', href: providersIndex() },
        ],
    },
});

const props = defineProps<{
    providers: DemoProvider[];
    categories: string[];
}>();

const categoryOptions = computed<FilterOption[]>(() =>
    props.categories.map((category) => ({ value: category, label: category })),
);

const cityOptions = computed<FilterOption[]>(() =>
    [...new Set(props.providers.map((provider) => provider.city))]
        .sort((first, second) => first.localeCompare(second, 'es'))
        .map((city) => ({ value: city, label: city })),
);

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
} = useTableFilters(() => props.providers, {
    searchFields: ['name', 'contactName', 'email', 'category'],
    filters: {
        category: (provider) => provider.category,
        city: (provider) => provider.city,
    },
});

const columns: DataTableColumn[] = [
    { key: 'name', label: 'Proveedor', class: 'whitespace-normal' },
    { key: 'contactName', label: 'Contacto', class: 'hidden md:table-cell' },
    { key: 'city', label: 'Ciudad', class: 'hidden lg:table-cell' },
    {
        key: 'materialsCount',
        label: 'Materiales',
        align: 'center',
        class: 'hidden sm:table-cell',
    },
    { key: 'actions', label: '', align: 'right', class: 'w-12' },
];

const isFormOpen = ref(false);
</script>

<template>
    <Head title="Proveedores" />

    <PageHeader
        title="Proveedores"
        description="Directorio de proveedores de materiales y servicios para los proyectos."
    >
        <template #actions>
            <Button @click="isFormOpen = true">
                <Plus />
                Nuevo proveedor
            </Button>
        </template>
    </PageHeader>

    <DataTable
        :columns="columns"
        :rows="paginatedItems"
        :row-key="(provider) => provider.slug"
    >
        <template #toolbar>
            <SearchInput
                v-model="search"
                placeholder="Buscar proveedores o contactos"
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
                    v-model="filters.city"
                    :options="cityOptions"
                    label="Ciudad"
                    all-label="Todas las ciudades"
                />
            </div>
        </template>

        <template #cell-name="{ row }">
            <div class="flex min-w-0 items-center gap-3">
                <span
                    class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-accent text-primary"
                >
                    <Truck class="size-4" />
                </span>
                <div class="min-w-0">
                    <Link
                        :href="showProvider(row.slug)"
                        class="block font-medium text-foreground hover:text-primary"
                    >
                        {{ row.name }}
                    </Link>
                    <p class="text-xs text-muted-foreground">
                        {{ row.category }}
                    </p>
                </div>
            </div>
        </template>

        <template #cell-contactName="{ row }">
            <p class="text-foreground">{{ row.contactName ?? '—' }}</p>
            <p class="text-xs text-muted-foreground">{{ row.phone }}</p>
        </template>

        <template #cell-city="{ row }">
            <span
                class="inline-flex items-center gap-1.5 text-muted-foreground"
            >
                <MapPin class="size-3.5" />
                {{ row.city }}
            </span>
        </template>

        <template #cell-materialsCount="{ row }">
            <span class="font-medium tabular-nums">
                {{ row.materialsCount }}
            </span>
        </template>

        <template #cell-actions="{ row }">
            <Button variant="ghost" size="icon-sm" as-child>
                <Link
                    :href="showProvider(row.slug)"
                    :aria-label="`Ver ${row.name}`"
                >
                    <ChevronRight />
                </Link>
            </Button>
        </template>

        <template #empty>
            <EmptyState
                :icon="Truck"
                title="No encontramos proveedores"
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
                item-label="proveedores"
            />
        </template>
    </DataTable>

    <ProviderFormDialog
        v-model:open="isFormOpen"
        :provider="null"
        :categories="categories"
    />
</template>
