<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { KeyRound, MoreHorizontal, Pencil, UserPlus, Users } from '@lucide/vue';
import { computed, ref } from 'vue';
import AccessLinkDialog from '@/components/admin/AccessLinkDialog.vue';
import UserFormDialog from '@/components/admin/UserFormDialog.vue';
import DemoAvatar from '@/components/navigation/DemoAvatar.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import DataTable from '@/components/shared/DataTable.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import FilterSelect from '@/components/shared/FilterSelect.vue';
import SearchInput from '@/components/shared/SearchInput.vue';
import StatusBadge from '@/components/shared/StatusBadge.vue';
import TablePagination from '@/components/shared/TablePagination.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    ALL_FILTER_VALUE,
    useTableFilters,
} from '@/composables/useTableFilters';
import { dashboard } from '@/routes/admin';
import {
    accessLink as createAccessLink,
    index as usersIndex,
} from '@/routes/admin/users';
import type {
    AccessLink,
    Account,
    DataTableColumn,
    FilterOption,
    RoleOption,
    UserRole,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Usuarios', href: usersIndex() },
        ],
    },
});

const props = defineProps<{
    users: Account[];
    roles: RoleOption[];
    manageableRoles: RoleOption[];
    courses: Record<string, string>;
}>();

const roleNames = computed<Record<string, string>>(() =>
    Object.fromEntries(props.roles.map((role) => [role.key, role.name])),
);

const roleOptions = computed<FilterOption[]>(() =>
    props.roles.map((role) => ({ value: role.key, label: role.name })),
);

const courseOptions = computed<FilterOption[]>(() =>
    Object.entries(props.courses).map(([slug, name]) => ({
        value: slug,
        label: name,
    })),
);

const statusOptions: FilterOption[] = [
    { value: 'active', label: 'Activo' },
    { value: 'inactive', label: 'Inactivo' },
];

const selectedCourse = ref(ALL_FILTER_VALUE);

const visibleUsers = computed(() =>
    selectedCourse.value === ALL_FILTER_VALUE
        ? props.users
        : props.users.filter((user) =>
              user.courses.includes(selectedCourse.value),
          ),
);

const {
    search,
    filters,
    page,
    paginatedItems,
    total,
    totalPages,
    rangeStart,
    rangeEnd,
    hasActiveFilters,
    resetFilters,
} = useTableFilters(() => visibleUsers.value, {
    searchFields: ['name', 'email', 'nationalId'],
    filters: {
        role: (user) => user.role,
        status: (user) => user.status,
    },
});

const columns: DataTableColumn[] = [
    { key: 'name', label: 'Usuario', class: 'whitespace-normal' },
    { key: 'nationalId', label: 'Cédula', class: 'hidden xl:table-cell' },
    {
        key: 'courses',
        label: 'Cursos',
        class: 'hidden lg:table-cell whitespace-normal',
    },
    { key: 'role', label: 'Rol', class: 'hidden sm:table-cell' },
    { key: 'status', label: 'Estado', class: 'hidden sm:table-cell' },
    { key: 'actions', label: 'Acciones', align: 'right', class: 'w-20' },
];

const roleBadgeClasses: Record<UserRole, string> = {
    'super-admin': 'border-brand-dark/20 bg-brand-dark text-white',
    admin: 'border-primary/20 bg-accent text-accent-foreground',
    student: 'border-border bg-muted text-muted-foreground',
};

const isFormOpen = ref(false);
const editingUser = ref<Account | null>(null);
const accessLink = ref<AccessLink | null>(null);

function openCreate(): void {
    editingUser.value = null;
    isFormOpen.value = true;
}

function openEdit(user: Account): void {
    editingUser.value = user;
    isFormOpen.value = true;
}

function showAccessLink(user: Account): void {
    router.visit(createAccessLink(user.id), {
        preserveScroll: true,
        preserveState: true,
        onFlash: (flash) => {
            accessLink.value = (flash.accessLink as AccessLink) ?? null;
        },
    });
}

function clearFilters(): void {
    selectedCourse.value = ALL_FILTER_VALUE;
    resetFilters();
}
</script>

