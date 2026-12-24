<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import CalculatorWorkspace from '@/components/calculator/CalculatorWorkspace.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import { calculator as calculatorRoute, dashboard } from '@/routes/admin';
import type { CalculatorSettings } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Calculadora de costos', href: calculatorRoute() },
        ],
    },
});

defineProps<{
    settings: CalculatorSettings;
}>();
</script>

<template>
    <Head title="Calculadora de costos" />

    <PageHeader
        title="Calculadora de costos"
        description="Costos y precios de productos personalizados, e impresiones DTF por metro."
    />

    <CalculatorWorkspace :settings="settings" portal="admin" />
</template>
