import type {
    Currency,
    DtfBlock,
    DtfInput,
    DtfLayout,
    DtfPurchase,
    DtfResult,
    PriceOutcome,
    ProductExpense,
    ProductInput,
    ProductResult,
} from '@/types';

const CENTIMETERS_PER_METER = 100;

/**
 * Tolerance for divisions such as 0.3 / 0.1, which fall just below an integer.
 */
const FIT_TOLERANCE = 1e-9;

/**
 * Upper bound of split positions tried, so extreme measures stay responsive.
 */
const MAX_SPLITS = 2000;

export function roundMoney(amount: number): number {
    return Math.round((amount + Number.EPSILON) * 100) / 100;
}

/**
 * Coerce form input (possibly empty or negative) into a usable amount.
 */
export function toAmount(value: unknown): number {
    const number = Number(value);

    return Number.isFinite(number) && number > 0 ? number : 0;
}

/**
 * Coerce form input into a count, or null unless it is a whole number from 1.
 */
export function toCount(value: unknown): number | null {
    const number = Number(value);

    return Number.isSafeInteger(number) && number >= 1 ? number : null;
}

export function convertAmount(
    amount: number,
    from: Currency,
    to: Currency,
    exchangeRate: number,
): number {
    if (from === to || exchangeRate <= 0) {
        return amount;
    }

    return from === 'USD' ? amount * exchangeRate : amount / exchangeRate;
}

/**
 * Cost of an expense for a single unit, sharing out the ones paid per order.
 */
export function expensePerUnit(
    expense: ProductExpense,
    quantity: number,
): number {
    const amount = toAmount(expense.amount);

    return expense.basis === 'order' ? amount / quantity : amount;
}

function priceOutcome(
    price: number,
    unitCost: number,
    orderCost: number,
    quantity: number,
): PriceOutcome {
    const orderRevenue = roundMoney(price * quantity);

    return {
        price,
        unitProfit: roundMoney(price - roundMoney(unitCost)),
        marginPercentage: ((price - unitCost) / price) * 100,
        orderRevenue,
        orderProfit: roundMoney(orderRevenue - orderCost),
    };
}

/**
 * Cost, suggested price and profit of a personalized product. The margin is a
 * share of the sale price, not of the cost. Null until there is a valid
 * quantity and at least one expense.
 */
export function calculateProduct(input: ProductInput): ProductResult | null {
    const quantity = toCount(input.quantity);

    if (quantity === null) {
        return null;
    }

    const unitCost = input.expenses.reduce(
        (sum, expense) => sum + expensePerUnit(expense, quantity),
        0,
    );

    if (unitCost === 0) {
        return null;
    }

    const orderCost = roundMoney(unitCost * quantity);
    const margin = Number(input.marginPercentage);
    const hasMargin =
        input.marginPercentage !== '' && margin >= 0 && margin < 100;
    const suggestedPrice = hasMargin
        ? roundMoney(unitCost / (1 - margin / 100))
        : 0;
    const ownPrice = toAmount(input.ownPrice);

    const outcomeFor = (price: number): PriceOutcome | null =>
        price > 0 ? priceOutcome(price, unitCost, orderCost, quantity) : null;

    return {
        quantity,
        unitCost: roundMoney(unitCost),
        orderCost,
        suggested: outcomeFor(suggestedPrice),
        own: outcomeFor(ownPrice),
    };
}

/**
 * Prints that fit along one side. The last one needs no spacing after it.
 */
function countFitting(
    available: number,
    size: number,
    spacing: number,
): number {
    return Math.max(
        0,
        Math.floor((available + spacing) / (size + spacing) + FIT_TOLERANCE),
    );
}

const copiesIn = (blocks: DtfBlock[]): number =>
    blocks.reduce((sum, block) => sum + block.columns * block.rows, 0);

/**
 * Arrange as many copies as possible in the piece: all upright, all rotated,
 * or an upright and a rotated group side by side or one below the other.
 * On a tie the simplest arrangement to cut wins.
 */
