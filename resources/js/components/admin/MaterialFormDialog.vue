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
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import {
    store as storeMaterial,
    update as updateMaterial,
} from '@/routes/admin/materials';
import type { Availability, DemoMaterial } from '@/types';

const props = withDefaults(
    defineProps<{
        material: DemoMaterial | null;
        providers: Record<string, string>;
        categories: string[];
        defaultProvider?: string;
    }>(),
    {
        defaultProvider: '',
    },
);

const open = defineModel<boolean>('open', { required: true });

const form = useForm({
    name: '',
    provider: '',
    category: '',
    unit: '',
    referencePrice: '' as number | string,
    availability: 'in-stock' as Availability,
    description: '',
});

watch(open, (isOpen) => {
    if (!isOpen) {
        return;
    }

    form.name = props.material?.name ?? '';
    form.provider = props.material?.providerSlug ?? props.defaultProvider;
    form.category = props.material?.category ?? '';
    form.unit = props.material?.unit ?? '';
    form.referencePrice = props.material?.referencePrice ?? '';
    form.availability = props.material?.availability ?? 'in-stock';
    form.description = props.material?.description ?? '';
    form.clearErrors();
});

function submit(): void {
    form.submit(
        props.material ? updateMaterial(props.material.id) : storeMaterial(),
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
                    {{ material ? 'Editar material' : 'Nuevo material' }}
                </DialogTitle>
                <DialogDescription
                    >Los alumnos lo ven en su catálogo de
                    materiales.</DialogDescription
                >
            </DialogHeader>

            <form class="grid gap-5" novalidate @submit.prevent="submit">
                <div class="grid items-start gap-5 sm:grid-cols-2">
                    <div class="grid gap-2 sm:col-span-2">
                        <Label for="material-name">Nombre</Label>
                        <Input
                            id="material-name"
                            v-model="form.name"
                            maxlength="100"
                            placeholder="Ej. Taza blanca para sublimar 11 oz"
                            :aria-invalid="Boolean(form.errors.name)"
                        />
                        <InputError :message="form.errors.name" />
                    </div>
                    <div class="grid min-w-0 gap-2">
                        <Label for="material-provider">Proveedor</Label>
                        <Select v-model="form.provider">
                            <SelectTrigger
                                id="material-provider"
                                class="w-full"
                                :aria-invalid="Boolean(form.errors.provider)"
                            >
                                <SelectValue placeholder="Elegí uno" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="(name, slug) in providers"
                                    :key="slug"
                                    :value="slug"
                                >
                                    {{ name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.provider" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="material-category">Categoría</Label>
                        <Input
                            id="material-category"
                            v-model="form.category"
                            list="material-categories"
                            maxlength="40"
                            placeholder="Elegí una o escribí otra"
                            autocomplete="off"
                            :aria-invalid="Boolean(form.errors.category)"
                        />
                        <datalist id="material-categories">
                            <option
                                v-for="category in categories"
                                :key="category"
                                :value="category"
                            />
                        </datalist>
                        <InputError :message="form.errors.category" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="material-referencePrice"
                            >Precio en córdobas (C$)</Label
                        >
                        <Input
                            id="material-referencePrice"
                            v-model="form.referencePrice"
                            type="number"
                            min="0.01"
                            step="0.01"
                            inputmode="decimal"
                            :aria-invalid="Boolean(form.errors.referencePrice)"
                        />
                        <InputError :message="form.errors.referencePrice" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="material-unit">Se vende por</Label>
                        <Input
                            id="material-unit"
                            v-model="form.unit"
                            maxlength="30"
                            placeholder="Ej. unidad, metro, paquete"
                            :aria-invalid="Boolean(form.errors.unit)"
                        />
                        <InputError :message="form.errors.unit" />
                    </div>
                    <div class="grid min-w-0 gap-2">
                        <Label for="material-availability"
                            >Disponibilidad</Label
                        >
                        <Select v-model="form.availability">
                            <SelectTrigger
                                id="material-availability"
                                class="w-full"
                                :aria-invalid="
                                    Boolean(form.errors.availability)
                                "
                            >
                                <SelectValue placeholder="Elegí uno" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="in-stock">
                                    Disponible
                                </SelectItem>
                                <SelectItem value="low-stock">
                                    Pocas unidades
                                </SelectItem>
                                <SelectItem value="out-of-stock">
                                    Agotado
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.availability" />
                    </div>
                    <div class="grid gap-2 sm:col-span-2">
                        <Label for="material-description"
                            >Descripción (opcional)</Label
                        >
                        <Textarea
                            id="material-description"
                            v-model="form.description"
                            rows="3"
                            maxlength="400"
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
                        {{ material ? 'Guardar cambios' : 'Agregar material' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogScrollContent>
    </Dialog>
</template>
