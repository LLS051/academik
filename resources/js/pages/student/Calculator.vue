<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import CalculatorWorkspace from '@/components/calculator/CalculatorWorkspace.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import type { CalculatorSettings } from '@/types';

defineProps<{
    settings: CalculatorSettings;
}>();

const initialTool = usePage().url.includes('tool=dtf') ? 'dtf' : 'product';
</script>

<template>
    <Head title="Calculadoras" />

    <PageHeader
        title="Calculadoras"
        description="Calculá cuánto te cuesta tu producto personalizado, a cuánto venderlo y cuántas impresiones DTF caben en un metro."
    />

    <CalculatorWorkspace
        :settings="settings"
        portal="student"
        :initial-tool="initialTool"
    />
</template>
