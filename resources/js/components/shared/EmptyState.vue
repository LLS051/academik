<script setup lang="ts">
import type { LucideIcon } from '@lucide/vue';
import { SearchX } from '@lucide/vue';

withDefaults(
    defineProps<{
        title: string;
        description?: string;
        icon?: LucideIcon;
    }>(),
    {
        description: undefined,
        icon: () => SearchX,
    },
);
</script>

<template>
    <div class="flex flex-col items-center px-6 py-12 text-center">
        <span
            class="mb-4 flex size-12 items-center justify-center rounded-full bg-accent text-primary"
        >
            <component :is="icon" class="size-6" />
        </span>
        <p class="text-sm font-semibold text-foreground">{{ title }}</p>
        <p
            v-if="description"
            class="mt-1 max-w-sm text-sm text-muted-foreground"
        >
            {{ description }}
        </p>
        <div v-if="$slots.default" class="mt-5">
            <slot />
        </div>
    </div>
</template>
