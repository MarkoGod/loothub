# LootHub

A small gaming marketplace where players buy and sell game accounts, items, boosts and in-game currency. Built as a learning project to get hands-on with the Laravel + Inertia + Vue stack.

## Features

- **Marketplace:** browse active listings with search, game and type filters, price sorting and pagination. Filters update the page without a reload, via Inertia partial visits.
- **Listing page:** full description, price, the seller's rating, number of sales and their latest reviews.
- **Sell something:** create a listing through a validated form (Form Request on the server, errors shown inline in Vue).
- **My listings:** sellers can edit or delete their own listings while they are still for sale (enforced by a `ListingPolicy`). Sold listings are kept, because orders and reviews point to them.
- **Orders:** buy a listing in one click. The purchase runs in a database transaction with a row lock, so two buyers can't buy the same listing at the same time.
- **Order workflow:** sellers move orders through `pending → in progress → completed`. A policy makes sure only the seller can do this.
- **Seller ratings:** after an order is completed, the buyer can rate the seller (1–5 stars plus a comment), once per order. Average ratings are calculated in the database with `withAvg` / `withCount` and shown on every listing.
- **Events and queues:** `OrderPlaced` and `OrderStatusUpdated` events trigger **queued listeners** that email the seller and the buyer, so the request never waits on mail.
- **Public REST API:** `GET /api/listings` and `GET /api/listings/{id}`, with API Resources, filters, pagination and rate limiting.
- **Auth:** registration, login, email verification and 2FA from the Laravel Vue starter kit.
- **Tests:** 74 feature tests (PHPUnit), covering filters, validation, purchases, authorization, notifications, reviews and the API.

## Tech stack

| Layer    | Tech                                                    |
| -------- | ------------------------------------------------------- |
| Backend  | Laravel 13, PHP 8.3+, Eloquent, Form Requests, Policies   |
| Frontend | Vue 3 + TypeScript, Inertia.js, Tailwind CSS, Wayfinder  |
| Async    | Laravel events, queued listeners, notifications         |
| API      | API Resources, rate limiting, Sanctum                   |
| Database | SQLite locally (MySQL-ready)                            |
| Testing  | PHPUnit feature tests                                   |

## Running it locally

```bash
git clone https://github.com/MarkoGod/loothub.git
cd loothub
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

Then run these in three terminals:

```bash
php artisan serve        # or use Laravel Herd
npm run dev              # Vite dev server
php artisan queue:work   # processes the queued email notifications
```

Log in with the seeded demo account: `marko@loothub.test` / `password123`.

Emails are written to `storage/logs/laravel.log` (`MAIL_MAILER=log`).

Run the tests with:

```bash
php artisan test
```

## API example

```
GET /api/listings?game=world-of-warcraft&type=boost&per_page=5
```

```json
{
  "data": [
    {
      "id": 4,
      "title": "Leveling boost 1 to 60",
      "type": "boost",
      "price": 161.54,
      "currency": "EUR",
      "status": "active",
      "game": { "name": "World of Warcraft", "slug": "world-of-warcraft" },
      "seller": "Dr. Heather Casper Sr.",
      "created_at": "2026-12-04T14:05:43+00:00"
    }
  ],
  "meta": { "current_page": 1, "total": 3 }
}
```

## Project structure (the interesting parts)

```
app/
├── Events/                 OrderPlaced, OrderStatusUpdated
├── Http/Controllers/       ListingController, OrderController, ReviewController, Api/ListingController
├── Http/Requests/          StoreListingRequest, UpdateListingRequest, StoreReviewRequest
├── Http/Resources/         ListingResource
├── Listeners/              queued listeners that send the notifications
├── Models/                 Game, Listing, Order, Review, User
├── Notifications/          NewOrderNotification, OrderStatusNotification
└── Policies/               ListingPolicy, OrderPolicy
resources/js/pages/
├── listings/Index.vue      marketplace with filters
├── listings/Show.vue       listing page with seller reviews
├── listings/Create.vue     sell / edit form
├── listings/Mine.vue       the seller's own listings
└── orders/Index.vue        purchases and sales
tests/Feature/              ListingIndexTest, ListingShowTest, ListingCreateTest, ManageListingsTest, OrderTest, ReviewTest, ListingApiTest
```

## How I built it

I built this with AI coding tools (Claude Code) as a pair programmer. I set the direction, ran every step locally, reviewed the generated code, and tested each feature in the browser and with the test suite before moving on. I used it to learn the Laravel way of doing things (Form Requests, Policies, queued listeners, API Resources) quickly, while making sure I understand what every part does and why.

## Ideas for next steps

- Image uploads for listings
- Real-time order updates with Laravel Reverb
- Switch to MySQL and deploy
