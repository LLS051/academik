import type { UserRole } from './auth';

export type RecordStatus = 'active' | 'inactive';

export type PublicationStatus = 'published' | 'draft' | 'archived';

export type RoleKey = 'super-admin' | 'admin' | 'user';

export type Account = {
    id: number;
    name: string;
    email: string;
    nationalId: string | null;
    phone: string | null;
    role: UserRole;
    status: RecordStatus;
    registeredAt: string;
    courses: string[];
    canManage: boolean;
    isSelf: boolean;
};

export type RoleOption = { key: UserRole; name: string };

export type AccessLink = {
    name: string;
    phone: string | null;
    url: string;
};

export type PermissionAction = 'view' | 'create' | 'update' | 'delete';

export type DemoRole = {
    key: RoleKey;
    name: string;
    description: string;
    capabilities: string[];
    usersCount: number;
    permissions: Record<string, PermissionAction[]>;
};

export type CoverTone =
    | 'blue'
    | 'indigo'
    | 'sky'
    | 'emerald'
    | 'amber'
    | 'slate';

export type DemoCourse = {
    slug: string;
    name: string;
    description: string;
    category: string;
    status: PublicationStatus;
    documentsCount: number;
    studentsCount?: number;
    durationHours: number;
    instructor: string;
    coverTone: CoverTone;
    coverImage?: string | null;
    hasCustomCover?: boolean;
    certificateName?: string | null;
};

export type FileType = 'pdf' | 'docx' | 'xlsx' | 'pptx' | 'video' | 'image';

export type DemoDocument = {
    id: number;
    name: string;
    category: string;
    courseSlug: string;
    courseName: string;
    fileType: FileType;
    sizeLabel: string;
    updatedAt: string;
    status: PublicationStatus;
    hasFile: boolean;
    isSample: boolean;
};

export type EnrolledStudent = {
    id: number;
    name: string;
    email: string;
};

export type CertificateStatus = 'issued' | 'pending' | 'revoked';

export type Certificate = {
    key: string;
    id: number | null;
    code: string | null;
    courseSlug: string;
    courseName: string;
    studentId: number;
    studentName: string;
    issuedAt: string | null;
    issuedBy: string | null;
    status: CertificateStatus;
};

export type Availability = 'in-stock' | 'low-stock' | 'out-of-stock';

export type DemoMaterial = {
    id: number;
    name: string;
    description: string | null;
    category: string;
    unit: string;
    referencePrice: number;
    availability: Availability;
    providerSlug: string;
    providerName: string;
};

export type DemoProvider = {
    slug: string;
    name: string;
    category: string;
    contactName: string | null;
    email: string | null;
    phone: string | null;
    website: string | null;
    city: string;
    description: string | null;
    materialsCount: number;
};

export type ActivityType = 'user' | 'document' | 'course' | 'certificate';

export type DemoActivity = {
    id: string;
    type: ActivityType;
    title: string;
    description: string;
    occurredAt: string;
};

export type DemoModule = {
    key: string;
    name: string;
};

export type DemoTemperature = {
    technique: string;
    material: string;
    temperature: string;
    time: string;
    pressure: string;
};

export type DashboardStats = {
    students: number;
    activeStudents: number;
    courses: number;
    publishedCourses: number;
    documents: number;
    publishedDocuments: number;
    providers: number;
    materials: number;
};

export type DemoStudentProfile = {
    name: string;
    email: string;
    phone: string | null;
    nationalId: string | null;
    registeredAt: string;
};
