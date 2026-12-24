<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Award, Ban, Download, Eye, Hourglass } from '@lucide/vue';
import { ref } from 'vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import CertificatePreview from '@/components/shared/CertificatePreview.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import StatusBadge from '@/components/shared/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { formatDate } from '@/lib/formatters';
import { file as certificateFile } from '@/routes/certificates';
import { index as coursesIndex } from '@/routes/student/courses';
import type { Certificate } from '@/types';

defineProps<{
    certificates: Certificate[];
}>();

const isPreviewOpen = ref(false);
const selected = ref<Certificate | null>(null);

function openPreview(certificate: Certificate): void {
    selected.value = certificate;
    isPreviewOpen.value = true;
}

function imageUrl(certificateId: number): string {
    return certificateFile.url(certificateId, { query: { image: 1 } });
}
</script>

<template>
    <Head title="Certificados" />

    <PageHeader
        title="Mis certificados"
        description="Los certificados de tus cursos, listos para ver y descargar."
    />

    <div
        v-if="certificates.length > 0"
        class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
    >
        <article
            v-for="certificate in certificates"
            :key="certificate.key"
            class="flex flex-col overflow-hidden rounded-xl border bg-card shadow-xs"
        >
            <button
                v-if="
                    certificate.id !== null && certificate.status === 'issued'
                "
                type="button"
                class="border-b bg-muted/40 p-4 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                :aria-label="`Ver certificado de ${certificate.courseName}`"
                @click="openPreview(certificate)"
            >
                <CertificatePreview
                    :src="imageUrl(certificate.id)"
                    :alt="`Certificado de ${certificate.courseName}`"
                />
            </button>
            <div v-else class="border-b bg-muted/40 p-4">
                <div
                    class="flex aspect-[1653/1237] flex-col items-center justify-center gap-2 rounded-lg border border-dashed bg-card px-6 text-center text-sm text-muted-foreground"
                >
                    <Hourglass
                        v-if="certificate.status === 'pending'"
                        class="size-6"
                    />
                    <Ban v-else class="size-6" />
                    {{
                        certificate.status === 'pending'
                            ? 'Cuando la academia autorice tu certificado, lo vas a ver y descargar acá.'
                            : 'Este certificado fue revocado.'
                    }}
                </div>
            </div>
            <div class="flex flex-1 flex-col gap-3 p-4">
                <div class="flex items-start justify-between gap-3">
                    <h2 class="font-semibold text-foreground">
                        {{ certificate.courseName }}
                    </h2>
                    <StatusBadge :status="certificate.status" />
                </div>
                <dl
                    v-if="certificate.issuedAt"
                    class="grid grid-cols-2 gap-2 text-xs"
                >
                    <div>
                        <dt class="text-muted-foreground">Emitido</dt>
                        <dd class="font-medium text-foreground tabular-nums">
                            {{ formatDate(certificate.issuedAt) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Código</dt>
                        <dd class="font-mono text-foreground">
                            {{ certificate.code }}
                        </dd>
                    </div>
                </dl>
                <div
                    v-if="
                        certificate.id !== null &&
                        certificate.status === 'issued'
                    "
                    class="mt-auto flex gap-2 border-t pt-3"
                >
                    <Button
                        variant="outline"
                        size="sm"
                        class="flex-1"
                        @click="openPreview(certificate)"
                    >
                        <Eye />
                        Ver
                    </Button>
                    <Button size="sm" class="flex-1" as-child>
                        <a :href="certificateFile.url(certificate.id)">
                            <Download />
                            Descargar
                        </a>
                    </Button>
                </div>
            </div>
        </article>
    </div>

    <div v-else class="rounded-xl border bg-card">
        <EmptyState
            :icon="Award"
            title="Aún no tienes certificados"
            description="Cuando la academia te agregue a un curso, su certificado va a aparecer acá."
        >
            <Button size="sm" as-child>
                <Link :href="coursesIndex()">Ir a mis cursos</Link>
            </Button>
        </EmptyState>
    </div>

    <Dialog v-model:open="isPreviewOpen">
        <DialogContent v-if="selected?.id" class="sm:max-w-3xl">
            <DialogHeader>
                <DialogTitle>{{ selected.courseName }}</DialogTitle>
                <DialogDescription>
                    Certificado {{ selected.code }}
                </DialogDescription>
            </DialogHeader>
            <CertificatePreview
                :src="imageUrl(selected.id)"
                :alt="`Certificado de ${selected.courseName}`"
            />
            <DialogFooter class="gap-2">
                <Button variant="outline" @click="isPreviewOpen = false">
                    Cerrar
                </Button>
                <Button as-child>
                    <a :href="certificateFile.url(selected.id)">
                        <Download />
                        Descargar PDF
                    </a>
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
