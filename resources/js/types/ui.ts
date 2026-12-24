export type Appearance = 'light' | 'dark' | 'system';
export type ResolvedAppearance = 'light' | 'dark';

export type AppVariant = 'header' | 'sidebar';

export type FlashToast = {
    type: 'success' | 'info' | 'warning' | 'error';
    message: string;
};

export type FilterOption = {
    value: string;
    label: string;
};

export type DataTableColumn = {
    key: string;
    label: string;
    class?: string;
    align?: 'left' | 'right' | 'center';
};

export type SelectedFile = {
    id: string;
    name: string;
    size: number;
    file: File;
};
