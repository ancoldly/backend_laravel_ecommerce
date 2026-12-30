# E-commerce REST API

A token-authenticated REST API for an online store, built with Laravel 10. It covers accounts, categories, products, discounts, carts and wishlists, and documents itself with Swagger.

## Features

- Registration, login and logout with Laravel Sanctum tokens
- Public browsing of categories, products and discounts
- Cart and wishlist for signed-in users
- Profile updates and password changes
- Admin-only management of users, categories, products and discounts, enforced by a `role` middleware
- Swagger UI generated from controller annotations

## Tech stack

PHP 8.1+, Laravel 10, Sanctum 3, L5-Swagger 8, MySQL

## Getting started

```bash
git clone https://github.com/ancoldly/backend_laravel_ecommerce.git
cd backend_laravel_ecommerce
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database, set the `DB_*` values in `.env`, then run:

```bash
php artisan migrate
php artisan l5-swagger:generate
php artisan serve
```

The API is served at `http://localhost:8000/api` and Swagger UI at `http://localhost:8000/api/documentation`.

New accounts have the `user` role. To create an admin, set the user's `role` column to `admin` in the database.

## Endpoints

All paths are prefixed with `/api`. Protected routes need an `Authorization: Bearer <token>` header.

| Access | Method | Path |
| --- | --- | --- |
| Public | POST | `/register`, `/login` |
| Public | GET | `/categories`, `/categories/{id}` |
| Public | GET | `/products`, `/products/{id}` |
| Public | GET | `/discounts`, `/discounts/{id}` |
| User | POST | `/logout` |
| User | GET | `/user/profile` |
| User | PUT | `/user/update`, `/user/change-password` |
| User | GET | `/wishlist`, `/cart` |
| User | POST | `/wishlist/add`, `/cart/add` |
| User | PUT | `/cart/update/{id}` |
| User | DELETE | `/wishlist/delete/{id}`, `/cart/delete/{id}`, `/cart/clear` |
| Admin | GET | `/users`, `/users/{id}` |
| Admin | PUT, DELETE | `/users/update/{id}`, `/users/delete/{id}` |
| Admin | POST | `/categories/add`, `/products/add`, `/discounts/add` |
| Admin | PUT | `/categories/update/{id}`, `/products/update/{id}`, `/discounts/update/{id}` |
| Admin | DELETE | `/categories/delete/{id}`, `/products/delete/{id}`, `/discounts/delete/{id}` |

## Status

Orders, order items, shipping and reviews have models and migrations but no endpoints yet.
