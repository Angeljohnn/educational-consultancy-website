<?php
require_once "database.php"; // Ensure this file connects to the database

// Handle form submission to accept or reject requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $action = $_POST['action'];

    // Determine the status based on the action
    if ($action === 'accept') {
        $status = 'accepted';
        $message = "The request has been accepted.";
    } elseif ($action === 'reject') {
        $status = 'rejected';
        $message = "The request has been rejected.";
    }

    // Update the booking status in the database
    $updateQuery = "UPDATE register SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $updateQuery);
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    mysqli_stmt_execute($stmt);

    // Check if the update was successful
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo "<div class='alert alert-success'>$message</div>";
    } else {
        echo "<div class='alert alert-danger'>Failed to update the request.</div>";
    }

    mysqli_stmt_close($stmt);
}

// Fetch all booking records except those with status 'rejected'
$regList = [];
$sql = "SELECT * FROM register WHERE status != 'rejected'";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $regList[] = $row;
    }
} else {
    echo "<div class='alert alert-danger'>Failed to fetch user list.</div>";
}

mysqli_close($conn); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Requests</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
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
        .container {
            margin-top: 80px; /* To account for fixed navbar */
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h3 {
            color: #343a40;
        }
        .table-container {
            margin-top: 20px;
        }
        .btn-warning {
            margin-right: 5px;
        }
        /* Sidebar styling */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            height: 100vh;
            padding-top: 70px;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto; /* Added to allow scrolling if needed */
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
        .sidebar ul li:hover, .sidebar ul li.active {
            background-color: #1abc9c;
            cursor: pointer;
        }
        .main-content {
            margin-left: 260px; /* To avoid overlap with the sidebar */
            padding: 20px;
        }
    </style>
</head>
<body>
 <!-- Navbar -->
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
            <li><a href="http://localhost:8012/miniproject/query.php">View Queries</a></li>
            <li><a href="http://localhost:8012/miniproject/staffreview.php">Reviews</a></li>
            <li><a href="http://localhost:8012/miniproject/transaction.php">Transaction History</a></li>
            <li><a href="stafflogout.php">Logout</a></li>
        </ul>
    </div>

<div class="container main-content">
    <h3 class="mt-4">User Requests</h3>
    <div class="table-container">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Destination</th>
                    <th>Services</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($regList as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['id']); ?></td>
                        <td><?php echo htmlspecialchars($user['firstName']); ?></td>
                        <td><?php echo htmlspecialchars($user['lastName']); ?></td>
                        <td><?php echo htmlspecialchars($user['gender']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['country']); ?></td>
                        <td><?php echo htmlspecialchars($user['services']); ?></td>
                        <td><?php echo htmlspecialchars($user['status']); ?></td>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
                                <button type="submit" name="action" value="accept" class="btn btn-success btn-sm">Accept</button>
                                <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
