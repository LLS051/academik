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
 * Full "Colibrí Nicaragua" logotype, masked so it takes the current text color.
 * Set its height with a class (e.g. h-10); the width follows the logo ratio.
 */
const maskStyle = {
    aspectRatio: '8828 / 3316',
    maskImage: 'url(/images/brand/colibri.webp)',
    WebkitMaskImage: 'url(/images/brand/colibri.webp)',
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
        role="img"
        aria-label="Colibrí Nicaragua"
        :class="['inline-block shrink-0 bg-current', className]"
        :style="maskStyle"
        v-bind="$attrs"
    />
</template>
