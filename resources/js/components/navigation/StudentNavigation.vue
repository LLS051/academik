<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { CircleQuestionMark } from '@lucide/vue';
import { computed } from 'vue';
import AcademyLogo from '@/components/navigation/AcademyLogo.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { useNavigation } from '@/composables/useNavigation';
import { cn } from '@/lib/utils';
import { dashboard } from '@/routes/student';
import { show as showTerms } from '@/routes/student/terms';

const page = usePage();
const { studentItems } = useNavigation();
const { isCurrentOrParentUrl } = useCurrentUrl();

const helpHref = computed(() =>
    page.props.helpWhatsapp
        ? `https://wa.me/${page.props.helpWhatsapp}`
        : 'mailto:soporte@academiacolibri.edu.ni',
);
</script>

<template>
    <aside
        class="sticky top-0 hidden h-svh w-64 shrink-0 flex-col overflow-y-auto bg-brand-dark px-4 py-5 text-white lg:flex"
    >
        <Link
            :href="dashboard()"
            class="mx-auto rounded-md outline-none focus-visible:ring-2 focus-visible:ring-brand-sand"
        >
            <AcademyLogo class="h-[4.5rem]" />
        </Link>

        <nav
            class="mt-7 flex flex-1 flex-col gap-1"
            aria-label="Portal del alumno"
        >
            <Link
                v-for="item in studentItems"
                :key="item.title"
                :href="item.href"
                :class="
                    cn(
                        'flex items-center gap-4 rounded-xl px-5 py-3 font-medium text-white/90 transition-colors outline-none hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-brand-sand',
                        isCurrentOrParentUrl(item.href) &&
                            'bg-brand-sand text-brand-dark hover:bg-brand-sand',
                    )
                "
            >
                <component
                    :is="item.icon"
                    class="size-6"
                    :stroke-width="1.75"
                />
                {{ item.title }}
            </Link>
        </nav>

        <a
            :href="helpHref"
            target="_blank"
            rel="noopener noreferrer"
            class="mt-4 flex items-center gap-3 rounded-xl px-4 py-3 font-medium text-white/90 outline-none hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-brand-sand"
        >
            <CircleQuestionMark class="size-6" :stroke-width="1.75" />
            ¿Necesitás ayuda?
        </a>
        <Link
            :href="showTerms()"
            class="rounded-md px-4 py-1 text-xs text-white/70 outline-none hover:text-white focus-visible:ring-2 focus-visible:ring-brand-sand"
        >
            Términos y condiciones
        </Link>
    </aside>
</template>
