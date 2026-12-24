<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Clock, Eye, FileText, UserRound } from '@lucide/vue';
import { ref } from 'vue';
import CourseCover from '@/components/shared/CourseCover.vue';
import DocumentDownloadButton from '@/components/shared/DocumentDownloadButton.vue';
import DocumentPreviewDialog from '@/components/shared/DocumentPreviewDialog.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import FileTypeIcon from '@/components/shared/FileTypeIcon.vue';
import { Button } from '@/components/ui/button';
import { getFileTypeLabel } from '@/lib/formatters';
import { index as coursesIndex } from '@/routes/student/courses';
import type { DemoCourse, DemoDocument } from '@/types';

defineProps<{
    course: DemoCourse;
    documents: DemoDocument[];
}>();

const isPreviewOpen = ref(false);
const previewDocument = ref<DemoDocument | null>(null);

function openPreview(document: DemoDocument): void {
    previewDocument.value = document;
    isPreviewOpen.value = true;
}

function documentMeta(document: DemoDocument): string {
    const typeLabel = getFileTypeLabel(document.fileType);
    const parts =
        typeLabel === document.category
            ? [typeLabel, document.sizeLabel]
            : [document.category, typeLabel, document.sizeLabel];

    return parts.join(' · ');
}
</script>

<template>
    <Head :title="course.name" />

    <div>
        <Button variant="ghost" size="sm" class="-ml-2" as-child>
            <Link :href="coursesIndex()">
                <ArrowLeft />
                Volver a mis cursos
            </Link>
        </Button>
    </div>

    <section
        class="grid overflow-hidden rounded-xl border bg-card shadow-xs md:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]"
    >
        <CourseCover
            :name="course.name"
            :category="course.category"
            :tone="course.coverTone"
            :image="course.coverImage"
            class="aspect-auto h-full min-h-40"
        />
        <div class="flex flex-col gap-4 p-5 lg:p-6">
            <div class="space-y-2">
                <h1
                    class="text-2xl font-semibold tracking-tight text-foreground"
                >
                    {{ course.name }}
                </h1>
                <p class="text-sm text-muted-foreground">
                    {{ course.description }}
                </p>
            </div>
            <div
                class="flex flex-wrap gap-x-5 gap-y-2 text-sm text-muted-foreground"
            >
                <span class="inline-flex items-center gap-1.5">
                    <UserRound class="size-4" />
                    {{ course.instructor }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <Clock class="size-4" />
                    {{ course.durationHours }} horas
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <FileText class="size-4" />
                    {{ documents.length }} documentos
                </span>
            </div>
        </div>
    </section>

    <section class="space-y-3">
        <h2 class="text-base font-semibold text-foreground">
            Contenido del curso
        </h2>
        <ol v-if="documents.length > 0" class="space-y-2">
            <li
                v-for="document in documents"
                :key="document.id"
                class="flex flex-col gap-3 rounded-xl border bg-card p-4 shadow-xs sm:flex-row sm:items-center"
            >
                <div class="flex min-w-0 flex-1 items-center gap-3">
                    <FileTypeIcon :type="document.fileType" />
                    <div class="min-w-0">
                        <p class="truncate font-medium text-foreground">
                            {{ document.name }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{ documentMeta(document) }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:shrink-0">
                    <Button
                        variant="outline"
                        size="sm"
                        @click="openPreview(document)"
                    >
                        <Eye />
                        Ver
                    </Button>
                    <DocumentDownloadButton
                        :document="document"
                        variant="ghost"
                        size="icon-sm"
                        icon-only
                    />
                </div>
            </li>
        </ol>
        <div v-else class="rounded-xl border bg-card">
            <EmptyState
                :icon="FileText"
                title="Aún no hay documentos publicados"
                description="Tu docente publicará el material de este curso pronto."
            />
        </div>
    </section>

    <DocumentPreviewDialog
        v-model:open="isPreviewOpen"
        :document="previewDocument"
        :show-status="false"
    />
</template>
