<?php
// joy.php - simple form handler

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form data safely
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Basic validation
    if (!$name || !$email || !$message) {
        echo "Please fill in all fields!";
        exit;
    }

    // Save message to a local text file (for testing)
    $line = date('Y-m-d H:i:s') . " | " . $name . " | " . $email . " | " . str_replace("\n", ' ', $message) . PHP_EOL;
    file_put_contents('messages.txt', $line, FILE_APPEND | LOCK_EX);

    // Show confirmation
    echo "Thanks, $name! Your message has been recorded.";
} else {
    // If someone visits joy.php directly, redirect to homepage
    header("Location: index.html");
    exit;
}
?>