export function arrangePrints(
    width: number,
    length: number,
    designWidth: number,
    designHeight: number,
    spacing: number,
): DtfLayout {
    const grid = (isRotated: boolean, x = 0, y = 0): DtfBlock => {
        const printWidth = isRotated ? designHeight : designWidth;
        const printHeight = isRotated ? designWidth : designHeight;

        return {
            x,
            y,
            columns: countFitting(width - x, printWidth, spacing),
            rows: countFitting(length - y, printHeight, spacing),
            printWidth,
            printHeight,
            isRotated,
        };
    };

    const full = [grid(false), grid(true)];
    let best: DtfBlock[] = [];
    let copies = 0;

    const consider = (candidate: DtfBlock[]): void => {
        const candidateCopies = copiesIn(candidate);

        if (candidateCopies > copies) {
            copies = candidateCopies;
            best = candidate.filter((block) => block.columns * block.rows > 0);
        }
    };

    full.forEach((block) => consider([block]));

    for (const block of full) {
        const rowSplits = Math.min(block.rows, MAX_SPLITS);
        const columnSplits = Math.min(block.columns, MAX_SPLITS);

        for (let removed = 0; removed < rowSplits; removed++) {
            const rows = block.rows - removed;
            const y = rows * (block.printHeight + spacing);

            consider([{ ...block, rows }, grid(!block.isRotated, 0, y)]);
        }

        for (let removed = 0; removed < columnSplits; removed++) {
            const columns = block.columns - removed;
            const x = columns * (block.printWidth + spacing);

            consider([{ ...block, columns }, grid(!block.isRotated, x, 0)]);
        }
    }

    return {
        width,
        length,
        spacing,
        blocks: best,
        copies,
        usedPercentage:
            ((copies * designWidth * designHeight) / (width * length)) * 100,
    };
}

function purchaseFor(
    quantity: number,
    layout: DtfLayout,
    pieceCost: number | null,
): DtfPurchase {
    const pieces = Math.ceil(quantity / layout.copies);
    const total = pieceCost === null ? null : roundMoney(pieces * pieceCost);

    return {
        quantity,
        pieces,
        meters: (pieces * layout.length) / CENTIMETERS_PER_METER,
        total,
        costPerNeededCopy: total === null ? null : total / quantity,
        spareCopies: pieces * layout.copies - quantity,
    };
}

/**
 * Copies of a design that fit in a DTF piece and what each one costs.
 * Null until every measure is filled in.
 */
export function calculateDtf(input: DtfInput): DtfResult | null {
    const width = toAmount(input.printableWidth);
    const length = toAmount(input.length);
    const designWidth = toAmount(input.designWidth);
    const designHeight = toAmount(input.designHeight);

    if (!width || !length || !designWidth || !designHeight) {
        return null;
    }

    const layout = arrangePrints(
        width,
        length,
        designWidth,
        designHeight,
        toAmount(input.spacing),
    );
    const pricePerMeter = toAmount(input.pricePerMeter);
    const pieceCost = pricePerMeter
        ? (pricePerMeter * length) / CENTIMETERS_PER_METER
        : null;
    const quantity = toCount(input.quantity);

    return {
        layout,
        pieceCost,
        costPerCopy:
            pieceCost !== null && layout.copies > 0
                ? pieceCost / layout.copies
                : null,
        purchase:
            quantity !== null && layout.copies > 0
                ? purchaseFor(quantity, layout, pieceCost)
                : null,
    };
}

/**
 * Describe an arrangement, e.g. "5 impresiones por fila y 9 filas".
 */
export function describeLayout(layout: DtfLayout): string {
    const [main, rest] = layout.blocks;

    if (!main) {
        return 'El diseño no cabe en el tramo';
    }

    const describe = (block: DtfBlock): string => {
        const prints =
            block.columns === 1
                ? '1 impresión'
                : `${block.columns} impresiones`;
        const rows = block.rows === 1 ? '1 fila' : `${block.rows} filas`;

        return `${prints} por fila y ${rows}${block.isRotated ? ', con el diseño girado' : ''}`;
    };

    return rest
        ? `Un grupo de ${describe(main)}; y otro de ${describe(rest)}`
        : describe(main);
}
