<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import type { LucideIcon } from '@lucide/vue';
import { Award, BadgeCheck, Ban, Download, Eye, Hourglass } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import CertificatePreview from '@/components/shared/CertificatePreview.vue';
import DataTable from '@/components/shared/DataTable.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import FilterSelect from '@/components/shared/FilterSelect.vue';
import SearchInput from '@/components/shared/SearchInput.vue';
import StatusBadge from '@/components/shared/StatusBadge.vue';
import TablePagination from '@/components/shared/TablePagination.vue';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { useTableFilters } from '@/composables/useTableFilters';
import { formatDate } from '@/lib/formatters';
import { dashboard } from '@/routes/admin';
import {
    index as certificatesIndex,
    preview as previewCertificate,
    revoke as revokeCertificate,
    store as storeCertificate,
} from '@/routes/admin/certificates';
import { file as certificateFile } from '@/routes/certificates';
import type {
    CertificateStatus,
    DataTableColumn,
    Certificate,
    FilterOption,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Certificados', href: certificatesIndex() },
        ],
    },
});

const props = defineProps<{
    certificates: Certificate[];
    courses: Record<string, string>;
}>();

const courseOptions = computed<FilterOption[]>(() =>
    Object.entries(props.courses).map(([slug, name]) => ({
        value: slug,
        label: name,
    })),
);

const statusOptions: FilterOption[] = [
    { value: 'issued', label: 'Emitido' },
    { value: 'pending', label: 'Por autorizar' },
    { value: 'revoked', label: 'Revocado' },
];

const summary: {
    status: CertificateStatus;
    label: string;
    icon: LucideIcon;
    class: string;
}[] = [
    {
        status: 'issued',
        label: 'Emitidos',
        icon: BadgeCheck,
        class: 'bg-success-soft text-success',
    },
    {
        status: 'pending',
        label: 'Por autorizar',
        icon: Hourglass,
        class: 'bg-warning-soft text-warning',
    },
    {
        status: 'revoked',
        label: 'Revocados',
        icon: Ban,
        class: 'bg-destructive/10 text-destructive',
    },
];

const countByStatus = computed(() => {
    const counts: Record<CertificateStatus, number> = {
        issued: 0,
        pending: 0,
        revoked: 0,
    };

    for (const certificate of props.certificates) {
        counts[certificate.status]++;
    }

    return counts;
});

const {
    search,
    filters,
    page,
    paginatedItems,
    total,
    totalPages,
    rangeStart,
    rangeEnd,
    hasActiveFilters,
    resetFilters,
} = useTableFilters(() => props.certificates, {
    searchFields: ['code', 'studentName', 'courseName'],
    filters: {
        course: (certificate) => certificate.courseSlug,
        status: (certificate) => certificate.status,
    },
});

const columns: DataTableColumn[] = [
    { key: 'studentName', label: 'Alumno', class: 'whitespace-normal' },
    {
        key: 'courseName',
        label: 'Curso',
        class: 'hidden lg:table-cell whitespace-normal',
    },
    { key: 'issuedAt', label: 'Fecha', class: 'hidden sm:table-cell' },
    { key: 'status', label: 'Estado', class: 'hidden sm:table-cell' },
    { key: 'actions', label: 'Acciones', align: 'right', class: 'w-28' },
];

const isPreviewOpen = ref(false);
const selected = ref<Certificate | null>(null);

function openPreview(certificate: Certificate): void {
    selected.value = certificate;
    isPreviewOpen.value = true;
}

const isSaving = ref(false);
const isConfirmingRevoke = ref(false);

watch(isPreviewOpen, () => {
    isConfirmingRevoke.value = false;
});

function imageUrl(certificate: Certificate): string {
    return certificate.id === null
        ? previewCertificate.url({
              query: {
                  course: certificate.courseSlug,
                  student: certificate.studentId,
              },
          })
        : certificateFile.url(certificate.id, {
              query: { image: 1, date: certificate.issuedAt ?? '' },
          });
}

const visitOptions = {
    preserveScroll: true,
    preserveState: true,
    onStart: () => {
        isSaving.value = true;
    },
    onSuccess: () => {
        isPreviewOpen.value = false;
    },
    onFinish: () => {
        isSaving.value = false;
    },
};

function authorize(certificate: Certificate): void {
    router.visit(storeCertificate(), {
        ...visitOptions,
        data: {
            course: certificate.courseSlug,
            student: certificate.studentId,
        },
    });
}

function revoke(certificateId: number): void {
    router.visit(revokeCertificate(certificateId), visitOptions);
}
</script>

