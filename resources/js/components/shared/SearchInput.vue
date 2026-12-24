<script setup lang="ts">
import { Search, X } from '@lucide/vue';
import { cn } from '@/lib/utils';

const props = withDefaults(
    defineProps<{
        placeholder?: string;
        class?: string;
    }>(),
    {
        placeholder: 'Buscar…',
    },
);

const model = defineModel<string>({ required: true });
</script>

<template>
    <div :class="cn('relative w-full sm:max-w-xs', props.class)">
        <Search
            class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
        />
        <input
            v-model="model"
            type="search"
            :placeholder="placeholder"
            :aria-label="placeholder"
            class="h-9 w-full rounded-md border border-input bg-card pr-9 pl-9 text-sm shadow-xs transition-[color,box-shadow] outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 [&::-webkit-search-cancel-button]:hidden"
        />
        <button
            v-if="model"
            type="button"
            class="absolute top-1/2 right-2 flex size-6 -translate-y-1/2 items-center justify-center rounded text-muted-foreground hover:bg-muted hover:text-foreground"
            aria-label="Limpiar búsqueda"
            @click="model = ''"
        >
            <X class="size-3.5" />
        </button>
    </div>
</template>
