<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <style>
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

        .navbar .admin-dashboard {
            font-size: 28px;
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
            font-size: 24px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .navbar h2 {
            margin: 0;
            font-size: 14px;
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
            padding: 10px;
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
            font-size: 16px;
        }

        .sidebar ul li:hover {
            background-color: #1abc9c;
            cursor: pointer;
        }

        .container {
    margin-left: 300px; /* Left margin to account for sidebar width */
    padding-top: 80px;
    padding-bottom: 80px; /* Increased bottom padding */
    max-width: calc(100% - 300px); /* Max width for container */
    overflow-x: auto; /* Allows horizontal scroll if content overflows */
}

/* Additional styles to ensure table fits within container */
.table-responsive {
    overflow-x: auto; /* Ensures table is scrollable if it exceeds width */
}

        h2 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        /* Form styling */
        .form-control {
            border-radius: 10px;
            font-size: 14px;
        }

        .btn-primary {
            border-radius: 10px;
            font-size: 14px;
        }

        /* Table styling */
        table {
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
            font-size: 14px;
        }

        table th,
        table td {
            vertical-align: middle;
        }

        .table th {
            background-color: #2c3e50;
            color: white;
        }

        .table td {
            background-color: #f9f9f9;
        }

        .table tr:hover td {
            background-color: #ecf0f1;
        }
        .table-responsive{
            margin-left: 300px;
        }
    </style>
    <script>
        function validateForm() {
            const firstName = document.getElementById('first_name').value.trim();
            const lastName = document.getElementById('last_name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const position = document.getElementById('position').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('con_password').value;
            const hireDate = document.getElementById('hire_date').value;

            const nameRegex = /^[A-Za-z]+$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const passwordRegex = /^(?=.*[0-9])(?=.*[A-Z])(?=.*[a-z])(?=.*[\W]).{8,}$/;

            if (!firstName || !lastName || !email || !phone || !position || !password || !confirmPassword || !hireDate) {
                alert("All fields are required.");
                return false;
            }

            if (!nameRegex.test(firstName)) {
                alert("First Name should contain only letters.");
                return false;
            }
            if (!nameRegex.test(lastName)) {
                alert("Last Name should contain only letters.");
                return false;
            }
            if (!nameRegex.test(position)) {
                alert("Position should contain only letters.");
                return false;
            }

            if (!emailRegex.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }

            if (isNaN(phone) || phone.length < 10) {
                alert("Please enter a valid 10-digit phone number.");
                return false;
            }

            if (!passwordRegex.test(password)) {
                alert("Password must be at least 8 characters long and contain at least one number, one uppercase letter, one lowercase letter, and one special character.");
                return false;
            }

            if (password !== confirmPassword) {
                alert("Passwords do not match.");
                return false;
            }

            return true;
        }
    </script>
</head>

<body>

    <!-- Navbar -->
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
        <h3>Add Staff Member</h3>
        <form action="staffdata.php" method="post" onsubmit="return validateForm();">
            <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" class="form-control" id="first_name" name="first_name" required>
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" required>
            </div>
            <div class="mb-3">
                <label for="position" class="form-label">Position</label>
                <input type="text" class="form-control" id="position" name="position" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="con_password" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="con_password" name="con_password" required>
            </div>
            <div class="mb-3">
                <label for="hire_date" class="form-label">Hire Date</label>
                <input type="date" class="form-control" id="hire_date" name="hire_date" required>
            </div>
            <button type="submit" class="btn btn-primary" name="add_staff">Add Staff</button>
        </form>  

        <script>
            // Set the minimum hire date to today's date
            const hireDateInput = document.getElementById('hire_date');
            const today = new Date().toISOString().split('T')[0];
            hireDateInput.setAttribute('min', today);
        </script>
    </div>
    

    <?php
    require_once "database.php";

    // Check if email already exists
    function emailExists($conn, $email) {
        $sql = "SELECT 1 FROM staff WHERE email = ? UNION SELECT 1 FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $email, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
        return $exists;
    }

    if (isset($_POST["add_staff"])) {
        $first_name = $_POST["first_name"];
        $last_name = $_POST["last_name"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        $position = $_POST["position"];
        $password = $_POST["password"];
        $hire_date = $_POST["hire_date"];

        if (emailExists($conn, $email)) {
            echo "<div class='alert alert-danger'>Email already exists in the system. Please use a different email.</div>";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sqlStaff = "INSERT INTO staff (first_name, last_name, email, ph, position, password, hire_date) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmtStaff = mysqli_prepare($conn, $sqlStaff);
            mysqli_stmt_bind_param($stmtStaff, "sssssss", $first_name, $last_name, $email, $phone, $position, $hashedPassword, $hire_date);

            if (mysqli_stmt_execute($stmtStaff)) {
                echo "<div class='alert alert-success'>Staff member added successfully.</div>";
                $sqlUser = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'staff')";
                $stmtUser = mysqli_prepare($conn, $sqlUser);
                mysqli_stmt_bind_param($stmtUser, "sss", $first_name, $email, $hashedPassword);
                mysqli_stmt_execute($stmtUser);
            } else {
                echo "<div class='alert alert-danger'>Error adding staff member. Please try again.</div>";
            }

            mysqli_stmt_close($stmtStaff);
            mysqli_stmt_close($stmtUser);
        }
    }

// Handle removal of staff
if (isset($_POST["remove_staff"])) {
    $staff_id = $_POST["staff_id"];
    $sql = "DELETE FROM staff WHERE id = ?";
    $stmt = mysqli_stmt_init($conn);
    
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $staff_id);
        mysqli_stmt_execute($stmt);
        echo "<div class='alert alert-success'>Staff member removed successfully.</div>";
    } else {
        die("Something went wrong while removing staff.");
    }
}

