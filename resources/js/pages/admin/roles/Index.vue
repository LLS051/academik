<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { LucideIcon } from '@lucide/vue';
import {
    Check,
    Crown,
    GraduationCap,
    Minus,
    ShieldCheck,
    Users,
} from '@lucide/vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { dashboard } from '@/routes/admin';
import { index as rolesIndex } from '@/routes/admin/roles';
import type { DemoModule, DemoRole, PermissionAction, RoleKey } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Roles y permisos', href: rolesIndex() },
        ],
    },
});

defineProps<{
    roles: DemoRole[];
    modules: DemoModule[];
}>();

const roleStyles: Record<RoleKey, { icon: LucideIcon; class: string }> = {
    'super-admin': { icon: Crown, class: 'bg-brand-dark text-white' },
    admin: { icon: ShieldCheck, class: 'bg-primary text-primary-foreground' },
    user: { icon: GraduationCap, class: 'bg-accent text-primary' },
};

const actions: { key: PermissionAction; label: string }[] = [
    { key: 'view', label: 'Ver' },
    { key: 'create', label: 'Crear' },
    { key: 'update', label: 'Editar' },
    { key: 'delete', label: 'Eliminar' },
];

function hasPermission(
    role: DemoRole,
    module: string,
    action: PermissionAction,
): boolean {
    return role.permissions[module]?.includes(action) ?? false;
}
</script>

<template>
    <Head title="Roles y permisos" />

    <PageHeader
        title="Roles y permisos"
        description="Lo que puede hacer cada tipo de usuario."
    />

    <div class="grid gap-4 md:grid-cols-3">
        <article
            v-for="role in roles"
            :key="role.key"
            class="flex flex-col rounded-xl border bg-card p-5 shadow-xs"
        >
            <div class="flex items-start justify-between gap-3">
                <span
                    :class="[
                        'flex size-10 items-center justify-center rounded-lg',
                        roleStyles[role.key].class,
                    ]"
                >
                    <component :is="roleStyles[role.key].icon" class="size-5" />
                </span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-muted px-2.5 py-1 text-xs font-medium text-muted-foreground"
                >
                    <Users class="size-3.5" />
                    {{ role.usersCount }}
                    {{ role.usersCount === 1 ? 'usuario' : 'usuarios' }}
                </span>
            </div>
            <h2
                class="mt-4 text-sm font-semibold tracking-wide text-foreground uppercase"
            >
                {{ role.name }}
            </h2>
            <p class="mt-1 text-sm text-muted-foreground">
                {{ role.description }}
            </p>
            <ul class="mt-4 space-y-2 border-t pt-4">
                <li
                    v-for="capability in role.capabilities"
                    :key="capability"
                    class="flex items-start gap-2 text-sm text-foreground"
                >
                    <Check class="mt-0.5 size-4 shrink-0 text-success" />
                    {{ capability }}
                </li>
            </ul>
        </article>
    </div>

    <section class="overflow-hidden rounded-xl border bg-card shadow-xs">
        <div class="border-b p-4">
            <h2 class="text-base font-semibold text-foreground">
                Matriz de permisos
            </h2>
            <p class="text-sm text-muted-foreground">
                Acciones permitidas por módulo (solo lectura).
            </p>
            <p class="mt-1 text-xs text-muted-foreground lg:hidden">
                Desliza la tabla hacia los lados para ver todos los roles.
            </p>
        </div>
        <Table>
            <TableHeader class="bg-muted/50">
                <TableRow class="hover:bg-transparent">
                    <TableHead
                        rowspan="2"
                        class="h-11 px-4 align-bottom text-xs font-semibold tracking-wide uppercase"
                    >
                        Módulo
                    </TableHead>
                    <TableHead
                        v-for="role in roles"
                        :key="role.key"
                        colspan="4"
                        class="h-9 border-l px-4 text-center text-xs font-semibold tracking-wide uppercase"
                    >
                        {{ role.name }}
                    </TableHead>
                </TableRow>
                <TableRow class="hover:bg-transparent">
                    <template v-for="role in roles" :key="role.key">
                        <TableHead
                            v-for="(action, index) in actions"
                            :key="action.key"
                            :class="[
                                'h-8 px-2 text-center text-[11px] font-medium text-muted-foreground',
                                index === 0 && 'border-l',
                            ]"
                        >
                            {{ action.label }}
                        </TableHead>
                    </template>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="module in modules" :key="module.key">
                    <TableCell class="px-4 py-3 font-medium text-foreground">
                        {{ module.name }}
                    </TableCell>
                    <template v-for="role in roles" :key="role.key">
                        <TableCell
                            v-for="(action, index) in actions"
                            :key="action.key"
                            :class="[
                                'px-2 py-3 text-center',
                                index === 0 && 'border-l',
                            ]"
                        >
                            <span
                                v-if="
                                    hasPermission(role, module.key, action.key)
                                "
                                class="inline-flex size-6 items-center justify-center rounded-full bg-success-soft text-success"
                                :aria-label="`${role.name}: ${action.label} permitido`"
                            >
                                <Check class="size-3.5" />
                            </span>
                            <span
                                v-else
                                class="inline-flex size-6 items-center justify-center text-muted-foreground/50"
                                :aria-label="`${role.name}: ${action.label} no permitido`"
                            >
                                <Minus class="size-3.5" />
                            </span>
                        </TableCell>
                    </template>
                </TableRow>
            </TableBody>
        </Table>
    </section>
</template>
