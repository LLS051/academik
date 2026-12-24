export type Currency = 'USD' | 'NIO';

/**
 * Value of a numeric form field, which is an empty string while blank.
 */
export type NumericInput = number | '';

export type CalculatorSettings = {
    defaultCurrency: Currency;
    exchangeRate: number;
    defaultMarginPercentage: number;
};

export type CalculatorTool = 'product' | 'dtf';

/**
 * Whether an expense is paid for each unit or once for the whole order.
 */
export type ExpenseBasis = 'unit' | 'order';

export type ExpenseKey =
    | 'blank'
    | 'personalization'
    | 'packaging'
    | 'labor'
    | 'other'
    | 'custom';

export type ProductExpense = {
    id: string;
    key: ExpenseKey;
    label: string;
    amount: NumericInput;
    basis: ExpenseBasis;
};

export type ProductInput = {
    name: string;
    quantity: NumericInput;
    expenses: ProductExpense[];
    marginPercentage: NumericInput;
    ownPrice: NumericInput;
};

export type PriceOutcome = {
    price: number;
    unitProfit: number;
    /** Profit as a percentage of the sale price. */
    marginPercentage: number;
    orderRevenue: number;
    orderProfit: number;
};

export type ProductResult = {
    quantity: number;
    unitCost: number;
    orderCost: number;
    suggested: PriceOutcome | null;
    own: PriceOutcome | null;
};

export type DtfInput = {
    printableWidth: NumericInput;
    length: NumericInput;
    pricePerMeter: NumericInput;
    designWidth: NumericInput;
    designHeight: NumericInput;
    spacing: NumericInput;
    quantity: NumericInput;
};

/**
 * Grid of equal prints inside the DTF piece. Measures are in centimeters.
 */
export type DtfBlock = {
    x: number;
    y: number;
    columns: number;
    rows: number;
    printWidth: number;
    printHeight: number;
    isRotated: boolean;
};

export type DtfLayout = {
    width: number;
    length: number;
    spacing: number;
    blocks: DtfBlock[];
    copies: number;
    /** Percentage of the piece covered by prints. */
    usedPercentage: number;
};

export type DtfPurchase = {
    quantity: number;
    pieces: number;
    meters: number;
    /** Null while the price per meter is missing. */
    total: number | null;
    costPerNeededCopy: number | null;
    spareCopies: number;
};

export type DtfResult = {
    layout: DtfLayout;
    pieceCost: number | null;
    costPerCopy: number | null;
    purchase: DtfPurchase | null;
};

export type CalculatorHistoryEntry = {
    id: string;
    savedAt: string;
    currency: Currency;
} & (
    | { tool: 'product'; input: ProductInput }
    | { tool: 'dtf'; input: DtfInput }
);
