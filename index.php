<?php
// Initialize message variable
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        // Save to messages.txt
        $line = date('Y-m-d H:i:s') . " | " . $name . " | " . $email . " | " . str_replace("\n", ' ', $message) . PHP_EOL;
        file_put_contents('messages.txt', $line, FILE_APPEND | LOCK_EX);

        $successMsg = "Thanks, $name! Your message has been recorded.";
    } else {
        $successMsg = "Please fill in all fields.";
    }
}
// Read messages from file
$allMessages = [];
if (file_exists('messages.txt')) {
    $allMessages = file('messages.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My First Page</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>THE EKHAGHE'S FAMILY</h1>
        <p>This is my first webpage dedicated to the ekhaghe's.</p>
    </header>

    <section>
        <h2>About</h2>
        <p>This section is about my project.</p>
    </section>
        <section>
    <h2>Contact</h2>

    <!-- Show success message -->
    <?php if ($successMsg): ?>
        <p style="color: green; font-weight: bold;"><?php echo $successMsg; ?></p>
    <?php endif; ?>

    <form action="" method="post">
        <input type="text" name="name" placeholder="Your Name" required><br>
        <input type="email" name="email" placeholder="Your Email" required><br>
        <textarea name="message" placeholder="Your Message" required></textarea><br>
        <button type="submit">Send</button>
    </form>
    <?php if (!empty($allMessages)): ?>
    <h3>Submitted Messages:</h3>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Date & Time</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
        </tr>
        <?php foreach ($allMessages as $line): 
            $parts = explode(' | ', $line); // split line into 4 parts
        ?>
            <tr>
                <td><?php echo htmlspecialchars($parts[0]); ?></td>
                <td><?php echo htmlspecialchars($parts[1]); ?></td>
                <td><?php echo htmlspecialchars($parts[2]); ?></td>
                <td><?php echo htmlspecialchars($parts[3]); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

    </section>



</body>
</html>
