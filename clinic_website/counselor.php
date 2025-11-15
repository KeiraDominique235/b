<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'counselor') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
$toast_message = '';
$toast_type = '';

$counselor_id = $user_id;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counselor Dashboard - Mental Health Clinic</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="toast-container" id="toast-container"></div>
    
    <header>
        <nav class="navbar">
            <div class="navbar-left">
                <img src="images/logo.jpg" alt="Clinic Logo">
                <h1>Mental Health Clinic</h1>
            </div>
            <div class="navbar-right">
                <a href="logout.php" class="signout-link">LOG OUT</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="counselor-dashboard">
            <div class="dashboard-header">
                <h2>Welcome, <?php echo htmlspecialchars($full_name); ?>!</h2>
                <p>View your appointments.</p>
            </div>

            <div class="dashboard-content-full">
                <section class="appointments-section">
                    <h3>Client Appointments</h3>
                    <div class="appointments-list-counselor">
                        <?php
                        $query = "
                            SELECT a.*, cust.full_name as customer_name, cust.email, cust.phone
                            FROM appointments a
                            JOIN users cust ON a.customer_id = cust.user_id
                            WHERE a.counselor_id = $counselor_id
                            ORDER BY a.appointment_date DESC, a.appointment_time DESC
                        ";
                        
                        $result = mysqli_query($conn, $query);
                        
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "
                                <div class='appointment-card-counselor'>
                                    <div class='appointment-info-counselor'>
                                        <h4>" . htmlspecialchars($row['customer_name']) . "</h4>
                                        <p class='contact-info'>
                                            <span class='label'>Email:</span> " . htmlspecialchars($row['email']) . "<br>
                                            <span class='label'>Phone:</span> " . htmlspecialchars($row['phone']) . "
                                        </p>
                                        <p class='date'>
                                            <span class='label'>Date & Time:</span> " . date('M d, Y \a\t h:i A', strtotime($row['appointment_date'] . ' ' . $row['appointment_time'])) . "
                                        </p>
                                    </div>
                                </div>
                                ";
                            }
                        } else {
                            echo "<p class='no-appointments'>No appointments found.</p>";
                        }
                        ?>
                    </div>
                </section>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Mental Health Clinic. All rights reserved.</p>
    </footer>

    <script src="js/script.js"></script>
    <script>
        // Show message if there's a message from PHP
        <?php if ($toast_message): ?>
            showMessage('<?php echo addslashes($toast_message); ?>', '<?php echo $toast_type; ?>');
        <?php endif; ?>
    </script>
</body>
</html>
