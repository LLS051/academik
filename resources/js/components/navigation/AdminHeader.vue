<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import DemoAvatar from '@/components/navigation/DemoAvatar.vue';
import DemoBanner from '@/components/navigation/DemoBanner.vue';
import DemoUserMenuContent from '@/components/navigation/DemoUserMenuContent.vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Separator } from '@/components/ui/separator';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { dashboard } from '@/routes/admin';
import type { BreadcrumbItem } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const page = usePage();
const auth = computed(() => page.props.auth);
</script>

<template>
    <header
        class="sticky top-0 z-20 flex h-16 shrink-0 items-center gap-3 rounded-t-xl border-b bg-card/90 px-4 backdrop-blur md:px-6"
    >
        <SidebarTrigger class="-ml-1" />
        <Separator orientation="vertical" class="h-5!" />
        <Link :href="dashboard()" class="flex items-center md:hidden">
            <AppLogo />
        </Link>
        <div class="hidden min-w-0 flex-1 md:block">
            <Breadcrumbs
                v-if="breadcrumbs.length > 0"
                :breadcrumbs="breadcrumbs"
            />
        </div>
        <div class="flex-1 md:hidden" />
        <DemoBanner />
        <DropdownMenu>
            <DropdownMenuTrigger as-child>
                <Button
                    variant="ghost"
                    size="icon"
                    class="rounded-lg"
                    aria-label="Menú de usuario"
                >
                    <DemoAvatar :name="auth.user.name" />
                </Button>
            </DropdownMenuTrigger>
            <DropdownMenuContent class="w-64" align="end" :side-offset="8">
                <DemoUserMenuContent />
            </DropdownMenuContent>
        </DropdownMenu>
    </header>
</template>
