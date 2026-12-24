<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import type { LucideIcon } from '@lucide/vue';
import {
    ArrowRight,
    Award,
    BookOpen,
    Calculator,
    FilePlus2,
    FileText,
    GraduationCap,
    Package,
    Truck,
    UserPlus,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import DemoAvatar from '@/components/navigation/DemoAvatar.vue';
import PageHeader from '@/components/navigation/PageHeader.vue';
import CourseCover from '@/components/shared/CourseCover.vue';
import StatCard from '@/components/shared/StatCard.vue';
import StatusBadge from '@/components/shared/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { formatDateTime, formatNumber } from '@/lib/formatters';
import { calculator, dashboard } from '@/routes/admin';
import { index as certificatesIndex } from '@/routes/admin/certificates';
import {
    index as coursesIndex,
    show as showCourse,
} from '@/routes/admin/courses';
import { index as documentsIndex } from '@/routes/admin/documents';
import { index as materialsIndex } from '@/routes/admin/materials';
import { index as providersIndex } from '@/routes/admin/providers';
import { index as usersIndex } from '@/routes/admin/users';
import type {
    ActivityType,
    DashboardStats,
    DemoActivity,
    DemoCourse,
} from '@/types';
import type { RouteDefinition } from '@/wayfinder';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
    },
});

