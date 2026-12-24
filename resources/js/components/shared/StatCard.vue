<script setup lang="ts">
import type { LucideIcon } from '@lucide/vue';
import { TrendingDown, TrendingUp } from '@lucide/vue';
import { cn } from '@/lib/utils';

defineProps<{
    title: string;
    value: string | number;
    icon: LucideIcon;
    trend?: {
        value: string;
        direction: 'up' | 'down';
    };
    description?: string;
}>();
</script>

<template>
    <div class="rounded-xl border bg-card p-5 shadow-xs">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <p class="text-sm font-medium text-muted-foreground">
                    {{ title }}
                </p>
                <p
                    class="mt-2 text-3xl font-semibold tracking-tight text-foreground tabular-nums"
                >
                    {{ value }}
                </p>
            </div>
            <span
                class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent text-primary"
            >
                <component :is="icon" class="size-5" />
            </span>
        </div>
        <div
            v-if="trend || description"
            class="mt-4 flex items-center gap-2 text-xs"
        >
            <span
                v-if="trend"
                :class="
                    cn(
                        'inline-flex items-center gap-1 rounded-full px-1.5 py-0.5 font-medium',
                        trend.direction === 'up'
                            ? 'bg-success-soft text-success'
                            : 'bg-destructive/10 text-destructive',
                    )
                "
            >
                <TrendingUp v-if="trend.direction === 'up'" class="size-3" />
                <TrendingDown v-else class="size-3" />
                {{ trend.value }}
            </span>
            <span v-if="description" class="text-muted-foreground">
                {{ description }}
            </span>
        </div>
    </div>
</template>
