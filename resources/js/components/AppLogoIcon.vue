<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();

/**
 * The hummingbird isotype is used as a mask, so it takes the current text
 * color (white on blue tiles, navy on light backgrounds, watermarks...).
 */
const maskStyle = {
    maskImage: 'url(/images/brand/icono.webp)',
    WebkitMaskImage: 'url(/images/brand/icono.webp)',
    maskSize: 'contain',
    WebkitMaskSize: 'contain',
    maskRepeat: 'no-repeat',
    WebkitMaskRepeat: 'no-repeat',
    maskPosition: 'center',
    WebkitMaskPosition: 'center',
};
</script>

<template>
    <span
        aria-hidden="true"
        :class="['inline-block shrink-0 bg-current', className]"
        :style="maskStyle"
        v-bind="$attrs"
    />
</template>
