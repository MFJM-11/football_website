<?php
/**
 * Ticket Purchase API Endpoint
 * Handles ticket purchase requests and generates unique ticket references
 * 
 * @method POST
 * @returns JSON response with success status and ticket details
 */

// Set response header to JSON
header('Content-Type: application/json');
require __DIR__.'/dbconnect.php';

// Validate request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Sanitize and retrieve form data
$fixtureId = intval($_POST['fixture_id'] ?? 0);
$customerName = trim($_POST['customer_name'] ?? '');
$customerEmail = trim($_POST['customer_email'] ?? '');
$customerPhone = trim($_POST['customer_phone'] ?? '');
$paymentMethod = trim($_POST['payment_method'] ?? '');
$standType = trim($_POST['stand_type'] ?? '');
$ticketPrice = floatval($_POST['ticket_price'] ?? 0);

// Validate all required fields are present
if (empty($fixtureId) || empty($customerName) || empty($customerEmail) || empty($customerPhone) || empty($paymentMethod) || empty($standType)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// Validate email format
if (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Generate unique ticket reference: TKT-[8-char-hash]-[YYYYMMDD]
$ticketReference = 'TKT-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8)) . '-' . date('Ymd');

// Fetch fixture details to include in receipt
$fixtureQuery = "SELECT home_team, away_team, match_date, match_time FROM fixtures WHERE id = ?";
$stmt = mysqli_prepare($con, $fixtureQuery);
mysqli_stmt_bind_param($stmt, 'i', $fixtureId);
mysqli_stmt_execute($stmt);
$fixtureResult = mysqli_stmt_get_result($stmt);
$fixture = mysqli_fetch_assoc($fixtureResult);

// Verify fixture exists
if (!$fixture) {
    echo json_encode(['success' => false, 'message' => 'Fixture not found']);
    exit;
}

// Insert ticket into database
// Parameters: fixture_id, customer_name, customer_email, customer_phone, payment_method, stand_type, ticket_price, ticket_reference
$insertQuery = "INSERT INTO tickets (fixture_id, customer_name, customer_email, customer_phone, payment_method, stand_type, ticket_price, ticket_reference) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($con, $insertQuery);
mysqli_stmt_bind_param($stmt, 'isssssds', $fixtureId, $customerName, $customerEmail, $customerPhone, $paymentMethod, $standType, $ticketPrice, $ticketReference);

// Execute insert and return response
if (mysqli_stmt_execute($stmt)) {
    // Success: Return ticket details for receipt generation
    echo json_encode([
        'success' => true,
        'message' => 'Ticket purchased successfully',
        'ticket' => [
            'reference' => $ticketReference,
            'customer_name' => $customerName,
            'customer_email' => $customerEmail,
            'customer_phone' => $customerPhone,
            'payment_method' => $paymentMethod,
            'stand_type' => $standType,
            'ticket_price' => $ticketPrice,
            'home_team' => $fixture['home_team'],
            'away_team' => $fixture['away_team'],
            'match_date' => date('F d, Y', strtotime($fixture['match_date'])),
            'match_time' => date('H:i', strtotime($fixture['match_time']))
        ]
    ]);
} else {
    // Failure: Return error message
    echo json_encode(['success' => false, 'message' => 'Failed to process ticket purchase. Please try again.']);
}

// Close database connection
mysqli_close($con);
?>

