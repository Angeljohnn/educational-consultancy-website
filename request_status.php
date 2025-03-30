<?php
session_start();
require_once "database.php"; // Ensure this file connects to the database

$email = $_SESSION["user"];
// Fetch the user's booking information based on their email
$sql = "SELECT * FROM booking WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    echo "<div class='alert alert-danger'>No request found for this user.</div>";
}

mysqli_stmt_close($stmt);
mysqli_close($conn); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Request Status</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
    <style>
        .header1 {
            background-color:  #5a4979;
            color: #fff;
            padding: 20px 0;
            display: flex;
            flex-direction: column; /* Stack title and subtitle */
            align-items: center; /* Center align items */
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .header1 h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: bold;
            padding: 0;
        }

        .header1 h2 {
            margin: 5px 0 0; /* Adjust margin */
            font-size: 1.5rem; /* Font size for subtitle */
            font-weight: normal; /* Normal weight for subtitle */
            color: #dcdcdc; /* Lighter color for subtitle */
            opacity: 0; /* Start hidden */
            transform: translateY(20px); /* Slide from below */
            transition: opacity 0.3s ease, transform 0.3s ease; /* Smooth transition */
        }

        /* Navigation Bar */
        .nav1 {
            display: flex;
            justify-content: space-between;
            background-color:#6d69aa;
            padding: 10px 20px;
        }

        .nav1 a {
            color: #fff;
            text-align: center;
            padding: 10px 15px;
            text-decoration: none;
            transition: background-color 0.3s, color 0.3s;
        }

        .nav1 a:hover {
            background-color: #ddd;
            color: #5a4979;
        }

        .menu-links {
            display: flex;
            gap: 15px;
        }

        .auth {
            display: flex;
            gap: 20px;
        }

        .container {
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h3 {
            color: #343a40;
        }

        .btn-payment {
            margin-top: 20px;
        }

        .footer {
            background-color: #6d69aa;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            position: fixed;
            bottom: 0; /* Position footer at the bottom */
            left: 0;
            width: 100%; /* Full width */
        }

        .footer-links,
        .footer-address,
        .footer-social {
            flex: 1;
            margin: 5px;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            margin-bottom: 5px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #7FA1C3;
        }

        .footer-address {
            text-align: center;
            font-size: 1.1rem;
            line-height: 1.5rem;
        }

        .footer-social {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .social-icon {
            color: white;
            font-size: 1.5rem;
            margin-left: 15px;
            transition: color 0.3s;
        }

        .social-icon:hover {
            color: #7FA1C3;
        }
        h3{
            color:white;
        }
        header {
            background: #3e497a;
            color: #fff;
            padding: 40px 0;
            text-align: center;
        }

        header h1 {
            font-size: 2.5rem;
            margin: 0;
        }
    </style>
</head>
<body>
<script src="https://kit.fontawesome.com/7a241e819f.js" crossorigin="anonymous"></script>
        <header>
            <h1> EduGuide - Your Study Abroad Partner</h1>
        </header>

        <!-- Navigation Bar with Links -->
        <div class="nav1">
            <!-- Left Section: Main Navigation Links -->
            <div class="menu-links">
                <a href="http://localhost:8012/miniproject/aboutus.html">About us</a>
                <a href="http://localhost:8012/miniproject/display.php">Services</a>
                <a href="http://localhost:8012/miniproject/country.html">Country</a>
                <a href="http://localhost:8012/miniproject/career.php">Career</a>
                <a href="http://localhost:8012/miniproject/disable2.php">Disability Friendly</a>
                <a href="http://localhost:8012/miniproject/userreview.php">Reviews</a>
                <a href="http://localhost:8012/miniproject/request_status.php">Status View</a>
            </div>

            <!-- Right Section: Authentication Links -->
            <div class="auth">
                <a href="http://localhost:8012/miniproject/gdulogin.php">Sign In</a>
                <a href="logout.php" class="btn btn-warning" id="logoutBtn">Logout</a>
            </div>
        </div>
    </div>    

<div class="container">
    <h3 class="mt-4">Request Status</h3>

    <?php
    // Display rejection message if it exists
    if (isset($_SESSION['rejection_message'])) {
        echo "<div class='alert alert-danger'>" . htmlspecialchars($_SESSION['rejection_message']) . "</div>";
        unset($_SESSION['rejection_message']); // Clear the message after displaying it
    }
    ?>

    <?php if (!empty($user)): ?>
        <div class="alert alert-info">
            <strong>Status:</strong> Your request for service to "<?php echo htmlspecialchars($user['country']); ?>" is currently <strong><?php echo htmlspecialchars($user['status']); ?></strong>.
        </div>
        <?php if ($user['status'] === 'accepted'): // Only show the payment button if the status is accepted ?>
            <a href="payment.php" class="btn btn-success btn-payment">Proceed to Payment</a>
        <?php elseif ($user['status'] === 'rejected'): ?>
            <div class="alert alert-danger">Unfortunately, your request has been rejected. Please contact support for more information.</div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-danger">No active requests found.</div>
    <?php endif; ?>
</div>


<!--<footer class="footer">
        <div class="footer-links">
            <h4>Links</h4>
            <a href="home.html">Home</a>
            <a href="display.php">Services</a>
            <a href="#">Contact Us</a>
            <a href="help.php">Help</a>
            <a href="#">Privacy Policy</a>
        </div>
        <div class="footer-address">
            <p>123 EduGuide St,<br>
                Learning City,<br>
                Knowledge State, 12345</p>
            <p>Contact Us: <br> +91 9876543210<br> +91 8765432109<br> +91 7654321098</p>
            <p>&copy; 2024 Study Abroad Destinations</p>
        </div>
        <div class="footer-social">
            <h3>Follow Us</h3>
            <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-facebook-square"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
        </div>
    </footer>-->

</body>
</html>
