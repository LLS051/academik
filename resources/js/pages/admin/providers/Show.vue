<script setup lang="ts">
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Globe,
    Mail,
    MapPin,
    Package,
    Pencil,
    Phone,
    Plus,
    Trash2,
    Truck,
    UserRound,
} from '@lucide/vue';
import { computed, ref, watchEffect } from 'vue';
import DeleteDialog from '@/components/admin/DeleteDialog.vue';
import MaterialFormDialog from '@/components/admin/MaterialFormDialog.vue';
import ProviderFormDialog from '@/components/admin/ProviderFormDialog.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import MaterialCard from '@/components/shared/MaterialCard.vue';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes/admin';
import {
    destroy as deleteProvider,
    index as providersIndex,
    show as showProvider,
} from '@/routes/admin/providers';
import type { DemoMaterial, DemoProvider } from '@/types';

const props = defineProps<{
    provider: DemoProvider;
    materials: DemoMaterial[];
    categories: string[];
    materialCategories: string[];
}>();

watchEffect(() => {
    setLayoutProps({
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Proveedores', href: providersIndex() },
            {
                title: props.provider.name,
                href: showProvider(props.provider.slug),
            },
        ],
    });
});

const contactDetails = computed(() =>
    [
        {
            label: 'Contacto',
            value: props.provider.contactName,
            icon: UserRound,
        },
        {
            label: 'Correo',
            value: props.provider.email,
            href: `mailto:${props.provider.email}`,
            icon: Mail,
        },
        {
            label: 'Teléfono',
            value: props.provider.phone,
            href: `tel:${props.provider.phone?.replace(/[^\d+]/g, '')}`,
            icon: Phone,
        },
        {
            label: 'Sitio web',
            value: props.provider.website,
            href: props.provider.website ?? undefined,
            icon: Globe,
        },
        { label: 'Ciudad', value: props.provider.city, icon: MapPin },
    ].filter((detail) => detail.value),
);

const deleteDescription = computed(() =>
    props.materials.length === 0
        ? 'Deja de aparecer en el directorio de los alumnos.'
        : `También se eliminan sus materiales del catálogo (${props.materials.length}).`,
);

const isEditOpen = ref(false);
const isDeleteOpen = ref(false);
const isMaterialOpen = ref(false);
</script>

<template>
    <Head :title="provider.name" />

    <div>
        <Button variant="ghost" size="sm" class="-ml-2" as-child>
            <Link :href="providersIndex()">
                <ArrowLeft />
                Volver a proveedores
            </Link>
        </Button>
    </div>

    <PageHeader
        :title="provider.name"
        :description="provider.description ?? undefined"
    >
        <template #eyebrow>
            <span
                class="inline-flex items-center gap-1.5 text-sm font-medium text-primary"
            >
                <Truck class="size-4" />
                {{ provider.category }}
            </span>
        </template>
        <template #actions>
            <Button variant="outline" @click="isDeleteOpen = true">
                <Trash2 />
                Eliminar
            </Button>
            <Button @click="isEditOpen = true">
                <Pencil />
                Editar proveedor
            </Button>
        </template>
    </PageHeader>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="h-fit rounded-xl border bg-card p-5 shadow-xs">
            <h2 class="text-base font-semibold text-foreground">
                Datos de contacto
            </h2>
            <dl class="mt-4 space-y-4">
                <div
                    v-for="detail in contactDetails"
                    :key="detail.label"
                    class="flex items-start gap-3"
                >
                    <span
                        class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-accent text-primary"
                    >
                        <component :is="detail.icon" class="size-4" />
                    </span>
                    <div class="min-w-0">
                        <dt class="text-xs text-muted-foreground">
                            {{ detail.label }}
                        </dt>
                        <dd
                            class="text-sm font-medium break-words text-foreground"
                        >
                            <a
                                v-if="detail.href"
                                :href="detail.href"
                                class="hover:text-primary hover:underline"
                            >
                                {{ detail.value }}
                            </a>
                            <template v-else>{{ detail.value }}</template>
                        </dd>
                    </div>
                </div>
            </dl>
        </section>

        <section class="space-y-3 lg:col-span-2">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-base font-semibold text-foreground">
                    Materiales que ofrece
                    <span class="font-normal text-muted-foreground">
                        ({{ materials.length }})
                    </span>
                </h2>
                <Button
                    size="sm"
                    variant="outline"
                    @click="isMaterialOpen = true"
                >
                    <Plus />
                    Agregar material
                </Button>
            </div>
            <div v-if="materials.length > 0" class="grid gap-4 sm:grid-cols-2">
                <MaterialCard
                    v-for="material in materials"
                    :key="material.id"
                    :material="material"
                />
            </div>
            <div v-else class="rounded-xl border bg-card">
                <EmptyState
                    :icon="Package"
                    title="Sin materiales registrados"
                    description="Este proveedor aún no tiene materiales en el catálogo."
                />
            </div>
        </section>
    </div>

    <ProviderFormDialog
        v-model:open="isEditOpen"
        :provider="provider"
        :categories="categories"
    />

    <MaterialFormDialog
        v-model:open="isMaterialOpen"
        :material="null"
        :providers="{ [provider.slug]: provider.name }"
        :categories="materialCategories"
        :default-provider="provider.slug"
    />

    <DeleteDialog
        v-model:open="isDeleteOpen"
        :name="provider.name"
        :description="deleteDescription"
        :action="deleteProvider(provider.slug)"
    />
</template>
