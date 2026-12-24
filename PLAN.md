# PLAN — Academia Colibrí · Prototipo visual navegable

> Representación visual avanzada del futuro MVP. **No es el MVP definitivo**: sin CRUD real, sin migraciones de negocio, sin autorización definitiva, sin persistencia de presupuestos ni procesamiento de archivos.

Este documento adapta el prompt maestro original al proyecto real (inspeccionado el 2026-12-10) y lo convierte en un plan ejecutable por fases con criterios de verificación.

---

## 0. Estado real del proyecto (punto de partida)

| Área        | Instalado                                                                                                                                                          | Implicación para el plan                                                                                                                                          |
| ----------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Laravel     | `laravel/framework` v13.46, PHP 8.3                                                                                                                                | OK, se respeta.                                                                                                                                                   |
| Inertia     | `inertia-laravel` v3.8 + `@inertiajs/vue3` ^3 + `@inertiajs/vite`                                                                                                  | Usar APIs de Inertia v3 (sin axios, `useHttp`, `setLayoutProps`, etc.).                                                                                           |
| Vue         | 3.5 + TypeScript + `vue-tsc`                                                                                                                                       | Todo en TS (`<script setup lang="ts">`).                                                                                                                          |
| Tailwind    | v4 (`@tailwindcss/vite`), tema por variables CSS en `resources/css/app.css`                                                                                        | La paleta se define en variables (`--primary`, `--sidebar`…), no en `tailwind.config`.                                                                            |
| UI kit      | shadcn-vue sobre `reka-ui` en `resources/js/components/ui/*` (button, card, dialog, dropdown-menu, input, select, sheet, sidebar, badge, avatar, tooltip, sonner…) | **Reutilizar**; no crear `Button.vue`/`Modal.vue` propios. Solo añadir los que faltan (table, textarea, tabs, switch, progress) siguiendo el mismo patrón shadcn. |
| Iconos      | `@lucide/vue` ^1.17                                                                                                                                                | Ya disponible. No instalar nada.                                                                                                                                  |
| Rutas front | Wayfinder (`@/routes`, `@/actions`)                                                                                                                                | Enlaces con funciones Wayfinder, nunca URLs a mano.                                                                                                               |
| Auth        | Fortify v1.45 (registra `/login`, `/forgot-password`, 2FA…) con vista `pages/auth/Login.vue`                                                                       | `/login` ya existe: se **rediseña** la página, no se crea otra ruta.                                                                                              |
| Roles       | **Spatie Laravel Permission NO está instalado**                                                                                                                    | Solo referencia conceptual. No se instala sin aprobación; los roles se representan con datos de demo.                                                             |
| BD          | MySQL vía Sail (`DB_HOST=mysql`, BD `academik`)                                                                                                                    | El prototipo no requiere tablas nuevas.                                                                                                                           |
| Tests       | Pest 4                                                                                                                                                             | Smoke tests de rutas del prototipo.                                                                                                                               |
| Build       | `vite-plus` (`npm run build`, `npm run check`, `npm run types:check`)                                                                                              | Verificación obligatoria al cerrar cada fase.                                                                                                                     |
| `.ai/rules` | No existe                                                                                                                                                          | Se siguen `AGENTS.md` y las skills de `.agents/skills`.                                                                                                           |

Convenciones detectadas que **mandan sobre la estructura sugerida en el prompt original**:

- Directorios en minúsculas, archivos Vue en PascalCase: `pages/auth/Login.vue`, `layouts/app/AppSidebarLayout.vue`, `components/ui/button/Button.vue`.
- Los layouts se asignan en `resources/js/app.ts` mediante el resolver `layout: (name) => …` según el prefijo de la página.
- Composables en `resources/js/composables/useX.ts`; tipos en `resources/js/types/*.ts`.

---

## 1. Decisiones de adaptación

