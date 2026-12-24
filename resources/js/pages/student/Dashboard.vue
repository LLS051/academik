<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    Award,
    BookOpen,
    Calculator,
    GraduationCap,
    Shirt,
    Thermometer,
} from '@lucide/vue';
import { computed } from 'vue';
import CourseCover from '@/components/shared/CourseCover.vue';
import { Button } from '@/components/ui/button';
import {
    calculator,
    certificates,
    documentation,
    temperatures,
} from '@/routes/student';
import {
    index as coursesIndex,
    show as showCourse,
} from '@/routes/student/courses';
import type { DemoCourse } from '@/types';

const props = defineProps<{
    courses: DemoCourse[];
    continueCourse: DemoCourse | null;
    certificatesCount: number;
}>();

const page = usePage();
const firstName = computed(() => page.props.auth.user.name.split(' ')[0]);

const documentsCount = computed(() =>
    props.courses.reduce((sum, course) => sum + course.documentsCount, 0),
);

const featuredCourses = computed(() =>
    props.courses
        .filter((course) => course.slug !== props.continueCourse?.slug)
        .slice(0, 2),
);

const stats = computed(() => [
    {
        label: 'Cursos inscritos',
        value: props.courses.length,
        icon: GraduationCap,
        href: coursesIndex(),
        tone: 'bg-indigo-100 text-brand-dark',
    },
    {
        label: 'Documentos',
        value: documentsCount.value,
        icon: BookOpen,
        href: documentation(),
        tone: 'bg-emerald-100 text-emerald-900',
    },
    {
        label: 'Certificados',
        value: props.certificatesCount,
        icon: Award,
        href: certificates(),
        tone: 'bg-pink-100 text-pink-700',
    },
]);

const shortcuts = [
    {
        label: 'Calcular costos',
        icon: Calculator,
        href: calculator(),
        tone: 'bg-brand-sand/60 text-amber-950',
    },
    {
        label: 'Calculadora DTF',
        icon: Shirt,
        href: calculator({ query: { tool: 'dtf' } }),
        tone: 'bg-violet-200 text-brand-dark',
    },
    {
        label: 'Tabla de temperaturas',
        icon: Thermometer,
        href: temperatures(),
        tone: 'bg-red-200 text-red-800',
    },
];
</script>

