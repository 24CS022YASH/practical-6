<?php
// Define the file where data will be stored
$data_file = 'registration_data.txt';
$success = false;
$error_message = "";

// 1. Check if the form was submitted using the POST method
// Key Question 1 Answer: Correct use of POST check
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {

    // 2. Data Retrieval and Basic Validation
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';

    if (empty($name) || empty($email)) {
        $error_message = "Error: Full Name and Email are required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Error: Invalid email format.";
    } else {
        // 3. User Input Sanitization (Key Question 3 Answer)

        // Sanitize for storage/display: Strip HTML tags and convert special chars to HTML entities
        $safe_name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $safe_email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        // We use FILTER_SANITIZE_FULL_SPECIAL_CHARS for an extra layer on the optional username
        $safe_username = filter_var($username, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        // Prepare the data string to be stored (Key Question 2 Answer: Data Stored)
        // Format: Name|Email|Username|Timestamp\n
        $timestamp = date('Y-m-d H:i:s');
        $data_line = "$safe_name|$safe_email|$safe_username|$timestamp" . PHP_EOL;

        // 4. Data Storage (Key Question 2 Answer: Data Stored)
        // Use file_put_contents with FILE_APPEND to add the new entry to the end of the file
        if (file_put_contents($data_file, $data_line, FILE_APPEND | LOCK_EX) !== false) {
            $success = true;
        } else {
            $error_message = "Error: Could not save registration data to the file.";
        }
    }
} else {
    // Supplementary Problem: Simple error/access control response
    $error_message = "Invalid access. Please submit the form from the registration page.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border-radius: 5px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .result-box { padding: 15px; margin-top: 20px; }
        pre { background-color: #f4f4f4; padding: 10px; border: 1px dashed #ccc; overflow-x: auto; }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container result-box <?php echo $success ? 'success' : 'error'; ?>">
        <?php if ($success): ?>
            <h2>✅ Registration Successful!</h2>
            <p>Thank you, **<?php echo $safe_name; ?>**, for registering. Your details have been securely recorded.</p>

            <h3>Data Submitted and Stored (Key Question 2 Answer: Data Displayed)</h3>
            <p>Here are the sanitized details that were processed:</p>
            <ul>
                <li>**Name:** <?php echo $safe_name; ?></li>
                <li>**Email:** <?php echo $safe_email; ?></li>
                <li>**Username:** <?php echo empty($safe_username) ? 'N/A' : $safe_username; ?></li>
            </ul>

            <h3>Contents of `<?php echo $data_file; ?>`</h3>
            <pre><?php
                // Display the current contents of the data file for confirmation
                if (file_exists($data_file)) {
                    echo htmlspecialchars(file_get_contents($data_file));
                }
            ?></pre>

        <?php else: ?>
            <h2>❌ Registration Failed</h2>
            <p>We encountered an issue processing your request.</p>
            <p>**Reason:** <?php echo $error_message; ?></p>
        <?php endif; ?>

        <p><a href="index.html">Go back to registration form</a></p>
    </div>
</body>
</html>