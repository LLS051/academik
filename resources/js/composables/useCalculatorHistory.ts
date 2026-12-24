import type { Ref } from 'vue';
import { onMounted, readonly, ref } from 'vue';
import { cloneInput } from '@/composables/useCalculator';
import type {
    CalculatorHistoryEntry,
    Currency,
    DtfInput,
    ProductInput,
} from '@/types';

type NewEntry = { currency: Currency } & (
    | { tool: 'product'; input: ProductInput }
    | { tool: 'dtf'; input: DtfInput }
);

export type SaveOutcome = 'saved' | 'duplicate' | 'failed';

export type UseCalculatorHistoryReturn = {
    entries: Readonly<Ref<readonly CalculatorHistoryEntry[]>>;
    save: (entry: NewEntry) => SaveOutcome;
    remove: (id: string) => boolean;
    restore: (entry: CalculatorHistoryEntry) => boolean;
};

function isEntry(value: unknown): value is CalculatorHistoryEntry {
    const entry = value as Partial<CalculatorHistoryEntry> | null;

    if (typeof entry?.id !== 'string' || typeof entry.savedAt !== 'string') {
        return false;
    }

    return entry.tool === 'product'
        ? Array.isArray(entry.input?.expenses)
        : entry.tool === 'dtf' && typeof entry.input === 'object';
}

/**
 * Saved calculations, newest first. The prototype has no real accounts, so
 * they are kept in the browser, separately for each portal.
 */
export function useCalculatorHistory(
    portal: 'admin' | 'student',
): UseCalculatorHistoryReturn {
    const storageKey = `calculator-history:${portal}`;
    const entries = ref<CalculatorHistoryEntry[]>([]);

    function read(): CalculatorHistoryEntry[] {
        try {
            const stored: unknown = JSON.parse(
                localStorage.getItem(storageKey) ?? '[]',
            );

            return Array.isArray(stored) ? stored.filter(isEntry) : [];
        } catch {
            return [];
        }
    }

    function write(next: CalculatorHistoryEntry[]): boolean {
        try {
            localStorage.setItem(storageKey, JSON.stringify(next));
        } catch {
            return false;
        }

        entries.value = next;

        return true;
    }

    function save(entry: NewEntry): SaveOutcome {
        // Read again, since another tab may have saved in the meantime.
        const stored = read();
        const latest = stored.find(({ tool }) => tool === entry.tool);

        if (
            latest?.currency === entry.currency &&
            JSON.stringify(latest.input) === JSON.stringify(entry.input)
        ) {
            entries.value = stored;

            return 'duplicate';
        }

        const saved = write([
            {
                ...cloneInput(entry),
                id: `${Date.now()}-${Math.random().toString(36).slice(2)}`,
                savedAt: new Date().toISOString(),
            },
            ...stored,
        ]);

        return saved ? 'saved' : 'failed';
    }

    onMounted(() => {
        entries.value = read();
    });

    return {
        entries: readonly(entries) as Readonly<
            Ref<readonly CalculatorHistoryEntry[]>
        >,
        save,
        remove: (id) => write(read().filter((entry) => entry.id !== id)),
        restore: (entry) =>
            write(
                [...read(), entry].sort((a, b) =>
                    b.savedAt.localeCompare(a.savedAt),
                ),
            ),
    };
}