1. **Login** — Se reestiliza `pages/auth/Login.vue` (Fortify) con la identidad Colibrí y se añade un panel _"Entrar a la demostración"_ con tres opciones (Super Admin, Admin, Alumno). Cada opción hace `POST /demo/{experience}` → guarda la experiencia en sesión → redirige a `/admin/dashboard` o `/student/dashboard`. El formulario real de Fortify sigue funcionando (no se elimina funcionalidad existente).
2. **Rutas del prototipo sin middleware `auth`** — `/admin/*` y `/student/*` son públicas para que la demo se recorra sin cuentas. La experiencia elegida solo cambia navegación/datos visuales.
3. **Roles** — Enum PHP `App\Enums\DemoExperience` (`SuperAdmin`, `Admin`, `Student`) y matriz de permisos estática. Sin Spatie, sin policies.
4. **Datos de demostración** — En clases dedicadas `app/Support/Demo/*Data.php` (creadas con `php artisan make:class`), devueltas como props por controladores. Ningún componente Vue contiene listas grandes hardcodeadas.
5. **Imágenes** (portadas de cursos, materiales) — Ilustraciones SVG locales en `public/images/demo/` o portadas generadas (color + icono Lucide). Sin URLs externas.
6. **Nombre de la app** — `APP_NAME="Academia Colibrí"` en `.env` (alimenta `VITE_APP_NAME` y el `<title>`).
7. **Modo oscuro** — El kit ya trae apariencia claro/oscuro. La paleta se define para claro y se ajusta una variante oscura coherente; la demo se presenta en claro.
8. **Rutas existentes** — `/`, `/dashboard` y `/settings/*` del starter kit se conservan. `Welcome.vue` puede rebrandearse y enlazar al login.

---

## 2. Identidad visual (tokens)

Mapear en `resources/css/app.css` (`:root`):

| Token                   | Valor                               | Uso                                     |
| ----------------------- | ----------------------------------- | --------------------------------------- |
| `--primary`             | `#2563EB`                           | Botones primarios, activos, enlaces     |
| azul oscuro             | `#1E3A8A`                           | Sidebar admin / cabeceras / certificado |
| `--accent` / azul claro | `#EFF6FF`                           | Fondos de ítem activo, chips            |
| `--background`          | `#F8FAFC`                           | Fondo general                           |
| `--card` / `--popover`  | `#FFFFFF`                           | Superficies                             |
| `--foreground`          | `#0F172A`                           | Texto principal                         |
| `--muted-foreground`    | `#64748B`                           | Texto secundario                        |
| `--border` / `--input`  | `#E2E8F0`                           | Bordes                                  |
| éxito / advertencia     | `emerald-*` / `amber-*` de Tailwind | Badges de estado                        |

Estilo: Modern SaaS. Radios suaves (`--radius: 0.75rem`), sombras discretas (`shadow-sm`), espacios generosos, sin emojis, sin gradientes excesivos. Tipografía: mantener `Instrument Sans` (ya cargada) o sustituir por _Inter_ solo si ya está disponible sin dependencia nueva.

Isotipo: componente `AppLogoIcon.vue` / `AppLogo.vue` existentes, reescritos con un colibrí geométrico SVG + "Academia Colibrí".

---

## 3. Arquitectura objetivo

### 3.1 Backend

```
app/
├── Enums/DemoExperience.php                    # SuperAdmin | Admin | Student (+ label, homeRoute)
├── Http/Controllers/
│   ├── DemoExperienceController.php            # POST /demo/{experience} → sesión + redirect
│   ├── Admin/
│   │   ├── DashboardController.php
│   │   ├── UserController.php
│   │   ├── RoleController.php
│   │   ├── CourseController.php                # index + show
│   │   ├── DocumentController.php
│   │   ├── CertificateController.php
│   │   ├── CalculatorController.php
│   │   ├── MaterialController.php
│   │   ├── ProviderController.php              # index + show
│   │   └── SettingsController.php
│   └── Student/
│       ├── DashboardController.php
│       ├── CourseController.php                # index + show
│       ├── DocumentationController.php
│       ├── CertificateController.php
│       ├── CalculatorController.php
│       ├── MaterialController.php
│       ├── ProviderController.php
│       └── ProfileController.php
├── Http/Middleware/HandleInertiaRequests.php   # compartir `demo.experience` y `demo.user`
└── Support/Demo/
    ├── DemoUsers.php
    ├── DemoCourses.php
    ├── DemoDocuments.php
    ├── DemoCertificates.php
    ├── DemoMaterials.php
    ├── DemoProviders.php
    ├── DemoRoles.php                           # matriz módulo × rol
    └── DemoActivity.php
```

