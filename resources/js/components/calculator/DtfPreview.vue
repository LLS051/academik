<script setup lang="ts">
import { computed, useId } from 'vue';
import { describeLayout } from '@/lib/calculator';
import type { DtfBlock, DtfLayout } from '@/types';

const props = defineProps<{
    layout: DtfLayout;
}>();

const id = useId();

const hasUpright = computed(() =>
    props.layout.blocks.some((block) => !block.isRotated),
);
const hasRotated = computed(() =>
    props.layout.blocks.some((block) => block.isRotated),
);

/**
 * Outline thin enough to keep small prints apart without hiding them.
 */
const outline = (block: DtfBlock): number =>
    Math.min(0.25, block.printWidth / 10, block.printHeight / 10);

const printClass = (block: DtfBlock): string =>
    block.isRotated
        ? 'fill-amber-400/40 stroke-amber-600'
        : 'fill-primary/25 stroke-primary';
</script>

<template>
    <figure class="space-y-3">
        <div class="max-h-[38rem] overflow-y-auto rounded-lg border bg-muted">
            <!-- Each grid is a repeated pattern, so thousands of prints stay light. -->
            <svg
                :viewBox="`0 0 ${layout.width} ${layout.length}`"
                class="block w-full"
                role="img"
                :aria-label="`Tramo de ${layout.width} por ${layout.length} cm. ${describeLayout(layout)}.`"
            >
                <defs>
                    <pattern
                        v-for="(block, index) in layout.blocks"
                        :id="`${id}-${index}`"
                        :key="index"
                        patternUnits="userSpaceOnUse"
                        :x="block.x"
                        :y="block.y"
                        :width="block.printWidth + layout.spacing"
                        :height="block.printHeight + layout.spacing"
                    >
                        <rect
                            :x="outline(block) / 2"
                            :y="outline(block) / 2"
                            :width="block.printWidth - outline(block)"
                            :height="block.printHeight - outline(block)"
                            :stroke-width="outline(block)"
                            :class="printClass(block)"
                        />
                    </pattern>
                </defs>
                <rect
                    v-for="(block, index) in layout.blocks"
                    :key="index"
                    :x="block.x"
                    :y="block.y"
                    :width="
                        block.columns * (block.printWidth + layout.spacing) -
                        layout.spacing
                    "
                    :height="
                        block.rows * (block.printHeight + layout.spacing) -
                        layout.spacing
                    "
                    :fill="`url(#${id}-${index})`"
                />
            </svg>
        </div>
        <figcaption
            class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-muted-foreground"
        >
            <span v-if="hasUpright" class="flex items-center gap-1.5">
                <span
                    class="size-3 rounded-xs border border-primary bg-primary/25"
                />
                Impresión
            </span>
            <span v-if="hasRotated" class="flex items-center gap-1.5">
                <span
                    class="size-3 rounded-xs border border-amber-600 bg-amber-400/40"
                />
                Impresión girada
            </span>
            <span class="flex items-center gap-1.5">
                <span class="size-3 rounded-xs border bg-muted" />
                Espacio que sobra
            </span>
        </figcaption>
    </figure>
</template>
