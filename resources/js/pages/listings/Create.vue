<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import ListingController from '@/actions/App/Http/Controllers/ListingController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index as listingsIndex, mine } from '@/routes/listings';

const props = defineProps<{
    games: { id: number; name: string }[];
    types: string[];
    listing?: {
        id: number;
        game_id: number;
        type: string;
        title: string;
        description: string;
        price: string;
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Marketplace', href: listingsIndex() }],
    },
});

const isEditing = computed(() => props.listing !== undefined);

const formAction = computed(() =>
    props.listing
        ? ListingController.update.form(props.listing.id)
        : ListingController.store.form(),
);

const typeLabels: Record<string, string> = {
    account: 'Account',
    item: 'Item',
    boost: 'Boost',
    currency: 'Currency',
};

const fieldClass =
    'w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none dark:bg-input/30';
</script>

<template>
    <Head :title="isEditing ? 'Edit listing' : 'Sell something'" />

    <div class="flex max-w-2xl flex-col gap-6 p-4">
        <Heading
            :title="isEditing ? 'Edit listing' : 'Sell something'"
            :description="
                isEditing
                    ? 'Update the details of your listing'
                    : 'Create a new listing on the LootHub marketplace'
            "
        />

        <Form
            v-bind="formAction"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="game_id">Game</Label>
                    <select
                        id="game_id"
                        name="game_id"
                        :class="[fieldClass, 'h-9']"
                    >
                        <option value="">Choose a game</option>
                        <option
                            v-for="game in games"
                            :key="game.id"
                            :value="game.id"
                            :selected="listing?.game_id === game.id"
                        >
                            {{ game.name }}
                        </option>
                    </select>
                    <InputError :message="errors.game_id" />
                </div>

                <div class="grid gap-2">
                    <Label for="type">Type</Label>
                    <select id="type" name="type" :class="[fieldClass, 'h-9']">
                        <option value="">Choose a type</option>
                        <option
                            v-for="type in types"
                            :key="type"
                            :value="type"
                            :selected="listing?.type === type"
                        >
                            {{ typeLabels[type] ?? type }}
                        </option>
                    </select>
                    <InputError :message="errors.type" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="title">Title</Label>
                <Input
                    id="title"
                    name="title"
                    :default-value="listing?.title"
                    placeholder="e.g. Rank boost to Diamond"
                />
                <InputError :message="errors.title" />
            </div>

            <div class="grid gap-2">
                <Label for="description">Description</Label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    :value="listing?.description"
                    placeholder="What exactly is the buyer getting? Delivery time, requirements..."
                    :class="[fieldClass, 'py-2']"
                />
                <InputError :message="errors.description" />
            </div>

            <div class="grid gap-2 sm:w-48">
                <Label for="price">Price (€)</Label>
                <Input
                    id="price"
                    name="price"
                    type="number"
                    step="0.01"
                    min="1"
                    :default-value="listing?.price"
                    placeholder="49.99"
                />
                <InputError :message="errors.price" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing">
                    {{ isEditing ? 'Save changes' : 'Publish listing' }}
                </Button>
                <Link
                    :href="isEditing ? mine() : listingsIndex()"
                    class="text-sm text-muted-foreground underline-offset-4 hover:underline"
                >
                    Cancel
                </Link>
            </div>
        </Form>
    </div>
</template>
