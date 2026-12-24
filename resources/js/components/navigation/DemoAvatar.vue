<script setup lang="ts">
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { getInitials } from '@/composables/useInitials';
import { cn } from '@/lib/utils';

const props = defineProps<{
    name: string;
    class?: string;
}>();
</script>

<template>
    <Avatar :class="cn('size-8 rounded-lg', props.class)">
        <AvatarFallback
            class="rounded-lg bg-primary text-xs font-semibold text-primary-foreground"
        >
            {{ getInitials(name) }}
        </AvatarFallback>
    </Avatar>
</template>
