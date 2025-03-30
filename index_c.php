<?php
// Start session and include database connection
session_start();
require_once "database.php"; // Assuming this contains your $conn for database connection

$email = $_SESSION["user"]; // Retrieve user email from session

// Initialize an array to hold the responses
$responses = [];

// Define an array of tables and their respective email or id fields
$tables = [
    'career' => 'email',
    'd_user' => 'email',
    'help' => 'email'
];

// Loop through each table and fetch the response
foreach ($tables as $table => $field) {
    $sql = "SELECT response FROM $table WHERE $field = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt === false) {
        echo "<div class='alert alert-danger'>Error preparing statement for table $table: " . mysqli_error($conn) . "</div>";
        continue;
    }

    // Bind the email parameter
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Fetch the response if it exists
    if ($result && mysqli_num_rows($result) > 0) {
        $response = mysqli_fetch_assoc($result);
        $responses[$table] = $response['response']; // Store the response
    } else {
        $responses[$table] = "No response found for this user in $table.";
    }

    mysqli_stmt_close($stmt);
}
// Fetch the user's booking information based on their email
$sql = "SELECT * FROM booking WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result); // Fetch the user's booking details
} else {
    echo "<div class='alert alert-danger'>No request found for this user.</div>";
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Request Status - EduGuide</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background-color: #f4f6f9;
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

        /* Navigation Bar */
        .nav1 {
            display: flex;
            justify-content: space-between;
            background-color: #6d69aa;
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

        /* Main container */
        .container {
            padding: 40px 20px;
            max-width: 900px;
            margin: 40px auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .container h3 {
            color: #343a40;
            font-size: 1.8rem;
        }

        .status-info, .response-info {
            font-size: 1.2rem;
            margin-bottom: 15px;
            padding: 20px;
            background-color: #f8f9fa;
            border-left: 5px solid #007bff;
        }

        .status-info h4, .response-info h4 {
            color: #007bff;
            margin-bottom: 10px;
        }

        .next-steps {
            margin-top: 20px;
        }

        .btn-payment {
            margin-top: 20px;
        }

        .alert {
            font-size: 1rem;
        }

        .alert strong {
            font-size: 1.2rem;
        }

        .response-section h2 {
            font-size: 28px;
            color: #007bff;
            margin-bottom: 20px;
            text-align: center;
        }

        .response-section .response {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }

        .response-section .no-response {
            font-size: 18px;
            color: red;
        }

        /* Footer */
        .footer {
            background-color: #6d69aa;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 1rem 2rem;
            flex-wrap: wrap;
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
        <a href="logout.php"  id="logoutBtn">Logout</a>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <h3 class="mt-4">Your Request and Response Status</h3>

    <p class="welcome-message">
        Welcome to your personalized request status page. Here, you can check the current status of your service requests and see any responses from our staff to your queries.
    </p>

    <!-- Request Status Section -->
    <div class="status-info">
        <h4>Your Request Status</h4>
        <?php if (!empty($user)): ?>
            <p><strong>Status:</strong> Your request for service to "<strong><?php echo htmlspecialchars($user['country']); ?></strong>" is currently <strong><?php echo htmlspecialchars($user['status']); ?></strong>.</p>

            <?php if ($user['status'] === 'accepted'): ?>
                <div class="alert alert-success">
                    Congratulations! Your request has been accepted. Please proceed with the payment to confirm your service.
                </div>
                <a href="payment.php" class="btn btn-success btn-payment">Proceed to Payment</a>

            <?php elseif ($user['status'] === 'pending'): ?>
                <div class="alert alert-warning">
                    Your request is under review. We will notify you once the process is complete. Please check back later or contact support if you have any questions.
                </div>

            <?php elseif ($user['status'] === 'rejected'): ?>
                <div class="alert alert-danger">
                    Unfortunately, your request has been rejected. We encourage you to contact our support team for further details or to explore other options available to you.
                </div>
            <?php endif; ?>
        <?php else: ?>
            <p>No active requests found. Please ensure you have submitted a request.</p>
        <?php endif; ?>
    </div>

    <!-- Query Response Section -->
    <div class="response-info">
        <h4>Response to Your Queries</h4>
        <?php if (!empty($responses)): ?>
            <?php foreach ($responses as $table => $response): ?>
                <div class="response">
                    <p><?php echo htmlspecialchars($response); ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-response">
                <p>No responses from our staff have been received yet. Please check back later.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Footer Section -->
<div class="footer">
    <div class="footer-links">
        <a href="aboutus.html">About Us</a>
        <a href="contact.html">Contact</a>
        <a href="privacy.html">Privacy Policy</a>
    </div>

    <div class="footer-address">
        <p>EduGuide Consultancy<br>123 Main Street, City<br>Country</p>
    </div>

    <div class="footer-social">
        <a href="#" class="social-icon"><i class="fab fa-facebook"></i></a>
        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
