<script setup lang="ts">
import { Label } from '@/components/ui/label';
import { Switch } from '@/components/ui/switch';

defineProps<{
    id: string;
    label: string;
    description?: string;
}>();

const model = defineModel<boolean>({ required: true });
</script>

<template>
    <div class="flex items-start justify-between gap-4 py-4">
        <div class="space-y-0.5">
            <Label :for="id" class="text-sm font-medium">{{ label }}</Label>
            <p v-if="description" class="text-sm text-muted-foreground">
                {{ description }}
            </p>
        </div>
        <Switch :id="id" v-model="model" class="mt-0.5" />
    </div>
</template>
