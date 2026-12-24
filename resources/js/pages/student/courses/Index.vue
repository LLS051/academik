<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { GraduationCap } from '@lucide/vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import CourseCard from '@/components/shared/CourseCard.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import { show as showCourse } from '@/routes/student/courses';
import type { DemoCourse } from '@/types';

defineProps<{
    courses: DemoCourse[];
}>();
</script>

<template>
    <Head title="Mis cursos" />

    <PageHeader
        title="Mis cursos"
        description="Los cursos a los que tenés acceso y su documentación."
    />

    <div
        v-if="courses.length > 0"
        class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
    >
        <CourseCard
            v-for="course in courses"
            :key="course.slug"
            :course="course"
            :href="showCourse(course.slug)"
            :show-status="false"
            :show-students="false"
        />
    </div>

    <div v-else class="rounded-xl border bg-card">
        <EmptyState
            :icon="GraduationCap"
            title="Todavía no tenés cursos asignados"
            description="Cuando la academia te agregue a un curso, lo vas a ver aquí."
        />
    </div>
</template>
