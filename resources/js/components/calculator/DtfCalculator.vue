<script setup lang="ts">
import { ArrowRight } from '@lucide/vue';
import { computed } from 'vue';
import CalculatorField from '@/components/calculator/CalculatorField.vue';
import DtfPreview from '@/components/calculator/DtfPreview.vue';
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
import { describeLayout, roundMoney, toCount } from '@/lib/calculator';
import {
    formatCurrency,
    formatNumber,
    formatPercentage,
} from '@/lib/formatters';
import type { Currency, DtfInput, DtfResult, NumericInput } from '@/types';

const props = defineProps<{
    currency: Currency;
    result: DtfResult | null;
}>();

const emit = defineEmits<{
    useCost: [];
}>();

const dtf = defineModel<DtfInput>({ required: true });

const fits = computed(() => (props.result?.layout.copies ?? 0) > 0);
const isOneMeter = computed(() => props.result?.layout.length === 100);
const usableCost = computed(() => {
    const cost = props.result?.costPerCopy;

    return cost ? roundMoney(cost) : 0;
});

const purchaseLabel = computed(() => {
    const purchase = props.result?.purchase;

    if (!purchase) {
        return '';
    }

    const meters = `${formatNumber(purchase.meters)} ${purchase.meters === 1 ? 'metro' : 'metros'}`;

    if (isOneMeter.value) {
        return meters;
    }

    return `${formatNumber(purchase.pieces)} ${purchase.pieces === 1 ? 'tramo' : 'tramos'} de ${dtf.value.length} cm (${meters})`;
});

/**
 * Error of a required measure. Blank fields are not errors yet.
 */
const measureError = (value: NumericInput): string | false =>
    value !== '' && value <= 0 && 'Escribí una medida mayor que 0.';

const money = (amount: number): string =>
    formatCurrency(amount, props.currency);
</script>