// Handle editing of staff
if (isset($_GET['edit'])) {
    $staff_id = $_GET['edit'];
    $sql = "SELECT * FROM staff WHERE id = ?";
    $stmt = mysqli_stmt_init($conn);
    
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $staff_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $editStaff = mysqli_fetch_assoc($result);
    }
}

?>
<div class="table-responsive">
<h3 class="mt-4">Current Staff Members</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Position</th>
            <th>Hire Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Fetch the staff list from the database
        $staffList = [];
        $sql = "SELECT * FROM staff"; // Adjust the SQL query based on your table structure
        $result = mysqli_query($conn, $sql);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $staffList[] = $row; // Populate staffList with the fetched data
            }
        }

        // Display the staff list
        foreach ($staffList as $staff): ?>
            <tr>
                <td><?php echo htmlspecialchars($staff['id']); ?></td>
                <td><?php echo htmlspecialchars($staff['first_name']); ?></td>
                <td><?php echo htmlspecialchars($staff['last_name']); ?></td>
                <td><?php echo htmlspecialchars($staff['email']); ?></td>
                <td><?php echo htmlspecialchars($staff['ph']); ?></td>
                <td><?php echo htmlspecialchars($staff['position']); ?></td>
                <td><?php echo htmlspecialchars($staff['hire_date']); ?></td>
                <td>
                    <a href="?edit=<?php echo htmlspecialchars($staff['id']); ?>" class="btn btn-warning">Edit</a>
                    <form action="" method="post" style="display:inline-block;">
                        <input type="hidden" name="staff_id" value="<?php echo htmlspecialchars($staff['id']); ?>">
                        <button type="submit" name="remove_staff" class="btn btn-danger">Remove</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
        </div>
        <!-- Update Staff Form (if editing) -->
        <?php if (isset($editStaff)): ?>
            <h3 class="mt-4">Update Staff Member</h3>
            <form action="" method="post">
                <input type="hidden" name="staff_id" value="<?php echo htmlspecialchars($editStaff['id']); ?>">
                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo htmlspecialchars($editStaff['first_name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo htmlspecialchars($editStaff['last_name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($editStaff['email']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($editStaff['ph']); ?>">
                </div>
                <div class="mb-3">
                    <label for="position" class="form-label">Position</label>
                    <input type="text" class="form-control" id="position" name="position" value="<?php echo htmlspecialchars($editStaff['position']); ?>">
                </div>
                <div class="mb-3">
                    <label for="position" class="form-label">Position</label>
                    <input type="text" class="form-control" id="password" name="password" value="<?php echo htmlspecialchars($editStaff['password']); ?>">
                </div>
                <div class="mb-3">
                    <label for="hire_date" class="form-label">Hire Date</label>
                    <input type="date" class="form-control" id="hire_date" name="hire_date" value="<?php echo htmlspecialchars($editStaff['hire_date']); ?>">
                </div>
                <button type="submit" class="btn btn-primary" name="update_staff">Update Staff</button>
            </form>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2F53l2F3tihMuE5yZLONbQRIhPYcPb4F2mFltDcoqqdh7ovbbC2V6q+P3p5" crossorigin="anonymous"></script>
</body>
</html>
