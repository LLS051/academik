<script setup lang="ts">
import type { LoginCoverContent } from '@/types';

/**
 * Cover of the authentication screens. The photo keeps a square frame, so the
 * logo it includes is never cropped, and the texts sit right below that logo.
 * Sizes use container units: it also works as a small preview in the settings.
 */
defineProps<{
    cover: LoginCoverContent;
}>();
</script>

<template>
    <div class="@container flex-col overflow-hidden bg-[#0a213c] text-white">
        <div class="relative aspect-square w-full shrink-0">
            <img
                :src="cover.imageUrl"
                alt="Colibrí Academy"
                class="absolute inset-0 size-full object-cover"
            />
            <div class="absolute inset-x-[4cqw] top-[12.8cqw] wrap-break-word">
                <h2
                    class="text-[4.7cqw] leading-[1.1] tracking-tight"
                    :style="{
                        fontFamily: `'${cover.font}', Georgia, serif`,
                    }"
                >
                    <span class="block" :style="{ color: cover.headlineColor }">
                        {{ cover.headline }}
                    </span>
                    <em
                        v-if="cover.highlight"
                        class="block"
                        :style="{ color: cover.highlightColor }"
                    >
                        {{ cover.highlight }}
                    </em>
                </h2>
                <p
                    v-if="cover.description"
                    class="mt-[0.7cqw] text-[1.8cqw] text-white/90 max-lg:hidden"
                    :style="{
                        fontFamily: `'${cover.descriptionFont}', sans-serif`,
                    }"
                >
                    {{ cover.description }}
                </p>
            </div>
        </div>
    </div>
</template>
