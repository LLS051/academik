import type {
    Availability,
    CertificateStatus,
    Currency,
    FileType,
    PublicationStatus,
    RecordStatus,
} from '@/types';

export type StatusTone = 'success' | 'warning' | 'neutral' | 'info' | 'danger';

export type KnownStatus =
    | RecordStatus
    | PublicationStatus
    | CertificateStatus
    | Availability;

const LOCALE = 'es-NI';

const statusMeta: Record<KnownStatus, { label: string; tone: StatusTone }> = {
    active: { label: 'Activo', tone: 'success' },
    inactive: { label: 'Inactivo', tone: 'neutral' },
    published: { label: 'Publicado', tone: 'success' },
    draft: { label: 'Borrador', tone: 'warning' },
    archived: { label: 'Archivado', tone: 'neutral' },
    issued: { label: 'Emitido', tone: 'success' },
    pending: { label: 'Por autorizar', tone: 'warning' },
    revoked: { label: 'Revocado', tone: 'danger' },
    'in-stock': { label: 'Disponible', tone: 'success' },
    'low-stock': { label: 'Pocas unidades', tone: 'warning' },
    'out-of-stock': { label: 'Agotado', tone: 'danger' },
};

const fileTypeLabels: Record<FileType, string> = {
    pdf: 'PDF',
    docx: 'Word',
    xlsx: 'Excel',
    pptx: 'PowerPoint',
    video: 'Video',
    image: 'Imagen',
};

const extensionFileTypes: Record<string, FileType> = {
    pdf: 'pdf',
    doc: 'docx',
    docx: 'docx',
    xls: 'xlsx',
    xlsx: 'xlsx',
    csv: 'xlsx',
    ppt: 'pptx',
    pptx: 'pptx',
    mp4: 'video',
    mov: 'video',
    png: 'image',
    jpg: 'image',
    jpeg: 'image',
    webp: 'image',
    svg: 'image',
};

export function getStatusMeta(status: KnownStatus): {
    label: string;
    tone: StatusTone;
} {
    return statusMeta[status];
}

export function getFileTypeLabel(fileType: FileType): string {
    return fileTypeLabels[fileType];
}

export function fileTypeFromName(fileName: string): FileType {
    const extension = fileName.split('.').pop()?.toLowerCase() ?? '';

    return extensionFileTypes[extension] ?? 'pdf';
}

const currencySymbols: Record<Currency, string> = {
    NIO: 'C$',
    USD: 'US$',
};

/**
 * Format money with the local symbols (C$ / US$) and two decimals.
 */
export function formatCurrency(amount: number, currency: Currency): string {
    const formatted = new Intl.NumberFormat(LOCALE, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(Math.abs(amount));

    return `${amount < 0 ? '-' : ''}${currencySymbols[currency]}${formatted}`;
}

export function formatNumber(value: number): string {
    return new Intl.NumberFormat(LOCALE).format(value);
}

/**
 * Format a percentage that is already expressed over 100, e.g. "33.3 %".
 */
export function formatPercentage(value: number): string {
    const rounded = Math.round(value * 10) / 10;

    return `${formatNumber(rounded === 0 ? 0 : rounded)} %`;
}

/**
 * Format an ISO date (YYYY-MM-DD) without timezone shifts.
 */
export function formatDate(
    isoDate: string,
    style: 'short' | 'long' = 'short',
): string {
    const [year, month, day] = isoDate.slice(0, 10).split('-').map(Number);

    return new Intl.DateTimeFormat(LOCALE, {
        day: 'numeric',
        month: style === 'long' ? 'long' : 'short',
        year: 'numeric',
    }).format(new Date(year, month - 1, day));
}

export function formatFileSize(bytes: number): string {
    if (bytes < 1024 * 1024) {
        return `${Math.max(1, Math.round(bytes / 1024))} KB`;
    }

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

/**
 * Lowercase text without accents, so "Diseño" matches "diseno".
 */
export function normalizeSearchText(value: string): string {
    return value
        .normalize('NFD')
        .replace(/\p{Diacritic}/gu, '')
        .toLowerCase()
        .trim();
}

/**
 * Format an ISO datetime (YYYY-MM-DDTHH:mm) as date and time, without timezone shifts.
 */
export function formatDateTime(isoDateTime: string): string {
    const [datePart, timePart = '00:00'] = isoDateTime.split('T');
    const [hours, minutes] = timePart.split(':');

    return `${formatDate(datePart)} · ${hours}:${minutes}`;
}
