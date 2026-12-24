<script setup lang="ts">
import { FileDown, History, Trash2 } from '@lucide/vue';
import { computed } from 'vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { calculateDtf, calculateProduct } from '@/lib/calculator';
import { dtfTitle, productTitle } from '@/lib/calculatorReport';
import { formatCurrency, formatNumber } from '@/lib/formatters';
import type { CalculatorHistoryEntry } from '@/types';

const props = defineProps<{
    entries: readonly CalculatorHistoryEntry[];
}>();

const emit = defineEmits<{
    open: [entry: CalculatorHistoryEntry];
    download: [entry: CalculatorHistoryEntry];
    remove: [entry: CalculatorHistoryEntry];
}>();

const savedAtFormat = new Intl.DateTimeFormat('es-NI', {
    dateStyle: 'medium',
    timeStyle: 'short',
});

function summarize(entry: CalculatorHistoryEntry): string {
    const money = (amount: number): string =>
        formatCurrency(amount, entry.currency);

    if (entry.tool === 'product') {
        const result = calculateProduct(entry.input);

        return [
            result && `${formatNumber(result.quantity)} u.`,
            result && `Costo ${money(result.unitCost)}`,
            result?.suggested && `Precio ${money(result.suggested.price)}`,
            result?.own && `Tu precio ${money(result.own.price)}`,
        ]
            .filter(Boolean)
            .join(' · ');
    }

    const result = calculateDtf(entry.input);

    return [
        result && `${formatNumber(result.layout.copies)} copias`,
        result?.costPerCopy && `${money(result.costPerCopy)} por impresión`,
    ]
        .filter(Boolean)
        .join(' · ');
}

const rows = computed(() =>
    props.entries.map((entry) => ({
        entry,
        title:
            entry.tool === 'product'
                ? productTitle(entry.input)
                : dtfTitle(entry.input),
        toolLabel: entry.tool === 'product' ? 'Producto' : 'DTF',
        summary: summarize(entry),
        savedAt: savedAtFormat.format(new Date(entry.savedAt)),
    })),
);
</script>

<template>
    <div class="space-y-3">
        <div class="rounded-xl border bg-card shadow-xs">
            <EmptyState
                v-if="rows.length === 0"
                title="Todavía no guardaste cálculos"
                description="Tocá “Guardar” en cualquiera de las calculadoras y lo vas a encontrar aquí."
                :icon="History"
            />
            <ul v-else class="divide-y">
                <li
                    v-for="row in rows"
                    :key="row.entry.id"
                    class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center"
                >
                    <div class="min-w-0 flex-1 space-y-1">
                        <p class="flex items-center gap-2">
                            <Badge variant="secondary">
                                {{ row.toolLabel }}
                            </Badge>
                            <span class="truncate font-medium">
                                {{ row.title }}
                            </span>
                        </p>
                        <p class="text-sm text-foreground tabular-nums">
                            {{ row.summary }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{ row.savedAt }}
                        </p>
                    </div>
                    <div class="flex items-center gap-1">
                        <Button
                            variant="outline"
                            size="sm"
                            :aria-label="`Abrir ${row.title}`"
                            @click="emit('open', row.entry)"
                        >
                            Abrir
                        </Button>
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            :aria-label="`Descargar PDF de ${row.title}`"
                            @click="emit('download', row.entry)"
                        >
                            <FileDown />
                        </Button>
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            class="text-muted-foreground hover:text-destructive"
                            :aria-label="`Eliminar ${row.title}`"
                            @click="emit('remove', row.entry)"
                        >
                            <Trash2 />
                        </Button>
                    </div>
                </li>
            </ul>
        </div>
        <p class="text-xs text-muted-foreground">
            El historial se guarda en este navegador. No lo vas a ver desde otro
            dispositivo.
        </p>
    </div>
</template>
