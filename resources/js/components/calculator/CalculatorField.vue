<script setup lang="ts">
import { computed, useId } from 'vue';
import { Label } from '@/components/ui/label';

const props = defineProps<{
    label: string;
    help: string;
    error?: string | false;
}>();

const id = useId();

const control = computed(() => ({
    id,
    'aria-describedby': `${id}-help`,
    'aria-invalid': props.error ? true : undefined,
}));
</script>

<template>
    <div class="grid content-start gap-2">
        <Label :for="id">{{ label }}</Label>
        <slot :control="control" />
        <p
            :id="`${id}-help`"
            :class="[
                'text-xs',
                error ? 'text-destructive-foreground' : 'text-muted-foreground',
            ]"
        >
            {{ error || help }}
        </p>
    </div>
</template>
