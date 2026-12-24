<script setup lang="ts">
import { FileDown, RotateCcw, Save } from '@lucide/vue';
import { Button } from '@/components/ui/button';

defineProps<{
    /** Whether there is a result to save or download. */
    hasResult: boolean;
}>();

const emit = defineEmits<{
    save: [];
    download: [];
    reset: [];
}>();
</script>

<template>
    <div class="grid gap-2">
        <Button :disabled="!hasResult" @click="emit('save')">
            <Save />
            Guardar
        </Button>
        <Button
            variant="outline"
            :disabled="!hasResult"
            @click="emit('download')"
        >
            <FileDown />
            Descargar PDF
        </Button>
        <Button variant="ghost" @click="emit('reset')">
            <RotateCcw />
            Nuevo cálculo
        </Button>
    </div>
</template>
