<script setup lang="ts">
import ConsentCheckbox from '@/components/student/ConsentCheckbox.vue';

const sharesDataWithProviders = defineModel<boolean>(
    'sharesDataWithProviders',
    { required: true },
);
const allowsImageUse = defineModel<boolean>('allowsImageUse', {
    required: true,
});
const wantsPromotions = defineModel<boolean>('wantsPromotions', {
    required: true,
});
</script>

<template>
    <div class="space-y-3">
        <ConsentCheckbox v-model="sharesDataWithProviders">
            Autorizo a Colibrí Academy a compartir los datos estrictamente
            necesarios con proveedores aliados para acceder a descuentos y
            beneficios exclusivos.
        </ConsentCheckbox>
        <ConsentCheckbox v-model="allowsImageUse">
            Autorizo el uso de mi imagen, fotografías y videos con fines
            publicitarios y promocionales.
        </ConsentCheckbox>
        <ConsentCheckbox v-model="wantsPromotions">
            Deseo recibir promociones, novedades e información sobre próximos
            cursos y descuentos.
        </ConsentCheckbox>
    </div>
</template>
