<script setup lang="ts">
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { ALL_FILTER_VALUE } from '@/composables/useTableFilters';
import { cn } from '@/lib/utils';
import type { FilterOption } from '@/types';

const props = withDefaults(
    defineProps<{
        options: FilterOption[];
        label: string;
        allLabel?: string;
        class?: string;
    }>(),
    {
        allLabel: undefined,
        class: undefined,
    },
);

const model = defineModel<string>({ required: true });
</script>

<template>
    <Select v-model="model">
        <SelectTrigger
            :aria-label="label"
            :class="cn('w-full bg-card sm:w-auto sm:min-w-44', props.class)"
        >
            <SelectValue :placeholder="label" />
        </SelectTrigger>
        <SelectContent>
            <SelectItem :value="ALL_FILTER_VALUE">
                {{ allLabel ?? `${label}: todos` }}
            </SelectItem>
            <SelectItem
                v-for="option in options"
                :key="option.value"
                :value="option.value"
            >
                {{ option.label }}
            </SelectItem>
        </SelectContent>
    </Select>
</template>
