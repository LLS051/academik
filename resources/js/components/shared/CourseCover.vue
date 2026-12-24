<script setup lang="ts">
import type { LucideIcon } from '@lucide/vue';
import {
    BookOpen,
    Briefcase,
    Laptop,
    Megaphone,
    Microscope,
    Palette,
    Printer,
} from '@lucide/vue';
import { computed, onMounted, ref, useTemplateRef } from 'vue';
import { cn } from '@/lib/utils';
import type { CoverTone } from '@/types';

/**
 * The academy's photos are wide banners (about 2.4:1) whose left side is left
 * blank for the text, so covers only frame their right side. Photos with other
 * proportions are shown centered.
 */
const props = withDefaults(
    defineProps<{
        name: string;
        category: string;
        tone: CoverTone;
        image?: string | null;
        compact?: boolean;
        class?: string;
    }>(),
    {
        image: null,
        compact: false,
        class: undefined,
    },
);

const toneClasses: Record<CoverTone, string> = {
    blue: 'bg-blue-600',
    indigo: 'bg-indigo-700',
    sky: 'bg-sky-600',
    emerald: 'bg-emerald-600',
    amber: 'bg-amber-500',
    slate: 'bg-slate-700',
};

const categoryIcons: Record<string, LucideIcon> = {
    Diseño: Palette,
    Marketing: Megaphone,
    Producción: Printer,
    Investigación: Microscope,
    Tecnología: Laptop,
    Gestión: Briefcase,
};

const BANNER_MIN_RATIO = 2;

const photo = useTemplateRef<HTMLImageElement>('photo');
const isBanner = ref(true);

function detectBanner(): void {
    if (photo.value?.naturalHeight) {
        isBanner.value =
            photo.value.naturalWidth / photo.value.naturalHeight >=
            BANNER_MIN_RATIO;
    }
}

onMounted(detectBanner);

const icon = computed(() => categoryIcons[props.category] ?? BookOpen);
</script>

<template>
    <div
        :class="
            cn(
                'relative isolate overflow-hidden text-white',
                toneClasses[tone],
                compact ? 'aspect-square rounded-lg' : 'aspect-[16/9]',
                props.class,
            )
        "
        role="img"
        :aria-label="`Portada del curso ${name}`"
    >
        <img
            v-if="image"
            ref="photo"
            :src="image"
            alt=""
            :class="
                cn(
                    'absolute inset-y-0 right-0 h-full max-w-none object-cover',
                    isBanner ? 'w-[178%] object-[right_60%]' : 'w-full',
                )
            "
            @load="detectBanner"
        />
        <div
            v-else
            class="absolute inset-0 -z-10 [background-image:radial-gradient(circle_at_1px_1px,white_1px,transparent_0)] [background-size:16px_16px] opacity-15"
        />
        <component
            :is="icon"
            v-if="!image"
            :class="
                cn(
                    'absolute -z-10 text-white/20',
                    compact
                        ? 'top-1/2 left-1/2 size-1/2 -translate-1/2 text-white/90'
                        : '-right-6 -bottom-6 size-36',
                )
            "
            :stroke-width="1.25"
        />
        <div
            v-if="!compact && !image"
            class="flex h-full flex-col justify-between p-4"
        >
            <span
                class="w-fit rounded-full bg-white/15 px-2.5 py-0.5 text-xs font-medium ring-1 ring-white/25 backdrop-blur"
            >
                {{ category }}
            </span>
            <component :is="icon" class="size-8 text-white" />
        </div>
    </div>
</template>