<template>
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="min-w-0 space-y-6">
            <Card>
                <CardHeader>
                    <CardTitle>Material DTF</CardTitle>
                    <CardDescription>
                        Los datos del tramo que te vende tu proveedor.
                    </CardDescription>
                </CardHeader>
                <CardContent class="grid gap-4 sm:grid-cols-3">
                    <CalculatorField
                        v-slot="{ control }"
                        label="Ancho imprimible"
                        help="Escribí el ancho que tu proveedor puede imprimir. Por ejemplo, 58 cm."
                        :error="measureError(dtf.printableWidth)"
                    >
                        <MeasureInput
                            v-bind="control"
                            v-model="dtf.printableWidth"
                            unit="cm"
                            placeholder="Ej. 58"
                        />
                    </CalculatorField>
                    <CalculatorField
                        v-slot="{ control }"
                        label="Largo"
                        help="Un metro son 100 cm. Cambialo si comprás otro largo."
                        :error="measureError(dtf.length)"
                    >
                        <MeasureInput
                            v-bind="control"
                            v-model="dtf.length"
                            unit="cm"
                            placeholder="Ej. 100"
                        />
                    </CalculatorField>
                    <CalculatorField
                        v-slot="{ control }"
                        label="Precio por metro"
                        help="¿Cuánto te cobra tu proveedor por un metro impreso?"
                        :error="
                            Number(dtf.pricePerMeter) < 0 &&
                            'El precio no puede ser negativo.'
                        "
                    >
                        <MoneyInput
                            v-bind="control"
                            v-model="dtf.pricePerMeter"
                            :currency="currency"
                            placeholder="Ej. 500"
                        />
                    </CalculatorField>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>Tu diseño</CardTitle>
                    <CardDescription>
                        Probamos también a girarlo para que quepan más copias.
                    </CardDescription>
                </CardHeader>
                <CardContent class="grid gap-4 sm:grid-cols-2">
                    <CalculatorField
                        v-slot="{ control }"
                        label="Ancho del diseño"
                        help="Al tamaño final de impresión. Por ejemplo, 10 cm."
                        :error="measureError(dtf.designWidth)"
                    >
                        <MeasureInput
                            v-bind="control"
                            v-model="dtf.designWidth"
                            unit="cm"
                            placeholder="Ej. 10"
                        />
                    </CalculatorField>
                    <CalculatorField
                        v-slot="{ control }"
                        label="Alto del diseño"
                        help="Al tamaño final de impresión. Por ejemplo, 10 cm."
                        :error="measureError(dtf.designHeight)"
                    >
                        <MeasureInput
                            v-bind="control"
                            v-model="dtf.designHeight"
                            unit="cm"
                            placeholder="Ej. 10"
                        />
                    </CalculatorField>
                    <CalculatorField
                        v-slot="{ control }"
                        label="Separación entre diseños"
                        help="El espacio que dejás para cortar. Por ejemplo, 0.5 cm."
                        :error="
                            Number(dtf.spacing) < 0 &&
                            'La separación no puede ser negativa.'
                        "
                    >
                        <MeasureInput
                            v-bind="control"
                            v-model="dtf.spacing"
                            unit="cm"
                            placeholder="Ej. 0.5"
                        />
                    </CalculatorField>
                    <CalculatorField
                        v-slot="{ control }"
                        label="Cantidad de impresiones"
                        help="Opcional. Dejala en blanco si solo querés saber cuántas caben."
                        :error="
                            dtf.quantity !== '' &&
                            toCount(dtf.quantity) === null &&
                            'Escribí un número entero desde 1.'
                        "
                    >
                        <Input
                            v-bind="control"
                            v-model.number="dtf.quantity"
                            type="number"
                            inputmode="numeric"
                            min="1"
                            step="1"
                            class="tabular-nums"
                            placeholder="Ej. 60"
                        />
                    </CalculatorField>
                </CardContent>
            </Card>

            <Card v-if="result && fits">
                <CardHeader>
                    <CardTitle>Vista previa</CardTitle>
                    <CardDescription>
                        Tramo de {{ result.layout.width }} ×
                        {{ result.layout.length }} cm a escala.
                    </CardDescription>
                </CardHeader>
                <CardContent class="max-w-sm">
                    <DtfPreview :layout="result.layout" />
                </CardContent>
            </Card>
        </div>

        <section
            class="space-y-5 rounded-xl border bg-card p-5 shadow-xs lg:sticky lg:top-24"
            aria-label="Resultado"
        >
            <div class="space-y-5" aria-live="polite">
                <p v-if="!result" class="text-sm text-muted-foreground">
                    Escribí el ancho y el alto de tu diseño para ver cuántas
                    copias caben.
                </p>
                <p
                    v-else-if="!fits"
                    class="text-sm text-destructive-foreground"
                >
                    El diseño no cabe en el tramo, ni siquiera girado. Revisá
                    las medidas.
                </p>
                <template v-else>
                    <div class="rounded-xl bg-brand-dark p-4 text-white">
                        <p class="text-xs font-medium text-blue-100/80">
                            {{
                                isOneMeter
                                    ? 'Impresiones por metro'
                                    : `Impresiones en ${result.layout.length} cm`
                            }}
                        </p>
                        <p
                            class="mt-1 text-3xl font-semibold tracking-tight tabular-nums"
                        >
                            {{ formatNumber(result.layout.copies) }}
                            {{
                                result.layout.copies === 1 ? 'copia' : 'copias'
                            }}
                        </p>
                        <p class="mt-1 text-xs text-blue-100/80">
                            {{ describeLayout(result.layout) }}.
                        </p>
                    </div>

                    <dl class="space-y-2 text-sm">
                        <div
                            v-if="result.costPerCopy !== null"
                            class="flex justify-between gap-3"
                        >
                            <dt class="text-muted-foreground">
                                Costo por impresión
                                <span class="block text-xs">
                                    al aprovechar todo el tramo
                                </span>
                            </dt>
                            <dd class="font-semibold tabular-nums">
                                {{ money(result.costPerCopy) }}
                            </dd>
                        </div>
                        <div
                            v-if="result.pieceCost !== null && !isOneMeter"
                            class="flex justify-between gap-3"
                        >
                            <dt class="text-muted-foreground">
                                Costo del tramo
                            </dt>
                            <dd class="font-medium tabular-nums">
                                {{ money(result.pieceCost) }}
                            </dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted-foreground">
                                Material aprovechado
                            </dt>
                            <dd class="font-medium tabular-nums">
                                {{
                                    formatPercentage(
                                        result.layout.usedPercentage,
                                    )
                                }}
                            </dd>
                        </div>
                    </dl>

                    <p
                        v-if="result.costPerCopy === null"
                        class="text-sm text-muted-foreground"
                    >
                        Escribí el precio por metro para ver cuánto cuesta cada
                        impresión.
                    </p>

                    <div v-if="result.purchase" class="border-t pt-4 text-sm">
                        <h3 class="font-semibold">
                            Para
                            {{ formatNumber(result.purchase.quantity) }}
                            {{
                                result.purchase.quantity === 1
                                    ? 'impresión'
                                    : 'impresiones'
                            }}
                        </h3>
                        <dl class="mt-2 space-y-2">
                            <div class="flex justify-between gap-3">
                                <dt class="text-muted-foreground">
                                    Necesitás comprar
                                </dt>
                                <dd class="text-right font-medium tabular-nums">
                                    {{ purchaseLabel }}
                                </dd>
                            </div>
                            <div
                                v-if="result.purchase.total !== null"
                                class="flex justify-between gap-3"
                            >
                                <dt class="text-muted-foreground">Invertís</dt>
                                <dd class="font-medium tabular-nums">
                                    {{ money(result.purchase.total) }}
                                </dd>
                            </div>
                        </dl>
                        <p
                            v-if="result.purchase.spareCopies > 0"
                            class="mt-2 text-xs text-muted-foreground"
                        >
                            Te queda espacio para
                            {{ formatNumber(result.purchase.spareCopies) }}
                            {{
                                result.purchase.spareCopies === 1
                                    ? 'impresión'
                                    : 'impresiones'
                            }}
                            más.
                            <template
                                v-if="
                                    result.purchase.costPerNeededCopy !== null
                                "
                            >
                                Si no lo aprovechás, cada una te sale en
                                {{ money(result.purchase.costPerNeededCopy) }}.
                            </template>
                        </p>
                    </div>

                    <Button
                        v-if="usableCost > 0"
                        variant="secondary"
                        class="w-full"
                        @click="emit('useCost')"
                    >
                        Utilizar este costo
                        <ArrowRight />
                    </Button>
                </template>
            </div>
            <slot name="actions" />
        </section>
    </div>
</template>
