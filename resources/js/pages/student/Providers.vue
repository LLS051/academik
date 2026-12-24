<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Mail, MapPin, Package, Phone, Truck, UserRound } from '@lucide/vue';
import { computed } from 'vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import FilterSelect from '@/components/shared/FilterSelect.vue';
import SearchInput from '@/components/shared/SearchInput.vue';
import { Button } from '@/components/ui/button';
import { useTableFilters } from '@/composables/useTableFilters';
import type { DemoProvider, FilterOption } from '@/types';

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

const { search, filters, filteredItems, hasActiveFilters, resetFilters } =
    useTableFilters(() => props.providers, {
        searchFields: ['name', 'category', 'description', 'contactName'],
        filters: {
            category: (provider) => provider.category,
            city: (provider) => provider.city,
        },
        perPage: 100,
    });
</script>

<template>
    <Head title="Proveedores" />

    <PageHeader
        title="Proveedores"
        description="Directorio de proveedores recomendados para tus materiales y servicios."
    />

    <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
        <SearchInput
            v-model="search"
            placeholder="Buscar proveedores"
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
    </div>

    <div v-if="filteredItems.length > 0" class="grid gap-4 md:grid-cols-2">
        <article
            v-for="provider in filteredItems"
            :key="provider.slug"
            class="flex flex-col gap-4 rounded-xl border bg-card p-5 shadow-xs"
        >
            <div class="flex items-start gap-3">
                <span
                    class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent text-primary"
                >
                    <Truck class="size-5" />
                </span>
                <div class="min-w-0 flex-1">
                    <h2 class="font-semibold text-foreground">
                        {{ provider.name }}
                    </h2>
                    <p class="text-xs font-medium text-primary">
                        {{ provider.category }}
                    </p>
                </div>
                <span
                    class="inline-flex shrink-0 items-center gap-1 rounded-full bg-muted px-2 py-0.5 text-xs text-muted-foreground"
                >
                    <Package class="size-3.5" />
                    {{ provider.materialsCount }}
                    {{
                        provider.materialsCount === 1
                            ? 'material'
                            : 'materiales'
                    }}
                </span>
            </div>
            <p class="text-sm text-muted-foreground">
                {{ provider.description }}
            </p>
            <dl class="mt-auto grid gap-2 border-t pt-3 text-sm sm:grid-cols-2">
                <div v-if="provider.contactName" class="min-w-0">
                    <dt class="sr-only">Contacto</dt>
                    <dd class="flex items-center gap-2 text-foreground">
                        <UserRound
                            class="size-4 shrink-0 text-muted-foreground"
                        />
                        <span class="truncate">{{ provider.contactName }}</span>
                    </dd>
                </div>
                <div v-if="provider.phone" class="min-w-0">
                    <dt class="sr-only">Teléfono</dt>
                    <dd class="flex items-center gap-2 text-foreground">
                        <Phone class="size-4 shrink-0 text-muted-foreground" />
                        <a
                            :href="`tel:${provider.phone.replace(/[^\d+]/g, '')}`"
                            class="truncate tabular-nums hover:underline"
                        >
                            {{ provider.phone }}
                        </a>
                    </dd>
                </div>
                <div v-if="provider.email" class="min-w-0">
                    <dt class="sr-only">Correo</dt>
                    <dd class="flex items-center gap-2 text-foreground">
                        <Mail class="size-4 shrink-0 text-muted-foreground" />
                        <a
                            :href="`mailto:${provider.email}`"
                            class="truncate hover:underline"
                        >
                            {{ provider.email }}
                        </a>
                    </dd>
                </div>
                <div class="min-w-0">
                    <dt class="sr-only">Ciudad</dt>
                    <dd class="flex items-center gap-2 text-foreground">
                        <MapPin class="size-4 shrink-0 text-muted-foreground" />
                        <span class="truncate">{{ provider.city }}</span>
                    </dd>
                </div>
            </dl>
        </article>
    </div>
    <div v-else class="rounded-xl border bg-card">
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
    </div>
</template>
