import { usePage } from '@inertiajs/vue3';
import {
    Award,
    BookOpen,
    Calculator,
    FileText,
    GraduationCap,
    House,
    LayoutDashboard,
    Package,
    Settings,
    ShieldCheck,
    Truck,
    UserRound,
    Users,
} from '@lucide/vue';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';
import {
    calculator as adminCalculator,
    dashboard as adminDashboard,
    profile as adminProfile,
    settings as adminSettings,
} from '@/routes/admin';
import { index as adminCertificates } from '@/routes/admin/certificates';
import { index as adminCourses } from '@/routes/admin/courses';
import { index as adminDocuments } from '@/routes/admin/documents';
import { index as adminMaterials } from '@/routes/admin/materials';
import { index as adminProviders } from '@/routes/admin/providers';
import { index as adminRoles } from '@/routes/admin/roles';
import { index as adminUsers } from '@/routes/admin/users';
import {
    calculator as studentCalculator,
    certificates as studentCertificates,
    dashboard as studentDashboard,
    documentation as studentDocumentation,
    materials as studentMaterials,
    profile as studentProfile,
    providers as studentProviders,
} from '@/routes/student';
import { index as studentCourses } from '@/routes/student/courses';
import type { NavGroup, NavItem } from '@/types';

export type UseNavigationReturn = {
    adminGroups: ComputedRef<NavGroup[]>;
    studentItems: NavItem[];
    studentMobileItems: NavItem[];
};

const studentItems: NavItem[] = [
    { title: 'Inicio', href: studentDashboard(), icon: House },
    { title: 'Mis cursos', href: studentCourses(), icon: GraduationCap },
    { title: 'Biblioteca', href: studentDocumentation(), icon: BookOpen },
    { title: 'Certificados', href: studentCertificates(), icon: Award },
    { title: 'Calculadoras', href: studentCalculator(), icon: Calculator },
    { title: 'Materiales', href: studentMaterials(), icon: Package },
    { title: 'Proveedores', href: studentProviders(), icon: Truck },
    { title: 'Mi perfil', href: studentProfile(), icon: UserRound },
];

const studentMobileTitles = [
    'Inicio',
    'Mis cursos',
    'Biblioteca',
    'Calculadoras',
];

/**
 * Navigation menus of the admin panel and the student portal.
 *
 * The "Roles y permisos" entry is only shown to the Super Admin. Hiding it is
 * visual: access to each area is enforced by the server.
 */
export function useNavigation(): UseNavigationReturn {
    const page = usePage();

    const adminGroups = computed<NavGroup[]>(() => {
        const isSuperAdmin = page.props.auth.user?.role === 'super-admin';

        const administrationItems: NavItem[] = [
            { title: 'Usuarios', href: adminUsers(), icon: Users },
        ];

        if (isSuperAdmin) {
            administrationItems.push({
                title: 'Roles y permisos',
                href: adminRoles(),
                icon: ShieldCheck,
            });
        }

        return [
            {
                label: 'General',
                items: [
                    {
                        title: 'Dashboard',
                        href: adminDashboard(),
                        icon: LayoutDashboard,
                    },
                ],
            },
            { label: 'Administración', items: administrationItems },
            {
                label: 'Academia',
                items: [
                    {
                        title: 'Cursos',
                        href: adminCourses(),
                        icon: GraduationCap,
                    },
                    {
                        title: 'Documentación',
                        href: adminDocuments(),
                        icon: FileText,
                    },
                    {
                        title: 'Certificados',
                        href: adminCertificates(),
                        icon: Award,
                    },
                ],
            },
            {
                label: 'Herramientas',
                items: [
                    {
                        title: 'Calculadora de costos',
                        href: adminCalculator(),
                        icon: Calculator,
                    },
                    {
                        title: 'Materiales',
                        href: adminMaterials(),
                        icon: Package,
                    },
                    {
                        title: 'Proveedores',
                        href: adminProviders(),
                        icon: Truck,
                    },
                ],
            },
            {
                label: 'Sistema',
                items: [
                    {
                        title: 'Configuración',
                        href: adminSettings(),
                        icon: Settings,
                    },
                    {
                        title: 'Perfil',
                        href: adminProfile(),
                        icon: UserRound,
                    },
                ],
            },
        ];
    });

    return {
        adminGroups,
        studentItems,
        studentMobileItems: studentItems.filter((item) =>
            studentMobileTitles.includes(item.title),
        ),
    };
}
