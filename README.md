# 📝 Task Management System 

## 📌 Project Description

The Task Management System is a Laravel-based web application designed to simplify task organization and tracking. It enables users to perform CRUD operations on tasks, assign priorities, and monitor completion status. The system follows the MVC architecture, ensuring scalability, maintainability, and a structured development approach.

---

## 🚀 Features

* ➕ Add new tasks
* ✏️ Edit existing tasks
* ❌ Delete tasks
* ✅ Mark tasks as completed
* 🔺 Set task priority (Low / Medium / High)
* 🎨 Clean and responsive user interface

---

## 🛠️ Technologies Used

* **Backend:** PHP (Laravel Framework)
* **Frontend:** HTML, CSS, Bootstrap
* **Database:** MySQL
* **Tools:** Composer, Git, GitHub

---
## ⚙️ Setup Instructions

Follow these steps to run the project locally:

### 1. Clone the repository

https://github.com/DhanyaD502/Task-Manager

### 2. Navigate to project folder

cd task-manager

### 3. Install dependencies

composer install

### 4. Copy environment file

cp .env.example .env

### 5. Generate application key

php artisan key:generate

### 6. Configure database

Open `.env` file and update:

DB_DATABASE=task_manager  
DB_USERNAME=root  
DB_PASSWORD=  

### 7. Run migrations

php artisan migrate

### 8. Start development server

php artisan serve

### 9. Open in browser

http://127.0.0.1:8000/tasks

---

## 🗄️ Database Information

* Database is not included in the repository
* Tables are created using Laravel migrations
* Run `php artisan migrate` to set up the database

---

## 📁 Project Structure

* `app/` → Controllers & Models
* `routes/` → Application routes
* `resources/views/` → Blade templates (UI)
* `database/` → Migrations (table structure)
* `public/` → Entry point & public assets
* `vendor/` → Dependencies (auto-generated)

**Important Files:**

* `.env` → Configuration file
* `artisan` → Laravel CLI tool

---

## 🎯 Objectives

* To develop a simple task management system
* To improve productivity and task tracking
* To implement CRUD operations using JavaScript
* To design a clean and interactive UI

---

## 🎯 Key Concepts Used

* MVC Architecture
* Laravel Resource Routing
* Form Validation
* Blade Templating
* Session Flash Messages

---

## 📸 Screenshots

### 🏠 Home Page

<img width="1660" height="865" alt="image" src="https://github.com/user-attachments/assets/6c33060e-bd51-4065-ae96-6ecc9cb77f77" />


### ➕ Add Task

<img width="822" height="556" alt="image" src="https://github.com/user-attachments/assets/f4c16b62-a012-4006-89b5-114b0576422c" />


### ✏️ Edit Task

<img width="821" height="646" alt="image" src="https://github.com/user-attachments/assets/2c045361-2dcb-47cf-8622-1abdde7545ef" />


---


## 👩‍💻 Author

Dhanya

---

## ⭐ Conclusion

This project demonstrates a basic Task Management System with essential features like task creation, updating, deletion, and priority management, providing a simple solution for organizing daily activities.
