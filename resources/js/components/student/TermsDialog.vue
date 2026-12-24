<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import ConsentCheckbox from '@/components/student/ConsentCheckbox.vue';
import OptionalConsents from '@/components/student/OptionalConsents.vue';
import TermsText from '@/components/student/TermsText.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { logout } from '@/routes';
import { store as acceptTerms } from '@/routes/student/terms';

/**
 * Blocks the portal until the student accepts the terms. It has no way to be
 * dismissed, and the server rejects every other page meanwhile.
 */
const props = defineProps<{
    terms: { version: string; html: string };
}>();

const form = useForm({
    version: props.terms.version,
    acceptsTerms: false,
    acceptsPrivacy: false,
    acceptsReservations: false,
    sharesDataWithProviders: false,
    allowsImageUse: false,
    wantsPromotions: false,
});

const canContinue = computed(
    () => form.acceptsTerms && form.acceptsPrivacy && form.acceptsReservations,
);

function accept(): void {
    form.submit(acceptTerms());
}

function decline(): void {
    router.flushAll();
    router.visit(logout());
}
</script>

<template>
    <Dialog :open="true">
        <DialogContent
            :show-close-button="false"
            class="flex max-h-[92dvh] flex-col gap-0 p-0 sm:max-w-3xl"
            @escape-key-down.prevent
            @pointer-down-outside.prevent
            @interact-outside.prevent
        >
            <DialogHeader class="border-b px-5 py-4 text-left sm:px-7">
                <DialogTitle class="text-xl">
                    Políticas de uso, términos y condiciones
                </DialogTitle>
                <DialogDescription>
                    Leelos y aceptalos para entrar a tu portal.
                </DialogDescription>
            </DialogHeader>

            <form class="flex min-h-0 flex-1 flex-col" @submit.prevent="accept">
                <div
                    class="min-h-0 flex-1 overflow-y-auto px-5 py-4 outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset sm:px-7"
                    tabindex="0"
                    role="region"
                    aria-label="Texto de los términos y condiciones"
                >
                    <TermsText :html="terms.html" />

                    <fieldset class="mt-8 space-y-3 rounded-xl border p-4">
                        <legend class="px-1 text-sm font-bold">
                            Obligatorias
                        </legend>
                        <ConsentCheckbox
                            v-model="form.acceptsTerms"
                            :error="form.errors.acceptsTerms"
                        >
                            He leído y acepto las Políticas de Uso, Términos y
                            Condiciones de Colibrí Academy.
                        </ConsentCheckbox>
                        <ConsentCheckbox
                            v-model="form.acceptsPrivacy"
                            :error="form.errors.acceptsPrivacy"
                        >
                            He leído y acepto la Política de Privacidad y el
                            tratamiento de mis datos personales para la
                            prestación de los servicios solicitados.
                        </ConsentCheckbox>
                        <ConsentCheckbox
                            v-model="form.acceptsReservations"
                            :error="form.errors.acceptsReservations"
                        >
                            Acepto las condiciones de reservación, pago,
                            cancelación, inasistencia y reprogramación del curso
                            seleccionado.
                        </ConsentCheckbox>
                    </fieldset>

                    <fieldset class="mt-5 rounded-xl border p-4">
                        <legend class="px-1 text-sm font-bold">
                            Opcionales
                        </legend>
                        <OptionalConsents
                            v-model:shares-data-with-providers="
                                form.sharesDataWithProviders
                            "
                            v-model:allows-image-use="form.allowsImageUse"
                            v-model:wants-promotions="form.wantsPromotions"
                        />
                    </fieldset>
                </div>

                <div class="border-t px-5 py-4 sm:px-7">
                    <InputError :message="form.errors.version" class="mb-2" />
                    <p
                        v-if="!canContinue"
                        class="mb-3 text-xs text-muted-foreground"
                    >
                        Marcá las tres casillas obligatorias, al final del
                        texto, para continuar.
                    </p>
                    <div
                        class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end"
                    >
                        <Button
                            type="button"
                            variant="outline"
                            @click="decline"
                        >
                            No acepto, salir
                        </Button>
                        <Button
                            type="submit"
                            :disabled="!canContinue || form.processing"
                        >
                            Aceptar y continuar
                        </Button>
                    </div>
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>
