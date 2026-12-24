import type { ComputedRef, Ref } from 'vue';
import { computed, reactive, readonly, ref } from 'vue';
import {
    calculateDtf,
    calculateProduct,
    convertAmount,
    roundMoney,
    toAmount,
} from '@/lib/calculator';
import type {
    CalculatorSettings,
    Currency,
    DtfInput,
    DtfResult,
    ExpenseKey,
    NumericInput,
    ProductExpense,
    ProductInput,
    ProductResult,
} from '@/types';

export type UseCalculatorReturn = {
    currency: Readonly<Ref<Currency>>;
    exchangeRate: Ref<NumericInput>;
    product: ProductInput;
    dtf: DtfInput;
    productResult: ComputedRef<ProductResult | null>;
    dtfResult: ComputedRef<DtfResult | null>;
    setCurrency: (next: Currency) => void;
    addExpense: () => void;
    removeExpense: (id: string) => void;
    applyDtfCost: () => void;
    resetProduct: () => void;
    resetDtf: () => void;
    loadProduct: (input: ProductInput, savedCurrency: Currency) => void;
    loadDtf: (input: DtfInput, savedCurrency: Currency) => void;
};

const MAIN_EXPENSES: { key: ExpenseKey; label: string }[] = [
    { key: 'blank', label: 'Producto en blanco' },
    { key: 'personalization', label: 'Personalización' },
    { key: 'packaging', label: 'Empaque' },
    { key: 'labor', label: 'Mano de obra' },
    { key: 'other', label: 'Otros gastos' },
];

let expenseSequence = 0;

function createExpense(key: ExpenseKey, label: string): ProductExpense {
    expenseSequence++;

    return {
        id: `${key}-${Date.now()}-${expenseSequence}`,
        key,
        label,
        amount: '',
        basis: 'unit',
    };
}

/**
 * Plain copy of a form state, detached from its reactive source.
 */
export function cloneInput<T>(input: T): T {
    return JSON.parse(JSON.stringify(input)) as T;
}

/**
 * State of the product and DTF calculators, which share the currency so the
 * cost of a print can be used in the product.
 */
export function useCalculator(
    settings: CalculatorSettings,
): UseCalculatorReturn {
    const currency = ref<Currency>(settings.defaultCurrency);
    const exchangeRate = ref<NumericInput>(settings.exchangeRate);

    const emptyProduct = (): ProductInput => ({
        name: '',
        quantity: 1,
        expenses: MAIN_EXPENSES.map(({ key, label }) =>
            createExpense(key, label),
        ),
        marginPercentage: settings.defaultMarginPercentage,
        ownPrice: '',
    });

    const emptyDtf = (): DtfInput => ({
        printableWidth: 58,
        length: 100,
        pricePerMeter: '',
        designWidth: '',
        designHeight: '',
        spacing: 0.5,
        quantity: '',
    });

    const product = reactive<ProductInput>(emptyProduct());
    const dtf = reactive<DtfInput>(emptyDtf());

    const productResult = computed(() => calculateProduct(product));
    const dtfResult = computed(() => calculateDtf(dtf));

    /**
     * Amounts produced by the last conversion, so switching back restores
     * the exact original value instead of a rounded round trip.
     */
    const conversionMemory = new Map<
        string,
        { original: number; currency: Currency; converted: number }
    >();

    /**
     * Switch currency, converting every amount already entered.
     */
    function setCurrency(next: Currency): void {
        const previous = currency.value;

        if (next === previous) {
            return;
        }

        const rate = toAmount(exchangeRate.value) || settings.exchangeRate;

        const convert = (key: string, amount: NumericInput): NumericInput => {
            if (amount === '') {
                return amount;
            }

            const memory = conversionMemory.get(key);
            const converted =
                memory &&
                memory.currency === next &&
                memory.converted === amount
                    ? memory.original
                    : roundMoney(convertAmount(amount, previous, next, rate));

            conversionMemory.set(key, {
                original: amount,
                currency: previous,
                converted,
            });

            return converted;
        };

        for (const expense of product.expenses) {
            expense.amount = convert(expense.id, expense.amount);
        }

        product.ownPrice = convert('ownPrice', product.ownPrice);
        dtf.pricePerMeter = convert('pricePerMeter', dtf.pricePerMeter);
        currency.value = next;
    }

    function addExpense(): void {
        product.expenses.push(createExpense('custom', ''));
    }

    function removeExpense(id: string): void {
        product.expenses = product.expenses.filter(
            (expense) => expense.id !== id,
        );
    }

    /**
     * Use the cost of a print as the personalization of the product. It
     * replaces the previous amount, so the print is never charged twice.
     */
    function applyDtfCost(): void {
        const cost = dtfResult.value?.costPerCopy;
        const personalization = product.expenses.find(
            (expense) => expense.key === 'personalization',
        );

        if (cost && personalization) {
            personalization.amount = roundMoney(cost);
            personalization.basis = 'unit';
        }
    }

    return {
        currency: readonly(currency),
        exchangeRate,
        product,
        dtf,
        productResult,
        dtfResult,
        setCurrency,
        addExpense,
        removeExpense,
        applyDtfCost,
        resetProduct: () => Object.assign(product, emptyProduct()),
        resetDtf: () => Object.assign(dtf, emptyDtf()),
        loadProduct: (input, savedCurrency) => {
            setCurrency(savedCurrency);
            Object.assign(product, cloneInput(input));
        },
        loadDtf: (input, savedCurrency) => {
            setCurrency(savedCurrency);
            Object.assign(dtf, cloneInput(input));
        },
    };
}
