<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Clock, FileText, Users } from '@lucide/vue';
import CourseCover from '@/components/shared/CourseCover.vue';
import StatusBadge from '@/components/shared/StatusBadge.vue';
import type { DemoCourse } from '@/types';
import type { RouteDefinition } from '@/wayfinder';

withDefaults(
    defineProps<{
        course: DemoCourse;
        href?: RouteDefinition<'get'>;
        showStatus?: boolean;
        showStudents?: boolean;
    }>(),
    {
        href: undefined,
        showStatus: true,
        showStudents: true,
    },
);
</script>

<template>
    <component
        :is="href ? Link : 'div'"
        :href="href"
        class="group flex flex-col overflow-hidden rounded-xl border bg-card shadow-xs transition-all focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
        :class="
            href &&
            'hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md'
        "
    >
        <CourseCover
            :name="course.name"
            :category="course.category"
            :tone="course.coverTone"
            :image="course.coverImage"
        />
        <div class="flex flex-1 flex-col gap-3 p-4">
            <div class="flex items-start justify-between gap-3">
                <h3
                    class="font-semibold text-foreground"
                    :class="href && 'group-hover:text-primary'"
                >
                    {{ course.name }}
                </h3>
                <StatusBadge
                    v-if="showStatus"
                    :status="course.status"
                    class="shrink-0"
                />
            </div>
            <p class="line-clamp-2 text-sm text-muted-foreground">
                {{ course.description }}
            </p>

            <slot />

            <div
                class="mt-auto flex flex-wrap items-center gap-x-4 gap-y-1 border-t pt-3 text-xs text-muted-foreground"
            >
                <span class="inline-flex items-center gap-1.5">
                    <FileText class="size-3.5" />
                    {{ course.documentsCount }}
                    {{
                        course.documentsCount === 1 ? 'documento' : 'documentos'
                    }}
                </span>
                <span
                    v-if="showStudents"
                    class="inline-flex items-center gap-1.5"
                >
                    <Users class="size-3.5" />
                    {{ course.studentsCount ?? 0 }}
                    {{ course.studentsCount === 1 ? 'alumno' : 'alumnos' }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <Clock class="size-3.5" />
                    {{ course.durationHours }} h
                </span>
            </div>
        </div>
    </component>
</template>
