export type UserRole = 'super-admin' | 'admin' | 'student';

export type User = {
    id: number;
    name: string;
    email: string;
    role: UserRole;
    job_title: string | null;
    avatar?: string;
    email_verified_at: string | null;
    two_factor_enabled?: boolean;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};

export type LoginCoverContent = {
    headline: string;
    highlight: string | null;
    description: string | null;
    font: string;
    descriptionFont: string;
    headlineColor: string;
    highlightColor: string;
    helpWhatsapp: string | null;
    imageUrl: string;
    hasCustomImage: boolean;
};

export type Auth = {
    user: User;
    roleLabel: string | null;
};

export type TwoFactorConfigContent = {
    title: string;
    description: string;
    buttonText: string;
};
