<?php
// cms/install.php

require_once 'config/db.php';

$database = new Database();
$db = $database->getConnection();

if ($db) {
    // 1. Users Table
    $sql_users = "CREATE TABLE IF NOT EXISTS cms_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role ENUM('admin', 'moderator') DEFAULT 'moderator',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    // 2. Categories Table
    $sql_categories = "CREATE TABLE IF NOT EXISTS cms_categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        slug VARCHAR(100) NOT NULL UNIQUE,
        type ENUM('blog', 'news') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    // 3. Posts Table
    $sql_posts = "CREATE TABLE IF NOT EXISTS cms_posts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL UNIQUE,
        content LONGTEXT,
        excerpt TEXT,
        featured_image VARCHAR(255),
        author_id INT,
        category_id INT,
        status ENUM('draft', 'published') DEFAULT 'draft',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (author_id) REFERENCES cms_users(id) ON DELETE SET NULL,
        FOREIGN KEY (category_id) REFERENCES cms_categories(id) ON DELETE SET NULL
    )";

    try {
        if ($db->query($sql_users) === TRUE) echo "Table 'cms_users' created successfully.<br>";
        else throw new Exception("Error creating table cms_users: " . $db->error);

        if ($db->query($sql_categories) === TRUE) echo "Table 'cms_categories' created successfully.<br>";
        else throw new Exception("Error creating table cms_categories: " . $db->error);

        if ($db->query($sql_posts) === TRUE) echo "Table 'cms_posts' created successfully.<br>";
        else throw new Exception("Error creating table cms_posts: " . $db->error);

        // Create Default Admin User
        $adminUser = 'admin';
        $adminPass = password_hash('Admin@123', PASSWORD_BCRYPT); // Default password
        
        $checkAdmin = "SELECT id FROM cms_users WHERE username = '$adminUser'";
        $result = $db->query($checkAdmin);
        
        if ($result->num_rows == 0) {
            $sql_insert_admin = "INSERT INTO cms_users (username, password_hash, role) VALUES ('$adminUser', '$adminPass', 'admin')";
            if ($db->query($sql_insert_admin) === TRUE) {
                echo "Default admin user created (User: admin, Pass: Admin@123).<br>";
            } else {
                throw new Exception("Error creating admin user: " . $db->error);
            }
        } else {
             echo "Admin user already exists.<br>";
        }

    } catch (Exception $e) {
        echo $e->getMessage();
    }
}
