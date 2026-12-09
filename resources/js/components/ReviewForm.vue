<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Star } from '@lucide/vue';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { store } from '@/routes/reviews';

const props = defineProps<{ orderId: number }>();

const form = useForm({ rating: 0, comment: '' });
const hovered = ref(0);

function submit() {
    form.post(store(props.orderId).url, { preserveScroll: true });
}
</script>

<template>
    <form
        class="flex w-full flex-col gap-3 rounded-lg bg-muted/50 p-3"
        @submit.prevent="submit"
    >
        <p class="text-sm font-medium">How was this seller?</p>

        <div class="flex gap-1" @mouseleave="hovered = 0">
            <button
                v-for="star in 5"
                :key="star"
                type="button"
                :aria-label="`${star} star${star > 1 ? 's' : ''}`"
                @click="form.rating = star"
                @mouseenter="hovered = star"
            >
                <Star
                    class="size-6 transition-colors"
                    :class="
                        star <= (hovered || form.rating)
                            ? 'fill-amber-400 text-amber-400'
                            : 'text-muted-foreground'
                    "
                />
            </button>
        </div>
        <InputError :message="form.errors.rating" />

        <textarea
            v-model="form.comment"
            rows="2"
            placeholder="Optional comment..."
            class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
        />
        <InputError :message="form.errors.comment" />

        <div>
            <Button size="sm" :disabled="form.processing || form.rating === 0">
                Submit review
            </Button>
        </div>
    </form>
</template>
