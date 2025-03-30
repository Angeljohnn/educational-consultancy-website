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

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Query Response</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: white;
            width: 60%;
            max-width: 600px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2 {
            font-size: 28px;
            color: #007bff;
            margin-bottom: 20px;
        }

        .response {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }

        .no-response {
            font-size: 18px;
            color: red;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Your Response</h2>

        <?php foreach ($responses as $table => $response): ?>
        <div class="response">
            <p><?php echo htmlspecialchars($response); ?></p>
        </div>
    <?php endforeach; ?>

    </div>

</body>
</html>
