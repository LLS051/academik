<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import CalculatorSettingsForm from '@/components/admin/CalculatorSettingsForm.vue';
import LoginAppearanceForm from '@/components/admin/LoginAppearanceForm.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { dashboard, settings as settingsRoute } from '@/routes/admin';
import type { CalculatorSettings, LoginCoverContent } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Configuración', href: settingsRoute() },
        ],
    },
});

defineProps<{
    calculator: CalculatorSettings;
    loginAppearance: LoginCoverContent;
    loginFonts: string[];
}>();

const page = usePage();
const isSuperAdmin = computed(
    () => page.props.auth.user?.role === 'super-admin',
);
</script>

<template>
    <Head title="Configuración" />

    <PageHeader
        title="Configuración"
        description="Pantalla de inicio de sesión, WhatsApp de ayuda y calculadora."
    />

    <Tabs default-value="login" class="gap-6">
        <TabsList>
            <TabsTrigger value="login">Inicio de sesión</TabsTrigger>
            <TabsTrigger value="calculator">Calculadora</TabsTrigger>
        </TabsList>

        <TabsContent value="login">
            <LoginAppearanceForm
                :appearance="loginAppearance"
                :fonts="loginFonts"
                :can-edit="isSuperAdmin"
            />
        </TabsContent>

        <TabsContent value="calculator">
            <CalculatorSettingsForm
                :settings="calculator"
                :can-edit="isSuperAdmin"
            />
        </TabsContent>
    </Tabs>
</template>
