import { describe, expect, test } from 'vite-plus/test';
import {
    arrangePrints,
    calculateDtf,
    calculateProduct,
    describeLayout,
} from '@/lib/calculator';
import type {
    DtfInput,
    ExpenseBasis,
    NumericInput,
    ProductInput,
} from '@/types';

function productWith(
    amounts: [NumericInput, ExpenseBasis][],
    overrides: Partial<ProductInput> = {},
): ProductInput {
    return {
        name: 'Camiseta',
        quantity: 1,
        marginPercentage: 50,
        ownPrice: '',
        expenses: amounts.map(([amount, basis], index) => ({
            id: String(index),
            key: 'custom',
            label: '',
            amount,
            basis,
        })),
        ...overrides,
    };
}

const dtfExample: DtfInput = {
    printableWidth: 58,
    length: 100,
    pricePerMeter: 500,
    designWidth: 10,
    designHeight: 10,
    spacing: 0.5,
    quantity: '',
};

describe('calculateProduct', () => {
    const shirt: [NumericInput, ExpenseBasis][] = [
        [100, 'unit'],
        [40, 'unit'],
        [10, 'unit'],
        [30, 'unit'],
        [20, 'unit'],
    ];

    test('applies the margin over the sale price', () => {
        expect(calculateProduct(productWith(shirt))).toMatchObject({
            unitCost: 200,
            suggested: { price: 400, unitProfit: 200, marginPercentage: 50 },
            own: null,
        });
    });

    test('shares out the expenses paid per order', () => {
        const result = calculateProduct(
            productWith([[100, 'order']], { quantity: 10 }),
        );

        expect(result).toMatchObject({
            unitCost: 10,
            orderCost: 100,
            suggested: { price: 20, orderRevenue: 200, orderProfit: 100 },
        });
    });

    test('keeps the order cost exact when the unit cost is rounded', () => {
        const result = calculateProduct(
            productWith([[100, 'order']], { quantity: 3 }),
        );

        expect(result).toMatchObject({ unitCost: 33.33, orderCost: 100 });
    });

    test('shows what is earned or lost with an own price', () => {
        expect(
            calculateProduct(productWith(shirt, { ownPrice: 250 }))?.own,
        ).toMatchObject({ unitProfit: 50, marginPercentage: 20 });
        expect(
            calculateProduct(productWith(shirt, { ownPrice: 160 }))?.own,
        ).toMatchObject({ unitProfit: -40, marginPercentage: -25 });
    });

    test.each<NumericInput>([100, 150, -5, ''])(
        'suggests no price with a margin of "%s"',
        (marginPercentage) => {
            const result = calculateProduct(
                productWith(shirt, { marginPercentage, ownPrice: 250 }),
            );

            expect(result?.suggested).toBeNull();
            expect(result?.own?.unitProfit).toBe(50);
        },
    );

    test.each<NumericInput>(['', 0, -1, 1.5])(
        'has no result with a quantity of "%s"',
        (quantity) => {
            expect(
                calculateProduct(productWith(shirt, { quantity })),
            ).toBeNull();
        },
    );
});

describe('calculateDtf', () => {
    test('fits 45 prints of 10 x 10 cm in a meter', () => {
        const result = calculateDtf(dtfExample);

        expect(result?.layout.copies).toBe(45);
        expect(describeLayout(result!.layout)).toBe(
            '5 impresiones por fila y 9 filas',
        );
        expect(result?.costPerCopy).toBeCloseTo(11.11, 2);
        expect(result?.purchase).toBeNull();
    });

    test('buys whole meters for the prints needed', () => {
        expect(
            calculateDtf({ ...dtfExample, quantity: 60 })?.purchase,
        ).toMatchObject({ pieces: 2, meters: 2, total: 1000, spareCopies: 30 });
    });

    test('adjusts the cost to the length of the piece', () => {
        expect(calculateDtf({ ...dtfExample, length: 50 })?.pieceCost).toBe(
            250,
        );
    });

    test('rotates the design when more copies fit', () => {
        const { copies, blocks } = arrangePrints(58, 100, 20, 28, 0.5);

        expect(copies).toBe(8);
        expect(blocks).toHaveLength(1);
        expect(blocks[0].isRotated).toBe(true);
    });

    test('combines both orientations without overlaps or overflow', () => {
        const combined = arrangePrints(58, 100, 25, 10, 0.5);

        expect(combined.copies).toBe(19);
        expect(combined.blocks).toHaveLength(2);

        for (const [width, height] of [
            [25, 10],
            [12, 33],
            [17, 23],
            [9, 31],
        ]) {
            const layout = arrangePrints(58, 100, width, height, 0.5);
            const prints = layout.blocks.flatMap((block) =>
                Array.from({ length: block.columns * block.rows }, (_, i) => ({
                    left:
                        block.x +
                        (i % block.columns) * (block.printWidth + 0.5),
                    top:
                        block.y +
                        Math.floor(i / block.columns) *
                            (block.printHeight + 0.5),
                    width: block.printWidth,
                    height: block.printHeight,
                })),
            );

            expect(prints).toHaveLength(layout.copies);

            prints.forEach((a, index) => {
                expect(a.left + a.width).toBeLessThanOrEqual(58.0001);
                expect(a.top + a.height).toBeLessThanOrEqual(100.0001);

                for (const b of prints.slice(index + 1)) {
                    const isApart =
                        a.left + a.width + 0.4999 <= b.left ||
                        b.left + b.width + 0.4999 <= a.left ||
                        a.top + a.height + 0.4999 <= b.top ||
                        b.top + b.height + 0.4999 <= a.top;

                    expect(isApart).toBe(true);
                }
            });
        }
    });

    test('reports no copies nor cost when the design does not fit', () => {
        const result = calculateDtf({
            ...dtfExample,
            designWidth: 120,
            quantity: 5,
        });

        expect(result?.layout.copies).toBe(0);
        expect(result?.costPerCopy).toBeNull();
        expect(result?.purchase).toBeNull();
    });
});
