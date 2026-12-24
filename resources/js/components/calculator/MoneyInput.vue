<script setup lang="ts">
import { Input } from '@/components/ui/input';
import { cn } from '@/lib/utils';
import type { Currency, NumericInput } from '@/types';

defineOptions({ inheritAttrs: false });

const props = defineProps<{
    currency: Currency;
    class?: string;
}>();

const model = defineModel<NumericInput>({ required: true });
</script>

<template>
    <div class="relative">
        <span
            class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-xs text-muted-foreground"
        >
            {{ currency === 'USD' ? 'US$' : 'C$' }}
        </span>
        <Input
            v-bind="$attrs"
            v-model.number="model"
            type="number"
            inputmode="decimal"
            min="0"
            step="any"
            :class="
                cn(
                    'tabular-nums',
                    currency === 'USD' ? 'pl-11' : 'pl-8',
                    props.class,
                )
            "
        />
    </div>
</template>
