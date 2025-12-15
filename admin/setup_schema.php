<?php
/**
 * Database Schema Setup Script
 * Creates and updates database tables for Football Agent Sierra Leone website
 * 
 * This script:
 * - Adds missing columns to existing tables (users, messages)
 * - Creates new tables (clubs, players, fixtures, tickets)
 * - Uses safe checks to avoid duplicate column/table creation
 * 
 * Usage: Visit http://localhost/football_website/admin/setup_schema.php
 */
require __DIR__.'/../dbconnect.php';

/**
 * Check if a column exists in a table
 * 
 * @param mysqli $con Database connection
 * @param string $table Table name
 * @param string $column Column name
 * @return bool True if column is missing, false if exists
 */
function columnMissing($con, $table, $column) {
    $sql = "SELECT COUNT(*) AS c FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'ss', $table, $column);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    return intval($row['c']) === 0;
}

// ============================================
// USERS TABLE ADDITIONS
// ============================================
// Add created_at timestamp if missing
if (columnMissing($con, 'users', 'created_at')) {
    mysqli_query($con, "ALTER TABLE users ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
}
// Add is_active flag for account activation/deactivation
if (columnMissing($con, 'users', 'is_active')) {
    mysqli_query($con, "ALTER TABLE users ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1");
}
// Add is_approved flag for agent/player approval workflow
if (columnMissing($con, 'users', 'is_approved')) {
    mysqli_query($con, "ALTER TABLE users ADD COLUMN is_approved TINYINT(1) NOT NULL DEFAULT 1");
}

// ============================================
// MESSAGES TABLE ADDITIONS
// ============================================
// Add is_read flag to track message read status
if (columnMissing($con, 'messages', 'is_read')) {
    mysqli_query($con, "ALTER TABLE messages ADD COLUMN is_read TINYINT(1) NOT NULL DEFAULT 0");
}

// ============================================
// CLUBS TABLE
// ============================================
// Create clubs table for storing football club information
mysqli_query($con, "CREATE TABLE IF NOT EXISTS clubs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    manager_name VARCHAR(150),
    email VARCHAR(150),
    phone VARCHAR(50),
    city VARCHAR(100),
    country VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// ============================================
// PLAYERS TABLE
// ============================================
// Create players table for storing player profiles
// Links to users table via user_id (if player has account) and agent_id (managing agent)
mysqli_query($con, "CREATE TABLE IF NOT EXISTS players (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    agent_id INT,
    full_name VARCHAR(150) NOT NULL,
    date_of_birth DATE,
    position VARCHAR(50),
    nationality VARCHAR(100),
    city VARCHAR(100),
    height_cm INT,
    weight_kg INT,
    preferred_foot ENUM('Left', 'Right', 'Both'),
    bio TEXT,
    experience_years INT,
    previous_clubs TEXT,
    achievements TEXT,
    contract_status ENUM('Available', 'Under Contract', 'Trial', 'Free Agent') DEFAULT 'Available',
    asking_price DECIMAL(10, 2),
    contact_email VARCHAR(150),
    contact_phone VARCHAR(50),
    profile_image VARCHAR(255),
    is_public TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(userID) ON DELETE SET NULL,
    FOREIGN KEY (agent_id) REFERENCES users(userID) ON DELETE SET NULL
)");

// ============================================
// FIXTURES TABLE
// ============================================
// Create fixtures table for storing match schedules
mysqli_query($con, "CREATE TABLE IF NOT EXISTS fixtures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    home_team VARCHAR(150) NOT NULL,
    away_team VARCHAR(150) NOT NULL,
    match_date DATE NOT NULL,
    match_time TIME NOT NULL,
    venue VARCHAR(200),
    competition VARCHAR(100) DEFAULT 'Sierra Leone Premier League',
    venue_type ENUM('Home', 'Away', 'Neutral') DEFAULT 'Home',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

// ============================================
// TICKETS TABLE
// ============================================
// Create tickets table for storing ticket purchases
// Links to fixtures table via fixture_id with CASCADE delete
mysqli_query($con, "CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fixture_id INT NOT NULL,
    customer_name VARCHAR(150) NOT NULL,
    customer_email VARCHAR(150) NOT NULL,
    customer_phone VARCHAR(30) NOT NULL,
    payment_method ENUM('afrimoney', 'orange money', 'qmoney') NOT NULL,
    stand_type ENUM('open', 'covered', 'presidential') NOT NULL,
    ticket_price DECIMAL(10, 2) NOT NULL,
    ticket_reference VARCHAR(50) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fixture_id) REFERENCES fixtures(id) ON DELETE CASCADE
)");

// Output success message
echo "Schema setup complete";
?>

