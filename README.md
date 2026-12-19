<div align="center">

# ShopKart — Multi-Role E-Commerce Platform

A modern, role-based **Laravel 13** e-commerce application featuring dedicated portals for **Super Admin**, **Merchants**, and **Customers**, a clean orange-and-white storefront UI, and **Laravel Sanctum** REST APIs.

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Sanctum](https://img.shields.io/badge/Auth-Laravel%20Sanctum-FF6B00?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/docs/sanctum)
[![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)

</div>

---

## Key Features

### Role-Based Access Control (`Super Admin`, `Merchant`, `Customer`)
- **Super Admin Console**
  - Manage merchant accounts (create, edit, activate/block, delete)
  - Directory search, status filtering, and platform-level metrics
- **Merchant Workspace**
  - Merchant dashboard with product & inventory overview
  - Full product CRUD (`index`, `create`, `edit`, `destroy`) with multiple image uploads & primary image selection
- **Customer Storefront**
  - Product catalog with search and category browsing
  - Product detail view with gallery & stock information
  - Persistent shopping cart (add, update quantity, remove items)
- **Authentication & Security**
  - Unified web login & customer registration
  - Custom `role` middleware protecting each portal
  - Active/inactive account status enforcement

---

## REST API (Laravel Sanctum)

All API routes are prefixed with `/api` and return JSON (`Accept: application/json`).

| Method | Endpoint | Auth | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public | Register a new Customer & issue Bearer token |
| `POST` | `/api/login` | Public | Unified login (Super Admin / Merchant / Customer) |
| `GET` | `/api/me` | `Bearer Token` | Fetch authenticated user profile & role |
| `GET` | `/api/user` | `Bearer Token` | Alias for authenticated user profile |
| `POST` | `/api/logout` | `Bearer Token` | Revoke current access token |
| `POST` | `/api/logout-all` | `Bearer Token` | Revoke all active tokens across devices |

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13, Laravel Sanctum
- **Frontend:** Blade Templates, Custom Responsive CSS (ShopKart Orange & White UI), Vanilla JS
- **Database:** MySQL (Production/Local) & SQLite `:memory:` (Automated Feature Tests)
- **Testing:** PHPUnit 12

---

## Local Setup

```bash
# 1. Clone the repository
git clone https://github.com/vishal10812/e-commerce.git
cd e-commerce

# 2. Install PHP dependencies
composer install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Run database migrations & seeders
php artisan migrate --seed

# 5. Link storage (for product images)
php artisan storage:link

# 6. Start the development server
php artisan serve
```

---

## Running Tests

```bash
php artisan test
```

---

## Author

**Vishal Kumar Pandey** — *Software Developer*

- Portfolio: [vishalkumarpandey.vercel.app](https://vishalkumarpandey.vercel.app/)
- LinkedIn: [linkedin.com/in/vishal-kumar-pandey-081640261](https://linkedin.com/in/vishal-kumar-pandey-081640261)
- GitHub: [@vishal10812](https://github.com/vishal10812)
