<?php
/**
 * Database Connection File
 * Establishes connection to MySQL database for Football Agent Sierra Leone website
 * 
 * @var string $serverName Database server hostname
 * @var string $userName Database username
 * @var string $pass Database password
 * @var string $dbName Database name
 * @var mysqli $con Database connection object
 */

// Database configuration
$serverName = "localhost";
$userName = "root";
$pass = "";
$dbName = "football_agent_db";

// Establish database connection
$con = mysqli_connect($serverName, $userName, $pass, $dbName);

// Check connection and terminate if failed
if (!$con) {
    die('Error in connection: ' . mysqli_connect_error());
}

// Connection successful (silent in production)
?>