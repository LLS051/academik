<script setup lang="ts">
import { cn } from '@/lib/utils';
import type { Currency } from '@/types';

defineProps<{
    modelValue: Currency;
}>();

const emit = defineEmits<{
    'update:modelValue': [currency: Currency];
}>();

const currencies: { value: Currency; label: string; symbol: string }[] = [
    { value: 'NIO', label: 'Córdobas', symbol: 'C$' },
    { value: 'USD', label: 'Dólares', symbol: 'US$' },
];
</script>

<template>
    <div
        class="grid grid-cols-2 gap-1 rounded-lg border bg-muted/50 p-1"
        role="radiogroup"
        aria-label="Moneda del presupuesto"
    >
        <button
            v-for="currency in currencies"
            :key="currency.value"
            type="button"
            role="radio"
            :aria-checked="modelValue === currency.value"
            :class="
                cn(
                    'flex items-center justify-center gap-1.5 rounded-md px-3 py-1.5 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none',
                    modelValue === currency.value &&
                        'bg-card text-foreground shadow-xs',
                )
            "
            @click="emit('update:modelValue', currency.value)"
        >
            <span class="font-semibold text-primary">{{
                currency.symbol
            }}</span>
            {{ currency.label }}
        </button>
    </div>
</template>
