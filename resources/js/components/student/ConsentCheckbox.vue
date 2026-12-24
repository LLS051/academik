<script setup lang="ts">
import { useId } from 'vue';
import InputError from '@/components/InputError.vue';
import { Checkbox } from '@/components/ui/checkbox';

defineProps<{ error?: string }>();

const checked = defineModel<boolean>({ required: true });
const id = useId();
</script>

<template>
    <div>
        <div class="flex items-start gap-3">
            <Checkbox
                :id="id"
                v-model="checked"
                class="mt-0.5 size-5"
                :aria-invalid="Boolean(error)"
            />
            <label :for="id" class="cursor-pointer text-sm leading-snug">
                <slot />
            </label>
        </div>
        <InputError :message="error" class="ml-8" />
    </div>
</template>
