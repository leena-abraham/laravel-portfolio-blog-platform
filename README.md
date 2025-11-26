# 🖥️ Laravel Portfolio Blog Platform

A modern **Personal Blog + Portfolio CMS** built with **Laravel 11**, **Blade**, **TailwindCSS**, and **MySQL**.  
This platform allows you to manage **blog posts, categories, tags, and portfolio projects** through an admin dashboard while providing a clean public website for visitors.

---

## 🚀 Features

### 🔓 Public Website
- Home page with featured posts & latest projects
- Blog with categories, tags & search
- Single blog post page with SEO meta
- Portfolio/projects page with project detail view
- About + Contact page

### 🛠 Admin CMS Dashboard
- Authentication & authorization
- Manage Posts (CRUD)
- Manage Categories & Tags
- Manage Portfolio Projects (Image support)
- Publish / Unpublish content
- Database seeding for sample data

---

## 🧱 Tech Stack

| Layer | Technology |
|-------|------------|
| Backend | Laravel 11 |
| Frontend | Blade + TailwindCSS |
| Build | Vite |
| Database | MySQL |
| Auth | Laravel Breeze |
| Deployment ready | Yes |

---

## 📂 Project Structure Overview

```
├── app/                 # Core application logic (Models, Controllers)
├── bootstrap/           # Framework bootstrap files
├── config/              # Application configuration files
├── database/            # Migrations, factories, and seeds
├── public/              # Publicly accessible assets (index.php, images)
├── resources/           # Views (Blade templates), raw assets (CSS/JS)
├── routes/              # Route definitions (web.php, api.php)
├── storage/             # Logs, compiled views, file uploads
├── tests/               # Automated tests
└── vendor/              # Composer dependencies
```

---

## ⚙️ Installation & Setup

```bash
git clone <repo-url>
cd laravel-portfolio-blog-platform

composer install
npm install

cp .env.example .env
php artisan key:generate
```
