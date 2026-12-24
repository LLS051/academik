<script setup lang="ts">
import { ChevronLeft, ChevronRight } from '@lucide/vue';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import { formatNumber } from '@/lib/formatters';

const props = defineProps<{
    totalPages: number;
    total: number;
    rangeStart: number;
    rangeEnd: number;
    itemLabel?: string;
}>();

const page = defineModel<number>('page', { required: true });

/**
 * Page numbers to display, with null marking a gap.
 */
const pages = computed<(number | null)[]>(() => {
    const last = props.totalPages;

    if (last <= 7) {
        return Array.from({ length: last }, (_, index) => index + 1);
    }

    const around = [page.value - 1, page.value, page.value + 1].filter(
        (number) => number > 1 && number < last,
    );
    const result: (number | null)[] = [1];

    if (around[0] > 2) {
        result.push(null);
    }

    result.push(...around);

    if (around[around.length - 1] < last - 1) {
        result.push(null);
    }

    result.push(last);

    return result;
});
</script>

<template>
    <div
        class="flex flex-col items-center justify-between gap-3 px-4 py-3 text-sm text-muted-foreground sm:flex-row"
    >
        <p>
            <template v-if="total > 0">
                Mostrando
                <span class="font-medium text-foreground">
                    {{ rangeStart }}–{{ rangeEnd }}
                </span>
                de
                <span class="font-medium text-foreground">
                    {{ formatNumber(total) }}
                </span>
                {{ itemLabel ?? 'registros' }}
            </template>
            <template v-else>Sin resultados</template>
        </p>
        <nav class="flex items-center gap-1" aria-label="Paginación">
            <Button
                variant="outline"
                size="icon-sm"
                :disabled="page <= 1"
                aria-label="Página anterior"
                @click="page--"
            >
                <ChevronLeft />
            </Button>
            <template v-for="(number, index) in pages" :key="index">
                <span v-if="number === null" class="px-1.5">…</span>
                <Button
                    v-else
                    :variant="number === page ? 'default' : 'ghost'"
                    size="icon-sm"
                    :aria-current="number === page ? 'page' : undefined"
                    @click="page = number"
                >
                    {{ number }}
                </Button>
            </template>
            <Button
                variant="outline"
                size="icon-sm"
                :disabled="page >= totalPages"
                aria-label="Página siguiente"
                @click="page++"
            >
                <ChevronRight />
            </Button>
        </nav>
    </div>
</template>
