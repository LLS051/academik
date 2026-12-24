<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import LoginCover from '@/components/shared/LoginCover.vue';
import { useBrandTheme } from '@/composables/useBrandTheme';

defineProps<{
    title?: string;
    description?: string;
}>();

useBrandTheme();

const page = usePage();
const cover = computed(() => page.props.loginCover);
</script>

<template>
    <div
        class="grid min-h-svh bg-background text-foreground lg:grid-cols-[min(100svh,58vw)_1fr]"
    >
        <LoginCover
            v-if="cover"
            :cover="cover"
            class="sticky top-0 hidden h-svh justify-end lg:flex"
        />

        <main class="flex flex-col">
            <LoginCover
                v-if="cover"
                :cover="cover"
                class="flex aspect-3/2 max-h-[38svh] w-full lg:hidden"
            />

            <div
                class="mx-auto flex w-full max-w-lg flex-1 flex-col px-6 py-10 sm:px-8 lg:justify-center"
            >
                <div v-if="title || description" class="mb-8">
                    <p class="text-xs font-semibold tracking-[0.3em] uppercase">
                        Portal estudiantil
                    </p>
                    <h1
                        v-if="title"
                        class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl"
                    >
                        {{ title }}
                    </h1>
                    <p v-if="description" class="mt-2 text-muted-foreground">
                        {{ description }}
                    </p>
                </div>
                <slot />
            </div>
        </main>
    </div>
</template>
