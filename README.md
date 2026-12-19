<div align="center">
  <img width="100%" src="https://capsule-render.vercel.app/api?type=waving&color=0:0F172A,50:312E81,100:06B6D4&height=180&section=header&text=ShopKart%20E-Commerce&fontSize=38&fontColor=FFFFFF&animation=fadeIn&fontAlignY=38&desc=Multi-Role%20Laravel%2013%20Storefront%20%26%20Sanctum%20REST%20API&descAlignY=62&descSize=15" alt="ShopKart Header" />
</div>

<div align="center">

[![Laravel](https://img.shields.io/badge/Laravel-13.x-6366F1?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-0F172A?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Sanctum](https://img.shields.io/badge/Auth-Laravel%20Sanctum-06B6D4?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/docs/sanctum)
[![MySQL](https://img.shields.io/badge/Database-MySQL-1E293B?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)

</div>

---

## Overview

**ShopKart** is a production-structured, multi-role e-commerce platform built on **Laravel 13**. It provides isolated workspaces for **Super Admins**, **Merchants**, and **Customers**, backed by custom role middleware and token-based **Laravel Sanctum** REST APIs.

---

## Portals & Capabilities

| Role | Portal Capabilities |
| :--- | :--- |
| **Super Admin** | Create, edit, activate/block, and delete merchants; search & filter merchant directory; platform metrics |
| **Merchant** | Merchant analytics dashboard; full product CRUD with multi-image upload & primary image selection |
| **Customer** | Browse & search storefront catalog; view product galleries & stock; persistent shopping cart |

---

## REST API Endpoints (`/api`)

| Method | Endpoint | Auth | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public | Register a new Customer & issue Bearer token |
| `POST` | `/api/login` | Public | Unified login for Super Admin, Merchant & Customer |
| `GET` | `/api/me` | `Bearer Token` | Fetch authenticated user profile & role |
| `GET` | `/api/user` | `Bearer Token` | Alias for authenticated user profile |
| `POST` | `/api/logout` | `Bearer Token` | Revoke current device access token |
| `POST` | `/api/logout-all` | `Bearer Token` | Revoke all active tokens across devices |

---

## Tech Stack

<p>
  <img src="https://skillicons.dev/icons?i=php,laravel,mysql,html,css,js,git&theme=dark" alt="Tech Stack" />
</p>

---

## Local Setup

```bash
git clone https://github.com/vishal10812/e-commerce.git
cd e-commerce
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

### Run Tests

```bash
php artisan test
```

---

## Author

**Vishal Kumar Pandey** — *Software Developer*

[![Portfolio](https://img.shields.io/badge/Portfolio-Visit-06B6D4?style=flat-square&logo=vercel&logoColor=white)](https://vishalkumarpandey.vercel.app/)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Connect-6366F1?style=flat-square&logo=linkedin&logoColor=white)](https://linkedin.com/in/vishal-kumar-pandey-081640261)
[![GitHub](https://img.shields.io/badge/GitHub-vishal10812-0F172A?style=flat-square&logo=github&logoColor=white)](https://github.com/vishal10812)
