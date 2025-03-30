<?php
// Start session and include database connection
session_start();
if (!isset($_SESSION["user"])) {
   header("Location: gdulogin.php");
   exit();
}
require_once "database.php"; // Assuming this contains your $conn for database connection

$email = $_SESSION["user"]; // Retrieve user email from session

// Check if payment was successful
$payment_success_message = "";
if (isset($_GET['payment_status']) && $_GET['payment_status'] == 'success') {
    $payment_success_message = "<div class='alert alert-success'>Payment successfully completed! Thank you for your payment.</div>";
}

// Fetch the user's booking information based on their email
$sql = "SELECT * FROM register WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result); // Fetch the user's booking details
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Request Status</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
    <style>
       /* General Styles */
body {
    margin: 0;
    font-family: 'Arial', sans-serif;
    background-color: #f4f6f9;
    color: #343a40;
}

header {
    background: linear-gradient(90deg, #3e497a, #6d69aa);
    color: #fff;
    padding: 40px 0;
    text-align: center;
}

header h1 {
    font-size: 2.5rem;
    margin: 0;
}

/* Navigation Bar */
.nav1 {
    display: flex;
    justify-content: space-between;
    background-color: #3e497a;
    padding: 15px 20px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.nav1 a {
    color: #fff;
    text-align: center;
    padding: 10px 15px;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s, color 0.3s;
}

.nav1 a:hover {
    background-color: #6d69aa;
    color: #fff;
}

.menu-links {
    display: flex;
    gap: 15px;
}

.auth {
    display: flex;
    gap: 20px;
}

/* Main Container */
.container {
    padding: 40px 30px;
    max-width: 900px;
    margin: 40px auto;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s;
}

.container:hover {
    transform: translateY(-5px);
}

h3 {
    color: #3e497a;
    font-size: 2rem;
    margin-bottom: 20px;
}

.welcome-message {
    margin-bottom: 30px;
    font-size: 1.1rem;
}

.status-info {
    font-size: 1.2rem;
    margin-bottom: 15px;
}

.next-steps {
    margin-top: 20px;
    padding: 15px;
    border-radius: 5px;
}

.alert {
    font-size: 1rem;
}

.alert strong {
    font-size: 1.1rem;
}

/* Button Styles */
.btn {
    padding: 10px 20px;
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s, transform 0.3s;
}

.btn-success {
    background-color: #28a745;
    color: #fff;
}

.btn-success:hover {
    background-color: #218838;
    transform: translateY(-2px);
}

.btn-primary {
    background-color: #007bff;
    color: #fff;
}

.btn-primary:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
}

/* Footer */
.footer {
    background-color: #3e497a;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem 2rem;
    flex-wrap: wrap;
    margin-top: 40px;
}

.footer-links,
.footer-address,
.footer-social {
    flex: 1;
    margin: 10px;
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
    font-size: 1rem;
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

/* Responsive Design */
@media (max-width: 768px) {
    .footer {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .footer-social {
        justify-content: center;
        margin-top: 10px;
    }

    .container {
        padding: 20px;
        margin: 20px auto;
    }
}
</style>
</head>
<body>

<header>
    <h1>EduGuide - Your Study Abroad Partner</h1>
</header>

<!-- Navigation Bar with Links -->
<div class="nav1">
    <!-- Left Section: Main Navigation Links -->
    <div class="menu-links">
        <a href="aboutus.html">About us</a>
        <a href="display.php">Services</a>
        <a href="country.html">Country</a>
        <a href="career.php">Career</a>
        <a href="disable2.php">Disability Friendly</a>
        <a href="userreview.php">Reviews</a>
        <a href="request_status.php">Status View</a>
    </div>

    <!-- Right Section: Authentication Links -->
    <div class="auth">
        <a href="gdulogin.php">Sign In</a>
        <a href="logout.php" class="btn btn-warning" id="logoutBtn">Logout</a>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <h3 class="mt-4">Request Status</h3>

    <p class="welcome-message">
        Welcome! This page allows you to view the current status of your study abroad service request. We value your interest, and we're here to guide you through the next steps.
    </p>
    <!-- Payment Success Message -->
    <?php echo $payment_success_message; ?>

    <?php
    // Display rejection message if it exists
    if (isset($_SESSION['rejection_message'])) {
        echo "<div class='alert alert-danger'>" . htmlspecialchars($_SESSION['rejection_message']) . "</div>";
        unset($_SESSION['rejection_message']); // Clear the message after displaying it
    }
    ?>

    <?php if (!empty($user)): ?>
        <div class="status-info alert alert-info">
            <strong>Status:</strong> Your request for service to "<?php echo htmlspecialchars($user['country']); ?>" is currently <strong><?php echo htmlspecialchars($user['status']); ?></strong>.
        </div>

        <?php if ($user['status'] === 'accepted'): ?>
            <?php if (!isset($_GET['payment_status']) || $_GET['payment_status'] != 'success'): ?>
            <p class="next-steps alert alert-success">
                Congratulations! Your request has been accepted. Please proceed with the payment to confirm your service. 
            </p>
                <a href="payment.php" class="btn btn-success btn-payment">Proceed to Payment</a>
            <?php endif; ?>
            
        <?php elseif ($user['status'] === 'pending'): ?>
            <p class="next-steps alert alert-warning">
                Your request is under review. We will notify you once the process is complete. Please check back later or contact support if you have any questions.
            </p>

        <?php elseif ($user['status'] === 'rejected'): ?>
            <p class="next-steps alert alert-danger">
                Unfortunately, your request has been rejected. We encourage you to contact our support team for further details or to explore other options available to you.
            </p>
        <?php endif; ?>
        <!-- View Query Button -->
        <a href="display_response.php?user_id=<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-primary btn-view-query">View Query</a>
    <?php else: ?>
        <div class="alert alert-danger">No active requests found. Please make sure you have submitted a request.</div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="footer-links">
        <h4>Links</h4>
        <a href="home.html">Home</a>
        <a href="display.php">Services</a>
        <a href="help.php">Contact Us</a>
        <a href="help.php">Help</a>
        <a href="#">Privacy Policy</a>
    </div>
    <div class="footer-address">
        <p>123 EduGuide St,<br>Learning City,<br>Knowledge State, 12345</p>
        <p>Contact Us: <br> +91 9876543210<br> +91 8765432109<br> +91 7654321098</p>
        <p>&copy; 2024 Study Abroad Destinations</p>
    </div>
    <div class="footer-social">
        <h2>Follow Us</h2>
        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
        <a href="#" class="social-icon"><i class="fab fa-facebook-square"></i></a>
        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
    </div>
</footer>


<script src="https://kit.fontawesome.com/7a241e819f.js" crossorigin="anonymous"></script>
</body>
</html>
