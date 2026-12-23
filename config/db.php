<?php

$conn = mysqli_connect("localhost", "root", "", "charity", 3307);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$user = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'donor') DEFAULT 'donor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$compain = "CREATE TABLE IF NOT EXISTS campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    goal_amount DECIMAL(10, 2) NOT NULL,
    raised_amount DECIMAL(10, 2) DEFAULT 0.00,
    image_path VARCHAR(255) NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('active', 'completed', 'archived') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$donate = "CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL, 
    campaign_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    transaction_id VARCHAR(100) NOT NULL,
    status ENUM('pending', 'success', 'failed') DEFAULT 'pending',
    donated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $user)) {
    echo "users table ready<br>";
} else {
    echo "Error: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $compain)) {
    echo "campaigns table ready<br>";
} else {
    echo "Error: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $donate)) {
    echo "donations table ready<br>";
} else {
    echo "Error: " . mysqli_error($conn) . "<br>";
}


$web = "ALTER TABLE users ADD phone_number VARCHAR(15), ADD address VARCHAR(200)";

if (mysqli_query($conn, $web)) {
    echo "phone_number and address added successfully<br>";
} else {
    echo "Error: " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>