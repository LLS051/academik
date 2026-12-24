<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Bell } from '@lucide/vue';
import { computed } from 'vue';
import AcademyLogo from '@/components/navigation/AcademyLogo.vue';
import DemoAvatar from '@/components/navigation/DemoAvatar.vue';
import DemoUserMenuContent from '@/components/navigation/DemoUserMenuContent.vue';
import StudentMobileNavigation from '@/components/navigation/StudentMobileNavigation.vue';
import StudentNavigation from '@/components/navigation/StudentNavigation.vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuLabel,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import TermsDialog from '@/components/student/TermsDialog.vue';
import { Toaster } from '@/components/ui/sonner';
import { useBrandTheme } from '@/composables/useBrandTheme';
import { dashboard } from '@/routes/student';

useBrandTheme();

const page = usePage();
const auth = computed(() => page.props.auth);
</script>

<template>
    <div class="flex min-h-svh bg-background text-foreground">
        <StudentNavigation />

        <div class="flex min-w-0 flex-1 flex-col">
            <header
                class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between gap-4 bg-brand-dark px-4 text-white lg:static lg:h-20 lg:justify-end lg:bg-transparent lg:px-8 lg:text-foreground"
            >
                <Link :href="dashboard()" class="lg:hidden">
                    <AcademyLogo class="h-11" />
                </Link>
                <div class="flex items-center gap-3 lg:gap-5">
                    <DropdownMenu>
                        <DropdownMenuTrigger
                            class="rounded-lg p-2 outline-none hover:bg-accent/20 focus-visible:ring-2 focus-visible:ring-ring lg:hover:bg-accent"
                            aria-label="Notificaciones"
                        >
                            <Bell class="size-6" :stroke-width="1.75" />
                        </DropdownMenuTrigger>
                        <DropdownMenuContent
                            class="w-64"
                            align="end"
                            :side-offset="8"
                        >
                            <DropdownMenuLabel>
                                Notificaciones
                            </DropdownMenuLabel>
                            <p class="px-2 pb-3 text-sm text-muted-foreground">
                                No tenés notificaciones nuevas.
                            </p>
                        </DropdownMenuContent>
                    </DropdownMenu>
                    <span class="hidden h-10 w-px bg-border lg:block" />
                    <DropdownMenu>
                        <DropdownMenuTrigger
                            class="flex items-center gap-4 rounded-full outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            aria-label="Menú de usuario"
                        >
                            <DemoAvatar
                                :name="auth.user.name"
                                class="size-10 rounded-full *:rounded-full *:bg-brand-sand *:text-sm *:text-brand-dark lg:size-14 lg:*:text-base"
                            />
                            <span class="hidden pr-3 font-medium md:block">
                                {{ auth.user.name }}
                            </span>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent
                            class="w-64"
                            align="end"
                            :side-offset="8"
                        >
                            <DemoUserMenuContent />
                        </DropdownMenuContent>
                    </DropdownMenu>
                </div>
            </header>

            <main
                class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-5 p-4 pb-28 md:p-6 md:pb-28 lg:px-8 lg:pt-2 lg:pb-8"
            >
                <slot />
            </main>
        </div>

        <StudentMobileNavigation />
        <TermsDialog
            v-if="page.props.pendingTerms"
            :key="page.props.pendingTerms.version"
            :terms="page.props.pendingTerms"
        />
        <Toaster position="top-right" rich-colors />
    </div>
</template>
