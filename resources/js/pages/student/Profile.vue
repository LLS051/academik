<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Award, CalendarDays, IdCard, KeyRound, Save } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import DemoAvatar from '@/components/navigation/DemoAvatar.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatDate } from '@/lib/formatters';
import { edit as editSecurity } from '@/routes/security';
import { update as updateProfile } from '@/routes/student/profile';
import type { DemoStudentProfile } from '@/types';

const props = defineProps<{
    profile: DemoStudentProfile;
    coursesCount: number;
    certificatesCount: number;
}>();

const contact = useForm({
    phone: props.profile.phone ? `+${props.profile.phone}` : '',
});

const accountDetails = [
    {
        label: 'Cédula',
        value: props.profile.nationalId ?? 'Sin registrar',
        icon: IdCard,
    },
    {
        label: 'En la academia desde',
        value: formatDate(props.profile.registeredAt, 'long'),
        icon: CalendarDays,
    },
];

function saveContact(): void {
    contact.submit(updateProfile(), { preserveScroll: true });
}
</script>

<template>
    <Head title="Mi perfil" />

    <PageHeader
        title="Mi perfil"
        description="Tus datos, tu teléfono y tu contraseña."
    />

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6">
            <Card>
                <CardContent
                    class="flex flex-col items-center pt-2 text-center"
                >
                    <DemoAvatar :name="profile.name" class="size-20 text-xl" />
                    <p class="mt-4 text-lg font-semibold text-foreground">
                        {{ profile.name }}
                    </p>
                    <p class="text-sm break-all text-muted-foreground">
                        {{ profile.email }}
                    </p>
                    <div
                        class="mt-5 grid w-full grid-cols-2 gap-3 border-t pt-4"
                    >
                        <div>
                            <p
                                class="text-2xl font-semibold text-foreground tabular-nums"
                            >
                                {{ coursesCount }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                Cursos inscritos
                            </p>
                        </div>
                        <div>
                            <p
                                class="flex items-center justify-center gap-1 text-2xl font-semibold text-foreground tabular-nums"
                            >
                                <Award class="size-5 text-success" />
                                {{ certificatesCount }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                Certificados
                            </p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>Datos personales</CardTitle>
                    <CardDescription>
                        Si hay un error, avisale a la academia.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <dl class="space-y-3">
                        <div
                            v-for="detail in accountDetails"
                            :key="detail.label"
                            class="flex items-start gap-3"
                        >
                            <dt class="sr-only">{{ detail.label }}</dt>
                            <dd class="flex items-start gap-3">
                                <component
                                    :is="detail.icon"
                                    class="mt-0.5 size-4 shrink-0 text-muted-foreground"
                                />
                                <span>
                                    <span
                                        class="block text-xs text-muted-foreground"
                                    >
                                        {{ detail.label }}
                                    </span>
                                    <span
                                        class="block text-sm font-medium text-foreground"
                                    >
                                        {{ detail.value }}
                                    </span>
                                </span>
                            </dd>
                        </div>
                    </dl>
                </CardContent>
            </Card>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <Card>
                <CardHeader>
                    <CardTitle>Datos de contacto</CardTitle>
                    <CardDescription>
                        Los usaremos para avisarte sobre tus cursos.
                    </CardDescription>
                </CardHeader>
                <CardContent class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="student-email">Correo electrónico</Label>
                        <Input
                            id="student-email"
                            :model-value="profile.email"
                            type="email"
                            disabled
                        />
                    </div>
                    <div class="grid gap-2">
                        <Label for="student-phone">Teléfono</Label>
                        <Input
                            id="student-phone"
                            v-model="contact.phone"
                            type="tel"
                        />
                        <InputError :message="contact.errors.phone" />
                    </div>
                </CardContent>
                <CardFooter class="justify-end border-t pt-6">
                    <Button :disabled="contact.processing" @click="saveContact">
                        <Save />
                        Guardar cambios
                    </Button>
                </CardFooter>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>Seguridad</CardTitle>
                    <CardDescription>
                        Cambiá tu contraseña o activá la verificación en dos
                        pasos.
                    </CardDescription>
                </CardHeader>
                <CardFooter>
                    <Button variant="outline" as-child>
                        <Link :href="editSecurity()">
                            <KeyRound />
                            Contraseña y seguridad
                        </Link>
                    </Button>
                </CardFooter>
            </Card>
        </div>
    </div>
</template>
