<?php
// Database connection
require_once "database.php";

// Query to fetch services including the image path
$sql = "SELECT name, description, images FROM services";
$result = mysqli_query($conn, $sql);

// Check for errors
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Fetch all services
$services = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Close the connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        /* Header Section */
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
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px;
            margin-top: 80px; /* Prevents container from being hidden under the fixed header */
        }
        .service {
            background-color: white;
            margin: 20px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            flex: 0 1 calc(33% - 40px);
            box-sizing: border-box;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .service h2 {
            color: #6482AD;
            margin-top: 10px;
        }
        .service p {
            color: #555;
        }
        .service img {
            width: 150px;
            height: 150px;
            margin-bottom: 10px;
            border-radius: 50%; /* Makes the image round */
        }
        .service:hover {
            transform: translateY(-10px);
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
        }
        .booking-description {
            text-align: center;
            margin: 40px auto; /* Increased margin for better spacing */
            color: #333;
            max-width: 600px; /* Optional: Limit the width of the description */
            background-color: #fff; /* Background for contrast */
            padding: 20px;
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }
        .booking-description h2 {
            color: #5a4979; /* Title color */
            margin-bottom: 10px; /* Space below title */
        }
        .booking-description p {
            font-size: 16px; /* Improved font size */
            line-height: 1.5; /* Better line spacing */
        }
        .book-button {
            margin: 20px auto;
            display: inline-block; /* Block for spacing */
            padding: 12px 25px; /* Increased padding */
            background-color: #5a4979;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none; /* Remove underline for the anchor */
            font-size: 18px; /* Font size for button */
            transition: background-color 0.3s, transform 0.3s; /* Add transition */
        }
        .book-button:hover {
            background-color: #6d69aa;
            transform: translateY(-3px); /* Lift effect on hover */
        }
        .small-button {
            padding: 8px 16px; /* Reduced padding for the smaller button */
            background-color: #6482AD; /* Slightly different color for distinction */
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none; /* Remove underline for the anchor */
            font-size: 14px; /* Smaller font size */
            transition: background-color 0.3s, transform 0.3s; /* Add transition */
        }
        .small-button:hover {
            background-color: #7a9bc8; /* Lighter shade on hover */
            transform: translateY(-2px); /* Lift effect on hover */
        }
        @media (max-width: 768px) {
            .service {
                flex: 0 1 calc(50% - 40px);
            }
        }
        @media (max-width: 480px) {
            .service {
                flex: 0 1 calc(100% - 40px);
            }
        }
        .footer {
            background-color: #6d69aa;
            color: white;
            width:120%;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
          
            flex-wrap: wrap;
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
<header>
            <h1> EduGuide - Your Study Abroad Partner</h1>
        </header>

    <div class="nav1">
        <div class="menu-links">
            <a href="http://localhost:8012/miniproject/aboutus.html">About Us</a>
            <a href="http://localhost:8012/miniproject/display.php">Services</a>
            <a href="http://localhost:8012/miniproject/country.html">Country</a>
            <a href="http://localhost:8012/miniproject/career.php">Career</a>
            <a href="http://localhost:8012/miniproject/disable2.php">Disability Friendly</a>
            <a href="http://localhost:8012/miniproject/userreview.php">Reviews</a>
            <a href="http://localhost:8012/miniproject/request.php">Status View</a>
        </div>
        <div class="auth">
            <a href="http://localhost:8012/miniproject/gdulogin.php">Sign In</a>
            <a href="logout.php" class="btn btn-warning" id="logoutBtn">Logout</a>
        </div>
    </div>

<div class="container">
    <?php if (empty($services)): ?>
        <p>No services found.</p>
    <?php else: ?>
        <?php foreach ($services as $service): ?>
            <div class="service">
                <!-- Display the image associated with the service -->
                <img src="<?php echo htmlspecialchars($service['images']); ?>" alt="<?php echo htmlspecialchars($service['name']); ?>">
                <h2><?php echo htmlspecialchars($service['name']); ?></h2>
                <p><?php echo htmlspecialchars($service['description']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Description for booking services -->
    <div class="booking-description">
        <h2>Ready to Book?</h2>
        <p>Contact us today to book your desired service. Our team is here to assist you with all your booking needs and ensure a seamless experience. Don't miss out on the opportunity to enjoy our exceptional services!</p>
        <a href="service.php" class="small-button">Book Now</a> <!-- Smaller button in the description -->
    </div>
    <footer class="footer">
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
    </footer>
</body>
</html>
