<script setup lang="ts">
/**
 * "Colibrí Academy" logotype, masked so it takes the current text color:
 * white on navy, navy on light backgrounds. Set its height with a class.
 */
const maskImage = 'url(/images/brand/logo-colibri-academy-blanco.webp)';

const maskStyle = {
    aspectRatio: '1428 / 582',
    maskImage,
    WebkitMaskImage: maskImage,
    maskSize: 'contain',
    WebkitMaskSize: 'contain',
    maskRepeat: 'no-repeat',
    WebkitMaskRepeat: 'no-repeat',
};
</script>

<template>
    <span
        role="img"
        aria-label="Colibrí Academy"
        class="block shrink-0 bg-current"
        :style="maskStyle"
    />
</template>
