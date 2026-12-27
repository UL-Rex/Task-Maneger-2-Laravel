<div align="center">

# ✅ TaskFlow — Modern Task Management System

**A sleek, fast, and responsive task manager built with Laravel 12 and Tailwind CSS to organize, track, and complete daily priorities.**

![Laravel](https://shields.io)
![PHP](https://shields.io)
![TailwindCSS](https://shields.io)
![MySQL](https://shields.io)
![License](https://shields.io)

</div>

---

## 📋 Table of Contents

- [About the Project](#-about-the-project)
- [Key Features](#-key-features)
- [Tech Stack](#-tech-stack)
- [Database Schema](#-database-schema)
- [Application Routes](#-application-routes)
- [Installation & Setup](#-installation--setup)
- [Project Structure](#-project-structure)
- [Future Roadmap](#-future-roadmap)
- [Author](#-author)
- [License](#-license)

---

## 📖 About the Project

**TaskFlow** is a full-stack CRUD web application crafted with **Laravel 12** and **Tailwind CSS**. It offers an intuitive dashboard with live task statistics, smooth status toggling, server-side form validation, and paginated task listings—built following clean MVC architecture and Laravel best practices.

---

## ✨ Key Features

- **📊 Real-Time Dashboard Counters:** Live tracking of **Total Tasks**, **In Progress**, and **Completed** tasks at a glance.
- **⚡ Complete CRUD Functionality:** Create, read, update, and delete tasks effortlessly with instant UI feedback.
- **🔄 Interactive Completion Toggle:** Custom Tailwind toggle switch on the edit page with dynamic `Complete` and `Pending` status badges.
- **🛡️ Robust Server-Side Validation:** Enforces required titles, character limits, and unique task names (smartly ignoring the current record on update).
- **📄 Clean Pagination:** Smooth page-by-page navigation using Laravel's built-in paginator for scalable performance.
- **🔔 Flash Alerts & Safe Deletes:** Session-based success notifications and confirmation dialogs before deleting any record.
- **📱 Fully Responsive Design:** Clean, modern interface styled with Tailwind CSS for desktop, tablet, and mobile screens.

---

## 🛠️ Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Framework** | Laravel 12 |
| **Language** | PHP 8.2+ |
| **Frontend** | Blade Templating Engine, Tailwind CSS |
| **Database** | MySQL |
| **Asset Bundler** | Vite |
| **Icons** | Heroicons (Inline SVG) |

---

## 🗄️ Database Schema

The application uses a clean, structured `tasks` table:

| Column | Type | Attributes | Description |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT` | `PRIMARY KEY, AUTO_INCREMENT` | Unique task identifier |
| `title` | `VARCHAR(100)` | `NOT NULL, UNIQUE` | Title of the task |
| `description` | `VARCHAR(255)` | `NULLABLE` | Optional detailed notes |
| `is_completed` | `BOOLEAN` | `DEFAULT FALSE` | Completion status (`0` = Pending, `1` = Complete) |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Record creation timestamp |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Last update timestamp |

---

## 🛣️ Application Routes

All task operations are handled via Laravel's resourceful routing:

| Method | URI | Action | Route Name | Description |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/tasks` | `index` | `tasks.index` | Display paginated task list & stats |
| `GET` | `/tasks/create` | `create` | `tasks.create` | Show form to create a new task |
| `POST` | `/tasks` | `store` | `tasks.store` | Validate & save a new task |
| `GET` | `/tasks/{task}/edit` | `edit` | `tasks.edit` | Show form to edit an existing task |
| `PUT` | `/tasks/{task}` | `update` | `tasks.update` | Validate & update task details/status |
| `DELETE` | `/tasks/{task}` | `destroy` | `tasks.destroy` | Delete a task from the database |

---

## 🚀 Installation & Setup

Follow these steps to set up and run the project locally:

### 1. Clone the Repository
```bash
git clone https://github.com
cd YOUR-REPO-NAME
```

### 2. Install PHP & Node Dependencies
```bash
composer install
npm install
```

### 3. Configure Environment Variables
Duplicate `.env.example` to `.env` and generate your application encryption key:
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Set Up the Database
Create a new MySQL database (e.g., `task_manager`) and update your `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Database Migrations
```bash
php artisan migrate
```

### 6. Run the Application
Start the Laravel development server and Vite in separate terminals:
```bash
php artisan serve
npm run dev
```
Open your browser and visit: **`http://127.0.0`**

---

## 📂 Project Structure

```text
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── TaskController.php      # Handles CRUD logic, validation & stats
│   └── Models/
│       └── Task.php                    # Eloquent model with mass-assignment protection
├── database/
│   └── migrations/
│       └── xxxx_create_tasks_table.php # Database table schema
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php           # Master layout with Tailwind & Vite assets
│       └── tasks/
│           ├── index.blade.php         # Main dashboard, stats cards & task table
│           ├── create.blade.php        # New task creation form
│           └── edit.blade.php          # Task edit form with status toggle
└── routes/
    └── web.php                         # Web & resource route definitions
```

---

## 🔮 Future Roadmap

- [ ] **User Authentication:** Multi-user support with personal task workspaces (Laravel Breeze).
- [ ] **Search & Filter:** Filter tasks by status (`All`, `Pending`, `Completed`) and search by keyword.
- [ ] **Due Dates & Priorities:** Add deadline tracking and priority tags (`Low`, `Medium`, `High`).
- [ ] **Dark Mode:** Toggle between light and dark themes.

---

## 👨‍💻 Author

**Your Name**
- GitHub: [@YOUR-USERNAME](https://github.com)
- LinkedIn: [Your LinkedIn Profile](https://linkedin.com)

---

## 📄 License

This project is open-source and licensed under the **[MIT License](LICENSE)**.