const props = defineProps<{
    stats: DashboardStats;
    activity: DemoActivity[];
    courses: DemoCourse[];
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const firstName = computed(() => user.value.name.split(' ')[0]);

const today = new Intl.DateTimeFormat('es-NI', {
    weekday: 'long',
    timeZone: 'America/Managua',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
}).format(new Date());

const activityIcons: Record<ActivityType, { icon: LucideIcon; class: string }> =
    {
        user: { icon: UserPlus, class: 'bg-accent text-primary' },
        document: { icon: FileText, class: 'bg-success-soft text-success' },
        course: { icon: BookOpen, class: 'bg-warning-soft text-warning' },
        certificate: { icon: Award, class: 'bg-violet-50 text-violet-600' },
    };

const topCourses = computed(() =>
    [...props.courses]
        .sort(
            (first, second) =>
                (second.studentsCount ?? 0) - (first.studentsCount ?? 0),
        )
        .slice(0, 4),
);

const maxStudents = computed(() =>
    Math.max(1, ...props.courses.map((course) => course.studentsCount ?? 0)),
);

const shortcuts: {
    title: string;
    description: string;
    icon: LucideIcon;
    href: RouteDefinition<'get'>;
}[] = [
    {
        title: 'Usuarios',
        description: 'Alumnos y administradores',
        icon: Users,
        href: usersIndex(),
    },
    {
        title: 'Cursos',
        description: 'Programas y contenidos',
        icon: GraduationCap,
        href: coursesIndex(),
    },
    {
        title: 'Documentación',
        description: 'Guías, manuales y plantillas',
        icon: FileText,
        href: documentsIndex(),
    },
    {
        title: 'Certificados',
        description: 'Emisión y seguimiento',
        icon: Award,
        href: certificatesIndex(),
    },
    {
        title: 'Materiales',
        description: 'Catálogo de referencia',
        icon: Package,
        href: materialsIndex(),
    },
    {
        title: 'Proveedores',
        description: 'Directorio de contactos',
        icon: Truck,
        href: providersIndex(),
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <PageHeader
        :title="`Hola, ${firstName}`"
        description="Este es el resumen de la actividad de Academia Colibrí."
    >
        <template #eyebrow>
            <p class="text-sm font-medium text-primary first-letter:uppercase">
                {{ today }}
            </p>
        </template>
        <template #actions>
            <Button variant="outline" as-child>
                <Link :href="documentsIndex()">
                    <FilePlus2 />
                    Subir documento
                </Link>
            </Button>
            <Button as-child>
                <Link :href="calculator()">
                    <Calculator />
                    Abrir calculadora
                </Link>
            </Button>
        </template>
    </PageHeader>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
            title="Alumnos"
            :value="formatNumber(stats.students)"
            :icon="Users"
            :description="`${stats.activeStudents} con cuenta activa`"
        />
        <StatCard
            title="Cursos"
            :value="formatNumber(stats.courses)"
            :icon="GraduationCap"
            :description="`${stats.publishedCourses} publicados`"
        />
        <StatCard
            title="Documentos"
            :value="formatNumber(stats.documents)"
            :icon="FileText"
            :description="`${stats.publishedDocuments} visibles para alumnos`"
        />
        <StatCard
            title="Proveedores"
            :value="formatNumber(stats.providers)"
            :icon="Truck"
            :description="`${stats.materials} materiales en catálogo`"
        />
    </div>

    <div class="grid gap-6 lg:grid-cols-5">
        <Card class="lg:col-span-3">
            <CardHeader>
                <CardTitle>Actividad reciente</CardTitle>
                <CardDescription>
                    Últimos movimientos registrados en la plataforma.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <ol class="relative space-y-5">
                    <li
                        v-for="item in activity"
                        :key="item.id"
                        class="flex gap-3"
                    >
                        <span
                            :class="[
                                'flex size-9 shrink-0 items-center justify-center rounded-lg',
                                activityIcons[item.type].class,
                            ]"
                        >
                            <component
                                :is="activityIcons[item.type].icon"
                                class="size-4"
                            />
                        </span>
                        <div class="min-w-0 flex-1">
                            <div
                                class="flex flex-wrap items-baseline justify-between gap-x-3"
                            >
                                <p class="text-sm font-medium text-foreground">
                                    {{ item.title }}
                                </p>
                                <time
                                    :datetime="item.occurredAt"
                                    class="text-xs text-muted-foreground tabular-nums"
                                >
                                    {{ formatDateTime(item.occurredAt) }}
                                </time>
                            </div>
                            <p class="text-sm text-muted-foreground">
                                {{ item.description }}
                            </p>
                        </div>
                    </li>
                </ol>
            </CardContent>
        </Card>

        <Card class="lg:col-span-2">
            <CardHeader>
                <CardTitle>Cursos con más alumnos</CardTitle>
                <CardDescription>Inscripciones por curso.</CardDescription>
            </CardHeader>
            <CardContent class="space-y-4">
                <Link
                    v-for="course in topCourses"
                    :key="course.slug"
                    :href="showCourse(course.slug)"
                    class="group flex items-center gap-3 rounded-lg outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <CourseCover
                        :name="course.name"
                        :category="course.category"
                        :tone="course.coverTone"
                        compact
                        class="size-10 shrink-0"
                    />
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <p
                                class="truncate text-sm font-medium text-foreground group-hover:text-primary"
                            >
                                {{ course.name }}
                            </p>
                            <span
                                class="shrink-0 text-xs font-medium text-muted-foreground tabular-nums"
                            >
                                {{ course.studentsCount }}
                            </span>
                        </div>
                        <div
                            class="h-1.5 overflow-hidden rounded-full bg-muted"
                        >
                            <div
                                class="h-full rounded-full bg-primary"
                                :style="{
                                    width: `${((course.studentsCount ?? 0) / maxStudents) * 100}%`,
                                }"
                            />
                        </div>
                    </div>
                </Link>
                <div class="flex items-center justify-between border-t pt-4">
                    <StatusBadge
                        status="draft"
                        :label="`${stats.courses - stats.publishedCourses} en borrador`"
                    />
                    <Button variant="link" size="sm" class="px-0" as-child>
                        <Link :href="coursesIndex()">
                            Ver todos
                            <ArrowRight />
                        </Link>
                    </Button>
                </div>
            </CardContent>
        </Card>
    </div>

    <section class="space-y-3">
        <h2 class="text-base font-semibold text-foreground">Accesos rápidos</h2>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <Link
                v-for="shortcut in shortcuts"
                :key="shortcut.title"
                :href="shortcut.href"
                class="group flex items-center gap-3 rounded-xl border bg-card p-4 shadow-xs transition-colors hover:border-primary/40 hover:bg-accent/40 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
            >
                <span
                    class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent text-primary"
                >
                    <component :is="shortcut.icon" class="size-5" />
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-foreground">
                        {{ shortcut.title }}
                    </p>
                    <p class="truncate text-xs text-muted-foreground">
                        {{ shortcut.description }}
                    </p>
                </div>
                <ArrowRight
                    class="size-4 text-muted-foreground transition-transform group-hover:translate-x-0.5 group-hover:text-primary"
                />
            </Link>
        </div>
    </section>

    <div
        class="flex flex-col items-start gap-4 rounded-xl border bg-brand-dark p-5 text-white sm:flex-row sm:items-center"
    >
        <DemoAvatar :name="user.name" class="size-11 bg-white/10" />
        <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold">{{ user.name }}</p>
            <p class="text-sm text-blue-100/80">
                {{
                    [user.job_title, page.props.auth.roleLabel]
                        .filter(Boolean)
                        .join(' · ')
                }}
            </p>
        </div>
        <Button variant="secondary" as-child>
            <Link :href="usersIndex()">
                <UserPlus />
                Gestionar usuarios
            </Link>
        </Button>
    </div>
</template>
