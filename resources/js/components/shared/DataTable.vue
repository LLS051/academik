<script setup lang="ts" generic="T">
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { cn } from '@/lib/utils';
import type { DataTableColumn } from '@/types';

defineProps<{
    columns: DataTableColumn[];
    rows: T[];
    rowKey: (row: T) => string | number;
}>();

defineSlots<
    {
        empty?: () => unknown;
        toolbar?: () => unknown;
        footer?: () => unknown;
    } & Record<`cell-${string}`, (props: { row: T }) => unknown>
>();

const alignClass = (align?: DataTableColumn['align']): string =>
    align === 'right' ? 'text-right' : align === 'center' ? 'text-center' : '';
</script>

<template>
    <div class="overflow-hidden rounded-xl border bg-card shadow-xs">
        <div
            v-if="$slots.toolbar"
            class="flex flex-col gap-3 border-b p-4 sm:flex-row sm:flex-wrap sm:items-center"
        >
            <slot name="toolbar" />
        </div>

        <Table>
            <TableHeader class="bg-muted/50">
                <TableRow class="hover:bg-transparent">
                    <TableHead
                        v-for="column in columns"
                        :key="column.key"
                        :class="
                            cn(
                                'h-11 px-4 text-xs font-semibold tracking-wide uppercase',
                                alignClass(column.align),
                                column.class,
                            )
                        "
                    >
                        {{ column.label }}
                    </TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="row in rows" :key="rowKey(row)">
                    <TableCell
                        v-for="column in columns"
                        :key="column.key"
                        :class="
                            cn(
                                'px-4 py-3',
                                alignClass(column.align),
                                column.class,
                            )
                        "
                    >
                        <slot :name="`cell-${column.key}`" :row="row">
                            {{ (row as Record<string, unknown>)[column.key] }}
                        </slot>
                    </TableCell>
                </TableRow>
                <TableRow v-if="rows.length === 0" class="hover:bg-transparent">
                    <TableCell :colspan="columns.length" class="p-0">
                        <slot name="empty" />
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>

        <div v-if="$slots.footer" class="border-t">
            <slot name="footer" />
        </div>
    </div>
</template>
