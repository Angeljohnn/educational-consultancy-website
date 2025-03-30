<?php

// Include the database connection file
require_once "database.php";

// Prepare the SQL query to fetch all transaction details from the orgtransaction table
$sql = "SELECT booking_id, transaction_date, credited_amount, name FROM orgtransaction";

// Prepare and execute the statement
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

// Display the transaction data
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Transaction Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex; /* Added flex display */
        } 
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
            margin-left: 250px; /* Adjust margin to the width of the sidebar */
            margin-top: 70px; /* Adjust margin for the fixed navbar */
            width: calc(100% - 250px); /* Remaining width after sidebar */
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
       .conatiner h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 1.2em;
            text-align: left;
        }
        table th, table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
        }
        table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-info {
            color: #31708f;
            background-color: #d9edf7;
            border-color: #bce8f1;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="navbar">
        <div class="admin-dashboard">Staff Dashboard</div>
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
            <li><a href="htt<p://localhost:8012/miniproject/query.php">View Queries</a></li>
            <li><a href="http://localhost:8012/miniproject/staffreview.php">Reviews</a></li>
            <li><a href="http://localhost:8012/miniproject/transaction.php">Transaction History</a></li>
            <li><a href="stafflogout.php">Logout</a></li>
        </ul>
    </div>


<div class="container">
    <h1>All Transaction Details</h1>

    <?php
    // Check if the query returned any results
    if ($result->num_rows > 0) {
        // Start the table
        echo "<table>";
        echo "<tr><th>Booking ID</th><th>Transaction Date</th><th>Credited Amount</th><th>Name</th></tr>";

        // Fetch each row and display the data
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['booking_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['transaction_date']) . "</td>";
            echo "<td>₹" . number_format($row['credited_amount'], 2) . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "</tr>";
        }

        // End the table
        echo "</table>";
    } else {
        // If no transactions are found, display a message
        echo "<div class='alert alert-info'>No transactions found.</div>";
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
    ?>
</div>

</body>
</html>
