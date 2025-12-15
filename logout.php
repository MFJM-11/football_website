<?php
/**
 * Logout Handler
 * Destroys user session and redirects to homepage
 * 
 * @method GET
 * @redirects to index.php
 */
session_start();

// Clear all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to homepage
header('Location: index.php');
exit;
?>
