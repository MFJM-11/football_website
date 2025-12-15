<?php
/**
 * Contact Form Handler
 * Processes contact form submissions and saves messages to database
 * 
 * @method POST
 * @redirects to contact.php with success/error status
 */

require __DIR__.'/dbconnect.php';

// Only process POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Sanitize and retrieve form data
  $full_name = trim($_POST['full_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $subject = trim($_POST['subject'] ?? '');
  $text_message = trim($_POST['text_message'] ?? '');

  // Validate all required fields are present
  if ($full_name && $email && $phone && $subject && $text_message) {
    // Prepare SQL statement with placeholders to prevent SQL injection
    $sql = "INSERT INTO messages (full_name, email, phone, subject, text_message) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    
    if ($stmt) {
      // Bind parameters: all strings (sssss)
      mysqli_stmt_bind_param($stmt, "sssss", $full_name, $email, $phone, $subject, $text_message);
      
      // Execute statement
      if (mysqli_stmt_execute($stmt)) {
        // Success: Close statement and redirect with success message
        mysqli_stmt_close($stmt);
        header('Location: contact.php?sent=1');
        exit;
      } else {
        // Database error: Log and redirect with error
        error_log("Message insert error: " . mysqli_error($con));
        mysqli_stmt_close($stmt);
        header('Location: contact.php?error=1');
        exit;
      }
    } else {
      // Statement preparation failed: Log and redirect with error
      error_log("Prepare statement error: " . mysqli_error($con));
      header('Location: contact.php?error=1');
      exit;
    }
  } else {
    // Validation failed: Missing required fields
    header('Location: contact.php?error=1');
    exit;
  }
} else {
  // Invalid request method: Redirect to contact page
  header('Location: contact.php');
  exit;
}
?>
