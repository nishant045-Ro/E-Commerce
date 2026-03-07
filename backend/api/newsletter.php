<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/classes.php';

header('Content-Type: application/json');

$email = $_POST['email'] ?? '';

if (!isValidEmail($email)) {
    apiResponse(false, 'Invalid email');
}

// Store newsletter subscription (you could add a newsletters table)
// For now, we'll just send a success response
apiResponse(true, 'Thank you for subscribing!');
?>
