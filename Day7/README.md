# CRUD for Notices

A simple Notice Management System built using PHP and MySQL. This project allows users to create, view, edit, and delete notices using secure MySQL prepared statements.

## 🚀 Features

- **Create Notice:** Add new notices with a title and description.
- **View Notices:** Display all available notices.
- **Edit Notice:** Update existing notice information.
- **Delete Notice:** Remove notices from the database.
- **Secure Database Operations:** Uses prepared statements to prevent SQL injection.
- **User-Friendly Interface:** Simple and responsive design.

## 🛠️ Technologies Used

- HTML5
- CSS3
- PHP
- MySQL
- XAMPP (Local Server)
- MySQLi Prepared Statements

## 📂 Project Structure

```text
CRUD-Notices/
│
├── index.php          # Display all notices
├── create.php         # Create a new notice
├── view.php           # View notice details
├── edit.php           # Edit an existing notice
├── delete.php         # Delete a notice
├── db.php             # Database connection
├── style.css          # CSS styling
└── README.md          # Project documentation
```

## ⚙️ Installation and Setup

### 1. Clone the Repository

```bash
git clone YOUR_GITHUB_REPOSITORY_LINK
```

### 2. Move Project to XAMPP

Copy the project folder into:

```text
C:\xampp\htdocs\
```

### 3. Start XAMPP

Start the following services:
- Apache
- MySQL

### 4. Create Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a database named:

```sql
notice_db
```

### 5. Create Notices Table

Execute the following SQL query:

```sql
CREATE TABLE notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 6. Configure Database Connection

Update your `db.php` file with your database credentials.

Example:

```php
<?php
$conn = new mysqli("localhost", "root", "", "notice_db");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
```

### 7. Run the Project

Open your browser and visit:

```text
http://localhost/CRUD-Notices/
```

## 🔐 Security

All database operations use MySQLi prepared statements.

Prepared statements help protect the application against SQL injection attacks.

## 📸 Screenshots / Demo

Add screenshots of the following operations:

1. Create Notice
2. View Notice
3. Edit Notice
4. Delete Notice

**Screen Recording:** Add a link to your screen recording demonstrating all four CRUD operations.

## 📋 CRUD Operations

| Operation | Description |
|---|---|
| Create | Add a new notice |
| Read | Display notice information |
| Update | Modify an existing notice |
| Delete | Remove a notice |

## 👨‍💻 Author
Gohel Darshan
