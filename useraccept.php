<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <h2>User Details</h2>
        <?php
        require_once "database.php";

        // Check if ID is provided
        if (isset($_GET['id'])) {
            $userId = $_GET['id'];

            // Fetch user details
            $sql = "SELECT * FROM registration WHERE id = ?";
            $stmt = mysqli_stmt_init($conn);
            if (mysqli_stmt_prepare($stmt, $sql)) {
                mysqli_stmt_bind_param($stmt, "i", $userId);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                if ($row = mysqli_fetch_assoc($result)) {
                    echo "<ul class='list-group'>";
                    echo "<li class='list-group-item'><strong>ID:</strong> " . htmlspecialchars($row['id']) . "</li>";
                    echo "<li class='list-group-item'><strong>First Name:</strong> " . htmlspecialchars($row['firstName']) . "</li>";
                    echo "<li class='list-group-item'><strong>Last Name:</strong> " . htmlspecialchars($row['lastName']) . "</li>";
                    echo "<li class='list-group-item'><strong>Email:</strong> " . htmlspecialchars($row['email']) . "</li>";
                    echo "<li class='list-group-item'><strong>Gender:</strong> " . htmlspecialchars($row['gender']) . "</li>";
                    echo "<li class='list-group-item'><strong>State:</strong> " . htmlspecialchars($row['state']) . "</li>";
                    echo "<li class='list-group-item'><strong>Country:</strong> " . htmlspecialchars($row['country']) . "</li>";
                    echo "<li class='list-group-item'><strong>Services:</strong> " . htmlspecialchars($row['services']) . "</li>";
                    echo "<li class='list-group-item'><strong>Phone Number:</strong> " . htmlspecialchars($row['number']) . "</li>";
                    echo "</ul>";
                } else {
                    echo "<div class='alert alert-danger'>No user found.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Failed to prepare SQL statement.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>No user ID provided.</div>";
        }
        ?>
        <a href="userdetails.php" class="btn btn-primary mt-3">Back to User List</a>
    </div>
</body>
</html>
