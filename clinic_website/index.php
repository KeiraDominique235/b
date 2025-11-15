<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mental Health Clinic</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="navbar-left">
                <img src="images/logo.jpg" alt="Clinic Logo">
                <h1>Mental Health Clinic</h1>
            </div>
            <div class="navbar-right">
                <a href="#">HOME</a>
                <a href="#services">SERVICES</a>
                <a href="#team">TEAM</a>

                <!-- Sign In Link -->
                <a href="login.php" class="signin-link">LOG IN</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h2>Healing Minds, Changing Lives</h2>
                <p>We are dedicated to providing compassionate mental health care and counseling for everyone in need.</p>
                <a href="register.php" class="btn">BOOK NOW</a>
            </div>
        </section>

		<section class="services-section" id="services">
			<h2>Our Services</h2>
			<div class="services-container">
				<?php
				// Connect to database
				include 'config.php'; // your DB connection file

				$query = "SELECT * FROM services";
				$result = mysqli_query($conn, $query);

				if ($result && mysqli_num_rows($result) > 0) {
					while ($row = mysqli_fetch_assoc($result)) {
						echo "
						<div class='service-card'>
							<h3>{$row['service_name']}</h3>
							<p>{$row['description']}</p>
						</div>
						";
					}
				} else {
					echo "<p class='no-services'>No services available at the moment.</p>";
				}
				?>
			</div>
		</section>

		<section class="counselors-section" id="team">
			<h2>Meet Our Counselors</h2>
			<div class="counselors-container">
				<?php
				// Reuse the database connection and load counselors from users table
				$query = "
					SELECT u.*
					FROM users u
					WHERE u.role = 'counselor'
				";
				$result = mysqli_query($conn, $query);

				if ($result && mysqli_num_rows($result) > 0) {
					while ($row = mysqli_fetch_assoc($result)) {
						// If no image, show default
						$image = !empty($row['image_path']) ? $row['image_path'] : 'images/default.jpg';
						echo "
						<div class='counselor-card'>
							<img src='{$image}' alt='{$row['full_name']}'>
							<h3>{$row['full_name']}</h3>
							<p class='specialty'>Specialty: " . ucfirst(str_replace('_', ' ', $row['specialty'])) . "</p>
							<p class='schedule'>Available: {$row['available_days']}</p>
						</div>
						";
					}
				} else {
					echo "<p class='no-counselors'>No counselors available at the moment.</p>";
				}
				?>
			</div>
		</section>
    </main>

    <footer>
        <p>&copy; 2025 Mental Health Clinic. All rights reserved.</p>
    </footer>

	<script src="js/script.js"></script>
</body>
</html>
