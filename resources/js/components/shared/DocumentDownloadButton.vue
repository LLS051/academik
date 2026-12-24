<script setup lang="ts">
import { Download } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import type { ButtonVariants } from '@/components/ui/button';
import { file as documentFile } from '@/routes/documents';
import type { DemoDocument } from '@/types';

withDefaults(
    defineProps<{
        document: DemoDocument;
        variant?: ButtonVariants['variant'];
        size?: ButtonVariants['size'];
        iconOnly?: boolean;
    }>(),
    {
        variant: 'default',
        size: 'default',
        iconOnly: false,
    },
);
</script>

<template>
    <Button
        v-if="document.hasFile"
        :variant="variant"
        :size="size"
        :aria-label="`Descargar ${document.name}`"
        as-child
    >
        <a :href="documentFile.url(document.id, { query: { download: 1 } })">
            <Download />
            <template v-if="!iconOnly">Descargar</template>
        </a>
    </Button>
    <Button
        v-else
        :variant="variant"
        :size="size"
        disabled
        :aria-label="`${document.name} aún no tiene archivo`"
    >
        <Download />
        <template v-if="!iconOnly">Descargar</template>
    </Button>
</template>
