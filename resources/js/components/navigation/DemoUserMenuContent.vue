<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { LogOut, UserRound } from '@lucide/vue';
import { computed } from 'vue';
import DemoAvatar from '@/components/navigation/DemoAvatar.vue';
import {
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
} from '@/components/ui/dropdown-menu';
import { logout } from '@/routes';
import { profile as adminProfile } from '@/routes/admin';
import { profile as studentProfile } from '@/routes/student';

const page = usePage();
const user = computed(() => page.props.auth.user);

const profileHref = computed(() =>
    user.value.role === 'student' ? studentProfile() : adminProfile(),
);

const handleLogout = () => {
    router.flushAll();
};
</script>

<template>
    <DropdownMenuLabel class="p-0 font-normal">
        <div class="flex items-center gap-3 px-2 py-2 text-left text-sm">
            <DemoAvatar :name="user.name" />
            <div class="grid flex-1 leading-tight">
                <span class="truncate font-medium">{{ user.name }}</span>
                <span class="truncate text-xs text-muted-foreground">
                    {{ user.email }}
                </span>
            </div>
        </div>
    </DropdownMenuLabel>
    <DropdownMenuSeparator />
    <DropdownMenuItem :as-child="true">
        <Link class="block w-full cursor-pointer" :href="profileHref">
            <UserRound class="mr-2 size-4" />
            Mi perfil
        </Link>
    </DropdownMenuItem>
    <DropdownMenuItem :as-child="true">
        <Link
            class="block w-full cursor-pointer"
            :href="logout()"
            as="button"
            data-test="logout-button"
            @click="handleLogout"
        >
            <LogOut class="mr-2 size-4" />
            Cerrar sesión
        </Link>
    </DropdownMenuItem>
</template>
