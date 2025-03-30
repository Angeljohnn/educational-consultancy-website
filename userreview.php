<?php
session_start();
require_once "database.php"; // Include your database connection

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $rating = intval($_POST['rating']);
    $reviewText = htmlspecialchars($_POST['review_text']);

    // Insert the review into the database
    $stmt = $conn->prepare("INSERT INTO reviews (name, rating, review_text) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $name, $rating, $reviewText);
    $stmt->execute();
    $stmt->close();
}

// Fetch reviews from the database
$sql = "SELECT name, rating, review_text, created_at FROM reviews";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduGuide Reviews</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style1.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            color: #333;
        }
        
        /* Header */
        header {
            background-color: #3e497a;
            color: #fff;
            padding: 40px 0;
            text-align: center;
        }
        header h1 {
            font-size: 2.5rem;
            margin: 0;
            font-weight: 600;
            color:white;
        }

        /* Navigation */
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
        .menu-links, .auth {
            display: flex;
            gap: 15px;
        }
        .auth {
            display: flex;
            gap: 20px;
        }


        /* Container & Form Styling */
        .container {
            max-width: 700px;
            margin: 50px auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        h1, h2 {
            text-align: center;
            font-weight: 600;
            color: #3e497a;
        }

        .review-form input, .review-form textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .review-form textarea {
            resize: vertical;
            min-height: 120px;
        }

        .star-rating {
            display: flex;
            justify-content: center;
            gap: 10px;
            font-size: 1.5em;
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label {
            cursor: pointer;
            color: #ddd;
        }

        .star-rating input[type="radio"]:checked ~ label {
            color: gold;
        }

        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: gold;
        }

        button {
            background-color: #3e497a;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
            width: 100%;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #2e365a;
        }

        /* Reviews Section */
        .reviews {
            margin-top: 40px;
        }
        .review {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .review strong {
            display: block;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }
        .review small {
            color: #666;
        }
        .review p {
            font-size: 1rem;
            line-height: 1.5;
            margin: 10px 0;
        }

                /* Footer */
                .footer {
            background-color: #6d69aa;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            flex-wrap: wrap;
            margin-top: 50px;
            border-top: 4px solid #5a4979;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            margin: 5px;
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

        /* Responsive Styles */
        @media (max-width: 768px) {
            .nav1 {
                flex-direction: column;
            }

            .menu-links,
            .auth {
                flex-direction: column;
                align-items: center;
            }

            .footer {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
<script src="https://kit.fontawesome.com/7a241e819f.js" crossorigin="anonymous"></script>

<header>
    <h1>EduGuide - Your Study Abroad Partner</h1>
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
    <h1>EduGuide Reviews</h1>
    <form class="review-form" method="POST" action="">
        <input type="text" name="name" placeholder="Your Name" required>
        <div class="star-rating">
            <label><input type="radio" name="rating" value="5"> ★</label>
            <label><input type="radio" name="rating" value="4"> ★</label>
            <label><input type="radio" name="rating" value="3"> ★</label>
            <label><input type="radio" name="rating" value="2"> ★</label>
            <label><input type="radio" name="rating" value="1"> ★</label>
        </div>
        <textarea name="review_text" rows="4" placeholder="Write your review..." required></textarea>
        <button type="submit">Submit Review</button>
    </form>

    <h2>All Reviews</h2>
    <div class="reviews">
        <!-- PHP to render reviews -->
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="review">';
                echo '<strong>' . htmlspecialchars($row['name']) . '</strong>';
                echo '<div class="star-rating">' . str_repeat('★', $row['rating']) . str_repeat('☆', 5 - $row['rating']) . '</div>';
                echo '<p>' . htmlspecialchars($row['review_text']) . '</p>';
                echo '<small>' . htmlspecialchars($row['created_at']) . '</small>';
                echo '</div>';
            }
        } else {
            echo "<p>No reviews yet.</p>";
        }
        ?>
    </div>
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
        <p>Contact Us: <br> +91 9876543210<br> +91 8765432109</p>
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