<template>
    <Head title="Certificados" />

    <PageHeader
        title="Certificados"
        description="Autorizá los certificados de cada alumno. La fecha es la del día en que se autorizan."
    />

    <div class="grid gap-4 sm:grid-cols-3">
        <div
            v-for="item in summary"
            :key="item.status"
            class="flex items-center gap-3 rounded-xl border bg-card p-4 shadow-xs"
        >
            <span
                :class="[
                    'flex size-10 items-center justify-center rounded-lg',
                    item.class,
                ]"
            >
                <component :is="item.icon" class="size-5" />
            </span>
            <div>
                <p class="text-2xl font-semibold text-foreground tabular-nums">
                    {{ countByStatus[item.status] }}
                </p>
                <p class="text-xs text-muted-foreground">{{ item.label }}</p>
            </div>
        </div>
    </div>

    <DataTable
        :columns="columns"
        :rows="paginatedItems"
        :row-key="(certificate) => certificate.key"
    >
        <template #toolbar>
            <SearchInput
                v-model="search"
                placeholder="Buscar por alumno o código"
                class="sm:max-w-xs sm:flex-1"
            />
            <div class="flex flex-wrap gap-2 sm:ml-auto">
                <FilterSelect
                    v-model="filters.course"
                    :options="courseOptions"
                    label="Curso"
                    all-label="Todos los cursos"
                />
                <FilterSelect
                    v-model="filters.status"
                    :options="statusOptions"
                    label="Estado"
                    all-label="Todos los estados"
                />
            </div>
        </template>

        <template #cell-studentName="{ row }">
            <div class="min-w-0">
                <p class="font-medium text-foreground">
                    {{ row.studentName }}
                </p>
                <p class="font-mono text-xs text-muted-foreground">
                    {{ row.code ?? 'Sin emitir' }}
                </p>
                <StatusBadge :status="row.status" class="mt-1 sm:hidden" />
            </div>
        </template>

        <template #cell-courseName="{ row }">
            <span class="text-muted-foreground">
                {{ row.courseName }}
            </span>
        </template>

        <template #cell-issuedAt="{ row }">
            <span class="text-muted-foreground tabular-nums">
                {{ row.issuedAt ? formatDate(row.issuedAt) : '—' }}
            </span>
        </template>

        <template #cell-status="{ row }">
            <StatusBadge :status="row.status" />
        </template>

        <template #cell-actions="{ row }">
            <div class="flex justify-end gap-1">
                <Button
                    v-if="row.status === 'pending'"
                    variant="outline"
                    size="sm"
                    :aria-label="`Autorizar certificado de ${row.studentName} en ${row.courseName}`"
                    @click="openPreview(row)"
                >
                    <BadgeCheck />
                    Autorizar
                </Button>
                <Button
                    v-else
                    variant="ghost"
                    size="icon-sm"
                    :aria-label="`Ver certificado ${row.code}`"
                    @click="openPreview(row)"
                >
                    <Eye />
                </Button>
                <Button
                    v-if="row.id !== null && row.status === 'issued'"
                    variant="ghost"
                    size="icon-sm"
                    :aria-label="`Descargar certificado ${row.code}`"
                    as-child
                >
                    <a :href="certificateFile.url(row.id)">
                        <Download />
                    </a>
                </Button>
            </div>
        </template>

        <template #empty>
            <EmptyState
                :icon="Award"
                title="No encontramos certificados"
                description="Prueba con otra búsqueda o ajusta los filtros."
            >
                <Button
                    v-if="hasActiveFilters"
                    variant="outline"
                    size="sm"
                    @click="resetFilters"
                >
                    Limpiar filtros
                </Button>
            </EmptyState>
        </template>

        <template #footer>
            <TablePagination
                v-model:page="page"
                :total-pages="totalPages"
                :total="total"
                :range-start="rangeStart"
                :range-end="rangeEnd"
                item-label="certificados"
            />
        </template>
    </DataTable>

    <Dialog v-model:open="isPreviewOpen">
        <DialogContent v-if="selected" class="sm:max-w-3xl">
            <DialogHeader>
                <DialogTitle>{{
                    selected.code
                        ? `Certificado ${selected.code}`
                        : 'Autorizar certificado'
                }}</DialogTitle>
                <DialogDescription>
                    {{ selected.studentName }} · {{ selected.courseName }}
                    <template v-if="selected.issuedBy">
                        · Autorizado por {{ selected.issuedBy }}
                    </template>
                </DialogDescription>
            </DialogHeader>

            <Alert
                v-if="selected.status !== 'issued'"
                :class="
                    selected.status === 'pending'
                        ? 'border-warning/30 bg-warning-soft text-warning'
                        : 'border-destructive/30 bg-destructive/5 text-destructive'
                "
            >
                <AlertDescription class="text-current">
                    {{
                        selected.status === 'pending'
                            ? 'Revisá el nombre, el curso y la fecha antes de autorizar.'
                            : 'Este certificado fue revocado y ya no es válido.'
                    }}
                </AlertDescription>
            </Alert>

            <div
                :class="selected.status === 'revoked' && 'opacity-50 grayscale'"
            >
                <CertificatePreview
                    :src="imageUrl(selected)"
                    :alt="`Certificado de ${selected.studentName}`"
                />
            </div>

            <DialogFooter class="gap-2">
                <Button variant="outline" @click="isPreviewOpen = false">
                    Cerrar
                </Button>
                <template
                    v-if="selected.id !== null && selected.status === 'issued'"
                >
                    <Button
                        variant="destructive"
                        :disabled="isSaving"
                        @click="
                            isConfirmingRevoke
                                ? revoke(selected.id)
                                : (isConfirmingRevoke = true)
                        "
                    >
                        <Ban />
                        {{ isConfirmingRevoke ? 'Sí, revocar' : 'Revocar' }}
                    </Button>
                    <Button as-child>
                        <a :href="certificateFile.url(selected.id)">
                            <Download />
                            Descargar PDF
                        </a>
                    </Button>
                </template>
                <Button
                    v-else
                    :disabled="isSaving"
                    @click="authorize(selected)"
                >
                    <BadgeCheck />
                    {{
                        selected.status === 'revoked'
                            ? 'Autorizar de nuevo'
                            : 'Autorizar certificado'
                    }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
