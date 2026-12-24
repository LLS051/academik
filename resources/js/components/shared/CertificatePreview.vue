<script setup lang="ts">
import { ref, watch } from 'vue';
import { Skeleton } from '@/components/ui/skeleton';

/**
 * Certificate drawn by the server, exactly as it is printed.
 */
const props = defineProps<{
    src: string;
    alt: string;
}>();

const isLoaded = ref(false);

watch(
    () => props.src,
    () => {
        isLoaded.value = false;
    },
);
</script>

<template>
    <div
        class="relative w-full overflow-hidden rounded-lg border bg-white shadow-sm"
        :class="!isLoaded && 'aspect-[4/3]'"
    >
        <Skeleton v-if="!isLoaded" class="absolute inset-0 rounded-none" />
        <img
            :src="src"
            :alt="alt"
            loading="lazy"
            class="relative h-auto w-full"
            @load="isLoaded = true"
        />
    </div>
</template>
