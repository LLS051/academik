import type { ComputedRef, MaybeRefOrGetter, Ref } from 'vue';
import { computed, reactive, ref, toValue, watch } from 'vue';
import { normalizeSearchText } from '@/lib/formatters';

export const ALL_FILTER_VALUE = 'all';

export type TableFilterOptions<T> = {
    searchFields: (keyof T)[];
    filters?: Record<string, (item: T) => string>;
    perPage?: number;
};

export type UseTableFiltersReturn<T> = {
    search: Ref<string>;
    filters: Record<string, string>;
    page: Ref<number>;
    perPage: number;
    filteredItems: ComputedRef<T[]>;
    paginatedItems: ComputedRef<T[]>;
    total: ComputedRef<number>;
    totalPages: ComputedRef<number>;
    rangeStart: ComputedRef<number>;
    rangeEnd: ComputedRef<number>;
    hasActiveFilters: ComputedRef<boolean>;
    resetFilters: () => void;
};

/**
 * Client-side search, filtering and pagination for demo listings.
 */
export function useTableFilters<T>(
    items: MaybeRefOrGetter<T[]>,
    options: TableFilterOptions<T>,
): UseTableFiltersReturn<T> {
    const filterResolvers = options.filters ?? {};
    const perPage = options.perPage ?? 10;

    const search = ref('');
    const page = ref(1);
    const filters = reactive<Record<string, string>>(
        Object.fromEntries(
            Object.keys(filterResolvers).map((name) => [
                name,
                ALL_FILTER_VALUE,
            ]),
        ),
    );

    const filteredItems = computed(() => {
        const term = normalizeSearchText(search.value);

        return toValue(items).filter((item) => {
            const matchesSearch =
                term === '' ||
                options.searchFields.some((field) =>
                    normalizeSearchText(String(item[field] ?? '')).includes(
                        term,
                    ),
                );

            if (!matchesSearch) {
                return false;
            }

            return Object.entries(filterResolvers).every(
                ([name, resolve]) =>
                    filters[name] === ALL_FILTER_VALUE ||
                    resolve(item) === filters[name],
            );
        });
    });

    const total = computed(() => filteredItems.value.length);
    const totalPages = computed(() =>
        Math.max(1, Math.ceil(total.value / perPage)),
    );

    const paginatedItems = computed(() =>
        filteredItems.value.slice(
            (page.value - 1) * perPage,
            page.value * perPage,
        ),
    );

    const rangeStart = computed(() =>
        total.value === 0 ? 0 : (page.value - 1) * perPage + 1,
    );
    const rangeEnd = computed(() =>
        Math.min(page.value * perPage, total.value),
    );

    const hasActiveFilters = computed(
        () =>
            search.value.trim() !== '' ||
            Object.values(filters).some((value) => value !== ALL_FILTER_VALUE),
    );

    watch([search, filters], () => {
        page.value = 1;
    });

    watch(totalPages, (pages) => {
        if (page.value > pages) {
            page.value = pages;
        }
    });

    function resetFilters(): void {
        search.value = '';

        for (const name of Object.keys(filters)) {
            filters[name] = ALL_FILTER_VALUE;
        }
    }

    return {
        search,
        filters,
        page,
        perPage,
        filteredItems,
        paginatedItems,
        total,
        totalPages,
        rangeStart,
        rangeEnd,
        hasActiveFilters,
        resetFilters,
    };
}
