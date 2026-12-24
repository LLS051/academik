<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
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
import { Switch } from '@/components/ui/switch';
import { store as storeUser, update as updateUser } from '@/routes/admin/users';
import type { AccessLink, Account, RoleOption, UserRole } from '@/types';

const props = defineProps<{
    user: Account | null;
    roles: RoleOption[];
    courses: Record<string, string>;
}>();

const emit = defineEmits<{
    created: [accessLink: AccessLink];
}>();

const open = defineModel<boolean>('open', { required: true });

const form = useForm({
    name: '',
    nationalId: '',
    email: '',
    phone: '',
    role: 'student' as UserRole,
    isActive: true,
    courses: [] as string[],
});

const isStudent = computed(() => form.role === 'student');

const removedCourses = computed(() =>
    (props.user?.courses ?? [])
        .filter((slug) => !form.courses.includes(slug))
        .map((slug) => props.courses[slug]),
);

watch(open, (isOpen) => {
    if (!isOpen) {
        return;
    }

    form.name = props.user?.name ?? '';
    form.nationalId = props.user?.nationalId ?? '';
    form.email = props.user?.email ?? '';
    form.phone = props.user?.phone ? `+${props.user.phone}` : '';
    form.role = props.user?.role ?? 'student';
    form.isActive = props.user?.status !== 'inactive';
    form.courses = [...(props.user?.courses ?? [])];
    form.clearErrors();
});

function toggleCourse(slug: string, isSelected: boolean): void {
    form.courses = isSelected
        ? [...form.courses, slug]
        : form.courses.filter((course) => course !== slug);
}

function submit(): void {
    form.submit(props.user ? updateUser(props.user.id) : storeUser(), {
        preserveScroll: true,
        onFlash: (flash) => {
            if (flash.accessLink) {
                emit('created', flash.accessLink as AccessLink);
            }
        },
        onSuccess: () => {
            open.value = false;
        },
    });
}
</script>

<template>
    <Dialog v-model:open="open">
        <DialogScrollContent class="sm:max-w-2xl">
            <DialogHeader>
                <DialogTitle>
                    {{ user ? 'Editar usuario' : 'Nuevo usuario' }}
                </DialogTitle>
                <DialogDescription>
                    {{
                        user
                            ? 'Actualizá los datos de la cuenta.'
                            : 'Al guardar vas a recibir un enlace para que la persona elija su contraseña.'
                    }}
                </DialogDescription>
            </DialogHeader>

            <form class="grid gap-5" novalidate @submit.prevent="submit">
                <div class="grid gap-2">
                    <Label for="user-name">Nombres y apellidos</Label>
                    <Input
                        id="user-name"
                        v-model="form.name"
                        placeholder="Como aparecen en la cédula"
                        autocomplete="off"
                        :aria-invalid="Boolean(form.errors.name)"
                    />
                    <p v-if="isStudent" class="text-xs text-muted-foreground">
                        Así van a salir impresos en sus certificados.
                    </p>
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid items-start gap-5 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="user-national-id">
                            Cédula{{ isStudent ? '' : ' (opcional)' }}
                        </Label>
                        <Input
                            id="user-national-id"
                            v-model="form.nationalId"
                            placeholder="001-010190-0001A"
                            autocomplete="off"
                            class="uppercase placeholder:normal-case"
                            :aria-invalid="Boolean(form.errors.nationalId)"
                        />
                        <InputError :message="form.errors.nationalId" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="user-phone">WhatsApp (opcional)</Label>
                        <Input
                            id="user-phone"
                            v-model="form.phone"
                            type="tel"
                            placeholder="8888 8888"
                            autocomplete="off"
                            :aria-invalid="Boolean(form.errors.phone)"
                        />
                        <InputError :message="form.errors.phone" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="user-email">Correo electrónico</Label>
                        <Input
                            id="user-email"
                            v-model="form.email"
                            type="email"
                            placeholder="nombre@correo.com"
                            autocomplete="off"
                            :aria-invalid="Boolean(form.errors.email)"
                        />
                        <InputError :message="form.errors.email" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="user-role">Rol</Label>
                        <Select v-model="form.role" :disabled="user?.isSelf">
                            <SelectTrigger id="user-role" class="w-full">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="role in roles"
                                    :key="role.key"
                                    :value="role.key"
                                >
                                    {{ role.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.role" />
                    </div>
                </div>

                <fieldset v-if="isStudent" class="grid gap-2">
                    <legend class="mb-2 text-sm font-medium">Cursos</legend>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <label
                            v-for="(name, slug) in courses"
                            :key="slug"
                            class="flex cursor-pointer items-center gap-3 rounded-lg border p-3 text-sm has-data-[state=checked]:border-primary/40 has-data-[state=checked]:bg-accent"
                        >
                            <Checkbox
                                :model-value="form.courses.includes(slug)"
                                @update:model-value="
                                    toggleCourse(slug, $event === true)
                                "
                            />
                            {{ name }}
                        </label>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        Solo va a ver los cursos marcados y sus documentos.
                    </p>
                    <p
                        v-if="removedCourses.length > 0"
                        class="text-xs font-medium text-destructive"
                    >
                        Al guardar pierde el acceso a:
                        {{ removedCourses.join(', ') }}.
                    </p>
                    <InputError :message="form.errors.courses" />
                </fieldset>

                <div
                    v-if="!user?.isSelf"
                    class="flex items-center justify-between gap-4 rounded-lg border p-3"
                >
                    <div>
                        <Label for="user-status">Cuenta activa</Label>
                        <p class="text-xs text-muted-foreground">
                            Las cuentas inactivas no pueden iniciar sesión.
                        </p>
                    </div>
                    <Switch id="user-status" v-model="form.isActive" />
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
                        {{ user ? 'Guardar cambios' : 'Crear usuario' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogScrollContent>
    </Dialog>
</template>
