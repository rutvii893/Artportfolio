# Art Portfolio Management System 🎨

A professional, feature-rich PHP-based gallery and portfolio management application designed for artists to showcase their work, manage collections, and engage with their audience.

---

## ✨ Features

- **User Authentication**: Secure registration and login system with session management.
- **Dynamic Dashboard**: Personalized stats for artworks, recent activity, and profile status.
- **Categorized Galleries**: Organize art into Sketches, Digital Art, Watercolor, and Canvas.
- **Smooth Image Uploads**: Simple and intuitive interface for uploading high-quality artwork.
- **Profile Management**: Customizable user details and settings.
- **Responsive UI**: A modern, premium design with a dark-themed aesthetic and glassmorphism.

---

## 🛠️ Technologies Used

- **Backend**: PHP (7.4+)
- **Database**: MySQL
- **Frontend**: Vanilla HTML5, CSS3 (Modern Flexbox/Grid), JavaScript
- **Styling**: Custom CSS with HSL color tokens and professional gradients.

---

## 🚀 Installation & Setup

### 1. Database Configuration
You need to create a MySQL database named `art_portfolio`. You can use the following schema:

```sql
CREATE DATABASE IF NOT EXISTS art_portfolio;
USE art_portfolio;

-- Tables for Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    gender VARCHAR(20),
    birthday DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Artworks
CREATE TABLE IF NOT EXISTS artworks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    file_path VARCHAR(255) NOT NULL,
    date_created DATE,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 2. Local Setup (XAMPP/WAMP)
1.  Clone this repository into your `htdocs` (XAMPP) or `www` (WAMP) folder:
    ```bash
    git clone https://github.com/your-username/art-portfolio.git
    ```
2.  Open **phpMyAdmin** and import the database or run the SQL script above.
3.  Ensure your `config/db.php` has the correct credentials:
    ```php
    $host = "localhost";
    $user = "root";
    $password = ""; // Your MySQL password
    $dbname = "art_portfolio";
    ```
4.  Navigate to `localhost/Website/index.php` in your browser.

---

## 📂 Project Structure

- `index.php`: Main dashboard/homepage.
- `login.php`, `signin.php`: User authentication pages.
- `upload.php`: Page for adding new artworks.
- `overview.php`: Gallery and artwork discovery.
- `config/`: Database connection settings.
- `includes/`: Reusable site headers, footers, and auth checks.
- `uploads/`: (Ignored) Directory for storing uploaded images.

---

## 📄 License
This project is open-source and free to use. 

Made with ❤️ by an Artist.
