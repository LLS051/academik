<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { LayoutGrid, Package, Pencil, Plus, Rows3, Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import DeleteDialog from '@/components/admin/DeleteDialog.vue';
import MaterialFormDialog from '@/components/admin/MaterialFormDialog.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import DataTable from '@/components/shared/DataTable.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import FilterSelect from '@/components/shared/FilterSelect.vue';
import MaterialCard from '@/components/shared/MaterialCard.vue';
import SearchInput from '@/components/shared/SearchInput.vue';
import StatusBadge from '@/components/shared/StatusBadge.vue';
import TablePagination from '@/components/shared/TablePagination.vue';
import { Button } from '@/components/ui/button';
import { useTableFilters } from '@/composables/useTableFilters';
import { formatCurrency } from '@/lib/formatters';
import { cn } from '@/lib/utils';
import { dashboard } from '@/routes/admin';
import {
    destroy as deleteMaterial,
    index as materialsIndex,
} from '@/routes/admin/materials';
import { show as showProvider } from '@/routes/admin/providers';
import type { DataTableColumn, DemoMaterial, FilterOption } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Materiales', href: materialsIndex() },
        ],
    },
});

const props = defineProps<{
    materials: DemoMaterial[];
    providers: Record<string, string>;
    categories: string[];
}>();

type ViewMode = 'cards' | 'table';

const viewMode = ref<ViewMode>('cards');

const viewModes: { value: ViewMode; label: string; icon: typeof LayoutGrid }[] =
    [
        { value: 'cards', label: 'Tarjetas', icon: LayoutGrid },
        { value: 'table', label: 'Tabla', icon: Rows3 },
    ];

const categoryOptions = computed<FilterOption[]>(() =>
    props.categories.map((category) => ({ value: category, label: category })),
);

const providerOptions = computed<FilterOption[]>(() =>
    Object.entries(props.providers).map(([slug, name]) => ({
        value: slug,
        label: name,
    })),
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
        provider: (material) => material.providerSlug,
    },
    perPage: 12,
});

const columns: DataTableColumn[] = [
    { key: 'name', label: 'Material' },
    { key: 'category', label: 'Categoría', class: 'hidden lg:table-cell' },
    { key: 'providerName', label: 'Proveedor', class: 'hidden md:table-cell' },
    { key: 'referencePrice', label: 'Precio ref.', align: 'right' },
    {
        key: 'availability',
        label: 'Disponibilidad',
        class: 'hidden sm:table-cell',
    },
    { key: 'actions', label: '', align: 'right', class: 'w-24' },
];

const hasProviders = computed(() => Object.keys(props.providers).length > 0);

const isFormOpen = ref(false);
const isDeleteOpen = ref(false);
const selected = ref<DemoMaterial | null>(null);

function openForm(material: DemoMaterial | null): void {
    selected.value = material;
    isFormOpen.value = true;
}

function openDelete(material: DemoMaterial): void {
    selected.value = material;
    isDeleteOpen.value = true;
}
</script>

<template>
    <Head title="Materiales" />

    <PageHeader
        title="Materiales"
        description="Catálogo de referencia con precios en córdobas para estimar costos."
    >
        <template #actions>
            <div
                class="inline-flex rounded-lg border bg-card p-1 shadow-xs"
                role="group"
                aria-label="Modo de vista"
            >
                <button
                    v-for="mode in viewModes"
                    :key="mode.value"
                    type="button"
                    :aria-pressed="viewMode === mode.value"
                    :class="
                        cn(
                            'inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground',
                            viewMode === mode.value &&
                                'bg-accent text-accent-foreground',
                        )
                    "
                    @click="viewMode = mode.value"
                >
                    <component :is="mode.icon" class="size-4" />
                    {{ mode.label }}
                </button>
            </div>
            <Button :disabled="!hasProviders" @click="openForm(null)">
                <Plus />
                Nuevo material
            </Button>
        </template>
    </PageHeader>

    <p v-if="!hasProviders" class="text-sm text-muted-foreground">
        Agregá primero un proveedor para poder cargar materiales.
    </p>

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
            <FilterSelect
                v-model="filters.provider"
                :options="providerOptions"
                label="Proveedor"
                all-label="Todos los proveedores"
            />
        </div>
    </div>

    <template v-if="viewMode === 'cards'">
        <div
            v-if="paginatedItems.length > 0"
            class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
        >
            <MaterialCard
                v-for="material in paginatedItems"
                :key="material.id"
                :material="material"
                :provider-href="showProvider(material.providerSlug)"
            >
                <div class="flex justify-end gap-1 border-t pt-2">
                    <Button
                        variant="ghost"
                        size="icon-sm"
                        :aria-label="`Editar ${material.name}`"
                        @click="openForm(material)"
                    >
                        <Pencil />
                    </Button>
                    <Button
                        variant="ghost"
                        size="icon-sm"
                        :aria-label="`Eliminar ${material.name}`"
                        @click="openDelete(material)"
                    >
                        <Trash2 />
                    </Button>
                </div>
            </MaterialCard>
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

    <DataTable
        v-else
        :columns="columns"
        :rows="paginatedItems"
        :row-key="(material) => material.id"
    >
        <template #cell-name="{ row }">
            <div class="min-w-0">
                <p class="truncate font-medium text-foreground">
                    {{ row.name }}
                </p>
                <p class="truncate text-xs text-muted-foreground">
                    {{ row.description }}
                </p>
            </div>
        </template>
        <template #cell-category="{ row }">
            <span class="text-muted-foreground">{{ row.category }}</span>
        </template>
        <template #cell-providerName="{ row }">
            <Link
                :href="showProvider(row.providerSlug)"
                class="text-muted-foreground hover:text-primary hover:underline"
            >
                {{ row.providerName }}
            </Link>
        </template>
        <template #cell-referencePrice="{ row }">
            <span class="font-medium text-foreground tabular-nums">
                {{ formatCurrency(row.referencePrice, 'NIO') }}
            </span>
            <span class="block text-xs text-muted-foreground">
                por {{ row.unit }}
            </span>
        </template>
        <template #cell-availability="{ row }">
            <StatusBadge :status="row.availability" />
        </template>
        <template #cell-actions="{ row }">
            <div class="flex justify-end gap-1">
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
            </div>
        </template>
        <template #empty>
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
        </template>
        <template #footer>
            <TablePagination
                v-model:page="page"
                :total-pages="totalPages"
                :total="total"
                :range-start="rangeStart"
                :range-end="rangeEnd"
                item-label="materiales"
            />
        </template>
    </DataTable>

    <MaterialFormDialog
        v-model:open="isFormOpen"
        :material="selected"
        :providers="providers"
        :categories="categories"
    />

    <DeleteDialog
        v-if="selected"
        v-model:open="isDeleteOpen"
        :name="selected.name"
        description="Deja de aparecer en el catálogo de los alumnos."
        :action="deleteMaterial(selected.id)"
    />
</template>
