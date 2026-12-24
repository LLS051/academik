<script setup lang="ts">
import { Input } from '@/components/ui/input';
import type { NumericInput } from '@/types';

defineOptions({ inheritAttrs: false });

defineProps<{
    unit: string;
}>();

const model = defineModel<NumericInput>({ required: true });
</script>

<template>
    <div class="relative">
        <Input
            v-bind="$attrs"
            v-model.number="model"
            type="number"
            inputmode="decimal"
            min="0"
            step="any"
            class="pr-10 tabular-nums"
        />
        <span
            class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 text-xs text-muted-foreground"
        >
            {{ unit }}
        </span>
    </div>
</template>
