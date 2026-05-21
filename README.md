# Team Expense Tracker

A Laravel-based Team Expense Tracker System where employees can submit expense claims and managers/admins can review and manage them.

---

# Features

## Authentication
- Register
- Login
- Logout
- Password Hashing

## Roles
- Admin
- Manager
- Team Member

---

# Team Member Features

- Submit expense claims
- View own claims
- Edit/Delete only pending claims
- View claim status

---

# Manager Features

- View all expense claims
- Approve claims
- Reject claims
- Add approval/rejection comments
- Cannot approve own expense

---

# Admin Features

- Full CRUD for categories
- Set monthly budget limits
- View reports
- Filter reports by category/status/month

---

# Tech Stack

- Laravel 10+
- PHP 8+
- MySQL
- Blade Template
- Bootstrap 5

---

# Project Setup

## Step 1 — Clone Project

```bash
git clone <repository-url>
```

OR extract ZIP file.

---

## Step 2 — Open Project Folder

```bash
cd expense-tracker
```

---

## Step 3 — Install Composer Dependencies

```bash
composer install
```

---

## Step 4 — Install Node Modules

```bash
npm install
```

---

## Step 5 — Create Environment File

```bash
cp .env.example .env
```

---

## Step 6 — Generate Application Key

```bash
php artisan key:generate
```

---

## Step 7 — Configure Database

Open `.env` file and update:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=expense_tracker
DB_USERNAME=root
DB_PASSWORD=
```

---

## Step 8 — Run Migration & Seeder

```bash
php artisan migrate:fresh --seed
```

---

## Step 9 — Build Frontend Assets

```bash
npm run build
```

OR

```bash
npm run dev
```

---

## Step 10 — Start Server

```bash
php artisan serve
```

Open in browser:

```text
http://127.0.0.1:8000
```

---

# Default Login Credentials

## Admin Login

```text
Email: admin@gmail.com
Password: password
```

---

## Manager Login

```text
Email: manager@gmail.com
Password: password
```

---

# Member Registration

Create a member account from:

```text
/register
```

---

# Modules

---

## 1. Authentication Module

- Login
- Register
- Logout
- Password hashing

---

## 2. Category Management

Admin can:

- Add category
- Edit category
- Delete category
- Set monthly budget

Example:

| Category | Monthly Limit |
|----------|---------------|
| Travel | 10000 |
| Food | 5000 |

---

## 3. Expense Management

Members can:

- Create expense claim
- Edit pending claim
- Delete pending claim

Expense fields:

- Category
- Amount
- Expense Date
- Description
- Receipt Note

---

## 4. Approval Workflow

Manager can:

- Approve claim
- Reject claim
- Add comment

Restrictions:

- Manager cannot approve own expense

---

## 5. Reports Module

Admin can:

- View all expenses
- Filter by:
  - Status
  - Category
  - Month

---

# Database Tables

---

## users

| Column | Type |
|--------|------|
| id | bigint |
| name | string |
| email | string |
| password | string |
| role | string |

---

## categories

| Column | Type |
|--------|------|
| id | bigint |
| name | string |
| monthly_limit | decimal |

---

## expenses

| Column | Type |
|--------|------|
| id | bigint |
| user_id | foreign key |
| category_id | foreign key |
| amount | decimal |
| expense_date | date |
| description | text |
| receipt_note | string |
| status | enum |
| manager_comment | text |
| approved_by | foreign key |

---

# Validation Rules

- Amount must be positive
- Date cannot be future
- Description minimum 10 characters
- Category required

---

# Security Features

- Role-based middleware
- Password hashing
- CSRF protection
- Unauthorized users receive 403 response

---

# Folder Structure

```text
app/
 ├── Http/
 │   ├── Controllers/
 │   ├── Middleware/
 │
 ├── Models/

database/
 ├── migrations/
 ├── seeders/

resources/views/
 ├── admin/
 ├── categories/
 ├── expenses/
 ├── manager/
 ├── layouts/

routes/
 ├── web.php
```

---

# Testing Guide

---

## Admin Testing

Login as admin:

```text
admin@gmail.com
password
```

Check:

- Category CRUD
- Reports
- Budget limits

---

## Manager Testing

Login as manager:

```text
manager@gmail.com
password
```

Check:

- Approve claims
- Reject claims
- Comments

---

## Member Testing

Register new account.

Check:

- Add expense
- Edit pending expense
- Delete pending expense

---

# Important Artisan Commands

---

## Clear Cache

```bash
php artisan optimize:clear
```

---

## Route List

```bash
php artisan route:list
```

---

## Run Fresh Migration

```bash
php artisan migrate:fresh --seed
```

---

## Start Local Server

```bash
php artisan serve
```

---

# Common Errors & Solutions

---

## Vite Manifest Error

Run:

```bash
npm install
npm run build
```

---

## Route Not Found

Run:

```bash
php artisan route:clear
```

---

## Class Not Found

Run:

```bash
composer dump-autoload
```

---

## SQL Table Not Found

Run:

```bash
php artisan migrate:fresh --seed
```

---

# Final Submission Checklist

Before ZIP submission:

- Delete `vendor` folder
- Delete `node_modules`
- Ensure `.env` not included
- Include README.md
- Check project runs properly

---

# Author

PHP / Laravel Developer Technical Assessment Project