<script setup lang="ts">
import type { LucideIcon } from '@lucide/vue';
import {
    FileImage,
    FileSpreadsheet,
    FileText,
    FileVideo,
    Presentation,
} from '@lucide/vue';
import { computed } from 'vue';
import { getFileTypeLabel } from '@/lib/formatters';
import { cn } from '@/lib/utils';
import type { FileType } from '@/types';

const props = withDefaults(
    defineProps<{
        type: FileType;
        size?: 'sm' | 'md' | 'lg';
    }>(),
    {
        size: 'md',
    },
);

const fileTypeStyles: Record<FileType, { icon: LucideIcon; class: string }> = {
    pdf: { icon: FileText, class: 'bg-red-50 text-red-600 dark:bg-red-950/40' },
    docx: {
        icon: FileText,
        class: 'bg-blue-50 text-blue-600 dark:bg-blue-950/40',
    },
    xlsx: {
        icon: FileSpreadsheet,
        class: 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40',
    },
    pptx: {
        icon: Presentation,
        class: 'bg-orange-50 text-orange-600 dark:bg-orange-950/40',
    },
    video: {
        icon: FileVideo,
        class: 'bg-violet-50 text-violet-600 dark:bg-violet-950/40',
    },
    image: {
        icon: FileImage,
        class: 'bg-sky-50 text-sky-600 dark:bg-sky-950/40',
    },
};

const sizeClasses = {
    sm: { box: 'size-8 rounded-md', icon: 'size-4' },
    md: { box: 'size-10 rounded-lg', icon: 'size-5' },
    lg: { box: 'size-14 rounded-xl', icon: 'size-7' },
};

const style = computed(() => fileTypeStyles[props.type]);
</script>

<template>
    <span
        :class="
            cn(
                'flex shrink-0 items-center justify-center',
                style.class,
                sizeClasses[size].box,
            )
        "
        :title="getFileTypeLabel(type)"
    >
        <component :is="style.icon" :class="sizeClasses[size].icon" />
        <span class="sr-only">{{ getFileTypeLabel(type) }}</span>
    </span>
</template>
