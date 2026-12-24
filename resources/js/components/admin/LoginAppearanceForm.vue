<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ImageUp, Info, RotateCcw, Save } from '@lucide/vue';
import { computed, onBeforeUnmount, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import LoginCover from '@/components/shared/LoginCover.vue';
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
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Spinner } from '@/components/ui/spinner';
import { update } from '@/routes/admin/settings/login';
import type { LoginCoverContent } from '@/types';

const DEFAULT_IMAGE_URL = '/images/brand/portada-colibri-academy.webp';

const props = defineProps<{
    appearance: LoginCoverContent;
    fonts: string[];
    canEdit: boolean;
}>();

const formatWhatsapp = (digits: string | null): string =>
    digits ? `+${digits}` : '';

const form = useForm({
    headline: props.appearance.headline,
    highlight: props.appearance.highlight ?? '',
    description: props.appearance.description ?? '',
    font: props.appearance.font,
    descriptionFont: props.appearance.descriptionFont,
    headlineColor: props.appearance.headlineColor,
    highlightColor: props.appearance.highlightColor,
    helpWhatsapp: formatWhatsapp(props.appearance.helpWhatsapp),
    image: null as File | null,
    restoreImage: false,
});

const colors = [
    { key: 'headlineColor' as const, label: 'Color de la primera línea' },
    { key: 'highlightColor' as const, label: 'Color de la segunda línea' },
];

const fontFields = [
    { key: 'font' as const, label: 'Letra del título' },
    { key: 'descriptionFont' as const, label: 'Letra de la descripción' },
];

const fileInput = ref<HTMLInputElement | null>(null);
const selectedImageUrl = ref<string | null>(null);

const preview = computed<LoginCoverContent>(() => ({
    headline: form.headline,
    highlight: form.highlight,
    description: form.description,
    font: form.font,
    descriptionFont: form.descriptionFont,
    headlineColor: form.headlineColor,
    highlightColor: form.highlightColor,
    helpWhatsapp: form.helpWhatsapp,
    hasCustomImage: props.appearance.hasCustomImage,
    imageUrl:
        selectedImageUrl.value ??
        (form.restoreImage ? DEFAULT_IMAGE_URL : props.appearance.imageUrl),
}));

const canRestoreImage = computed(
    () =>
        form.image !== null ||
        (props.appearance.hasCustomImage && !form.restoreImage),
);

function clearSelectedImage(): void {
    if (selectedImageUrl.value) {
        URL.revokeObjectURL(selectedImageUrl.value);
    }

    selectedImageUrl.value = null;
    form.image = null;
}

function selectImage(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    input.value = '';

    if (!file) {
        return;
    }

    clearSelectedImage();
    form.clearErrors('image');
    form.image = file;
    form.restoreImage = false;
    selectedImageUrl.value = URL.createObjectURL(file);
}

function restoreImage(): void {
    clearSelectedImage();
    form.clearErrors('image');
    form.restoreImage = props.appearance.hasCustomImage;
}

function save(): void {
    form.post(update().url, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            clearSelectedImage();
            form.restoreImage = false;
            form.helpWhatsapp = formatWhatsapp(props.appearance.helpWhatsapp);
        },
    });
}

onBeforeUnmount(clearSelectedImage);
</script>

