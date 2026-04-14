# FitTrack - Gym Membership System

A full-stack Gym Membership Management System built with **Laravel 11**, **Inertia.js**, and **Vue 3**.

## Features

- 🏋️ Member management (Full CRUD)
- 💳 Membership plans (Full CRUD)
- 🔐 Authentication & middleware-protected routes
- 🌐 Public REST API endpoints
- 📰 Public API consumption via Axios (fitness quotes)
- 🎨 Landing page with SEO meta tags
- 📊 Admin dashboard with statistics
- 🌱 Database seeders with mock data

## Tech Stack

- **Backend:** Laravel 11, MySQL
- **Frontend:** Vue 3 (Composition API), Inertia.js, TailwindCSS
- **HTTP:** Axios for external API calls

## Setup Instructions

```bash
# 1. Install PHP dependencies
composer install

# 2. Install JS dependencies
npm install

# 3. Copy env file
cp .env.example .env
php artisan key:generate

# 4. Configure your database in .env, then:
php artisan migrate --seed

# 5. Run dev servers
php artisan serve
npm run dev
```

**Default admin login:**
- Email: `admin@fittrack.test`
- Password: `password`

## Rubric Coverage

| Requirement | Location |
|---|---|
| CRUD via Inertia | `MemberController`, `PlanController` + `Pages/Members/*`, `Pages/Plans/*` |
| Middleware | `routes/web.php` auth middleware + custom `EnsureAdmin` |
| Data Passing | Controllers pass props to Inertia pages |
| Public API + Axios | `Pages/Dashboard.vue` fetches ZenQuotes API |
| Landing Page | `Pages/Welcome.vue` |
| Inertia Head | Every page uses `<Head>` component |
| SEO | Meta description + keywords in Head |
| Database Design | 4 migrations with FK relationships |
| Seeders | `DatabaseSeeder`, `PlanSeeder`, `MemberSeeder` |
| API Endpoint | `routes/api.php` → `Api/MemberApiController` |
