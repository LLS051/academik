<script setup lang="ts">
import { computed } from 'vue';
import type { KnownStatus, StatusTone } from '@/lib/formatters';
import { getStatusMeta } from '@/lib/formatters';
import { cn } from '@/lib/utils';

const props = defineProps<{
    status: KnownStatus;
    label?: string;
}>();

const toneClasses: Record<StatusTone, { badge: string; dot: string }> = {
    success: {
        badge: 'bg-success-soft text-success border-success/20',
        dot: 'bg-success',
    },
    warning: {
        badge: 'bg-warning-soft text-warning border-warning/25',
        dot: 'bg-warning',
    },
    neutral: {
        badge: 'bg-muted text-muted-foreground border-border',
        dot: 'bg-muted-foreground/60',
    },
    info: {
        badge: 'bg-accent text-accent-foreground border-primary/20',
        dot: 'bg-primary',
    },
    danger: {
        badge: 'bg-destructive/10 text-destructive border-destructive/20',
        dot: 'bg-destructive',
    },
};

const meta = computed(() => getStatusMeta(props.status));
const classes = computed(() => toneClasses[meta.value.tone]);
</script>

<template>
    <span
        :class="
            cn(
                'inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-xs font-medium whitespace-nowrap',
                classes.badge,
            )
        "
    >
        <span :class="cn('size-1.5 rounded-full', classes.dot)" />
        {{ label ?? meta.label }}
    </span>
</template>
