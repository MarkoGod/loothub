<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { watchDebounced } from '@vueuse/core';
import { reactive, watch } from 'vue';
import StarRating from '@/components/StarRating.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { create, index as listingsIndex, show } from '@/routes/listings';
import { store as buy } from '@/routes/orders';

type Listing = {
    id: number;
    is_own: boolean;
    title: string;
    type: string;
    price: string;
    game: string;
    seller: string;
    seller_rating: number | null;
    seller_reviews: number;
    created_at: string;
};

type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

const props = defineProps<{
    listings: Paginated<Listing>;
    games: { name: string; slug: string }[];
    types: string[];
    filters: { game: string; type: string; search: string; sort: string };
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Marketplace', href: listingsIndex() }],
    },
});

const form = reactive({ ...props.filters });

function applyFilters() {
    const query = Object.fromEntries(
        Object.entries(form).filter(([, value]) => value !== ''),
    );

    router.get(listingsIndex().url, query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

watch(() => [form.game, form.type, form.sort], applyFilters);
watchDebounced(() => form.search, applyFilters, { debounce: 300 });

function resetFilters() {
    Object.assign(form, { game: '', type: '', search: '', sort: 'newest' });
}

const typeLabels: Record<string, string> = {
    account: 'Account',
    item: 'Item',
    boost: 'Boost',
    currency: 'Currency',
};

const selectClass =
    'h-9 rounded-md border border-input bg-transparent px-3 text-sm shadow-xs focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none dark:bg-input/30';
</script>

<template>
    <Head title="Marketplace" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">Marketplace</h1>
                <p class="text-sm text-muted-foreground">
                    {{ listings.total }} active listings
                </p>
            </div>
            <Button as-child>
                <Link :href="create()">Sell something</Link>
            </Button>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <Input
                v-model="form.search"
                placeholder="Search listings..."
                class="w-full sm:w-64"
            />

            <select v-model="form.game" :class="selectClass">
                <option value="">All games</option>
                <option v-for="game in games" :key="game.slug" :value="game.slug">
                    {{ game.name }}
                </option>
            </select>

            <select v-model="form.type" :class="selectClass">
                <option value="">All types</option>
                <option v-for="type in types" :key="type" :value="type">
                    {{ typeLabels[type] ?? type }}
                </option>
            </select>

            <select v-model="form.sort" :class="selectClass">
                <option value="newest">Newest</option>
                <option value="price_asc">Price: low to high</option>
                <option value="price_desc">Price: high to low</option>
            </select>

            <button
                type="button"
                class="text-sm text-muted-foreground underline-offset-4 hover:underline"
                @click="resetFilters"
            >
                Reset
            </button>
        </div>

        <div
            v-if="listings.data.length"
            class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
        >
            <div
                v-for="listing in listings.data"
                :key="listing.id"
                class="relative flex flex-col gap-3 rounded-xl border border-sidebar-border/70 p-4 transition-colors hover:bg-accent/50 dark:border-sidebar-border"
            >
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-muted-foreground">
                        {{ listing.game }}
                    </span>
                    <Badge variant="secondary">
                        {{ typeLabels[listing.type] ?? listing.type }}
                    </Badge>
                </div>

                <Link
                    :href="show(listing.id)"
                    class="font-medium leading-snug hover:underline underline-offset-4 after:absolute after:inset-0"
                >
                    {{ listing.title }}
                </Link>

                <div class="mt-auto flex items-end justify-between">
                    <span class="text-xl font-semibold">€{{ listing.price }}</span>
                    <span
                        class="flex flex-col items-end gap-0.5 text-right text-xs text-muted-foreground"
                    >
                        <span>{{ listing.seller }}</span>
                        <StarRating
                            :rating="listing.seller_rating"
                            :count="listing.seller_reviews"
                        />
                        <span>{{ listing.created_at }}</span>
                    </span>
                </div>

                <Badge v-if="listing.is_own" variant="outline" class="w-full py-1.5">
                    Your listing
                </Badge>
                <Button v-else as-child size="sm" class="relative z-10">
                    <Link :href="buy(listing.id)" as="button" preserve-scroll>
                        Buy now
                    </Link>
                </Button>
            </div>
        </div>

        <div
            v-else
            class="rounded-xl border border-dashed p-10 text-center text-muted-foreground"
        >
            No listings match your filters.
        </div>

        <div
            v-if="listings.last_page > 1"
            class="flex items-center justify-center gap-4 text-sm"
        >
            <Link
                v-if="listings.prev_page_url"
                :href="listings.prev_page_url"
                preserve-scroll
                class="underline-offset-4 hover:underline"
            >
                ← Previous
            </Link>
            <span class="text-muted-foreground">
                Page {{ listings.current_page }} of {{ listings.last_page }}
            </span>
            <Link
                v-if="listings.next_page_url"
                :href="listings.next_page_url"
                preserve-scroll
                class="underline-offset-4 hover:underline"
            >
                Next →
            </Link>
        </div>
    </div>
</template>
