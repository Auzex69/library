# 📚 Online Library Management System

A complete, beginner-friendly Library Management System built with **PHP**, **MySQL**, and **HTML/CSS**.

---

## 📁 Project Structure

```
library_system/
│
├── index.php              ← Login page (entry point)
│
├── css/
│   └── style.css          ← All styles
│
├── php/
│   ├── config.php         ← Database connection + session helper
│   ├── navbar.php         ← Navigation bar (included on all pages)
│   ├── dashboard.php      ← Admin dashboard with stats
│   ├── books.php          ← Book CRUD (Add/Edit/Delete/View)
│   ├── students.php       ← Student registration and view
│   ├── issue_return.php   ← Issue and return books
│   ├── search.php         ← Search books by title/author
│   └── logout.php         ← Logout and session destroy
│
└── database/
    └── library.sql        ← SQL file to set up database
```

---

## ⚙️ Setup Instructions (XAMPP / WAMP)

### Step 1 — Install XAMPP
Download and install XAMPP from: https://www.apachefriends.org/
Start **Apache** and **MySQL** from the XAMPP Control Panel.

### Step 2 — Copy Project Files
Copy the entire `library_system` folder to:
```
C:\xampp\htdocs\library_system\
```
(On Linux/Mac: `/opt/lampp/htdocs/library_system/`)

### Step 3 — Create Database
1. Open your browser and go to: http://localhost/phpmyadmin
2. Click **"New"** (left sidebar) to create a new database
3. Name it `library_db` and click **Create**
4. Click on `library_db` in the left sidebar
5. Click the **"Import"** tab at the top
6. Click **"Choose File"** and select `database/library.sql`
7. Click **"Go"** at the bottom
8. ✅ You should see "Import has been successfully finished"

### Step 4 — Configure Database (if needed)
Open `php/config.php` and update credentials if your MySQL settings are different:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // Your MySQL username
define('DB_PASS', '');        // Your MySQL password (empty by default in XAMPP)
define('DB_NAME', 'library_db');
```

### Step 5 — Run the Project
Open your browser and go to:
```
http://localhost/library_system/
```

---

## 🔐 Login Credentials
| Field    | Value      |
|----------|------------|
| Username | `admin`    |
| Password | `admin123` |

---

## 🖥️ Features Summary

| Feature           | Description                                      |
|-------------------|--------------------------------------------------|
| Admin Login       | Session-based authentication                     |
| Book Management   | Add, Edit, Delete, View books (CRUD)             |
| Student Mgmt      | Register and view students                       |
| Issue Books       | Issue a book to a student with date              |
| Return Books      | Mark a book as returned                          |
| Search            | Search by title or author with keyword highlight |
| Dashboard         | Shows total books, students, issued count        |

---

## 🗃️ Database Tables

### `admin`
| Column     | Type         | Description               |
|------------|--------------|---------------------------|
| id         | INT          | Auto increment primary key|
| username   | VARCHAR(50)  | Admin username            |
| password   | VARCHAR(255) | Admin password (plain)    |

### `books`
| Column     | Type         | Description                  |
|------------|--------------|------------------------------|
| id         | INT          | Primary key                  |
| title      | VARCHAR(200) | Book title                   |
| author     | VARCHAR(100) | Author name                  |
| category   | VARCHAR(100) | Category/subject             |
| quantity   | INT          | Total copies                 |
| available  | INT          | Currently available copies   |

### `students`
| Column       | Type         | Description               |
|--------------|--------------|---------------------------|
| id           | INT          | Primary key               |
| student_id   | VARCHAR(20)  | Roll number / unique ID   |
| name         | VARCHAR(100) | Full name                 |
| email        | VARCHAR(100) | Email address             |
| phone        | VARCHAR(15)  | Phone number              |

### `issued_books`
| Column      | Type         | Description                       |
|-------------|--------------|-----------------------------------|
| id          | INT          | Primary key                       |
| book_id     | INT          | Foreign key → books.id            |
| student_id  | INT          | Foreign key → students.id         |
| issue_date  | DATE         | Date book was issued              |
| return_date | DATE         | Date book was returned (nullable) |
| status      | ENUM         | 'issued' or 'returned'            |

---

## 🔄 How Issue/Return Works

1. **Issue**: Admin selects a book and student → system records issue date → `available` count decreases by 1
2. **Return**: Admin selects an issued record → system records return date → `available` count increases by 1

---

## 💡 Viva Questions & Answers

**Q: What tech stack does this project use?**
A: Frontend: HTML, CSS | Backend: PHP | Database: MySQL

**Q: How is session management handled?**
A: Using PHP's `$_SESSION`. On login, `$_SESSION['admin_logged_in'] = true` is set. The `checkLogin()` function in `config.php` verifies this on every protected page.

**Q: What does CRUD stand for?**
A: Create, Read, Update, Delete — the four basic database operations used in book management.

**Q: What is a foreign key?**
A: A field in one table that references the primary key in another table. In `issued_books`, `book_id` references `books.id`.

**Q: How does search work?**
A: Using SQL `LIKE` with `%keyword%` wildcards to match partial text in the `title` and `author` columns.

**Q: Why does `available` count change when issuing/returning?**
A: When a book is issued, `UPDATE books SET available = available - 1`. When returned, `available + 1`. This tracks real-time availability.

---

## 🌐 Running on Replit

1. Create a new PHP Replit
2. Upload all files maintaining the same folder structure
3. Set up a MySQL database (Replit provides free PostgreSQL; for MySQL use PlanetScale or FreeSQLDatabase.net)
4. Update `config.php` with your remote DB credentials
5. Click Run

---

## ✅ Technologies Used

- **PHP 7+** — Server-side scripting
- **MySQL** — Relational database
- **HTML5** — Structure
- **CSS3** — Styling (no frameworks)
- **MySQLi** — PHP MySQL extension for DB queries
