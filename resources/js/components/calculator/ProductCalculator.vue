<script setup lang="ts">
import { Plus } from '@lucide/vue';
import { computed } from 'vue';
import CalculatorField from '@/components/calculator/CalculatorField.vue';
import ExpenseRow from '@/components/calculator/ExpenseRow.vue';
import MeasureInput from '@/components/calculator/MeasureInput.vue';
import MoneyInput from '@/components/calculator/MoneyInput.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { toCount } from '@/lib/calculator';
import {
    formatCurrency,
    formatNumber,
    formatPercentage,
} from '@/lib/formatters';
import type { Currency, ProductInput, ProductResult } from '@/types';

const props = defineProps<{
    currency: Currency;
    result: ProductResult | null;
}>();

const emit = defineEmits<{
    addExpense: [];
    removeExpense: [id: string];
}>();

const product = defineModel<ProductInput>({ required: true });

const quantity = computed(() => toCount(product.value.quantity));
const isMarginValid = computed(() => {
    const { marginPercentage } = product.value;

    return (
        marginPercentage === '' ||
        (marginPercentage >= 0 && marginPercentage < 100)
    );
});

const marginHelp = computed(() => {
    const symbol = props.currency === 'USD' ? 'US$' : 'C$';

    return `Si vendés en ${symbol}100 y querés que te queden ${symbol}30 después de cubrir tus gastos, escribí 30 %.`;
});

const emptyMessage = computed(() =>
    quantity.value === null
        ? 'Escribí cuántas unidades vas a elaborar para ver el resultado.'
        : 'Escribí al menos un gasto para ver cuánto te cuesta y a cuánto venderlo.',
);

const money = (amount: number): string =>
    formatCurrency(amount, props.currency);
</script>