<template>
    <Head title="Inicio" />

    <section class="flex items-center gap-4 lg:-mt-20 lg:-mb-2 lg:pr-80">
        <img
            src="/images/brand/koli.webp"
            alt="Koli, el colibrí de la academia"
            class="size-24 shrink-0 object-contain sm:size-32"
        />
        <div class="min-w-0">
            <h1
                class="text-3xl font-bold tracking-tight sm:text-4xl xl:text-5xl"
                :style="{ fontFamily: `'Playfair Display', Georgia, serif` }"
            >
                ¡Hola, {{ firstName }}!
            </h1>
            <p class="mt-1 sm:text-lg">Soy Koli. ¿Seguimos aprendiendo?</p>
        </div>
    </section>

    <section
        v-if="continueCourse"
        class="relative isolate overflow-hidden rounded-2xl bg-brand-sand"
    >
        <div
            v-if="continueCourse.coverImage"
            class="absolute inset-y-0 right-0 -z-10 hidden w-3/4 sm:block"
        >
            <img
                :src="continueCourse.coverImage"
                alt=""
                class="size-full object-cover object-[right_60%]"
            />
            <div
                class="absolute inset-0 bg-linear-to-r from-brand-sand to-transparent to-45%"
            />
        </div>
        <CourseCover
            :name="continueCourse.name"
            :category="continueCourse.category"
            :tone="continueCourse.coverTone"
            :image="continueCourse.coverImage"
            class="aspect-auto h-44"
            :class="
                continueCourse.coverImage
                    ? 'sm:hidden'
                    : 'sm:absolute sm:inset-y-0 sm:right-0 sm:h-full sm:w-2/5'
            "
        />
        <div class="p-5 sm:w-1/2 sm:px-8 sm:py-6 sm:pr-2">
            <h2 class="text-2xl font-bold tracking-tight xl:text-3xl">
                {{ continueCourse.name }}
            </h2>
            <p class="mt-1 line-clamp-3 xl:text-lg">
                {{ continueCourse.description }}
            </p>
            <Button size="lg" class="mt-5 h-12 px-8 text-base" as-child>
                <Link :href="showCourse(continueCourse.slug)">
                    <BookOpen />
                    Ver curso
                </Link>
            </Button>
        </div>
    </section>

    <section v-else class="rounded-2xl bg-brand-sand p-6 sm:p-8">
        <h2 class="text-2xl font-bold tracking-tight">
            Todavía no tenés cursos asignados
        </h2>
        <p class="mt-1">
            Cuando la academia te agregue a un curso, lo vas a ver aquí con toda
            su documentación.
        </p>
    </section>

    <section class="grid gap-4 sm:grid-cols-3" aria-label="Resumen">
        <Link
            v-for="stat in stats"
            :key="stat.label"
            :href="stat.href"
            class="flex items-center gap-4 rounded-2xl bg-card p-4 shadow-md shadow-brand-dark/5 transition-shadow outline-none hover:shadow-lg focus-visible:ring-2 focus-visible:ring-ring xl:gap-6 xl:px-7"
        >
            <span
                class="flex size-14 shrink-0 items-center justify-center rounded-xl"
                :class="stat.tone"
            >
                <component
                    :is="stat.icon"
                    class="size-8"
                    :stroke-width="1.75"
                />
            </span>
            <span>
                <span class="block text-3xl font-bold tabular-nums">
                    {{ stat.value }}
                </span>
                <span class="block text-sm xl:text-base">
                    {{ stat.label }}
                </span>
            </span>
        </Link>
    </section>

    <div class="grid gap-6 xl:grid-cols-3">
        <section class="xl:col-span-2">
            <div class="mb-2 flex items-baseline justify-between gap-3">
                <h2 class="text-2xl font-bold tracking-tight">Mis cursos</h2>
                <Link
                    :href="coursesIndex()"
                    class="rounded text-sm font-medium underline-offset-4 hover:underline"
                >
                    Ver todos
                </Link>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <Link
                    v-for="course in featuredCourses"
                    :key="course.slug"
                    :href="showCourse(course.slug)"
                    class="group relative overflow-hidden rounded-2xl shadow-md shadow-brand-dark/5 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <CourseCover
                        :name="course.name"
                        :category="course.category"
                        :tone="course.coverTone"
                        :image="course.coverImage"
                        class="aspect-[2/1]"
                    />
                    <span
                        class="absolute inset-x-3 bottom-3 flex items-center justify-between gap-3 rounded-xl bg-background px-4 py-2.5 leading-tight font-bold"
                    >
                        <span>{{ course.name }}</span>
                        <ArrowRight
                            class="size-5 shrink-0 transition-transform group-hover:translate-x-0.5"
                        />
                    </span>
                </Link>
            </div>
        </section>

        <section>
            <h2 class="mb-2 text-2xl font-bold tracking-tight">
                Accesos rápidos
            </h2>
            <div class="grid gap-3">
                <Link
                    v-for="shortcut in shortcuts"
                    :key="shortcut.label"
                    :href="shortcut.href"
                    class="group flex items-center gap-4 rounded-xl bg-card px-4 py-2 font-semibold shadow-md shadow-brand-dark/5 transition-shadow outline-none hover:shadow-lg focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <span
                        class="flex size-11 shrink-0 items-center justify-center rounded-lg"
                        :class="shortcut.tone"
                    >
                        <component
                            :is="shortcut.icon"
                            class="size-6"
                            :stroke-width="1.75"
                        />
                    </span>
                    <span class="flex-1">{{ shortcut.label }}</span>
                    <ArrowRight
                        class="size-5 transition-transform group-hover:translate-x-0.5"
                    />
                </Link>
            </div>
        </section>
    </div>
</template>
