import {
    calculateDtf,
    calculateProduct,
    describeLayout,
    expensePerUnit,
    toAmount,
} from '@/lib/calculator';
import {
    formatCurrency,
    formatDate,
    formatNumber,
    formatPercentage,
    normalizeSearchText,
} from '@/lib/formatters';
import type { PdfColor } from '@/lib/pdf';
import { createPdf, PAGE_HEIGHT, PAGE_WIDTH, wrapText } from '@/lib/pdf';
import type {
    Currency,
    DtfInput,
    DtfLayout,
    PriceOutcome,
    ProductInput,
} from '@/types';

type ReportRow = [label: string, value: string];

type ReportSection = { heading: string; rows: ReportRow[] };

type Report = {
    title: string;
    subtitle: string;
    sections: ReportSection[];
    layout?: DtfLayout;
};

const MARGIN = 48;
const CONTENT_WIDTH = PAGE_WIDTH - MARGIN * 2;
const LABEL_WIDTH = CONTENT_WIDTH * 0.45;
const VALUE_WIDTH = CONTENT_WIDTH * 0.5;
const LINE_HEIGHT = 14;
const MAX_DRAWING_HEIGHT = 420;
const MIN_DRAWING_HEIGHT = 240;
const DRAWING_HEADING_HEIGHT = 32;

/**
 * Above this, prints are drawn as one area: they would be unreadable anyway.
 */
const MAX_DRAWN_PRINTS = 3000;

const BRAND: PdfColor = [30, 58, 138];
const MUTED: PdfColor = [100, 116, 139];
const BORDER: PdfColor = [203, 213, 225];
const UPRIGHT_PRINT: PdfColor = [191, 219, 254];
const ROTATED_PRINT: PdfColor = [253, 230, 138];

/**
 * ISO date of today in the timezone of the device.
 */
function today(): string {
    const now = new Date();

    return [now.getFullYear(), now.getMonth() + 1, now.getDate()]
        .map((part) => String(part).padStart(2, '0'))
        .join('-');
}

function downloadReport(report: Report): void {
    const pdf = createPdf(`${report.title} - ${report.subtitle}`);
    let y = MARGIN;

    const ensureSpace = (height: number): void => {
        if (y + height > PAGE_HEIGHT - MARGIN) {
            pdf.addPage();
            y = MARGIN;
        }
    };

    pdf.text(MARGIN, y, 'Academia Colibrí', {
        size: 11,
        isBold: true,
        color: BRAND,
    });
    pdf.text(PAGE_WIDTH - MARGIN, y, formatDate(today(), 'long'), {
        color: MUTED,
        align: 'right',
    });
    y += 30;
    pdf.text(MARGIN, y, report.title, { size: 18, isBold: true });
    y += 18;

    for (const line of wrapText(report.subtitle, 11, CONTENT_WIDTH)) {
        pdf.text(MARGIN, y, line, { size: 11, color: MUTED });
        y += LINE_HEIGHT;
    }

    for (const section of report.sections) {
        ensureSpace(60);
        y += 20;
        pdf.text(MARGIN, y, section.heading, {
            size: 12,
            isBold: true,
            color: BRAND,
        });
        y += 8;
        pdf.rectangle(MARGIN, y, CONTENT_WIDTH, 0.5, { fill: BORDER });
        y += 16;

        for (const [label, value] of section.rows) {
            const labelLines = wrapText(label, 10, LABEL_WIDTH);
            const valueLines = wrapText(value, 10, VALUE_WIDTH);
            const height =
                Math.max(labelLines.length, valueLines.length) * LINE_HEIGHT;

            ensureSpace(height);
            labelLines.forEach((line, index) =>
                pdf.text(MARGIN, y + index * LINE_HEIGHT, line),
            );
            valueLines.forEach((line, index) =>
                pdf.text(PAGE_WIDTH - MARGIN, y + index * LINE_HEIGHT, line, {
                    align: 'right',
                }),
            );
            y += height + 3;
        }
    }

    if (report.layout) {
        const { layout } = report;

        ensureSpace(DRAWING_HEADING_HEIGHT + MIN_DRAWING_HEIGHT);

        const availableHeight =
            PAGE_HEIGHT - MARGIN - y - DRAWING_HEADING_HEIGHT;
        const scale = Math.min(
            CONTENT_WIDTH / layout.width,
            Math.min(MAX_DRAWING_HEIGHT, availableHeight) / layout.length,
        );

        y += 20;
        pdf.text(MARGIN, y, 'Vista previa a escala', {
            size: 12,
            isBold: true,
            color: BRAND,
        });
        y += 12;
        pdf.rectangle(MARGIN, y, layout.width * scale, layout.length * scale, {
            stroke: MUTED,
            lineWidth: 0.75,
        });

        for (const block of layout.blocks) {
            const fill = block.isRotated ? ROTATED_PRINT : UPRIGHT_PRINT;
            const stepX = block.printWidth + layout.spacing;
            const stepY = block.printHeight + layout.spacing;
            const draw = (
                column: number,
                row: number,
                width: number,
                height: number,
            ): void =>
                pdf.rectangle(
                    MARGIN + (block.x + column * stepX) * scale,
                    y + (block.y + row * stepY) * scale,
                    width * scale,
                    height * scale,
                    { fill, stroke: BRAND, lineWidth: 0.25 },
                );

            if (layout.copies > MAX_DRAWN_PRINTS) {
                draw(
                    0,
                    0,
                    block.columns * stepX - layout.spacing,
                    block.rows * stepY - layout.spacing,
                );
                continue;
            }

            for (let row = 0; row < block.rows; row++) {
                for (let column = 0; column < block.columns; column++) {
                    draw(column, row, block.printWidth, block.printHeight);
                }
            }
        }
    }

    const slug = normalizeSearchText(`${report.title} ${report.subtitle}`)
        .replace(/[^a-z0-9]+/g, '-')
        .slice(0, 60)
        .replace(/^-|-$/g, '');
    const url = URL.createObjectURL(pdf.toBlob());
    const link = document.createElement('a');

    link.href = url;
    link.download = `${slug}.pdf`;
    document.body.append(link);
    link.click();
    link.remove();
    // Some mobile browsers read the file after the click has returned.
    setTimeout(() => URL.revokeObjectURL(url), 60_000);
}

