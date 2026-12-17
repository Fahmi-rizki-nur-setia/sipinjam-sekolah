# SIPINJAM SEKOLAH
### School Inventory Borrowing & Return Management System

SIPINJAM SEKOLAH is a web-based inventory management application designed to help schools manage their inventory, borrowing transactions, and item returns in an organized and efficient way.

The application provides separate access for administrators/staff and borrowers, with features for inventory management, transaction monitoring, notifications, and reporting.

## Features

- **Dashboard** — Overview of inventory and borrowing activities.
- **Authentication & Role Management** — Login and role-based access.
- **Inventory Management** — Manage school inventory and item information.
- **Item Catalog** — Browse available inventory.
- **Borrowing Management** — Submit and manage borrowing requests.
- **Return Management** — Process item returns and track return history.
- **Category & Location Management** — Organize inventory by category and storage location.
- **User Management** — Manage application users.
- **Notifications** — Keep users informed about transaction updates.
- **Reports** — Generate inventory and transaction reports.
- **Audit Logs** — Track important activities within the application.
- **Profile & Settings** — Manage user profiles and application settings.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend programming |
| Laravel 11 | Backend framework |
| MySQL | Database |
| Blade | Template engine |
| Tailwind CSS | User interface styling |
| JavaScript | Frontend interactions |
| Vite | Asset bundling |
| Composer | PHP dependency management |
| NPM | Frontend dependency management |

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/Fahmi-rizki-nur-setia/sipinjam-sekolah.git
```

### 2. Enter the project directory

```bash
cd sipinjam-sekolah
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Create environment configuration

```bash
copy .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Configure the database

Create a MySQL database and update the following settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sipinjam_sekolah
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Run database migrations

```bash
php artisan migrate --seed
```

### 8. Install frontend dependencies

```bash
npm install
npm run build
```

### 9. Start the development server

```bash
php artisan serve
```

Open the application at:

`http://127.0.0.1:8000`

## Project Structure

```text
sipinjam-sekolah/
├── app/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   ├── Providers/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── composer.json
└── package.json
```

## Developer

**Fahmi Rizki Nur Setia**

Web Developer | PHP & Laravel

GitHub: https://github.com/Fahmi-rizki-nur-setia

---

*This project was developed as a portfolio project to demonstrate web application development, database management, and administrative workflow automation using Laravel.*