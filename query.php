<?php
// Start the session at the beginning of your PHP file
session_start();

// Database connection
require_once "database.php";

// Fetch career counselling related queries
$sql_career = "SELECT * FROM career";
$result_career = $conn->query($sql_career);

// Fetch disability-related queries
$sql_d_user = "SELECT * FROM d_user";
$result_d_user = $conn->query($sql_d_user);

// Fetch common queries
$sql_help = "SELECT * FROM help";
$result_help = $conn->query($sql_help);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Queries</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
            margin: 0;
            padding: 0;
        }

        .container h2 {
            color:#5a4979;
            font-size: 24px;
            border-bottom: 2px solid #6d69aa;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding-left: 270px; /* Adjusted to account for the sidebar width */
        }
         
        /* Navbar styling */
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

        /* Admin Panel text on the left */
        .navbar .admin-dashboard {
            font-size: 35px;
            font-weight: bold;
        }

        /* Title and subtitle styling */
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
            font-size: 28px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .navbar h2 {
            margin: 0;
            font-size: 16px;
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
            padding: 15px;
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
            font-size: 18px;
        }

        /* Hover effect */
        .sidebar ul li:hover {
            background-color: #1abc9c;
            cursor: pointer;
        }



        .query-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .query-card p {
            margin: 5px 0;
            font-size: 16px;
        }

        .query-card p strong {
            color:#5a4979;
        }

        .no-data {
            text-align: center;
            font-style: italic;
            color: #6c757d;
        }

        .section {
            margin-bottom: 40px;
        }

        /* Adjust the top padding to avoid overlap with the fixed navbar */
        .container {
            padding-top: 100px;
        }

        /* Respond Button */
        .respond-btn {
            position: absolute;
            right: 20px;
            bottom: 10px;
            background-color: #5a4979;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .respond-btn:hover {
            background-color: #0056b3;
        }

    </style>
</head>
<body>
<div class="navbar">
        <div class="admin-dashboard">Staff  Dashboard</div>
        <div class="title-container">
            <h1>EduGuide</h1>
            <h2>Achieving Excellence Together</h2>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <ul>
            <li><a href="http://localhost:8012/miniproject/staffservice.php">Service Management</a></li>
            <li><a href="http://localhost:8012/miniproject/userdetails.php">Request Management</a></li>
            <li><a href="http://localhost:8012/miniproject/query.php">View Queries</a></li>
            <li><a href="http://localhost:8012/miniproject/staffreview.php">Reviews</a></li>
            <li><a href="http://localhost:8012/miniproject/transaction.php">Transaction History</a></li>
            <li><a href="stafflogout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content Container -->
    <div class="container">
        <!-- Career Counselling Queries Section -->
        <div class="section">
            <h2>Career Counselling Queries</h2>
            <?php

if ($result_career->num_rows > 0) {
    while ($row = $result_career->fetch_assoc()) {
        // Set session variable for email
        $_SESSION['email'] = $row['email'];

        echo "<div class='query-card'>
                <p><strong>Name:</strong> " . $row['first_name'] . " " . $row['last_name'] . "</p>
                <p><strong>Email:</strong> " . $row['email'] . "</p>
                <p><strong>Phone Number:</strong> " . $row['phno'] . "</p>
                <p><strong>Message:</strong> " . $row['messages'] . "</p>
                <a href='respond.php?query_id=" . $row['c_id'] . "&table=career' class='respond-btn'>Respond</a>


              </div>";
    }
} else {
    echo "<p class='no-data'>No career counselling queries found</p>";
}
?>

        </div>

        <!-- Disability-Related Queries Section -->
        <div class="section">
            <h2>Disability-Related Queries</h2>
            <?php
            if ($result_d_user->num_rows > 0) {
                while ($row = $result_d_user->fetch_assoc()) {
                    echo "<div class='query-card'>
                            <p><strong>Name:</strong> " . $row['first_name'] . " " . $row['last_name'] . "</p>
                            <p><strong>Email:</strong> " . $row['email'] . "</p>
                            <p><strong>Gender:</strong> " . $row['gender'] . "</p>
                            <p><strong>Phone Number:</strong> " . $row['phone'] . "</p>
                            <p><strong>Disability:</strong> " . $row['disability'] . "</p>
                            <p><strong>Message:</strong> " . $row['msg'] . "</p>
                            <a href='respond.php?query_id=" . $row['email'] . "&table=d_user' class='respond-btn'>Respond</a>

                          </div>";
                }
            } else {
                echo "<p class='no-data'>No disability-related queries found</p>";
            }
            ?>
        </div>

        <!-- Common Queries Section -->
        <div class="section">
            <h2>Common Queries</h2>
            <?php
            if ($result_help->num_rows > 0) {
                while ($row = $result_help->fetch_assoc()) {
                    echo "<div class='query-card'>
                            <p><strong>Name:</strong> " . $row['first_name'] . " " . $row['last_name'] . "</p>
                            <p><strong>Email:</strong> " . $row['email'] . "</p>
                            <p><strong>Query:</strong> " . $row['query'] . "</p>
                            <a href='respond.php?query_id=" . $row['id'] . "&table=help' class='respond-btn'>Respond</a>

                          </div>";
                }
            } else {
                echo "<p class='no-data'>No common queries found</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>
