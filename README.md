# Expense Management API

A Laravel REST API for managing vendors, expense categories, and expenses with role-based access control (Admin/Staff).

## 🛠️ Stack
- Laravel 11
- PHP 8.2+
- MySQL / SQLite (Testing)
- Laravel Sanctum (Auth)

## ⚡ Features
- **Authentication**: Login/Logout with Sanctum.
- **Roles**: Admin (Full Access), Staff (Own Data).
- **Entities**:
    - **Vendors**: Admin only.
    - **Categories**: Admin only (Protected from deletion if used).
    - **Expenses**: CRUD with RBAC policies.
- **Reporting**: Monthly expense aggregation.
- **Validation**: Strict validation rules.

## 📦 Setup

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Configure your DB settings in `.env`*.

3. **Database**
   ```bash
   php artisan migrate --seed
   ```
   *Seeds `admin@example.com` and `staff@example.com` (password: `password`).*

4. **Testing**
   ```bash
   php artisan test
   ```

## 🚀 API Usage Examples

### 1. Login
```bash
curl -X POST http://localhost:8000/api/login \
     -H "Content-Type: application/json" \
     -d '{"email": "admin@example.com", "password": "password"}'
```
*Response returns `{token: "..."}`. Use this token in Authorization header.*

### 2. List Expenses (Staff)
```bash
curl -X GET http://localhost:8000/api/expenses \
     -H "Authorization: Bearer <YOUR_TOKEN>"
```

### 3. Create Expense
```bash
curl -X POST http://localhost:8000/api/expenses \
     -H "Authorization: Bearer <YOUR_TOKEN>" \
     -H "Content-Type: application/json" \
     -d '{
           "amount": 150.00,
           "date": "2025-01-01",
           "category_id": 1,
           "vendor_id": 1,
           "description": "Lunch"
         }'
```

### 4. Admin Report
```bash
curl -X GET http://localhost:8000/api/reports/expenses \
     -H "Authorization: Bearer <ADMIN_TOKEN>"
```

## 🛡️ Policies
- **Vendors/Categories**: Admin Only.
- **Expenses**:
    - Admin: View/Delete ALL.
    - Staff: View/Delete OWN.
    - Create: Both.