Rutas en un archivo nuevo `routes/prototype.php` (incluido desde `routes/web.php`), todas con nombre:

| Método | URI                           | Nombre                     | Página Inertia             |
| ------ | ----------------------------- | -------------------------- | -------------------------- |
| POST   | `/demo/{experience}`          | `demo.enter`               | — (redirect)               |
| GET    | `/admin/dashboard`            | `admin.dashboard`          | `admin/Dashboard`          |
| GET    | `/admin/users`                | `admin.users.index`        | `admin/users/Index`        |
| GET    | `/admin/roles`                | `admin.roles.index`        | `admin/roles/Index`        |
| GET    | `/admin/courses`              | `admin.courses.index`      | `admin/courses/Index`      |
| GET    | `/admin/courses/{course}`     | `admin.courses.show`       | `admin/courses/Show`       |
| GET    | `/admin/documents`            | `admin.documents.index`    | `admin/documents/Index`    |
| GET    | `/admin/certificates`         | `admin.certificates.index` | `admin/certificates/Index` |
| GET    | `/admin/calculator`           | `admin.calculator`         | `admin/Calculator`         |
| GET    | `/admin/materials`            | `admin.materials.index`    | `admin/materials/Index`    |
| GET    | `/admin/providers`            | `admin.providers.index`    | `admin/providers/Index`    |
| GET    | `/admin/providers/{provider}` | `admin.providers.show`     | `admin/providers/Show`     |
| GET    | `/admin/settings`             | `admin.settings`           | `admin/Settings`           |
| GET    | `/admin/profile`              | `admin.profile`            | `admin/Profile`            |
| GET    | `/student/dashboard`          | `student.dashboard`        | `student/Dashboard`        |
| GET    | `/student/courses`            | `student.courses.index`    | `student/courses/Index`    |
| GET    | `/student/courses/{course}`   | `student.courses.show`     | `student/courses/Show`     |
| GET    | `/student/documentation`      | `student.documentation`    | `student/Documentation`    |
| GET    | `/student/certificates`       | `student.certificates`     | `student/Certificates`     |
| GET    | `/student/calculator`         | `student.calculator`       | `student/Calculator`       |
| GET    | `/student/materials`          | `student.materials`        | `student/Materials`        |
| GET    | `/student/providers`          | `student.providers`        | `student/Providers`        |
| GET    | `/student/profile`            | `student.profile`          | `student/Profile`          |

`{course}` / `{provider}` se resuelven por slug contra los datos de demo (`abort(404)` si no existe).

### 3.2 Frontend

```
resources/js/
├── app.ts                                  # resolver: 'admin/' → AdminLayout, 'student/' → StudentLayout
├── layouts/
│   ├── AdminLayout.vue                     # usa components/ui/sidebar (colapsable + Sheet en móvil)
│   └── StudentLayout.vue                   # topbar + nav lateral ligera, bottom-nav en móvil
├── components/
│   ├── ui/                                 # shadcn existente + table/, textarea/, tabs/, switch/, progress/
│   ├── navigation/
│   │   ├── AdminSidebar.vue
│   │   ├── StudentNavigation.vue
│   │   ├── PageHeader.vue                  # título, descripción, acciones, breadcrumbs
│   │   └── DemoBanner.vue                  # aviso discreto "Prototipo de demostración"
│   ├── shared/
│   │   ├── StatCard.vue
│   │   ├── StatusBadge.vue                 # activo/inactivo, publicado/borrador, emitido/pendiente
│   │   ├── SearchInput.vue
│   │   ├── FilterSelect.vue
│   │   ├── DataTable.vue                   # cabeceras, slots por celda, paginación visual, estado vacío
│   │   ├── EmptyState.vue
│   │   ├── FileTypeIcon.vue                # PDF, DOCX, XLSX, PPTX, video, imagen
│   │   ├── CourseCover.vue
│   │   ├── CertificatePreview.vue
│   │   └── FileDropzone.vue
│   ├── admin/                              # modales específicos: UserFormDialog, DocumentUploadDialog, ProviderFormDialog, CourseFormDialog
│   └── calculator/
│       ├── CalculatorForm.vue              # datos generales
│       ├── CalculatorItems.vue             # tabla editable de conceptos
│       ├── CalculatorExtras.vue            # mano de obra, adicionales, margen %
│       └── CalculatorSummary.vue           # subtotal, adicionales, margen, total
├── composables/
│   ├── useCalculator.ts                    # estado reactivo + cálculos (puro, tipado)
│   ├── useTableFilters.ts                  # búsqueda + filtros + paginación en cliente
│   └── useNavigation.ts                    # definición de menús admin/alumno según experiencia
├── pages/
│   ├── auth/Login.vue                      # rediseñado
│   ├── admin/…                             # según tabla de rutas
│   └── student/…
└── types/
    ├── demo.ts                             # User, Course, Document, Certificate, Material, Provider, Role…
    └── calculator.ts
```

