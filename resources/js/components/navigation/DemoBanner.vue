<script setup lang="ts">
import { FlaskConical } from '@lucide/vue';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
</script>

<template>
    <TooltipProvider :delay-duration="150">
        <Tooltip>
            <TooltipTrigger as-child>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full border border-warning/30 bg-warning-soft px-2.5 py-1 text-xs font-medium text-warning"
                >
                    <FlaskConical class="size-3.5" />
                    <span class="hidden sm:inline">
                        Prototipo de demostración
                    </span>
                    <span class="sm:hidden">Demo</span>
                </span>
            </TooltipTrigger>
            <TooltipContent class="max-w-64 text-center">
                Los documentos, materiales y proveedores son de muestra. Los
                cambios que hagas sí se guardan.
            </TooltipContent>
        </Tooltip>
    </TooltipProvider>
</template>
