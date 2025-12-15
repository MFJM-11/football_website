<?php 
// server side include
include 'dbconnect.php';

// create users table
$sqlTable = "CREATE TABLE users (
    userID INT(11) AUTO_INCREMENT PRIMARY KEY,
    userName VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    userPassword VARCHAR(255),
    role ENUM('admin', 'player', 'agent', 'club manager','fan'),
    telephone VARCHAR(30)
)";


if(mysqli_query($con, $sqlTable)) {
    echo "users table created sucessfully";
}
else {
    echo "Error in creating users table ".mysqli_error($con);
}



// create the messages table
$sqlTable = "CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(30),
    subject ENUM('Ticket Information' , 'Membership' , 'Media Inquiry' , 'Partnership' , 'General Inquiry' , 'Other'),
    text_message TEXT,
    date_sent TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";


if(mysqli_query($con, $sqlTable)) {
    echo "messages table created sucessfully";
}
else {
    echo "Error in creating messages table ".mysqli_error($con);
}










?>