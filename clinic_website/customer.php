<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
$toast_message = '';
$toast_type = '';

$customer_id = $user_id;

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Handle new appointment booking
    $selected_counselor_id = (int)$_POST['counselor'];
    $service_id = (int)$_POST['service'];
    $appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $appointment_time = mysqli_real_escape_string($conn, $_POST['appointment_time']);
    
    // Validate required fields
    if (!$selected_counselor_id || !$service_id) {
        $toast_message = "Please select both a counselor and a service.";
        $toast_type = "error";
    } else if (!$customer_id) {
        $toast_message = "Customer profile not found. Please complete your profile first.";
        $toast_type = "error";
    } else {
        $counselor_id = $selected_counselor_id;

        // Check for duplicate booking on the same date & time for this customer
        $check_query = "SELECT * FROM appointments WHERE customer_id = $customer_id AND appointment_date = '$appointment_date' AND appointment_time = '$appointment_time'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $toast_message = "You already have an appointment at this date/time.";
            $toast_type = "error";
        } else {
            $insert_query = "INSERT INTO appointments (customer_id, counselor_id, service_id, appointment_date, appointment_time)
                                VALUES ($customer_id, $counselor_id, $service_id, '$appointment_date', '$appointment_time')";
            if (mysqli_query($conn, $insert_query)) {
                $toast_message = "Appointment booked successfully!";
                $toast_type = "success";
            } else {
                $toast_message = "Error booking appointment: " . mysqli_error($conn);
                $toast_type = "error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - Mental Health Clinic</title>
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
        <section class="customer-dashboard">
                <div class="dashboard-header">
                <h2>Welcome, <?php echo htmlspecialchars($full_name); ?>!</h2>
                <p>Book and view appointments.</p>
            </div>

            <div class="dashboard-content">
                <section class="appointment-section">
                    <h3>Book an Appointment</h3>
                    <div class="appointment-form">
                        <form method="POST" action="">
                            <label for="counselor">Counselor</label>
                            <select name="counselor" id="counselor" required>
                                <option value="">Select...</option>
                                <?php
                                $query = "
                                    SELECT u.user_id, u.specialty, u.full_name
                                    FROM users u
                                    WHERE u.role = 'counselor'
                                ";
                                $result = mysqli_query($conn, $query);

                                if ($result && mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<option value='" . $row['user_id'] . "'>" . htmlspecialchars($row['full_name']) . " - " . ucfirst(str_replace('_', ' ', $row['specialty'])) . "</option>";
                                    }
                                }
                                ?>
                            </select>

                            <label for="service">Service</label>
                            <select name="service" id="service" required>
                                <option value="">Select...</option>
                                <?php
                                $query = "SELECT * FROM services";
                                $result = mysqli_query($conn, $query);
                                
                                if ($result && mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<option value='" . $row['service_id'] . "'>" . htmlspecialchars($row['service_name']) . "</option>";
                                    }
                                }
                                ?>
                            </select>

                            <label for="appointment_date">Date</label>
                            <input type="date" name="appointment_date" id="appointment_date" required>

                            <label for="appointment_time">Time</label>
                            <select name="appointment_time" id="appointment_time" required>
                                <option value="">Select...</option>
                                <?php
                                for ($hour = 8; $hour < 18; $hour++) {
                                    for ($minute = 0; $minute < 60; $minute += 30) {
                                        $time = sprintf("%02d:%02d", $hour, $minute);
                                        $display_time = date('h:i A', strtotime($time));
                                        echo "<option value='$time'>$display_time</option>";
                                    }
                                }
                                ?>
                            </select>

                            <button type="submit" class="btn-submit">Book Appointment</button>
                        </form>
                    </div>
                </section>

                <!-- Appointments Section -->
                <section class="appointments-status">
                    <h3>Your Appointments</h3>
                    <div class="appointments-list">
                        <?php
                                $query = "
                                    SELECT a.*, c.full_name as counselor_name, c.specialty
                                    FROM appointments a
                                    JOIN users c ON a.counselor_id = c.user_id
                                    WHERE a.customer_id = $customer_id
                                    ORDER BY a.appointment_date DESC
                                ";
                        $result = mysqli_query($conn, $query);
                        
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "
                                <div class='appointment-card'>
                                    <div class='appointment-info'>
                                        <h4>" . htmlspecialchars($row['counselor_name']) . "</h4>
                                        <p class='specialty'>Specialty: " . ucfirst(str_replace('_', ' ', $row['specialty'])) . "</p>
                                        <p class='date'>Date & Time: " . date('M d, Y \a\t h:i A', strtotime($row['appointment_date'] . ' ' . $row['appointment_time'])) . "</p>
                                    </div>
                                </div>
                                ";
                            }
                        } else {
                            echo "<p class='no-appointments'>You haven't booked any appointments yet.</p>";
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
