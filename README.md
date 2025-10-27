# Student Management System

The **Student Management System** provides a seamless environment for managing student-related information with a **user-friendly interface** and complete modules. It helps university administrators handle data efficiently and maintain a **unified record management system**.

---

## 🚀 Purpose
This system is designed for **university administrators** to easily manage information about:
- Students  
- Faculty  
- Departments  
- Subjects  
- Grades  

It ensures **centralized data management** and reduces manual workload.

---

## 🛠️ Tech Stack
- **Framework:** Laravel  
- **Packages:** Jetstream, Livewire  

---

## ✨ Features
- 📚 **Student List** – CRUD functionality for managing student records  
- 👨‍🏫 **Faculty List** – Manage faculty information with CRUD operations  
- 📘 **Subject List** – Add, edit, update, or delete subjects  
- 🏫 **Department List** – Organize and manage academic departments  
- 📝 **Grade List** – Manage student grades with full CRUD support  

---

## ⚙️ Installation & Setup
To set up the project, follow the usual **Laravel installation process**:

```bash
# Clone the repository
git clone https://github.com/your-username/student-management-system.git

# Go to project folder
cd sms-laravel

# Install dependencies
composer install
npm install && npm run dev

# Configure environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Start the server
php artisan serve
