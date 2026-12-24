<script setup lang="ts">
import { Check, Copy, MessageCircle } from '@lucide/vue';
import { useClipboard } from '@vueuse/core';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import type { AccessLink } from '@/types';

const accessLink = defineModel<AccessLink | null>({ required: true });

const { copy, copied } = useClipboard({ legacy: true });

const whatsappUrl = computed(() => {
    if (!accessLink.value?.phone) {
        return null;
    }

    const message = `¡Hola, ${accessLink.value.name}! Tu cuenta de Colibrí Academy está lista. Entrá a este enlace para elegir tu contraseña (vence en 7 días): ${accessLink.value.url}`;

    return `https://wa.me/${accessLink.value.phone}?text=${encodeURIComponent(message)}`;
});
</script>

<template>
    <Dialog
        :open="accessLink !== null"
        @update:open="accessLink = $event ? accessLink : null"
    >
        <DialogContent v-if="accessLink" class="sm:max-w-lg">
            <DialogHeader>
                <DialogTitle>Enlace de acceso</DialogTitle>
                <DialogDescription>
                    Mandáselo solo a {{ accessLink.name }} para que elija su
                    contraseña. Vence en 7 días y sirve una sola vez.
                </DialogDescription>
            </DialogHeader>
            <div class="flex gap-2">
                <Input
                    :model-value="accessLink.url"
                    readonly
                    aria-label="Enlace de acceso"
                    @focus="($event.target as HTMLInputElement).select()"
                />
                <Button variant="outline" @click="copy(accessLink.url)">
                    <component :is="copied ? Check : Copy" />
                    {{ copied ? 'Copiado' : 'Copiar' }}
                </Button>
            </div>
            <DialogFooter class="gap-2">
                <Button variant="outline" @click="accessLink = null">
                    Cerrar
                </Button>
                <Button v-if="whatsappUrl" as-child>
                    <a :href="whatsappUrl" target="_blank" rel="noopener">
                        <MessageCircle />
                        Enviar por WhatsApp
                    </a>
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
