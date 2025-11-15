<?php
session_start();
include 'config.php';

// Check if user is logged in and is staff
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}

$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$toast_message = '';
$toast_type = '';
$appointment = null;

// Fetch appointment details
if ($appointment_id) {
    $query = "
        SELECT a.*, 
               cust.full_name as customer_name, 
               cust.email,
               c.full_name as counselor_name,
               s.service_name
        FROM appointments a
        JOIN users cust ON a.customer_id = cust.user_id
        JOIN users c ON a.counselor_id = c.user_id
        JOIN services s ON a.service_id = s.service_id
        WHERE a.appointment_id = $appointment_id
    ";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $appointment = mysqli_fetch_assoc($result);
    } else {
        $toast_message = "Appointment not found.";
        $toast_type = "error";
    }
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $appointment_id) {
    $new_counselor_id = (int)$_POST['counselor'];
    $new_service_id = (int)$_POST['service'];
    $new_appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $new_appointment_time = mysqli_real_escape_string($conn, $_POST['appointment_time']);
    
    // Validate required fields
    if (!$new_counselor_id || !$new_service_id) {
        $toast_message = "Please select both a counselor and a service.";
        $toast_type = "error";
    } else {
        // Update the appointment
        $update_query = "
            UPDATE appointments 
            SET counselor_id = $new_counselor_id, 
                service_id = $new_service_id, 
                appointment_date = '$new_appointment_date', 
                appointment_time = '$new_appointment_time'
            WHERE appointment_id = $appointment_id
        ";
        
        if (mysqli_query($conn, $update_query)) {
            $toast_message = "Appointment updated successfully!";
            $toast_type = "success";
            // Redirect to staff.php after 1.5 seconds
            header("refresh:1.5;url=staff.php");
            // Refresh appointment data
            $result = mysqli_query($conn, $query);
            if ($result && mysqli_num_rows($result) > 0) {
                $appointment = mysqli_fetch_assoc($result);
            }
        } else {
            $toast_message = "Error updating appointment: " . mysqli_error($conn);
            $toast_type = "error";
        }
    }
}

// If no appointment found, redirect back
if (!$appointment) {
    header("Location: staff.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Appointment - Mental Health Clinic</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="register-page">

    <div class="toast-container" id="toast-container"></div>

    <a href="staff.php" class="back-home">&larr; Back to Staff Dashboard</a>

    <div class="register-container">
        <h2>Update Appointment</h2>

        <div style="margin-bottom: 16px; padding: 10px; background-color: #e6f4ff; border-radius: 8px; border-left: 4px solid #3a7ca5;">
            <p style="color: #1a3c57; margin: 0; font-size: 14px;">
                <strong>Customer:</strong> <?php echo htmlspecialchars($appointment['customer_name']); ?> — <?php echo htmlspecialchars($appointment['email']); ?>
            </p>
        </div>

        <form method="POST" action="">
            <label for="counselor">Counselor</label>
            <select name="counselor" id="counselor" required>
                <option value="">Select...</option>
                <?php
                $counselor_query = "
                    SELECT u.user_id, u.specialty, u.full_name
                    FROM users u
                    WHERE u.role = 'counselor'
                ";
                $counselor_result = mysqli_query($conn, $counselor_query);

                if ($counselor_result && mysqli_num_rows($counselor_result) > 0) {
                    while ($counselor = mysqli_fetch_assoc($counselor_result)) {
                        $selected = ($counselor['user_id'] == $appointment['counselor_id']) ? 'selected' : '';
                        echo "<option value='" . $counselor['user_id'] . "' $selected>" . htmlspecialchars($counselor['full_name']) . " - " . ucfirst(str_replace('_', ' ', $counselor['specialty'])) . "</option>";
                    }
                }
                ?>
            </select>

            <label for="service">Service</label>
            <select name="service" id="service" required>
                <option value="">Select...</option>
                <?php
                $service_query = "SELECT * FROM services";
                $service_result = mysqli_query($conn, $service_query);
                
                if ($service_result && mysqli_num_rows($service_result) > 0) {
                    while ($service = mysqli_fetch_assoc($service_result)) {
                        $selected = ($service['service_id'] == $appointment['service_id']) ? 'selected' : '';
                        echo "<option value='" . $service['service_id'] . "' $selected>" . htmlspecialchars($service['service_name']) . "</option>";
                    }
                }
                ?>
            </select>

            <label for="appointment_date">Date</label>
            <input type="date" name="appointment_date" id="appointment_date" value="<?php echo htmlspecialchars($appointment['appointment_date']); ?>" required>

            <label for="appointment_time">Time</label>
            <select name="appointment_time" id="appointment_time" required>
                <option value="">Select...</option>
                <?php
                // Convert TIME from database (HH:MM:SS) to HH:MM format for comparison
                $current_time = trim($appointment['appointment_time']);
                for ($hour = 8; $hour < 18; $hour++) {
                    for ($minute = 0; $minute < 60; $minute += 30) {
                        $time = sprintf("%02d:%02d:00", $hour, $minute);
                        $display_time = date('h:i A', strtotime("2000-01-01 $time"));
                        $selected = ($time === $current_time) ? 'selected' : '';
                        echo "<option value='$time' $selected>$display_time</option>";
                    }
                }
                ?>
            </select>

            <button type="submit" class="btn-submit">Update</button>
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
