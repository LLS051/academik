<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Save } from '@lucide/vue';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { formatCurrency } from '@/lib/formatters';
import { update as updateCalculator } from '@/routes/admin/settings/calculator';
import type { CalculatorSettings } from '@/types';

const props = defineProps<{
    settings: CalculatorSettings;
    canEdit: boolean;
}>();

const form = useForm({ ...props.settings });

const equivalentExample = computed(() =>
    formatCurrency(100 * (Number(form.exchangeRate) || 0), 'NIO'),
);

function save(): void {
    form.submit(updateCalculator(), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => form.defaults(),
    });
}
</script>

<template>
    <form novalidate @submit.prevent="save">
        <Card>
            <CardHeader>
                <CardTitle>Calculadora de costos</CardTitle>
                <CardDescription>
                    Valores con los que empieza la calculadora de los alumnos y
                    del equipo.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <fieldset
                    :disabled="!canEdit"
                    class="grid items-start gap-5 sm:grid-cols-3"
                >
                    <div class="grid gap-2">
                        <Label for="calculator-rate">
                            Tipo de cambio (C$ por US$1)
                        </Label>
                        <Input
                            id="calculator-rate"
                            v-model="form.exchangeRate"
                            type="number"
                            min="1"
                            step="0.0001"
                            :aria-invalid="Boolean(form.errors.exchangeRate)"
                        />
                        <p class="text-xs text-muted-foreground">
                            US$100.00 equivalen a {{ equivalentExample }}.
                        </p>
                        <InputError :message="form.errors.exchangeRate" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="calculator-margin">
                            Margen inicial (%)
                        </Label>
                        <Input
                            id="calculator-margin"
                            v-model="form.defaultMarginPercentage"
                            type="number"
                            min="0"
                            max="95"
                            step="1"
                            :aria-invalid="
                                Boolean(form.errors.defaultMarginPercentage)
                            "
                        />
                        <p class="text-xs text-muted-foreground">
                            Parte del precio de venta que queda de ganancia.
                        </p>
                        <InputError
                            :message="form.errors.defaultMarginPercentage"
                        />
                    </div>
                    <div class="grid gap-2">
                        <Label for="calculator-currency">Moneda inicial</Label>
                        <Select
                            v-model="form.defaultCurrency"
                            :disabled="!canEdit"
                        >
                            <SelectTrigger
                                id="calculator-currency"
                                class="w-full"
                            >
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="NIO">
                                    Córdobas (C$)
                                </SelectItem>
                                <SelectItem value="USD">
                                    Dólares (US$)
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.defaultCurrency" />
                    </div>
                </fieldset>
            </CardContent>
            <CardFooter class="justify-end border-t pt-6">
                <p v-if="!canEdit" class="text-sm text-muted-foreground">
                    Solo el Super Admin puede cambiar estos valores.
                </p>
                <Button
                    v-else
                    type="submit"
                    :disabled="!form.isDirty || form.processing"
                >
                    <Save />
                    Guardar cambios
                </Button>
            </CardFooter>
        </Card>
    </form>
</template>
