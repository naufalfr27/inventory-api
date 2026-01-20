# 📦 E-Inventory API (Laravel 12)

A robust RESTful API for managing office inventory and equipment loans. This system handles stock management, user roles (Admin vs. Staff), and automated stock adjustments during loan cycles. Built with **Laravel 12** and **Clean Architecture principles**.

## 🚀 Key Features

* **Authentication**: Secure login using **Laravel Sanctum**.
* **Role-Based Access Control (RBAC)**:
    * **Admin**: Full access to manage items (Create, Update, Delete) and view all loans.
    * **Staff**: Can view items, apply for loans, return items, and view personal history.
* **Inventory Management**:
    * CRUD operations with **Image Upload**.
    * Automatic image cleanup (deletes old images upon update).
* **Smart Lending System**:
    * **Borrowing**: Validates stock availability -> Automatically decrements stock -> Creates loan record.
    * **Returning**: Validates loan status -> Automatically increments stock -> Updates return date.
    * Prevents borrowing out-of-stock items.
    * Prevents returning already returned items.
* **API Resources**: Clean JSON responses with complete image URLs and nested relationships.
* **Architecture**: Implements **Service Layer Pattern** to keep Controllers clean and Logic reusable.

## 🛠️ Tech Stack

* **Framework**: Laravel 12
* **Language**: PHP 8.x
* **Database**: MySQL
* **Architecture**: Service Pattern & Dependency Injection
* **Testing**: Postman

## ⚙️ Installation

1.  **Clone the repository**
    ```bash
    git clone [https://github.com/username-abang/e-inventory-api.git](https://github.com/username-abang/e-inventory-api.git)
    cd e-inventory-api
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    ```

3.  **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Configure your database credentials in the `.env` file.*

4.  **Database Migration & Seeding**
    ```bash
    php artisan migrate --seed
    ```
    *(This will create default Admin and Staff accounts)*

5.  **Storage Link (Important for Images)**
    ```bash
    php artisan storage:link
    ```

6.  **Run Server**
    ```bash
    php artisan serve
    ```

## 🧪 API Endpoints

### 🔐 Authentication
* `POST /api/login` - Login to get Token.

### 📦 Items (Inventory)
* `GET /api/items` - List all items (Public/Staff).
* `GET /api/items/{id}` - Detail item.
* `POST /api/items` - Create item (Admin only, requires `form-data` with image).
* `POST /api/items/{id}` - Update item (Admin only).
    * *Note: Use `_method: PUT` in form-data for file uploads.*

### 🤝 Loans (Peminjaman)
* `GET /api/loans` - List loans.
    * *Admin sees ALL loans.*
    * *Staff sees OWN loans only.*
* `POST /api/loans` - Borrow an item (Staff).
    * Payload: `{ item_id, borrow_date, return_date }`
* `POST /api/loans/{id}/return` - Return an item (Staff/Admin).

## 👤 Default Credentials (Seeder)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@kantor.com` | `admin123` |
| **Staff** | `staff@kantor.com` | `staff123` |

## 📂 Project Structure (Service Pattern)