<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
$toast_message = '';
$toast_type = '';

// Handle appointment actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && isset($_POST['appointment_id'])) {
        $appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);
        
        if ($_POST['action'] === 'delete') {
            // Delete appointment
            $delete_query = "DELETE FROM appointments WHERE appointment_id = $appointment_id";
            if (mysqli_query($conn, $delete_query)) {
                $toast_message = "Appointment deleted successfully!";
                $toast_type = "success";
            } else {
                $toast_message = "Error deleting appointment.";
                $toast_type = "error";
            }
        } elseif ($_POST['action'] === 'edit') {
            // Redirect to edit page (we'll create this later if needed)
            header("Location: update_entry.php?id=$appointment_id");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Mental Health Clinic</title>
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
        <section class="staff-dashboard">
            <div class="dashboard-header">
                <h2>Welcome, <?php echo htmlspecialchars($full_name); ?>!</h2>
                <p>Manage appointments.</p>
            </div>

            <div class="dashboard-content-full">
                <section class="appointments-table-section">
                    <h3>All Appointments</h3>
                    <div class="table-wrapper">
                        <table class="appointments-table">
                            <thead>
                                <tr>
                                    <th>Customer Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Counselor</th>
                                    <th>Service</th>
                                    <th>Date & Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "
                                    SELECT a.*, 
                                           cust.full_name as customer_name, 
                                           cust.email, 
                                           cust.phone, 
                                           c.full_name as counselor_name,
                                           s.service_name
                                    FROM appointments a
                                    JOIN users cust ON a.customer_id = cust.user_id
                                    JOIN users c ON a.counselor_id = c.user_id
                                    JOIN services s ON a.service_id = s.service_id
                                    ORDER BY a.appointment_date DESC, a.appointment_time DESC
                                ";
                                $result = mysqli_query($conn, $query);
                                
                                if ($result && mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "
                                        <tr>
                                            <td>" . htmlspecialchars($row['customer_name']) . "</td>
                                            <td>" . htmlspecialchars($row['email']) . "</td>
                                            <td>" . htmlspecialchars($row['phone']) . "</td>
                                            <td>" . htmlspecialchars($row['counselor_name']) . "</td>
                                            <td>" . htmlspecialchars($row['service_name']) . "</td>
                                            <td>" . date('M d, Y h:i A', strtotime($row['appointment_date'] . ' ' . $row['appointment_time'])) . "</td>
                                            <td>
                                                <div style='display: flex; gap: 8px;'>
                                                    <form method='POST' action='' style='display: inline; margin: 0;'>
                                                        <input type='hidden' name='action' value='edit'>
                                                        <input type='hidden' name='appointment_id' value='" . $row['appointment_id'] . "'>
                                                        <button type='submit' class='btn-action btn-edit'>Edit</button>
                                                    </form>
                                                    <form method='POST' action='' style='display: inline; margin: 0;'>
                                                        <input type='hidden' name='action' value='delete'>
                                                        <input type='hidden' name='appointment_id' value='" . $row['appointment_id'] . "'>
                                                        <button type='submit' class='btn-action btn-delete' onclick='return confirm(\"Are you sure you want to delete this appointment?\")'>Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        ";
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='no-data'>No appointments found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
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
