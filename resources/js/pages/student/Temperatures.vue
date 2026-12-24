<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Info } from '@lucide/vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import { Alert, AlertDescription } from '@/components/ui/alert';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import type { DemoTemperature } from '@/types';

defineProps<{
    temperatures: DemoTemperature[];
}>();
</script>

<template>
    <Head title="Tabla de temperaturas" />

    <PageHeader
        title="Tabla de temperaturas"
        description="Puntos de partida para tu plancha según la técnica y el material."
    />

    <Alert>
        <Info />
        <AlertDescription>
            Valores orientativos. Confirmá siempre los del fabricante y hacé una
            prueba antes de producir.
        </AlertDescription>
    </Alert>

    <div class="overflow-hidden rounded-2xl border bg-card">
        <Table>
            <TableHeader>
                <TableRow>
                    <TableHead class="pl-5">Técnica</TableHead>
                    <TableHead>Material</TableHead>
                    <TableHead>Temperatura</TableHead>
                    <TableHead>Tiempo</TableHead>
                    <TableHead>Presión</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow
                    v-for="row in temperatures"
                    :key="`${row.technique}-${row.material}`"
                >
                    <TableCell class="py-3 pl-5 font-semibold">
                        {{ row.technique }}
                    </TableCell>
                    <TableCell>{{ row.material }}</TableCell>
                    <TableCell class="tabular-nums">
                        {{ row.temperature }}
                    </TableCell>
                    <TableCell class="tabular-nums">{{ row.time }}</TableCell>
                    <TableCell>{{ row.pressure }}</TableCell>
                </TableRow>
            </TableBody>
        </Table>
    </div>
</template>
