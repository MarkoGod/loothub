<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { create, destroy, edit, mine, show } from '@/routes/listings';

defineProps<{
    listings: {
        id: number;
        title: string;
        type: string;
        price: string;
        status: string;
        game: string;
        created_at: string;
    }[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'My listings', href: mine() }],
    },
});

function remove(id: number, title: string) {
    if (confirm(`Delete "${title}"? This can't be undone.`)) {
        router.delete(destroy(id).url, { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="My listings" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">My listings</h1>
                <p class="text-sm text-muted-foreground">
                    Everything you have put up for sale
                </p>
            </div>
            <Button as-child>
                <Link :href="create()">Sell something</Link>
            </Button>
        </div>

        <div
            v-if="!listings.length"
            class="rounded-xl border border-dashed p-10 text-center text-muted-foreground"
        >
            You haven't listed anything yet.
        </div>

        <div
            v-for="listing in listings"
            :key="listing.id"
            class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border"
        >
            <div>
                <p class="text-xs text-muted-foreground">{{ listing.game }}</p>
                <Link
                    :href="show(listing.id)"
                    class="font-medium underline-offset-4 hover:underline"
                >
                    {{ listing.title }}
                </Link>
                <p class="text-xs text-muted-foreground">
                    Listed {{ listing.created_at }}
                </p>
            </div>

            <div class="flex items-center gap-3">
                <span class="font-semibold">€{{ listing.price }}</span>
                <Badge :variant="listing.status === 'sold' ? 'default' : 'secondary'">
                    {{ listing.status === 'sold' ? 'Sold' : 'For sale' }}
                </Badge>

                <template v-if="listing.status === 'active'">
                    <Button as-child size="sm" variant="outline">
                        <Link :href="edit(listing.id)">Edit</Link>
                    </Button>
                    <Button
                        size="sm"
                        variant="destructive"
                        @click="remove(listing.id, listing.title)"
                    >
                        Delete
                    </Button>
                </template>
            </div>
        </div>
    </div>
</template>
