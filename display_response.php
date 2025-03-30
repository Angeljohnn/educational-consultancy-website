<?php
session_start(); // Start the session
require_once "database.php"; // Include your database connection

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    echo "<div class='alert alert-danger'>User ID is not set.</div>";
    exit; // Exit if user ID is not set
}

// Assuming you have the user's ID in the session
$userId = $_SESSION['user'];

// Step 1: Initialize an empty array for responses
$responses = [];

// Fetch from d_user table
$sql1 = "SELECT response FROM d_user WHERE email=?"; // Use appropriate user identifier field
$stmt1 = $conn->prepare($sql1);
$stmt1->bind_param("s", $userId); // Assuming userId is an integer
$stmt1->execute();
$result1 = $stmt1->get_result();
while ($row = $result1->fetch_assoc()) {
    $responses[] = $row['response']; // Collect responses
}
$stmt1->close();

// Fetch from career table
$sql2 = "SELECT response FROM career WHERE email = ?"; // Use appropriate user identifier field
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $userId);
$stmt2->execute();
$result2 = $stmt2->get_result();
while ($row = $result2->fetch_assoc()) {
    $responses[] = $row['response']; // Collect responses
}
$stmt2->close();

// Fetch from help table
$sql3 = "SELECT response FROM help WHERE email=?"; // Use appropriate user identifier field
$stmt3 = $conn->prepare($sql3);
$stmt3->bind_param("s", $userId);
$stmt3->execute();
$result3 = $stmt3->get_result();
while ($row = $result3->fetch_assoc()) {
    $responses[] = $row['response']; // Collect responses
}
$stmt3->close();

// Step 3: Display the responses
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Responses</title>
     <style>
        body {
    font-family: Arial, sans-serif; /* Use a modern font */
    background-color: #f4f4f4; /* Light grey background */
    margin: 0; /* Remove default margin */
    padding: 20px; /* Add some padding */
}

h1 {
    text-align: center; /* Center the heading */
    color: #6d69aa; /* Dark grey color */
}

.alert {
    color: red; /* Red color for alert messages */
    text-align: center;
    margin-bottom: 20px; /* Space below alert */
}

ul {
    list-style-type: none; /* Remove bullet points */
    padding: 0; /* Remove default padding */
}

li {
    background: #fff; /* White background for list items */
    border: 1px solid #ccc; /* Light grey border */
    border-radius: 5px; /* Rounded corners */
    padding: 15px; /* Padding inside the list item */
    margin: 10px 0; /* Space between list items */
    transition: background 0.3s; /* Smooth transition for hover */
}

li:hover {
    background: #e7e7e7; /* Change background on hover */
}
</style>
</head>
<body>
    <h1>User Response Messages</h1>

    <?php if (empty($responses)): ?>
        <p>No responses found for this user.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($responses as $response): ?>
                <li><?php echo htmlspecialchars($response); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
