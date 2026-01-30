# 🎓 School Grades Management System

A web application for managing school grades with role-based access control.
Built with Laravel, Vue 3, Inertia.js and Docker.

---

## ✨ Features

- 👩‍🏫 Teachers can:
  - view their teaching classes and subjects
  - add grades only for their students
  - edit/delete only their own grades

- 🎓 Students can:
  - view only their own grades

- 🛡 Admin can:
  - access all data
  - manage system entities (future extension)

---

## 🧱 Tech Stack

### Backend
- Laravel 11
- PHP 8.2
- MySQL 8
- Policies & FormRequests (security layer)

### Frontend
- Vue 3
- Inertia.js
- TailwindCSS
- Vite

### Infrastructure
- Docker
- Nginx
- Node 18

---

## 🔐 Security (OWASP-aligned)

This application follows OWASP best practices:

- ✅ Authentication & Authorization
  - Laravel Breeze
  - Policies (`GradePolicy`, `ClassPolicy`)
- ✅ Server-side validation
  - `FormRequest` (`StoreGradeRequest`, `UpdateGradeRequest`)
- ✅ Mass assignment protection
- ✅ Role-based access control
- ✅ No trust in frontend data
- ✅ CSRF protection
- ✅ Route model binding + authorization

Business rules (e.g. teacher teaches subject, student belongs to class)
are enforced **on backend level**, not in Vue.

---

## 🚀 Getting Started (Docker)

```bash
git clone https://github.com/your-repo/school-grades.git
cd school-grades
cp .env.example .env
docker compose up -d --build
docker exec -it app php artisan migrate --seed
