<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import AdminHeader from '@/components/navigation/AdminHeader.vue';
import AdminSidebar from '@/components/navigation/AdminSidebar.vue';
import { SidebarInset, SidebarProvider } from '@/components/ui/sidebar';
import { Toaster } from '@/components/ui/sonner';
import type { BreadcrumbItem } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const isSidebarOpen = usePage().props.sidebarOpen;
</script>

<template>
    <SidebarProvider :default-open="isSidebarOpen">
        <AdminSidebar />
        <SidebarInset class="min-w-0 overflow-x-clip">
            <AdminHeader :breadcrumbs="breadcrumbs" />
            <main
                class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6 p-4 md:p-6 lg:p-8"
            >
                <slot />
            </main>
        </SidebarInset>
        <Toaster position="top-right" rich-colors />
    </SidebarProvider>
</template>
