/**
 * Minimal PDF writer for simple reports: Helvetica text, lines and rectangles
 * on A4 pages. Coordinates are in points from the top left corner.
 */

export type PdfColor = [red: number, green: number, blue: number];

type PdfTextOptions = {
    size?: number;
    isBold?: boolean;
    color?: PdfColor;
    align?: 'left' | 'right';
};

export type PdfDocument = {
    addPage: () => void;
    text: (
        x: number,
        y: number,
        content: string,
        options?: PdfTextOptions,
    ) => void;
    rectangle: (
        x: number,
        y: number,
        width: number,
        height: number,
        style: { fill?: PdfColor; stroke?: PdfColor; lineWidth?: number },
    ) => void;
    toBlob: () => Blob;
};

export const PAGE_WIDTH = 595;
export const PAGE_HEIGHT = 842;

/**
 * Helvetica advance widths of the characters from space to "~", per 1000 units.
 */
const HELVETICA_WIDTHS = [
    278, 278, 355, 556, 556, 889, 667, 191, 333, 333, 389, 584, 278, 333, 278,
    278, 556, 556, 556, 556, 556, 556, 556, 556, 556, 556, 278, 278, 584, 584,
    584, 556, 1015, 667, 667, 722, 722, 667, 611, 778, 722, 278, 500, 667, 556,
    833, 722, 778, 667, 778, 722, 667, 611, 722, 667, 944, 667, 667, 611, 278,
    278, 278, 469, 556, 333, 556, 556, 500, 556, 556, 278, 556, 556, 222, 222,
    500, 222, 833, 556, 556, 556, 556, 333, 500, 278, 556, 500, 722, 500, 500,
    500, 334, 260, 334, 584,
];

export function textWidth(content: string, size: number): number {
    const units = Array.from(content.normalize('NFD')).reduce(
        (sum, character) => {
            if (/\p{Diacritic}/u.test(character)) {
                return sum;
            }

            return (
                sum + (HELVETICA_WIDTHS[character.charCodeAt(0) - 32] ?? 556)
            );
        },
        0,
    );

    return (units * size) / 1000;
}

/**
 * Split a text into lines that fit the width, breaking words longer than it.
 */
export function wrapText(
    content: string,
    size: number,
    maxWidth: number,
): string[] {
    const lines: string[] = [];
    let line = '';

    for (const word of content.split(/\s+/)) {
        const candidate = line ? `${line} ${word}` : word;

        if (textWidth(candidate, size) <= maxWidth) {
            line = candidate;
            continue;
        }

        if (line) {
            lines.push(line);
        }

        line = '';

        for (const character of word) {
            if (line && textWidth(line + character, size) > maxWidth) {
                lines.push(line);
                line = '';
            }

            line += character;
        }
    }

    return [...lines, line];
}

/**
 * Encode a text as a PDF string. The standard fonts only cover Latin-1, so
 * anything else, such as an emoji, is left out.
 */
function encodeText(content: string): string {
    return Array.from(content.normalize('NFC'))
        .map((character) => {
            const code = character.codePointAt(0) ?? 0;

            return code < 32 || code > 255 || (code > 126 && code < 160)
                ? ''
                : character;
        })
        .join('')
        .replace(/[\\()]/g, '\\$&');
}

const number = (value: number): string => value.toFixed(2);

const color = (value: PdfColor): string =>
    value.map((channel) => number(channel / 255)).join(' ');

export function createPdf(title: string): PdfDocument {
    const pages: string[][] = [[]];
    const write = (operation: string): void => {
        pages[pages.length - 1].push(operation);
    };

    function build(): string {
        const objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            `<< /Type /Pages /Count ${pages.length} /Kids [${pages
                .map((_, index) => `${6 + index * 2} 0 R`)
                .join(' ')}] >>`,
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            `<< /Title (${encodeText(title)}) >>`,
            ...pages.flatMap((operations, index) => {
                const stream = operations.join('\n');

                return [
                    `<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ${PAGE_WIDTH} ${PAGE_HEIGHT}] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents ${7 + index * 2} 0 R >>`,
                    `<< /Length ${stream.length} >>\nstream\n${stream}\nendstream`,
                ];
            }),
        ];

        let output = '%PDF-1.4\n';
        const offsets = objects.map((object, index) => {
            const offset = output.length;
            output += `${index + 1} 0 obj\n${object}\nendobj\n`;

            return offset;
        });
        const startOfReferences = output.length;

        output += `xref\n0 ${objects.length + 1}\n0000000000 65535 f \n`;
        output += offsets
            .map((offset) => `${String(offset).padStart(10, '0')} 00000 n \n`)
            .join('');
        output += `trailer\n<< /Size ${objects.length + 1} /Root 1 0 R /Info 5 0 R >>\nstartxref\n${startOfReferences}\n%%EOF`;

        return output;
    }

    return {
        addPage: () => {
            pages.push([]);
        },
        text: (x, y, content, options = {}) => {
            const { size = 10, isBold = false, align = 'left' } = options;
            const left = align === 'right' ? x - textWidth(content, size) : x;

            write(
                `BT ${color(options.color ?? [15, 23, 42])} rg /${isBold ? 'F2' : 'F1'} ${size} Tf ${number(left)} ${number(PAGE_HEIGHT - y)} Td (${encodeText(content)}) Tj ET`,
            );
        },
        rectangle: (x, y, width, height, { fill, stroke, lineWidth = 0.5 }) => {
            const paint = fill && stroke ? 'B' : fill ? 'f' : 'S';

            write(
                [
                    fill && `${color(fill)} rg`,
                    stroke && `${color(stroke)} RG ${number(lineWidth)} w`,
                    `${number(x)} ${number(PAGE_HEIGHT - y - height)} ${number(width)} ${number(height)} re ${paint}`,
                ]
                    .filter(Boolean)
                    .join(' '),
            );
        },
        toBlob: () =>
            new Blob(
                [
                    Uint8Array.from(build(), (character) =>
                        character.charCodeAt(0),
                    ),
                ],
                { type: 'application/pdf' },
            ),
    };
}
