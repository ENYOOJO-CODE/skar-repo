# Skar Apparel

A full-featured e-commerce boutique platform engineered for modern online retail. Skar Apparel delivers a seamless shopping experience — from product discovery to checkout — combined with a powerful admin dashboard for managing the storefront.
Info: Will need internet to load some website sections due to AOS implementations.
## Overview

Skar Apparel is a clothing brand storefront built to showcase a production-grade approach to fashion e-commerce. It combines a responsive, modern front end with a robust backend architecture to handle authentication, product management, cart operations, and order processing.

## Features

- 🔐 **User Authentication** — secure registration and login system
- 🛍️ **Product Catalog** — dynamic product listing pages
- 🔍 **Product Modal** — interactive quick-view modal for product details
- 🛒 **Shopping Cart** — add, update, and remove items seamlessly
- 💳 **Checkout Flow** — streamlined order placement process
- 📊 **Admin Dashboard** — manage products, orders, and storefront content

## Tech Stack

- **Backend:** Laravel 13
- **Frontend:** Bootstrap
- **Database:** MySQL

## Installation

```bash
git clone https://github.com/ENYOOJO-CODE/skar-repo.git
cd skar-repo
composer install
cp .env.example .env
php artisan key:generate
# Configure your database credentials in .env
php artisan migrate
php artisan serve
```

## Author

Developed by Austin-Great as part of a Semester 4 PSA (Project) assessment.

## License

This project is open-sourced for educational purposes.
