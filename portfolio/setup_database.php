<?php
/**
 * Database Setup Script for Portfolio
 * Run this file once to set up your database
 */

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';

echo "<h1>Portfolio Database Setup</h1>";
echo "<p>This script will create the database and tables for your portfolio.</p>";

try {
    // Create connection without database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p>✓ Connected to MySQL server successfully</p>";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $pdo->exec($sql);
    echo "<p>✓ Database 'portfolio_db' created successfully</p>";
    
    // Select the database
    $pdo->exec("USE portfolio_db");
    
    // Create messages table
    $sql = "CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        subject VARCHAR(200) NOT NULL,
        project_type VARCHAR(50),
        budget VARCHAR(50),
        timeline VARCHAR(50),
        message TEXT NOT NULL,
        newsletter BOOLEAN DEFAULT FALSE,
        ip_address VARCHAR(45),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM('new', 'read', 'replied') DEFAULT 'new'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "<p>✓ Messages table created successfully</p>";
    
    // Create admin users table
    $sql = "CREATE TABLE IF NOT EXISTS admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        email VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "<p>✓ Admin users table created successfully</p>";
    
    // Insert default admin user
    $stmt = $pdo->query("SELECT COUNT(*) FROM admin_users");
    if ($stmt->fetchColumn() == 0) {
        $defaultPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO admin_users (username, password_hash, email) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['admin', $defaultPassword, 'asifulislam7777@gmail.com']);
        echo "<p>✓ Default admin user created</p>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
        echo "<p><strong>⚠️ IMPORTANT:</strong> Change these credentials after first login!</p>";
    } else {
        echo "<p>✓ Admin user already exists</p>";
    }
    
    // Test insert a sample message
    $sql = "INSERT INTO messages (name, email, subject, message, ip_address) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['Test User', 'test@example.com', 'Test Message', 'This is a test message to verify the database is working.', '127.0.0.1']);
    echo "<p>✓ Test message inserted successfully</p>";
    
    echo "<hr>";
    echo "<h2>Setup Complete! 🎉</h2>";
    echo "<p>Your portfolio database has been set up successfully.</p>";
    echo "<p><strong>Next steps:</strong></p>";
    echo "<ul>";
    echo "<li>Update the database credentials in <code>config/database.php</code> if needed</li>";
    echo "<li>Access your admin panel at <code>admin/login.php</code></li>";
    echo "<li>Test the contact form on your website</li>";
    echo "<li>Delete this setup file for security</li>";
    echo "</ul>";
    
    echo "<p><strong>Admin Panel URL:</strong> <a href='admin/login.php'>admin/login.php</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your MySQL connection settings and try again.</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ General Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><small>Setup completed at: " . date('Y-m-d H:i:s') . "</small></p>";
?>