La calculadora del alumno reutiliza `components/calculator/*` con prop `variant="simple"` (oculta margen/observaciones avanzadas).

---

## 4. Plan de ejecución por fases

Cada fase termina con: `npm run types:check`, `npm run build`, `vendor/bin/pint --dirty --format agent` (si hubo PHP) y los tests afectados en verde.

### Fase 1 — Fundaciones

- [x] `APP_NAME="Academia Colibrí"` en `.env`.
- [x] Paleta en `resources/css/app.css` (claro + oscuro).
- [x] `AppLogo.vue` / `AppLogoIcon.vue` con isotipo Colibrí.
- [x] Componentes shadcn faltantes: `table`, `textarea`, `tabs`, `switch`, `progress`.
- [x] `types/demo.ts`, `types/calculator.ts`.
- [x] Enum `DemoExperience` + `DemoExperienceController` + compartir `demo` en `HandleInertiaRequests`.
- [x] `routes/prototype.php` con todas las rutas (inicialmente apuntando a páginas mínimas) + `php artisan wayfinder:generate`.
- [x] Test: todas las rutas del prototipo responden 200 con el componente correcto (dataset Pest); `POST /demo/{experience}` guarda sesión y redirige; experiencia inválida → 404.

### Fase 2 — Layouts y navegación

- [x] `AdminLayout` + `AdminSidebar`: grupos (General, Administración, Academia, Herramientas, Sistema), iconos Lucide, activo, usuario, contraer, `Sheet` móvil.
- [x] `StudentLayout` + `StudentNavigation`: más ligero y amigable, nav inferior en móvil.
- [x] `PageHeader`, `DemoBanner`, selector de experiencia en el menú de usuario (volver al login / cambiar de rol).
- [x] Resolver de layouts en `app.ts`.

### Fase 3 — Login

- [x] Rediseño split-screen de `auth/Login.vue` (marca + mensaje a la izquierda, formulario a la derecha; una columna en móvil).
- [x] Email, contraseña, recordar sesión, "¿Olvidaste tu contraseña?", botón principal.
- [x] Panel de demo con las tres experiencias → `demo.enter`.
- [x] Verificar que el login real de Fortify sigue pasando sus tests (`tests/Feature/Auth`).

### Fase 4 — Componentes compartidos

- [x] `StatCard`, `StatusBadge`, `SearchInput`, `FilterSelect`, `DataTable`, `EmptyState`, `FileTypeIcon`, `CourseCover`, `CertificatePreview`, `FileDropzone`.
- [x] `useTableFilters`.

### Fase 5 — Datos de demostración

- [x] Clases `app/Support/Demo/*` con datos coherentes y cruzados (los cursos que referencian documentos existen; los materiales apuntan a proveedores reales del directorio; los certificados a alumnos y cursos existentes).
- [x] Volumen orientativo: 24 usuarios, 6 cursos, 30 documentos, 15 certificados, 20 materiales, 10 proveedores.

