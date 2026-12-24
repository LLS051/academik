<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import PageHeader from '@/components/navigation/PageHeader.vue';
import OptionalConsents from '@/components/student/OptionalConsents.vue';
import TermsText from '@/components/student/TermsText.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { update as updateConsents } from '@/routes/student/terms';

const props = defineProps<{
    html: string;
    acceptedAt: string;
    consents: {
        sharesDataWithProviders: boolean;
        allowsImageUse: boolean;
        wantsPromotions: boolean;
    };
}>();

const form = useForm({ ...props.consents });

const acceptedOn = new Intl.DateTimeFormat('es-NI', {
    dateStyle: 'long',
    timeZone: 'America/Managua',
}).format(new Date(props.acceptedAt));

function save(): void {
    form.submit(updateConsents(), {
        preserveScroll: true,
        onSuccess: () => form.defaults(),
    });
}
</script>

<template>
    <Head title="Términos y condiciones" />

    <PageHeader
        title="Políticas de uso, términos y condiciones"
        :description="`Los aceptaste el ${acceptedOn}.`"
    />

    <div class="grid items-start gap-6 lg:grid-cols-3">
        <Card class="lg:order-2">
            <CardHeader>
                <CardTitle>Tus autorizaciones</CardTitle>
                <CardDescription>
                    Son opcionales. Podés cambiarlas cuando quieras.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <form class="space-y-5" @submit.prevent="save">
                    <OptionalConsents
                        v-model:shares-data-with-providers="
                            form.sharesDataWithProviders
                        "
                        v-model:allows-image-use="form.allowsImageUse"
                        v-model:wants-promotions="form.wantsPromotions"
                    />
                    <Button
                        type="submit"
                        class="w-full"
                        :disabled="!form.isDirty || form.processing"
                    >
                        Guardar
                    </Button>
                </form>
            </CardContent>
        </Card>
        <Card class="lg:col-span-2">
            <CardContent>
                <TermsText :html="html" />
            </CardContent>
        </Card>
    </div>
</template>
