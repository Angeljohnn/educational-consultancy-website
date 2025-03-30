<?php
session_start();
if (isset($_SESSION["staff"])) {
    header("Location: staffpanel.php");
    exit();
}

// Check if the user is already logged in via cookies
if (isset($_COOKIE["staff"])) {
    $_SESSION["staff"] = $_COOKIE["staff"];
    header("Location: staffpanel.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2 class="heading">Staff Login</h2>
        <?php
        if (isset($_POST["login"])) {
            $email = $_POST["email"];
            $password = $_POST["password"];
            require_once "database.php";

            // Check if database connection is successful
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Fetch the user from the database with role 'staff'
            $sql = "SELECT * FROM users WHERE email = ? AND role = 'staff'";
            $stmt = mysqli_stmt_init($conn);

            if (mysqli_stmt_prepare($stmt, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $email);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $user = mysqli_fetch_array($result, MYSQLI_ASSOC);

                if ($user) {
                    if (password_verify($password, $user["password"])) {
                        // Store user in session and set cookies
                        $_SESSION["staff"] = $user["email"];
                        setcookie("staff", $user["email"], time() + (7 * 24 * 60 * 60), "/");

                        // Redirect to staff panel after successful login
                        header("Location: staffpanel.php");
                        exit();
                    } else {
                        echo "<div class='alert alert-danger'>Password does not match</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>Email or role does not match</div>";
                }

                // Close the prepared statement
                mysqli_stmt_close($stmt);
            } else {
                echo "<div class='alert alert-danger'>Error preparing the SQL statement</div>";
            }

            // Close the database connection
            mysqli_close($conn);
        }
        ?>

        <form action="loginstaff.php" method="post">
            <div class="form-group">
                <input type="email" placeholder="Enter Email:" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="password" placeholder="Enter Password:" name="password" class="form-control" required>
            </div>
            <div class="form-btn">
                <input type="submit" value="Login" name="login" class="btn btn-primary">
            </div>
        </form>
    </div>
</body>
</html>