### Fase 6 — Panel administrativo

- [x] **Dashboard**: bienvenida + fecha, acciones rápidas, avatar, 4 StatCards, actividad reciente, accesos rápidos, gráfico simple (inscripciones/mes en SVG ligero, solo si aporta).
- [x] **Usuarios**: tabla (nombre, correo, rol, estado, fecha, acciones), búsqueda, filtros por rol/estado, paginación visual, modales crear/editar con validación visual, toast de confirmación.
- [x] **Roles**: tarjetas SUPER ADMIN / ADMIN / USER con descripción y nº de usuarios + matriz de permisos por módulo (ver/crear/editar/eliminar) en solo lectura con aviso "autorización no implementada".
- [x] **Cursos**: grid de tarjetas (portada, nombre, descripción, estado, nº documentos), botón agregar (modal), vista detalle.
- [x] **Documentación**: tabla (nombre, categoría, curso, tipo, actualización, estado, acciones), modal de carga con selectores, dropzone y vista previa conceptual.
- [x] **Certificados**: listado + vista previa de certificado (diseño Colibrí).
- [x] **Calculadora** → Fase 7.
- [x] **Materiales**: catálogo tarjetas/tabla conmutables, filtros (categoría, disponibilidad, proveedor).
- [x] **Proveedores**: tabla, búsqueda, filtros, detalle, modal de creación.
- [x] **Configuración**: pestañas General / Identidad visual / Plataforma / Preferencias.
- [x] **Perfil** admin.

### Fase 7 — Calculadora de costos (módulo estrella)

- [x] `useCalculator.ts`: conceptos (descripción, material, cantidad, unidad, costo unitario, total), mano de obra, costos adicionales, margen % configurable; `subtotal`, `extras`, `marginAmount`, `total` como `computed`.
- [x] Agregar/eliminar conceptos, editar cantidades y precios, recálculo automático, autocompletar costo unitario al elegir un material del catálogo de demo.
- [x] Resumen visual (desglose + barra proporcional).
- [x] Selector de moneda **USD / NIO** en la calculadora (por defecto NIO, configurable). Formato con `Intl.NumberFormat('es-NI', { style: 'currency', currency })` → `US$1,250.00` / `C$45,980.00`. Monedas soportadas definidas en un tipo `Currency = 'USD' | 'NIO'` en `types/calculator.ts`.
- [x] Tipo de cambio de referencia **demostrativo** (constante en los datos de demo, editable en el formulario) para mostrar el total equivalente en la otra moneda. Sin conversión real ni consulta a APIs externas.
- [x] Precios de referencia de materiales en los datos de demo expresados en NIO; se convierten en cliente al cambiar a USD.
- [x] Configuración (admin): moneda predeterminada de la plataforma (USD / NIO) como preferencia visual.
- [x] Aviso visible: _"Cálculos demostrativos. Las fórmulas comerciales definitivas serán configurables."_
- [x] Acciones demostrativas: "Guardar borrador" / "Exportar PDF" → toast informativo (sin persistencia).
- [x] Variante simplificada para el alumno.

### Fase 8 — Portal del alumno

- [x] Dashboard, Mis cursos (+ detalle con progreso ilustrativo), Documentación (biblioteca por categorías, buscador, filtros, tarjetas con icono por formato, vista previa), Certificados (estado, fecha, vista previa, descarga demostrativa), Calculadora, Materiales, Proveedores, Perfil.

### Fase 9 — Pulido y verificación final

- [x] Revisión responsive (móvil 375px, tablet 768px, desktop 1280px+).
- [x] Estados vacíos en búsquedas sin resultados.
- [x] Ningún enlace interno roto (todas las rutas vía Wayfinder) y ningún botón sin comportamiento.
- [x] Consola del navegador sin errores (`browser-logs` de Boost).
- [x] `npm run check`, `npm run types:check`, `npm run build`, `php artisan test --compact`, `vendor/bin/pint --dirty --format agent`.

---

## 5. Requisitos funcionales por pantalla (referencia)

Se conservan íntegros los requisitos del prompt maestro (secciones 5.1–5.11 y 6.1–6.8). Resumen de lo **obligatorio** por pantalla:

