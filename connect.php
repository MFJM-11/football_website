<?php 
//Connect to the database
$serverName="localhost";
$userName="root";
$pass="";
$con = mysqli_connect($serverName,$userName,$pass);
if(!$con) {
    die('Error in connection: '.mysqli_connect_error());
}


// create the database
$sqlDB = "CREATE DATABASE football_agent_db";
if(mysqli_query($con, $sqlDB)) {
    echo "Database created successfully";
}
else {
    echo "Error in creating the Database ".mysqli_error($con);
}



?>