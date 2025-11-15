<?php
session_start();
include 'config.php';

$toast_message = '';
$toast_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Check if user exists
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verify hashed password
        if ($password === $user['password']) {
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = !empty($user['full_name']) ? $user['full_name'] : $user['username'];

            // Update last_login_at for auditing
            $update_login = "UPDATE users SET last_login_at = NOW() WHERE user_id = " . $user['user_id'];
            @mysqli_query($conn, $update_login);

            // Redirect based on role
            $role = $user['role'];
            if ($role === 'admin') {
                header("Location: admin.php");
            } elseif ($role === 'staff') {
                header("Location: staff.php");
            } elseif ($role === 'counselor') {
                header("Location: counselor.php");
            } else { // customer
                header("Location: customer.php");
            }
            exit();
        } else {
            $toast_message = "Invalid password.";
            $toast_type = "error";
        }
    } else {
        $toast_message = "Username not found.";
        $toast_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - Mental Health Clinic</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">

    <div class="toast-container" id="toast-container"></div>

    <a href="index.php" class="back-home">&larr; Back to Home</a>

    <div class="login-container">
        <h2>Log In to Your Account</h2>

        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Log In</button>
        </form>
    </div>

    <script src="js/script.js"></script>
    <script>
        // Show message if there's a message from PHP
        <?php if ($toast_message): ?>
            showMessage('<?php echo addslashes($toast_message); ?>', '<?php echo $toast_type; ?>');
        <?php endif; ?>
    </script>
</body>
</html>