<template>
    <form class="grid items-start gap-6 lg:grid-cols-5" @submit.prevent="save">
        <Card class="lg:col-span-3">
            <CardHeader>
                <CardTitle>Portada del inicio de sesión</CardTitle>
                <CardDescription>
                    Imagen y textos que acompañan al formulario de acceso.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <fieldset :disabled="!canEdit" class="space-y-6">
                    <div class="grid gap-2">
                        <Label for="login-image">Imagen</Label>
                        <div class="flex flex-wrap gap-2">
                            <Button
                                type="button"
                                variant="outline"
                                @click="fileInput?.click()"
                            >
                                <ImageUp />
                                Reemplazar imagen
                            </Button>
                            <Button
                                v-if="canRestoreImage"
                                type="button"
                                variant="ghost"
                                @click="restoreImage"
                            >
                                <RotateCcw />
                                Usar la original
                            </Button>
                        </div>
                        <input
                            id="login-image"
                            ref="fileInput"
                            type="file"
                            class="hidden"
                            accept="image/jpeg,image/png,image/webp"
                            @change="selectImage"
                        />
                        <p class="text-xs text-muted-foreground">
                            JPG, PNG o WebP de hasta 5 MB. Ideal: cuadrada, de
                            1600 × 1600 px, con el logo arriba a la izquierda y
                            espacio libre debajo para el texto.
                        </p>
                        <InputError :message="form.errors.image" />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="login-headline">Primera línea</Label>
                            <Input
                                id="login-headline"
                                v-model="form.headline"
                                maxlength="60"
                                required
                            />
                            <InputError :message="form.errors.headline" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="login-highlight">
                                Segunda línea (cursiva)
                            </Label>
                            <Input
                                id="login-highlight"
                                v-model="form.highlight"
                                maxlength="60"
                            />
                            <InputError :message="form.errors.highlight" />
                        </div>
                    </div>

                    <div class="grid gap-2">
                        <Label for="login-description">Descripción</Label>
                        <Input
                            id="login-description"
                            v-model="form.description"
                            maxlength="140"
                        />
                        <InputError :message="form.errors.description" />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div
                            v-for="field in fontFields"
                            :key="field.key"
                            class="grid gap-2"
                        >
                            <Label :for="`login-${field.key}`">
                                {{ field.label }}
                            </Label>
                            <Select
                                v-model="form[field.key]"
                                :disabled="!canEdit"
                            >
                                <SelectTrigger
                                    :id="`login-${field.key}`"
                                    class="w-full"
                                >
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-for="font in fonts"
                                        :key="font"
                                        :value="font"
                                        :style="{ fontFamily: `'${font}'` }"
                                    >
                                        {{ font }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors[field.key]" />
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div
                            v-for="color in colors"
                            :key="color.key"
                            class="grid gap-2"
                        >
                            <Label :for="`login-${color.key}`">
                                {{ color.label }}
                            </Label>
                            <div class="flex items-center gap-2">
                                <input
                                    v-model="form[color.key]"
                                    type="color"
                                    class="size-9 cursor-pointer rounded-md border bg-transparent p-1"
                                    :aria-label="`Seleccionar ${color.label.toLowerCase()}`"
                                />
                                <Input
                                    :id="`login-${color.key}`"
                                    v-model="form[color.key]"
                                    class="w-28 font-mono uppercase"
                                    maxlength="7"
                                />
                            </div>
                            <InputError :message="form.errors[color.key]" />
                        </div>
                    </div>

                    <div class="grid gap-2 border-t pt-6">
                        <Label for="login-whatsapp">WhatsApp de ayuda</Label>
                        <Input
                            id="login-whatsapp"
                            v-model="form.helpWhatsapp"
                            type="tel"
                            maxlength="25"
                            placeholder="+505 8888 8888"
                        />
                        <p class="text-xs text-muted-foreground">
                            Abre el chat desde "¿Necesitás ayuda? Contactanos".
                            Si lo dejas vacío, ese enlace no se muestra.
                        </p>
                        <InputError :message="form.errors.helpWhatsapp" />
                    </div>
                </fieldset>
            </CardContent>
            <CardFooter class="justify-end border-t pt-6">
                <Button
                    v-if="canEdit"
                    type="submit"
                    :disabled="form.processing"
                >
                    <Spinner v-if="form.processing" />
                    <Save v-else />
                    Guardar cambios
                </Button>
                <p
                    v-else
                    class="flex items-center gap-1.5 text-xs text-muted-foreground"
                >
                    <Info class="size-3.5" />
                    Solo un Super Admin puede cambiar la portada.
                </p>
            </CardFooter>
        </Card>

        <Card class="lg:col-span-2">
            <CardHeader>
                <CardTitle>Vista previa</CardTitle>
                <CardDescription>
                    Se actualiza mientras editas. Nada cambia hasta guardar.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <LoginCover :cover="preview" class="w-full rounded-xl" />
            </CardContent>
        </Card>
    </form>
</template>
