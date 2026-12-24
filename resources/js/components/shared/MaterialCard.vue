<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Package, Truck } from '@lucide/vue';
import StatusBadge from '@/components/shared/StatusBadge.vue';
import { formatCurrency } from '@/lib/formatters';
import type { DemoMaterial } from '@/types';
import type { RouteDefinition } from '@/wayfinder';

withDefaults(
    defineProps<{
        material: DemoMaterial;
        providerHref?: RouteDefinition<'get'>;
    }>(),
    {
        providerHref: undefined,
    },
);
</script>

<template>
    <article
        class="flex flex-col gap-3 rounded-xl border bg-card p-4 shadow-xs"
    >
        <div class="flex items-start justify-between gap-3">
            <span
                class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent text-primary"
            >
                <Package class="size-5" />
            </span>
            <StatusBadge :status="material.availability" />
        </div>
        <div class="space-y-1">
            <p class="text-xs font-medium text-primary">
                {{ material.category }}
            </p>
            <h3 class="font-semibold text-foreground">{{ material.name }}</h3>
            <p class="line-clamp-2 text-sm text-muted-foreground">
                {{ material.description }}
            </p>
        </div>
        <div class="mt-auto space-y-3 border-t pt-3">
            <p class="text-lg font-semibold text-foreground tabular-nums">
                {{ formatCurrency(material.referencePrice, 'NIO') }}
                <span class="text-xs font-normal text-muted-foreground">
                    / {{ material.unit }}
                </span>
            </p>
            <component
                :is="providerHref ? Link : 'p'"
                :href="providerHref"
                class="inline-flex items-center gap-1.5 text-xs text-muted-foreground"
                :class="providerHref && 'hover:text-primary hover:underline'"
            >
                <Truck class="size-3.5" />
                {{ material.providerName }}
            </component>
            <slot />
        </div>
    </article>
</template>
