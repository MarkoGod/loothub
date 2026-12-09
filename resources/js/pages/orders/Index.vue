<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import ReviewForm from '@/components/ReviewForm.vue';
import StarRating from '@/components/StarRating.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { index as listingsIndex } from '@/routes/listings';
import { index as ordersIndex, update } from '@/routes/orders';

type Order = {
    id: number;
    title: string;
    game: string;
    price: string;
    status: 'pending' | 'in_progress' | 'completed';
    next_status: string | null;
    buyer: string;
    seller: string;
    created_at: string;
    review: { rating: number; comment: string | null } | null;
    can_review: boolean;
};

defineProps<{
    purchases: Order[];
    sales: Order[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Orders', href: ordersIndex() }],
    },
});

const statusLabels: Record<string, string> = {
    pending: 'Pending',
    in_progress: 'In progress',
    completed: 'Completed',
};

const actionLabels: Record<string, string> = {
    in_progress: 'Start working',
    completed: 'Mark as completed',
};

function statusVariant(status: string) {
    return status === 'completed' ? 'default' : 'secondary';
}
</script>

<template>
    <Head title="Orders" />

    <div class="flex flex-col gap-10 p-4">
        <section class="flex flex-col gap-4">
            <div>
                <h1 class="text-2xl font-semibold">My purchases</h1>
                <p class="text-sm text-muted-foreground">
                    Things you have bought on LootHub
                </p>
            </div>

            <div
                v-if="!purchases.length"
                class="rounded-xl border border-dashed p-8 text-center text-muted-foreground"
            >
                You haven't bought anything yet.
                <Link :href="listingsIndex()" class="underline underline-offset-4">
                    Browse the marketplace
                </Link>
            </div>

            <div
                v-for="order in purchases"
                :key="order.id"
                class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div>
                    <p class="text-xs text-muted-foreground">{{ order.game }}</p>
                    <p class="font-medium">{{ order.title }}</p>
                    <p class="text-xs text-muted-foreground">
                        from {{ order.seller }} · {{ order.created_at }}
                    </p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="font-semibold">€{{ order.price }}</span>
                    <Badge :variant="statusVariant(order.status)">
                        {{ statusLabels[order.status] }}
                    </Badge>
                </div>

                <ReviewForm v-if="order.can_review" :order-id="order.id" />

                <div
                    v-else-if="order.review"
                    class="w-full text-sm text-muted-foreground"
                >
                    <StarRating :rating="order.review.rating" :show-count="false" />
                    <span v-if="order.review.comment" class="ml-2 italic">
                        "{{ order.review.comment }}"
                    </span>
                </div>
            </div>
        </section>

        <section class="flex flex-col gap-4">
            <div>
                <h2 class="text-2xl font-semibold">My sales</h2>
                <p class="text-sm text-muted-foreground">
                    Orders from buyers that you need to deliver
                </p>
            </div>

            <div
                v-if="!sales.length"
                class="rounded-xl border border-dashed p-8 text-center text-muted-foreground"
            >
                No sales yet.
            </div>

            <div
                v-for="order in sales"
                :key="order.id"
                class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div>
                    <p class="text-xs text-muted-foreground">{{ order.game }}</p>
                    <p class="font-medium">{{ order.title }}</p>
                    <p class="text-xs text-muted-foreground">
                        bought by {{ order.buyer }} · {{ order.created_at }}
                    </p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="font-semibold">€{{ order.price }}</span>
                    <Badge :variant="statusVariant(order.status)">
                        {{ statusLabels[order.status] }}
                    </Badge>
                    <Button v-if="order.next_status" as-child size="sm">
                        <Link :href="update(order.id)" as="button" preserve-scroll>
                            {{ actionLabels[order.next_status] }}
                        </Link>
                    </Button>
                </div>
            </div>
        </section>
    </div>
</template>
