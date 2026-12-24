<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Menu } from '@lucide/vue';
import { ref } from 'vue';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { useNavigation } from '@/composables/useNavigation';
import { cn } from '@/lib/utils';
import { show as showTerms } from '@/routes/student/terms';

const { studentItems, studentMobileItems } = useNavigation();
const { isCurrentOrParentUrl } = useCurrentUrl();
const isMoreOpen = ref(false);
</script>

<template>
    <nav
        class="fixed inset-x-0 bottom-0 z-30 border-t bg-card/95 pb-[env(safe-area-inset-bottom)] backdrop-blur lg:hidden"
        aria-label="Navegación principal"
    >
        <div class="mx-auto grid max-w-lg grid-cols-5">
            <Link
                v-for="item in studentMobileItems"
                :key="item.title"
                :href="item.href"
                :class="
                    cn(
                        'flex flex-col items-center gap-1 px-1 py-2.5 text-[0.7rem] font-medium text-muted-foreground',
                        isCurrentOrParentUrl(item.href) && 'text-primary',
                    )
                "
            >
                <component :is="item.icon" class="size-5" />
                <span class="truncate">{{ item.title }}</span>
            </Link>

            <Sheet v-model:open="isMoreOpen">
                <SheetTrigger as-child>
                    <button
                        type="button"
                        class="flex flex-col items-center gap-1 px-1 py-2.5 text-[0.7rem] font-medium text-muted-foreground"
                    >
                        <Menu class="size-5" />
                        <span>Más</span>
                    </button>
                </SheetTrigger>
                <SheetContent side="bottom" class="rounded-t-2xl">
                    <SheetHeader>
                        <SheetTitle>Portal del alumno</SheetTitle>
                        <SheetDescription>
                            Todas las secciones disponibles.
                        </SheetDescription>
                    </SheetHeader>
                    <div class="grid grid-cols-2 gap-2 px-4 pb-6">
                        <Link
                            v-for="item in studentItems"
                            :key="item.title"
                            :href="item.href"
                            :class="
                                cn(
                                    'flex items-center gap-3 rounded-xl border px-3 py-3 text-sm font-medium text-foreground',
                                    isCurrentOrParentUrl(item.href) &&
                                        'border-primary/30 bg-accent text-primary',
                                )
                            "
                            @click="isMoreOpen = false"
                        >
                            <component :is="item.icon" class="size-4" />
                            {{ item.title }}
                        </Link>
                    </div>
                    <Link
                        :href="showTerms()"
                        class="px-4 pb-6 text-center text-sm text-muted-foreground underline underline-offset-4"
                        @click="isMoreOpen = false"
                    >
                        Términos y condiciones
                    </Link>
                </SheetContent>
            </Sheet>
        </div>
    </nav>
</template>
