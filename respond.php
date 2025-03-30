<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respond to Query</title>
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
        }

        h2 {
            font-size: 28px;
            color: #5a4979;
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        textarea {
            width: 100%;
            height: 150px;
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
            resize: vertical;
        }

        button {
            width: 100%;
            background-color: #5a4979;;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                width: 90%;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Respond to User Query</h2>
        <form action="respond.php?query_id=<?php echo htmlspecialchars($_GET['query_id']); ?>&table=<?php echo htmlspecialchars($_GET['table']); ?>" method="POST">
            <label for="response">Your Response:</label>
            <textarea name="response" id="response" required></textarea>
            <button type="submit">Submit Response</button>
        </form>
    </div>

</body>
</html>

<?php
// Start session and include database connection
session_start();
require_once "database.php"; // Make sure the database.php has a proper $conn connection

// Enable detailed MySQL error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Fetch the query_id and table from the URL
$query_id = $_GET['query_id'] ?? null;
$table = $_GET['table'] ?? null;

// Debugging: Check if query_id and table are properly passed
//echo "Query ID: " . htmlspecialchars($query_id) . "<br>";
//echo "Table: " . htmlspecialchars($table) . "<br>";

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the response from the form
    $response = $_POST['response'] ?? null;

    // Debugging: Check if the response is properly passed
   // echo "Response: " . htmlspecialchars($response) . "<br>";

    // Initialize the SQL statement
    $sql = "";

    // Prepare the SQL update query based on the table
    if ($table == 'career') {
        $sql = "UPDATE career SET response = ? WHERE c_id = ?";
    } elseif ($table == 'd_user') {
        $sql = "UPDATE d_user SET response = ? WHERE email = ?";
    } elseif ($table == 'help') {
        $sql = "UPDATE help SET response = ? WHERE id = ?";
    }

    // Debugging: Output the SQL query to check
    //echo "SQL: " . $sql . "<br>";

    // Execute the query only if the SQL query was constructed
    if (!empty($sql)) {
        // Prepare the SQL statement
        $stmt = $conn->prepare($sql);

        // Check if the statement was prepared successfully
        if ($stmt === false) {
            die('SQL Prepare Error: ' . $conn->error);
        }

        // Bind the appropriate parameters (using `s` for string or `i` for integer)
        if ($table == 'career' || $table == 'help') {
            $stmt->bind_param('si', $response, $query_id); // Integer query_id for career/help
        } elseif ($table == 'd_user') {
            $stmt->bind_param('ss', $response, $query_id); // String query_id (email) for d_user
        }

        // Execute the statement and check for errors
        if ($stmt->execute()) {
            echo "Response saved successfully!";
        } else {
            echo "SQL Execution Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "SQL query is empty. Please check your table and query conditions.";
    }

    $conn->close();

    // Redirect back to the query page after saving the response
    // Comment this out during debugging
    // header("Location: query.php");
    exit();
}
?>