<template>
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="min-w-0 space-y-6">
            <Card>
                <CardHeader>
                    <CardTitle>Tu producto</CardTitle>
                    <CardDescription>
                        Contanos qué vas a elaborar y cuántas unidades.
                    </CardDescription>
                </CardHeader>
                <CardContent
                    class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_10rem]"
                >
                    <CalculatorField
                        v-slot="{ control }"
                        label="Nombre del producto"
                        help="Te sirve para encontrarlo después en tu historial."
                    >
                        <Input
                            v-bind="control"
                            v-model="product.name"
                            placeholder="Ej. Camiseta personalizada"
                            maxlength="120"
                        />
                    </CalculatorField>
                    <CalculatorField
                        v-slot="{ control }"
                        label="Cantidad"
                        help="Unidades del pedido."
                        :error="
                            quantity === null &&
                            'Escribí un número entero desde 1.'
                        "
                    >
                        <Input
                            v-bind="control"
                            v-model.number="product.quantity"
                            type="number"
                            inputmode="numeric"
                            min="1"
                            step="1"
                            class="tabular-nums"
                        />
                    </CalculatorField>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>Gastos</CardTitle>
                    <CardDescription>
                        Elegí “Por unidad” si lo pagás por cada producto, o “Por
                        pedido” si es un solo pago que se reparte entre todos.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="divide-y">
                        <ExpenseRow
                            v-for="(expense, index) in product.expenses"
                            :key="expense.id"
                            v-model="product.expenses[index]"
                            :currency="currency"
                            :quantity="quantity"
                            @remove="emit('removeExpense', expense.id)"
                        />
                    </div>
                    <Button
                        variant="outline"
                        class="mt-4 w-full border-dashed"
                        @click="emit('addExpense')"
                    >
                        <Plus />
                        Agregar otro gasto
                    </Button>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>Ganancia y precio</CardTitle>
                </CardHeader>
                <CardContent class="grid gap-4 sm:grid-cols-2">
                    <CalculatorField
                        v-slot="{ control }"
                        label="Margen de ganancia"
                        :help="marginHelp"
                        :error="
                            !isMarginValid &&
                            'El margen debe ser desde 0 % y menor que 100 %.'
                        "
                    >
                        <MeasureInput
                            v-bind="control"
                            v-model="product.marginPercentage"
                            unit="%"
                        />
                    </CalculatorField>
                    <CalculatorField
                        v-slot="{ control }"
                        label="¿Ya tenés un precio de venta?"
                        help="Opcional. Escribí a cuánto vendés cada unidad y mirá cuánto ganás o perdés."
                        :error="
                            Number(product.ownPrice) < 0 &&
                            'El precio no puede ser negativo.'
                        "
                    >
                        <MoneyInput
                            v-bind="control"
                            v-model="product.ownPrice"
                            :currency="currency"
                            placeholder="Ej. 250"
                        />
                    </CalculatorField>
                </CardContent>
            </Card>
        </div>

        <section
            class="space-y-5 rounded-xl border bg-card p-5 shadow-xs lg:sticky lg:top-24"
            aria-label="Resultado"
        >
            <div class="space-y-5" aria-live="polite">
                <p v-if="!result" class="text-sm text-muted-foreground">
                    {{ emptyMessage }}
                </p>
                <template v-else>
                    <div class="rounded-xl bg-brand-dark p-4 text-white">
                        <p class="text-xs font-medium text-blue-100/80">
                            Precio de venta sugerido
                        </p>
                        <template v-if="result.suggested">
                            <p
                                class="mt-1 text-3xl font-semibold tracking-tight tabular-nums"
                            >
                                {{ money(result.suggested.price) }}
                            </p>
                            <p class="mt-1 text-xs text-blue-100/80">
                                por unidad
                            </p>
                        </template>
                        <p v-else class="mt-1 text-sm">
                            Escribí un margen de ganancia para calcularlo.
                        </p>
                    </div>

                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted-foreground">
                                Costo de elaboración
                            </dt>
                            <dd class="font-medium tabular-nums">
                                {{ money(result.unitCost) }}
                            </dd>
                        </div>
                        <div
                            v-if="result.suggested"
                            class="flex justify-between gap-3"
                        >
                            <dt class="text-muted-foreground">
                                Ganancia estimada
                            </dt>
                            <dd class="text-right tabular-nums">
                                <span class="font-medium text-success">
                                    {{ money(result.suggested.unitProfit) }}
                                </span>
                                <span
                                    class="block text-xs text-muted-foreground"
                                >
                                    {{
                                        formatPercentage(
                                            result.suggested.marginPercentage,
                                        )
                                    }}
                                    de la venta
                                </span>
                            </dd>
                        </div>
                    </dl>

                    <div v-if="result.quantity > 1" class="border-t pt-4">
                        <h3 class="text-sm font-semibold">
                            Todo el pedido ({{ formatNumber(result.quantity) }}
                            unidades)
                        </h3>
                        <dl class="mt-2 space-y-2 text-sm">
                            <div class="flex justify-between gap-3">
                                <dt class="text-muted-foreground">Te cuesta</dt>
                                <dd class="font-medium tabular-nums">
                                    {{ money(result.orderCost) }}
                                </dd>
                            </div>
                            <template v-if="result.suggested">
                                <div class="flex justify-between gap-3">
                                    <dt class="text-muted-foreground">
                                        Vas a cobrar
                                    </dt>
                                    <dd class="font-medium tabular-nums">
                                        {{
                                            money(result.suggested.orderRevenue)
                                        }}
                                    </dd>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <dt class="text-muted-foreground">
                                        Te queda de ganancia
                                    </dt>
                                    <dd
                                        class="font-medium text-success tabular-nums"
                                    >
                                        {{
                                            money(result.suggested.orderProfit)
                                        }}
                                    </dd>
                                </div>
                            </template>
                        </dl>
                    </div>

                    <div v-if="result.own" class="border-t pt-4">
                        <h3 class="text-sm font-semibold">
                            Con tu precio de {{ money(result.own.price) }}
                        </h3>
                        <dl class="mt-2 space-y-2 text-sm">
                            <div class="flex justify-between gap-3">
                                <dt class="text-muted-foreground">
                                    {{
                                        result.own.unitProfit < 0
                                            ? 'Perdés por unidad'
                                            : 'Ganás por unidad'
                                    }}
                                </dt>
                                <dd class="text-right tabular-nums">
                                    <span
                                        :class="[
                                            'font-medium',
                                            result.own.unitProfit < 0
                                                ? 'text-destructive-foreground'
                                                : 'text-success',
                                        ]"
                                    >
                                        {{
                                            money(
                                                Math.abs(result.own.unitProfit),
                                            )
                                        }}
                                    </span>
                                    <span
                                        class="block text-xs text-muted-foreground"
                                    >
                                        {{
                                            formatPercentage(
                                                Math.abs(
                                                    result.own.marginPercentage,
                                                ),
                                            )
                                        }}
                                        de la venta
                                    </span>
                                </dd>
                            </div>
                            <template v-if="result.quantity > 1">
                                <div class="flex justify-between gap-3">
                                    <dt class="text-muted-foreground">
                                        Cobrás por el pedido
                                    </dt>
                                    <dd class="font-medium tabular-nums">
                                        {{ money(result.own.orderRevenue) }}
                                    </dd>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <dt class="text-muted-foreground">
                                        {{
                                            result.own.orderProfit < 0
                                                ? 'Perdés en el pedido'
                                                : 'Ganás en el pedido'
                                        }}
                                    </dt>
                                    <dd
                                        :class="[
                                            'font-medium tabular-nums',
                                            result.own.orderProfit < 0
                                                ? 'text-destructive-foreground'
                                                : 'text-success',
                                        ]"
                                    >
                                        {{
                                            money(
                                                Math.abs(
                                                    result.own.orderProfit,
                                                ),
                                            )
                                        }}
                                    </dd>
                                </div>
                            </template>
                        </dl>
                    </div>
                </template>
            </div>
            <slot name="actions" />
        </section>
    </div>
</template>