<template>
    <Head title="Usuarios" />

    <PageHeader
        title="Usuarios"
        description="Administra las cuentas de alumnos y del equipo administrativo."
    >
        <template #actions>
            <Button @click="openCreate">
                <UserPlus />
                Nuevo usuario
            </Button>
        </template>
    </PageHeader>

    <DataTable
        :columns="columns"
        :rows="paginatedItems"
        :row-key="(user) => user.id"
    >
        <template #toolbar>
            <SearchInput
                v-model="search"
                placeholder="Buscar por nombre, cédula o correo"
                class="sm:max-w-xs sm:flex-1"
            />
            <div class="flex flex-wrap gap-2 sm:ml-auto">
                <FilterSelect
                    v-model="selectedCourse"
                    :options="courseOptions"
                    label="Curso"
                    all-label="Todos los cursos"
                />
                <FilterSelect
                    v-model="filters.role"
                    :options="roleOptions"
                    label="Rol"
                    all-label="Todos los roles"
                />
                <FilterSelect
                    v-model="filters.status"
                    :options="statusOptions"
                    label="Estado"
                    all-label="Todos los estados"
                />
            </div>
        </template>

        <template #cell-name="{ row }">
            <div class="flex min-w-0 items-center gap-3">
                <DemoAvatar :name="row.name" class="size-9" />
                <div class="min-w-0">
                    <p class="font-medium text-foreground">
                        {{ row.name }}
                    </p>
                    <p class="text-xs break-all text-muted-foreground">
                        {{ row.email }}
                    </p>
                    <StatusBadge :status="row.status" class="mt-1 sm:hidden" />
                </div>
            </div>
        </template>

        <template #cell-role="{ row }">
            <Badge variant="outline" :class="roleBadgeClasses[row.role]">
                {{ roleNames[row.role] }}
            </Badge>
        </template>

        <template #cell-status="{ row }">
            <StatusBadge :status="row.status" />
        </template>

        <template #cell-nationalId="{ row }">
            <span class="text-muted-foreground tabular-nums">
                {{ row.nationalId ?? '—' }}
            </span>
        </template>

        <template #cell-courses="{ row }">
            <span
                v-if="row.role === 'student'"
                class="text-sm text-muted-foreground"
            >
                {{
                    row.courses.map((slug) => courses[slug]).join(', ') ||
                    'Sin cursos'
                }}
            </span>
            <span v-else class="text-muted-foreground">—</span>
        </template>

        <template #cell-actions="{ row }">
            <DropdownMenu v-if="row.canManage">
                <DropdownMenuTrigger as-child>
                    <Button
                        variant="ghost"
                        size="icon-sm"
                        :aria-label="`Acciones para ${row.name}`"
                    >
                        <MoreHorizontal />
                    </Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end">
                    <DropdownMenuItem @select="openEdit(row)">
                        <Pencil />
                        Editar
                    </DropdownMenuItem>
                    <DropdownMenuItem @select="showAccessLink(row)">
                        <KeyRound />
                        Enlace para contraseña
                    </DropdownMenuItem>
                </DropdownMenuContent>
            </DropdownMenu>
        </template>

        <template #empty>
            <EmptyState
                :icon="Users"
                title="No encontramos usuarios"
                description="Prueba con otro nombre o ajusta los filtros."
            >
                <Button
                    v-if="
                        hasActiveFilters || selectedCourse !== ALL_FILTER_VALUE
                    "
                    variant="outline"
                    size="sm"
                    @click="clearFilters"
                >
                    Limpiar filtros
                </Button>
            </EmptyState>
        </template>

        <template #footer>
            <TablePagination
                v-model:page="page"
                :total-pages="totalPages"
                :total="total"
                :range-start="rangeStart"
                :range-end="rangeEnd"
                item-label="usuarios"
            />
        </template>
    </DataTable>

    <UserFormDialog
        v-model:open="isFormOpen"
        :user="editingUser"
        :roles="manageableRoles"
        :courses="courses"
        @created="accessLink = $event"
    />

    <AccessLinkDialog v-model="accessLink" />
</template>
