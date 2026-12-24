<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogScrollContent,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import {
    store as storeProvider,
    update as updateProvider,
} from '@/routes/admin/providers';
import type { DemoProvider } from '@/types';

const props = defineProps<{
    provider: DemoProvider | null;
    categories: string[];
}>();

const open = defineModel<boolean>('open', { required: true });

const form = useForm({
    name: '',
    category: '',
    city: '',
    contactName: '',
    email: '',
    phone: '',
    website: '',
    description: '',
});

watch(open, (isOpen) => {
    if (!isOpen) {
        return;
    }

    form.name = props.provider?.name ?? '';
    form.category = props.provider?.category ?? '';
    form.city = props.provider?.city ?? '';
    form.contactName = props.provider?.contactName ?? '';
    form.email = props.provider?.email ?? '';
    form.phone = props.provider?.phone ?? '';
    form.website = props.provider?.website ?? '';
    form.description = props.provider?.description ?? '';
    form.clearErrors();
});

function submit(): void {
    form.submit(
        props.provider ? updateProvider(props.provider.slug) : storeProvider(),
        {
            preserveScroll: true,
            onSuccess: () => {
                open.value = false;
            },
        },
    );
}
</script>

<template>
    <Dialog v-model:open="open">
        <DialogScrollContent class="sm:max-w-2xl">
            <DialogHeader>
                <DialogTitle>
                    {{ provider ? 'Editar proveedor' : 'Nuevo proveedor' }}
                </DialogTitle>
                <DialogDescription
                    >Los alumnos ven estos datos en su
                    directorio.</DialogDescription
                >
            </DialogHeader>

            <form class="grid gap-5" novalidate @submit.prevent="submit">
                <div class="grid items-start gap-5 sm:grid-cols-2">
                    <div class="grid gap-2 sm:col-span-2">
                        <Label for="provider-name">Nombre</Label>
                        <Input
                            id="provider-name"
                            v-model="form.name"
                            maxlength="100"
                            :aria-invalid="Boolean(form.errors.name)"
                        />
                        <InputError :message="form.errors.name" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="provider-category">Categoría</Label>
                        <Input
                            id="provider-category"
                            v-model="form.category"
                            list="provider-categories"
                            maxlength="40"
                            placeholder="Elegí una o escribí otra"
                            autocomplete="off"
                            :aria-invalid="Boolean(form.errors.category)"
                        />
                        <datalist id="provider-categories">
                            <option
                                v-for="category in categories"
                                :key="category"
                                :value="category"
                            />
                        </datalist>
                        <InputError :message="form.errors.category" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="provider-city">Ciudad</Label>
                        <Input
                            id="provider-city"
                            v-model="form.city"
                            maxlength="60"
                            placeholder="Ej. Managua"
                            :aria-invalid="Boolean(form.errors.city)"
                        />
                        <InputError :message="form.errors.city" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="provider-contactName"
                            >Contacto (opcional)</Label
                        >
                        <Input
                            id="provider-contactName"
                            v-model="form.contactName"
                            maxlength="100"
                            :aria-invalid="Boolean(form.errors.contactName)"
                        />
                        <InputError :message="form.errors.contactName" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="provider-phone">Teléfono (opcional)</Label>
                        <Input
                            id="provider-phone"
                            v-model="form.phone"
                            type="tel"
                            maxlength="30"
                            placeholder="+505 8888 8888"
                            :aria-invalid="Boolean(form.errors.phone)"
                        />
                        <InputError :message="form.errors.phone" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="provider-email">Correo (opcional)</Label>
                        <Input
                            id="provider-email"
                            v-model="form.email"
                            type="email"
                            :aria-invalid="Boolean(form.errors.email)"
                        />
                        <InputError :message="form.errors.email" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="provider-website"
                            >Sitio web (opcional)</Label
                        >
                        <Input
                            id="provider-website"
                            v-model="form.website"
                            placeholder="www.proveedor.com"
                            :aria-invalid="Boolean(form.errors.website)"
                        />
                        <InputError :message="form.errors.website" />
                    </div>
                    <div class="grid gap-2 sm:col-span-2">
                        <Label for="provider-description"
                            >Descripción (opcional)</Label
                        >
                        <Textarea
                            id="provider-description"
                            v-model="form.description"
                            rows="3"
                            maxlength="400"
                            placeholder="Qué vende y para qué sirve"
                            :aria-invalid="Boolean(form.errors.description)"
                        />
                        <InputError :message="form.errors.description" />
                    </div>
                </div>

                <DialogFooter class="gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        @click="open = false"
                    >
                        Cancelar
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        {{ provider ? 'Guardar cambios' : 'Agregar proveedor' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogScrollContent>
    </Dialog>
</template>
