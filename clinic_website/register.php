<?php
include 'config.php';

$toast_message = '';
$toast_type = '';
$redirect = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password_plain = $_POST['password'];
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Check if username already exists
    $check_query = "SELECT * FROM users WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Username exists, redirect to login page
        $toast_message = "Username already exists! Redirecting to login page...";
        $toast_type = "error";
        $redirect = true;
        header("refresh:2;url=login.php");
    } else {
        // Username doesn't exist, create new user
        // Store password as plain text (escaped) per request
        $password_plain_esc = mysqli_real_escape_string($conn, $password_plain);
        // Insert into consolidated users table (role = customer)
        $query_user = "INSERT INTO users (username, password, full_name, role, address, email, phone)
                   VALUES ('$username', '$password_plain_esc', '$fullname', 'customer', '$address', '$email', '$phone')";
        if (mysqli_query($conn, $query_user)) {
            $toast_message = "Registration successful! You can now log in. Redirecting...";
            $toast_type = "success";
            header("refresh:2;url=login.php");
        } else {
            $toast_message = "Error creating user account: " . mysqli_error($conn);
            $toast_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Mental Health Clinic</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="register-page">

    <div class="toast-container" id="toast-container"></div>

    <a href="index.php" class="back-home">&larr; Back to Home</a>

    <div class="register-container">
        <h2>Register as a New Customer</h2>

        <form method="POST" action="">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="text" name="address" placeholder="Address" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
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
