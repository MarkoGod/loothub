<script setup lang="ts">
import { Star } from '@lucide/vue';

withDefaults(
    defineProps<{
        rating: number | null;
        count?: number;
        showCount?: boolean;
    }>(),
    { count: 0, showCount: true },
);
</script>

<template>
    <span
        v-if="rating !== null"
        class="inline-flex items-center gap-1 text-xs"
        :title="`${rating} out of 5 from ${count} reviews`"
    >
        <Star class="size-3.5 fill-amber-400 text-amber-400" />
        <span class="font-medium">{{ rating.toFixed(1) }}</span>
        <span v-if="showCount" class="text-muted-foreground">({{ count }})</span>
    </span>
    <span v-else class="text-xs text-muted-foreground">No reviews yet</span>
</template>
