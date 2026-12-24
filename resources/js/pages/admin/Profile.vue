<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { KeyRound, Mail, Save, ShieldCheck } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import DemoAvatar from '@/components/navigation/DemoAvatar.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import { Badge } from '@/components/ui/badge';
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
import { dashboard, profile } from '@/routes/admin';
import { update as updateProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Mi perfil', href: profile() },
        ],
    },
});

const props = defineProps<{ phone: string | null }>();

const page = usePage();
const auth = page.props.auth;

const form = useForm({
    name: auth.user.name,
    email: auth.user.email,
    job_title: auth.user.job_title ?? '',
    phone: props.phone ? `+${props.phone}` : '',
});

function saveProfile(): void {
    form.submit(updateProfile(), { preserveScroll: true });
}
</script>

<template>
    <Head title="Mi perfil" />

    <PageHeader
        title="Mi perfil"
        description="Tu información personal y la seguridad de tu cuenta."
    />

    <div class="grid gap-6 lg:grid-cols-3">
        <Card class="h-fit">
            <CardContent class="flex flex-col items-center pt-2 text-center">
                <DemoAvatar :name="form.name" class="size-20 text-xl" />
                <p class="mt-4 text-lg font-semibold text-foreground">
                    {{ form.name }}
                </p>
                <p class="text-sm text-muted-foreground">
                    {{ form.job_title }}
                </p>
                <Badge
                    variant="outline"
                    class="mt-3 border-primary/20 bg-accent text-accent-foreground"
                >
                    <ShieldCheck />
                    {{ auth.roleLabel }}
                </Badge>
                <div
                    class="mt-6 flex w-full items-center justify-center gap-2 border-t pt-4 text-sm text-muted-foreground"
                >
                    <Mail class="size-4" />
                    <span class="truncate">{{ form.email }}</span>
                </div>
            </CardContent>
        </Card>

        <div class="space-y-6 lg:col-span-2">
            <Card>
                <CardHeader>
                    <CardTitle>Información personal</CardTitle>
                    <CardDescription>
                        Datos visibles para el resto del equipo.
                    </CardDescription>
                </CardHeader>
                <CardContent class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="profile-name">Nombre completo</Label>
                        <Input id="profile-name" v-model="form.name" />
                        <InputError :message="form.errors.name" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="profile-title">Cargo</Label>
                        <Input id="profile-title" v-model="form.job_title" />
                        <InputError :message="form.errors.job_title" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="profile-email">Correo electrónico</Label>
                        <Input
                            id="profile-email"
                            v-model="form.email"
                            type="email"
                        />
                        <InputError :message="form.errors.email" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="profile-phone">Teléfono</Label>
                        <Input
                            id="profile-phone"
                            v-model="form.phone"
                            type="tel"
                        />
                        <InputError :message="form.errors.phone" />
                    </div>
                </CardContent>
                <CardFooter class="justify-end border-t pt-6">
                    <Button :disabled="form.processing" @click="saveProfile">
                        <Save />
                        Guardar cambios
                    </Button>
                </CardFooter>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <KeyRound class="size-4" />
                        Seguridad
                    </CardTitle>
                    <CardDescription>
                        Contraseña y acceso a la cuenta.
                    </CardDescription>
                </CardHeader>
                <CardFooter>
                    <Button variant="outline" as-child>
                        <Link :href="editSecurity()">
                            Cambiar contraseña y verificación en dos pasos
                        </Link>
                    </Button>
                </CardFooter>
            </Card>
        </div>
    </div>
</template>
