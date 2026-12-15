# The Royal Taste — QR Restaurant Ordering & Live Kitchen Console

A modern, mobile-first QR table ordering web application with real-time kitchen order tracking and a Sanctum-protected Admin Console built with **Laravel**, **Vue 3 (Composition API)**, **Pinia**, **Tailwind CSS**, **Laravel Reverb**, and **Razorpay (Test Mode)**.

---

## Features

- **Customer Dine-In Flow (Mobile-First, No Login)**
  - Scan table QR code (`/menu?table=5`) to bind table number automatically
  - Sticky category tabs, instant search, Veg/Non-Veg filter pills, `+ / -` quantity stepper, and floating cart bar
  - Cart & checkout with per-item cooking instructions, 5% GST calculation, Razorpay Online Payment (UPI/Card/Netbanking), or **Pay at Counter**
  - Server-side price calculation and HMAC SHA256 signature verification (`Utility::verifyPaymentSignature`)
  - Live Order Tracking (`/order/:id`) via Laravel Echo + Reverb WebSockets (with automatic 5-second polling fallback) and prep-time countdown

- **Admin Panel (`/admin`)**
  - **Live Orders Kanban**: `New` | `Accepted` | `Preparing` | `Ready` | `Completed` with real-time updates, bell chime notifications, prep-time acceptance modal, and rejection modal
  - **Dashboard**: Today's orders, today's revenue, pending orders, available dishes, and Top-Selling Items Chart (`chart.js`)
  - **Menu Management**: Full CRUD with image upload (`storage/app/public`), category, price, Veg/Non-Veg toggle, and stock availability toggle
  - **Tables & QR Codes**: Bulk create tables, generate QR codes on the frontend (`qrcode`), download individual PNGs, and print all tables on an A4 layout
  - **Light & Dark Mode** toggle in the admin topbar

---

## Setup Instructions

1. **Install PHP & JavaScript dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Configure environment (`.env`)**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update your database, Razorpay test keys, and Reverb variables in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=TheRoyalTaste
   DB_USERNAME=root
   DB_PASSWORD=

   RAZORPAY_KEY_ID=your_razorpay_test_key_id
   RAZORPAY_KEY_SECRET=your_razorpay_test_key_secret

   BROADCAST_CONNECTION=reverb
   REVERB_APP_ID=845123
   REVERB_APP_KEY=theroyaltastekey
   REVERB_APP_SECRET=theroyaltastesecret
   REVERB_HOST="localhost"
   REVERB_PORT=8080
   REVERB_SCHEME=http

   VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
   VITE_REVERB_HOST="${REVERB_HOST}"
   VITE_REVERB_PORT="${REVERB_PORT}"
   VITE_REVERB_SCHEME="${REVERB_SCHEME}"
   ```

3. **Run database migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```
   This seeds:
   - **Admin user**: `admin@restaurant.com` / `password`
   - **10 Dining Tables** (`1` to `10`)
   - **18 Menu Items** across Starters, Mains, Biryani & Rice, Breads, Beverages, and Desserts

4. **Link public storage (for menu item image uploads)**
   ```bash
   php artisan storage:link
   ```

5. **Run the application**
   Open separate terminals for:
   ```bash
   # Terminal 1: Laravel API & SPA server
   php artisan serve

   # Terminal 2: Vite frontend dev server (or `npm run build` for production)
   npm run dev

   # Terminal 3: Laravel Reverb WebSocket server (optional; app falls back to 5s polling if stopped)
   php artisan reverb:start
   ```

---

## Key URLs

- **Customer Home**: `http://127.0.0.1:8000/`
- **Table Menu (example Table 5)**: `http://127.0.0.1:8000/menu?table=5`
- **Admin Login**: `http://127.0.0.1:8000/admin/login`
