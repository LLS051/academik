<script setup lang="ts">
import { Trash2 } from '@lucide/vue';
import { computed, useId } from 'vue';
import MoneyInput from '@/components/calculator/MoneyInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { expensePerUnit, toAmount } from '@/lib/calculator';
import { formatCurrency } from '@/lib/formatters';
import type {
    Currency,
    ExpenseBasis,
    ExpenseKey,
    ProductExpense,
} from '@/types';

const props = defineProps<{
    currency: Currency;
    /** Null while the quantity is not valid. */
    quantity: number | null;
}>();

const emit = defineEmits<{
    remove: [];
}>();

const expense = defineModel<ProductExpense>({ required: true });

const id = useId();

const hints: Record<ExpenseKey, { help: string; example: string }> = {
    blank: {
        help: '¿Cuánto pagaste por una camiseta antes de estamparla?',
        example: '100',
    },
    personalization: {
        help: 'Lo que cuesta la impresión DTF, la sublimación, el vinil u otra técnica.',
        example: '40',
    },
    packaging: {
        help: 'Por ejemplo, la bolsa y la etiqueta.',
        example: '10',
    },
    labor: {
        help: '¿Cuánto querés cobrar por tu tiempo de trabajo?',
        example: '30',
    },
    other: {
        help: 'Electricidad, transporte o desgaste de la maquinaria.',
        example: '20',
    },
    custom: {
        help: 'Escribí en qué gastaste y cuánto pagaste.',
        example: '100',
    },
};

const bases: { value: ExpenseBasis; label: string }[] = [
    { value: 'unit', label: 'Por unidad' },
    { value: 'order', label: 'Por pedido' },
];

const isCustom = computed(() => expense.value.key === 'custom');
const isNegative = computed(() => Number(expense.value.amount) < 0);

const sharedCost = computed(() =>
    expense.value.basis === 'order' &&
    props.quantity !== null &&
    props.quantity > 1 &&
    toAmount(expense.value.amount) > 0
        ? `${formatCurrency(expensePerUnit(expense.value, props.quantity), props.currency)} a cada una de las ${props.quantity} unidades`
        : null,
);
</script>

<template>
    <div class="grid gap-2 py-4 first:pt-0 last:pb-0">
        <div v-if="isCustom" class="flex items-center gap-2">
            <Input
                v-model="expense.label"
                placeholder="Nombre del gasto"
                aria-label="Nombre del gasto"
                maxlength="80"
            />
            <Button
                variant="ghost"
                size="icon"
                class="text-muted-foreground hover:text-destructive"
                :aria-label="`Eliminar ${expense.label || 'gasto'}`"
                @click="emit('remove')"
            >
                <Trash2 />
            </Button>
        </div>
        <Label v-else :for="id">{{ expense.label }}</Label>

        <div class="grid gap-2 sm:grid-cols-[minmax(0,1fr)_14rem]">
            <MoneyInput
                :id="id"
                v-model="expense.amount"
                :currency="currency"
                :placeholder="`Ej. ${hints[expense.key].example}`"
                :aria-label="
                    isCustom
                        ? `Monto de ${expense.label || 'gasto'}`
                        : undefined
                "
                :aria-describedby="`${id}-help`"
                :aria-invalid="isNegative || undefined"
            />
            <fieldset
                class="grid grid-cols-2 gap-1 rounded-lg border bg-muted/50 p-0.5"
            >
                <legend class="sr-only">
                    ¿Cómo pagás {{ expense.label || 'este gasto' }}?
                </legend>
                <label
                    v-for="basis in bases"
                    :key="basis.value"
                    class="flex cursor-pointer items-center justify-center rounded-md px-2 py-1.5 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground has-checked:bg-card has-checked:text-foreground has-checked:shadow-xs has-focus-visible:ring-2 has-focus-visible:ring-ring"
                >
                    <input
                        v-model="expense.basis"
                        type="radio"
                        class="sr-only"
                        :name="`${id}-basis`"
                        :value="basis.value"
                    />
                    {{ basis.label }}
                </label>
            </fieldset>
        </div>

        <p
            :id="`${id}-help`"
            :class="[
                'text-xs',
                isNegative
                    ? 'text-destructive-foreground'
                    : 'text-muted-foreground',
            ]"
        >
            <template v-if="isNegative">
                El monto no puede ser negativo.
            </template>
            <template v-else>
                {{ hints[expense.key].help }}
                <span v-if="sharedCost" class="font-medium text-foreground">
                    Le corresponden {{ sharedCost }}.
                </span>
            </template>
        </p>
    </div>
</template>
