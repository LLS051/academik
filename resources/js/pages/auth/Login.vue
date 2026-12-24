<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    GraduationCap,
    LockKeyhole,
    Mail,
    MessageCircle,
} from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { enter } from '@/routes/demo';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: '¡Te damos la bienvenida!',
        description: 'Ingresá con el correo que usaste al inscribirte.',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Iniciar sesión" />

    <div
        v-if="status"
        class="mb-6 rounded-lg border border-success/20 bg-success-soft px-4 py-3 text-sm font-medium text-success"
    >
        {{ status }}
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-2">
            <Label for="email" class="font-semibold">Correo electrónico</Label>
            <div class="relative">
                <Mail
                    class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2"
                />
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="nombre@correo.com"
                    class="h-12 bg-card! pl-12"
                />
            </div>
            <InputError :message="errors.email" />
        </div>

        <div class="grid gap-2">
            <Label for="password" class="font-semibold">Contraseña</Label>
            <div class="relative">
                <LockKeyhole
                    class="pointer-events-none absolute top-1/2 left-4 z-10 size-5 -translate-y-1/2"
                />
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Tu contraseña"
                    class="h-12 bg-card! pl-12"
                />
            </div>
            <InputError :message="errors.password" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <Label for="remember" class="flex items-center gap-3 font-normal">
                <Checkbox
                    id="remember"
                    name="remember"
                    :tabindex="3"
                    class="bg-card"
                />
                <span>Recordarme</span>
            </Label>
            <TextLink
                v-if="canResetPassword"
                :href="request()"
                class="text-sm font-medium"
                :tabindex="5"
            >
                ¿Olvidaste tu contraseña?
            </TextLink>
        </div>

        <Button
            type="submit"
            size="lg"
            class="mt-2 h-12 w-full text-base"
            :tabindex="4"
            :disabled="processing"
            data-test="login-button"
        >
            <Spinner v-if="processing" />
            Iniciar sesión
            <ArrowRight v-if="!processing" class="size-5" />
        </Button>
    </Form>

    <div
        v-if="$page.props.loginCover?.helpWhatsapp"
        class="mt-9 flex items-center gap-4"
    >
        <span class="h-px flex-1 bg-border" />
        <a
            :href="`https://wa.me/${$page.props.loginCover.helpWhatsapp}`"
            target="_blank"
            rel="noopener noreferrer"
            class="flex items-center gap-2 rounded text-sm font-semibold underline-offset-4 hover:underline"
        >
            <MessageCircle class="size-5" />
            ¿Necesitás ayuda? Contactanos
        </a>
        <span class="h-px flex-1 bg-border" />
    </div>

    <div v-if="$page.props.demoQuickAccess" class="mt-9">
        <InputError :message="$page.props.errors.demo" class="mb-3" />
        <Button
            variant="outline"
            class="w-full bg-card"
            data-test="demo-student"
            as-child
        >
            <Link :href="enter('student')" as="button">
                <GraduationCap />
                Ver la demo como alumno
            </Link>
        </Button>
    </div>
</template>