export function productTitle(input: ProductInput): string {
    return input.name.trim() || 'Producto sin nombre';
}

export function dtfTitle(input: DtfInput): string {
    return `Diseño de ${input.designWidth} × ${input.designHeight} cm`;
}

export function downloadProductReport(
    input: ProductInput,
    currency: Currency,
): void {
    const result = calculateProduct(input);

    if (!result) {
        return;
    }

    const money = (amount: number): string => formatCurrency(amount, currency);
    const priceSection = (
        heading: string,
        outcome: PriceOutcome,
    ): ReportSection => ({
        heading,
        rows: [
            ['Precio de venta por unidad', money(outcome.price)],
            [
                outcome.unitProfit < 0
                    ? 'Pérdida por unidad'
                    : 'Ganancia por unidad',
                `${money(outcome.unitProfit)} (${formatPercentage(outcome.marginPercentage)} de la venta)`,
            ],
            ['Total a cobrar por el pedido', money(outcome.orderRevenue)],
            [
                outcome.orderProfit < 0
                    ? 'Pérdida del pedido'
                    : 'Ganancia del pedido',
                money(outcome.orderProfit),
            ],
        ],
    });

    downloadReport({
        title: 'Costos y precios',
        subtitle: productTitle(input),
        sections: [
            {
                heading: 'Gastos por unidad',
                rows: input.expenses
                    .filter((expense) => toAmount(expense.amount) > 0)
                    .map((expense) => [
                        expense.label.trim() || 'Gasto sin nombre',
                        expense.basis === 'order'
                            ? `${money(expensePerUnit(expense, result.quantity))} (${money(toAmount(expense.amount))} por pedido)`
                            : money(toAmount(expense.amount)),
                    ]),
            },
            {
                heading: 'Costo de elaboración',
                rows: [
                    ['Cantidad', formatNumber(result.quantity)],
                    ['Costo por unidad', money(result.unitCost)],
                    ['Costo de todo el pedido', money(result.orderCost)],
                ],
            },
            ...(result.suggested
                ? [priceSection('Precio sugerido', result.suggested)]
                : []),
            ...(result.own ? [priceSection('Tu precio', result.own)] : []),
        ],
    });
}

export function downloadDtfReport(input: DtfInput, currency: Currency): void {
    const result = calculateDtf(input);

    if (!result) {
        return;
    }

    const money = (amount: number): string => formatCurrency(amount, currency);
    const { layout, pieceCost, costPerCopy, purchase } = result;
    const results: ReportRow[] = [
        ['Impresiones en el tramo', formatNumber(layout.copies)],
        ['Distribución', describeLayout(layout)],
        ['Material aprovechado', formatPercentage(layout.usedPercentage)],
    ];

    if (pieceCost !== null) {
        results.push(['Costo del tramo', money(pieceCost)]);
    }

    if (costPerCopy !== null) {
        results.push(['Costo por impresión', money(costPerCopy)]);
    }

    downloadReport({
        title: 'Impresiones DTF',
        subtitle: dtfTitle(input),
        sections: [
            {
                heading: 'Datos',
                rows: [
                    ['Tramo de DTF', `${layout.width} × ${layout.length} cm`],
                    ['Separación entre diseños', `${layout.spacing} cm`],
                    ...(pieceCost === null
                        ? []
                        : [
                              [
                                  'Precio por metro',
                                  money(toAmount(input.pricePerMeter)),
                              ] satisfies ReportRow,
                          ]),
                ],
            },
            { heading: 'Resultado', rows: results },
            ...(purchase
                ? [
                      {
                          heading: 'Compra',
                          rows: [
                              [
                                  'Impresiones que necesitás',
                                  formatNumber(purchase.quantity),
                              ],
                              [
                                  'Metros por comprar',
                                  formatNumber(purchase.meters),
                              ],
                              ...(purchase.total === null
                                  ? []
                                  : [
                                        [
                                            'Inversión',
                                            money(purchase.total),
                                        ] satisfies ReportRow,
                                    ]),
                              [
                                  'Espacio libre para',
                                  `${formatNumber(purchase.spareCopies)} impresiones más`,
                              ],
                          ] satisfies ReportRow[],
                      },
                  ]
                : []),
        ],
        layout,
    });
}