- **Login**: identidad, bienvenida, email, contraseña, recordar, recuperar contraseña (visual), botón, selector de experiencia demo, responsive.
- **Admin Dashboard**: bienvenida, fecha, acciones rápidas, avatar, 4 estadísticas (alumnos, cursos, documentos, proveedores), actividad reciente (usuarios, documentos, cursos), accesos rápidos (crear usuario, agregar documentación, materiales, calculadora).
- **Usuarios**: tabla + búsqueda + filtros + paginación + modales crear/editar + estados activo/inactivo.
- **Roles**: 3 niveles con descripción y permisos por módulo, sin autorización real.
- **Cursos**: listado, portada, descripción, estado, nº documentos, agregar, detalle.
- **Documentación**: tabla completa, modal de carga, selectores, dropzone, vista previa conceptual.
- **Certificados**: listado + vista previa.
- **Calculadora**: datos generales, conceptos editables, costos adicionales, margen, resumen; interactiva en frontend; aviso demostrativo.
- **Materiales**: imagen, nombre, categoría, unidad, precio ref., disponibilidad, proveedor; filtros.
- **Proveedores**: nombre comercial, categoría, contacto, email, teléfono, web, descripción; tabla, búsqueda, filtros, detalle, modal.
- **Configuración**: información general, identidad visual, plataforma, preferencias.
- **Portal alumno**: dashboard, cursos con progreso, documentación, certificados con descarga demo, calculadora simplificada, materiales, proveedores, perfil.

---

## 6. Fuera de alcance (no implementar)

CRUD definitivo · migraciones de negocio · servicios comerciales · autorización definitiva (Spatie, policies) · integraciones externas · almacenamiento/procesamiento real de archivos · persistencia de presupuestos · fórmulas comerciales definitivas · nuevas dependencias sin aprobación.

---

## 7. Criterios de aceptación

- [x] Laravel arranca (`composer run dev` o Sail) sin errores.
- [x] `npm run build` y `npm run types:check` sin errores.
- [x] Todas las rutas de la tabla 3.1 responden y tienen test de humo.
- [x] Login visual terminado con selector de experiencia.
- [x] Panel administrativo y portal del alumno completos y con navegación consistente.
- [x] Calculadora interactiva funcionando.
- [x] Datos de demo coherentes entre módulos.
- [x] Responsive en móvil, tablet y desktop.
- [x] Sin enlaces internos rotos ni errores críticos en consola.

---

## 8. Guion de la presentación

1. Inicio de sesión → elegir **Super Admin**.
2. Dashboard administrativo.
3. Usuarios (buscar, filtrar, crear con modal) y Roles (matriz de permisos).
4. Documentación (carga con dropzone).
5. Calculadora de costos (agregar conceptos, cambiar margen en vivo).
6. Materiales y Proveedores (filtros, detalle).
7. Cambiar a experiencia **Alumno**.
8. Dashboard del alumno, cursos, documentación, certificados.
9. Perfil y recursos académicos.

---

## 9. Entregables al finalizar

- Resumen de lo desarrollado.
- Estructura de archivos creada/modificada.
- Rutas disponibles (`php artisan route:list --except-vendor`).
- Dependencias instaladas (objetivo: ninguna nueva).
- Instrucciones de ejecución (Sail / `composer run dev`, `npm run dev`).
- Limitaciones del prototipo.
- Funcionalidades pendientes para el MVP real: autenticación por rol con Spatie, CRUD persistente, migraciones, almacenamiento de archivos, generación real de certificados PDF, fórmulas comerciales de la calculadora, persistencia y exportación de presupuestos, auditoría.

---

## 10. Puntos a confirmar con el cliente (no bloquean el prototipo)

- Moneda: **confirmado USD y NIO**. Pendiente confirmar cuál es la predeterminada (se asume NIO) y el tipo de cambio de referencia a mostrar en la demo.
- Si la demo debe presentarse solo en modo claro.
- Si se aprueba instalar Spatie Laravel Permission ya en esta etapa (por defecto: no).
