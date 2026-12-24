<script setup lang="ts">
import { History, Ruler, Shirt } from '@lucide/vue';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import CalculatorActions from '@/components/calculator/CalculatorActions.vue';
import CalculatorHistory from '@/components/calculator/CalculatorHistory.vue';
import CurrencyToggle from '@/components/calculator/CurrencyToggle.vue';
import DtfCalculator from '@/components/calculator/DtfCalculator.vue';
import MoneyInput from '@/components/calculator/MoneyInput.vue';
import ProductCalculator from '@/components/calculator/ProductCalculator.vue';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { cloneInput, useCalculator } from '@/composables/useCalculator';
import type { SaveOutcome } from '@/composables/useCalculatorHistory';
import { useCalculatorHistory } from '@/composables/useCalculatorHistory';
import {
    downloadDtfReport,
    downloadProductReport,
} from '@/lib/calculatorReport';
import type {
    CalculatorHistoryEntry,
    CalculatorSettings,
    CalculatorTool,
} from '@/types';

const props = defineProps<{
    settings: CalculatorSettings;
    portal: 'admin' | 'student';
    initialTool?: CalculatorTool;
}>();

const {
    currency,
    exchangeRate,
    product,
    dtf,
    productResult,
    dtfResult,
    setCurrency,
    addExpense,
    removeExpense,
    applyDtfCost,
    resetProduct,
    resetDtf,
    loadProduct,
    loadDtf,
} = useCalculator(props.settings);

const history = useCalculatorHistory(props.portal);
const historyEntries = history.entries;

const activeTab = ref<CalculatorTool | 'history'>(
    props.initialTool ?? 'product',
);

/**
 * Capture the data of a calculator to bring it back if the user regrets.
 */
function captureState(tool: CalculatorTool): () => void {
    const previousCurrency = currency.value;

    if (tool === 'product') {
        const input = cloneInput(product);

        return () => loadProduct(input, previousCurrency);
    }

    const input = cloneInput(dtf);

    return () => loadDtf(input, previousCurrency);
}

function startOver(tool: CalculatorTool): void {
    const undo = captureState(tool);

    if (tool === 'product') {
        resetProduct();
    } else {
        resetDtf();
    }

    toast.success('Listo para un nuevo cálculo', {
        action: { label: 'Deshacer', onClick: undo },
    });
}

function transferCost(): void {
    const undo = captureState('product');

    applyDtfCost();
    activeTab.value = 'product';
    toast.success('Costo de impresión agregado en “Personalización”', {
        action: { label: 'Deshacer', onClick: undo },
    });
}

function notifySave(outcome: SaveOutcome): void {
    if (outcome === 'failed') {
        toast.error('No se pudo guardar el cálculo', {
            description:
                'Tu navegador no permite guardar datos o se quedó sin espacio.',
        });

        return;
    }

    toast.success(
        outcome === 'saved'
            ? 'Cálculo guardado en tu historial'
            : 'Este cálculo ya está en tu historial',
        {
            action: {
                label: 'Ver historial',
                onClick: () => {
                    activeTab.value = 'history';
                },
            },
        },
    );
}

function openEntry(entry: CalculatorHistoryEntry): void {
    const undo = captureState(entry.tool);

    if (entry.tool === 'product') {
        loadProduct(entry.input, entry.currency);
    } else {
        loadDtf(entry.input, entry.currency);
    }

    activeTab.value = entry.tool;
    toast.success('Cálculo abierto', {
        action: { label: 'Deshacer', onClick: undo },
    });
}

function downloadEntry(entry: CalculatorHistoryEntry): void {
    if (entry.tool === 'product') {
        downloadProductReport(entry.input, entry.currency);
    } else {
        downloadDtfReport(entry.input, entry.currency);
    }
}

function removeEntry(entry: CalculatorHistoryEntry): void {
    if (!history.remove(entry.id)) {
        toast.error('No se pudo eliminar el cálculo');

        return;
    }

    toast.success('Cálculo eliminado', {
        action: { label: 'Deshacer', onClick: () => history.restore(entry) },
    });
}
</script>

<template>
    <Tabs v-model="activeTab" class="gap-6">
        <div
            class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between"
        >
            <TabsList class="h-11 w-full lg:w-auto">
                <TabsTrigger value="product" class="sm:px-4">
                    <Shirt class="hidden sm:block" />
                    Costos y precios
                </TabsTrigger>
                <TabsTrigger value="dtf" class="sm:px-4">
                    <Ruler class="hidden sm:block" />
                    DTF
                </TabsTrigger>
                <TabsTrigger value="history" class="sm:px-4">
                    <History class="hidden sm:block" />
                    Historial
                </TabsTrigger>
            </TabsList>

            <div
                v-if="activeTab !== 'history'"
                class="grid gap-2 sm:grid-cols-2 lg:w-[28rem]"
            >
                <CurrencyToggle
                    :model-value="currency"
                    @update:model-value="setCurrency"
                />
                <label class="flex items-center gap-2 text-xs">
                    <span class="whitespace-nowrap text-muted-foreground">
                        Cambio: US$1 =
                    </span>
                    <MoneyInput
                        v-model="exchangeRate"
                        class="min-w-0"
                        currency="NIO"
                        title="Se usa para convertir tus montos al cambiar de moneda"
                    />
                </label>
            </div>
        </div>

        <TabsContent value="product">
            <ProductCalculator
                :model-value="product"
                :currency="currency"
                :result="productResult"
                @add-expense="addExpense"
                @remove-expense="removeExpense"
            >
                <template #actions>
                    <CalculatorActions
                        :has-result="productResult !== null"
                        @save="
                            notifySave(
                                history.save({
                                    tool: 'product',
                                    currency,
                                    input: product,
                                }),
                            )
                        "
                        @download="downloadProductReport(product, currency)"
                        @reset="startOver('product')"
                    />
                </template>
            </ProductCalculator>
        </TabsContent>

        <TabsContent value="dtf">
            <DtfCalculator
                :model-value="dtf"
                :currency="currency"
                :result="dtfResult"
                @use-cost="transferCost"
            >
                <template #actions>
                    <CalculatorActions
                        :has-result="(dtfResult?.layout.copies ?? 0) > 0"
                        @save="
                            notifySave(
                                history.save({
                                    tool: 'dtf',
                                    currency,
                                    input: dtf,
                                }),
                            )
                        "
                        @download="downloadDtfReport(dtf, currency)"
                        @reset="startOver('dtf')"
                    />
                </template>
            </DtfCalculator>
        </TabsContent>

        <TabsContent value="history">
            <CalculatorHistory
                :entries="historyEntries"
                @open="openEntry"
                @download="downloadEntry"
                @remove="removeEntry"
            />
        </TabsContent>
    </Tabs>
</template>
