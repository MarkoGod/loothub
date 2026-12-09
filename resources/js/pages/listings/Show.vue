<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Star } from '@lucide/vue';
import StarRating from '@/components/StarRating.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { index as listingsIndex } from '@/routes/listings';
import { store as buy } from '@/routes/orders';

defineProps<{
    listing: {
        id: number;
        title: string;
        description: string;
        type: string;
        price: string;
        status: string;
        game: string;
        game_slug: string;
        created_at: string;
        is_own: boolean;
        can_buy: boolean;
    };
    seller: {
        name: string;
        member_since: string;
        rating: number | null;
        reviews_count: number;
        sales_count: number;
    };
    reviews: {
        id: number;
        rating: number;
        comment: string | null;
        buyer: string;
        created_at: string;
    }[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Marketplace', href: listingsIndex() }],
    },
});

const typeLabels: Record<string, string> = {
    account: 'Account',
    item: 'Item',
    boost: 'Boost',
    currency: 'Currency',
};
</script>

<template>
    <Head :title="listing.title" />

    <div class="flex flex-col gap-6 p-4">
        <Link
            :href="listingsIndex()"
            class="inline-flex w-fit items-center gap-1 text-sm text-muted-foreground hover:text-foreground"
        >
            <ArrowLeft class="size-4" /> Back to marketplace
        </Link>

        <div class="grid gap-6 lg:grid-cols-3">
            <div
                class="flex flex-col gap-4 rounded-xl border border-sidebar-border/70 p-6 lg:col-span-2 dark:border-sidebar-border"
            >
                <div class="flex flex-wrap items-center gap-2">
                    <Link
                        :href="listingsIndex({ query: { game: listing.game_slug } })"
                        class="text-sm text-muted-foreground hover:underline"
                    >
                        {{ listing.game }}
                    </Link>
                    <Badge variant="secondary">
                        {{ typeLabels[listing.type] ?? listing.type }}
                    </Badge>
                    <Badge v-if="listing.status === 'sold'" variant="destructive">
                        Sold
                    </Badge>
                </div>

                <h1 class="text-2xl font-semibold">{{ listing.title }}</h1>

                <p class="whitespace-pre-line text-muted-foreground">
                    {{ listing.description }}
                </p>

                <p class="text-xs text-muted-foreground">
                    Listed {{ listing.created_at }}
                </p>
            </div>

            <div class="flex flex-col gap-4">
                <div
                    class="flex flex-col gap-4 rounded-xl border border-sidebar-border/70 p-6 dark:border-sidebar-border"
                >
                    <span class="text-3xl font-semibold">€{{ listing.price }}</span>

                    <Button v-if="listing.can_buy" as-child class="w-full">
                        <Link :href="buy(listing.id)" as="button">Buy now</Link>
                    </Button>
                    <Badge
                        v-else-if="listing.is_own"
                        variant="outline"
                        class="w-full py-2"
                    >
                        This is your listing
                    </Badge>
                    <Badge v-else variant="outline" class="w-full py-2">
                        No longer available
                    </Badge>
                </div>

                <div
                    class="flex flex-col gap-2 rounded-xl border border-sidebar-border/70 p-6 dark:border-sidebar-border"
                >
                    <p class="text-xs uppercase tracking-wide text-muted-foreground">
                        Seller
                    </p>
                    <p class="text-lg font-medium">{{ seller.name }}</p>
                    <StarRating :rating="seller.rating" :count="seller.reviews_count" />
                    <p class="text-xs text-muted-foreground">
                        {{ seller.sales_count }} sales · member since
                        {{ seller.member_since }}
                    </p>
                </div>
            </div>
        </div>

        <section class="flex flex-col gap-3">
            <h2 class="text-lg font-semibold">
                Recent reviews for {{ seller.name }}
            </h2>

            <div
                v-if="!reviews.length"
                class="rounded-xl border border-dashed p-6 text-center text-sm text-muted-foreground"
            >
                This seller has no reviews yet.
            </div>

            <div
                v-for="review in reviews"
                :key="review.id"
                class="flex flex-col gap-1 rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="flex items-center gap-2">
                    <span class="flex">
                        <Star
                            v-for="i in 5"
                            :key="i"
                            class="size-4"
                            :class="
                                i <= review.rating
                                    ? 'fill-amber-400 text-amber-400'
                                    : 'text-muted-foreground'
                            "
                        />
                    </span>
                    <span class="text-xs text-muted-foreground">
                        {{ review.buyer }} · {{ review.created_at }}
                    </span>
                </div>
                <p v-if="review.comment" class="text-sm">{{ review.comment }}</p>
            </div>
        </section>
    </div>
</template>
