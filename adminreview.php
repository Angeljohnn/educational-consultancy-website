<?php
// Handle review submission
require_once "database.php";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    $name = htmlspecialchars($_POST['name']);
    $rating = intval($_POST['rating']);
    $reviewText = htmlspecialchars($_POST['review_text']);

    // Insert the review into the database
    $stmt = $conn->prepare("INSERT INTO reviews (name, rating, review_text) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $name, $rating, $reviewText);
    $stmt->execute();
    $stmt->close();
}

// Handle deletion of a review
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_review'])) {
    $review_id = intval($_POST['review_id']); // Assuming the ID is sent from the form
    $stmt = $conn->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->bind_param("i", $review_id);
    $stmt->execute();
    $stmt->close();

}

// Fetch reviews from the database
require_once "database.php";
$sql = "SELECT id, name, rating, review_text, created_at FROM reviews"; // Fetch the review ID
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduGuide Reviews & Queries</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
          body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }/* Navbar styling */
        .navbar {
            width: 100%;
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .navbar .admin-dashboard {
            font-size: 28px; /* Reduced size */
            font-weight: bold;
        }

        .navbar .title-container {
            display: flex;
            flex-direction: column;
            text-align: center;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .navbar h1 {
            margin: 0;
            font-size: 24px; /* Reduced size */
            letter-spacing: 2px;
            font-weight: 700;
        }

        .navbar h2 {
            margin: 0;
            font-size: 14px; /* Reduced size */
            font-weight: 300;
            color: #ecf0f1;
            font-style: italic;
        }

        /* Sidebar styling */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            height: 100vh;
            padding-top: 90px;
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        .sidebar ul li {
            padding: 10px; /* Adjusted padding */
            margin: 10px 0;
            text-align: center;
            background-color: #34495e;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            font-size: 16px; /* Reduced size */
        }

        .sidebar ul li:hover {
            background-color: #1abc9c;
        }  



       
        .container {
            max-width: 600px;
            margin: 60px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .container h1, h2 {
            text-align: center;
            color:#6d69aa;
        }
        .review-form, .reviews, .query-form {
            margin-top: 20px;
        }
        .star-rating {
            display: inline-block;
            font-size: 1.5em;
            color: gold;
        }
        .review {
            padding: 10px;
            border-bottom: 1px solid #E0E0E0;
            margin-bottom: 10px;
            text-align: center; /* Center the review text */
        }
        .review:last-child {
            border-bottom: none;
        }
        .reviews {
            display: flex;
            flex-direction: column;
            align-items: center; /* Center the reviews */
        }
        textarea {
            width: 100%;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 10px;
            resize: none;
        }
        button {
            background-color: #5a4979;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            width: 100%;
            margin-top: 10px;
        }
        button:hover {
            background-color: #0056b3;
        }
        input[type="text"], input[type="email"], input[type="tel"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
    <h1>Staff Dashboard</h1>
</div>

<!-- Sidebar -->
<<!-- Navbar -->
<div class="navbar">
        <div class="admin-dashboard">Admin Panel</div>
        <div class="title-container">
            <h1>EduGuide</h1>
            <h2>Achieving Excellence Together</h2>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <ul>
            <li><a href="http://localhost:8012/miniproject/staffdata.php">Staff Management</a></li>
            <li><a href="http://localhost:8012/miniproject/adminservice.php">Service Management</a></li>
            <li><a href="http://localhost:8012/miniproject/adminreview.php">Reviews</a></li>
            <li><a href="http://localhost:8012/miniproject/admintran.php">Transaction History</a></li>
            <li><a href="adminlogout.php">Logout</a></li>
        </ul>
    </div>
    <div class="container">
        <h1>EduGuide Reviews</h1>

        <!-- Review Form -->
        <form class="review-form" method="POST" action="">
            <input type="text" name="name" placeholder="Your Name" required>
            <div class="star-rating">
                <label>
                    <input type="radio" name="rating" value="5" required> ★
                </label>
                <label>
                    <input type="radio" name="rating" value="4"> ★
                </label>
                <label>
                    <input type="radio" name="rating" value="3"> ★
                </label>
                <label>
                    <input type="radio" name="rating" value="2"> ★
                </label>
                <label>
                    <input type="radio" name="rating" value="1"> ★
                </label>
            </div>
            <textarea name="review_text" rows="4" placeholder="Write your review..." required></textarea>
            <button type="submit" name="submit_review">Submit Review</button>
        </form>

        <!-- Display All Reviews -->
        <h2>All Reviews</h2>
        <div class="reviews">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="review">';
                    echo '<strong>' . htmlspecialchars($row['name']) . '</strong>';
                    echo '<div class="star-rating">' . str_repeat('★', $row['rating']) . str_repeat('☆', 5 - $row['rating']) . '</div>';
                    echo '<p>' . htmlspecialchars($row['review_text']) . '</p>';
                    echo '<small>' . htmlspecialchars($row['created_at']) . '</small>';
                    echo '<form method="POST" action="" style="display:inline;">'; // Inline form for delete
                    echo '<input type="hidden" name="review_id" value="' . htmlspecialchars($row['id']) . '">'; // Hidden field for review ID
                    echo '<button type="submit" name="delete_review" onclick="return confirm(\'Are you sure you want to delete this review?\');">Delete</button>'; // Delete button
                    echo '</form>';
                    echo '</div>';
                }
            } else {
                echo "<p>No reviews yet.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>
