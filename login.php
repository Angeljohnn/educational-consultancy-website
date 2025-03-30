<?php
session_start();
if (isset($_SESSION["user"])) {
    header("Location:home.html");
    exit();
}

// Check if the user is already logged in via cookies
if (isset($_COOKIE["user"])) {
    $_SESSION["user"] = $_COOKIE["user"];
    header("Location:home.html");
    exit();
}

require_once "database.php"; // Include the database connection file

if (isset($_POST["login"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Fetch the user from the database with role 'client'
    $sql = "SELECT * FROM users WHERE email = ? AND role = 'client'";
    $stmt = mysqli_stmt_init($conn);

    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_array($result, MYSQLI_ASSOC);

        if ($user) {
            // Verify the password
            if (password_verify($password, $user["password"])) {
                // Start the session and set session variable
                $_SESSION["user"] = $user["email"];

                // Set cookies for one week
               // setcookie("user", $user["email"], time() + (7 * 24 * 60 * 60), "/");

                // Redirect to home page
                header("Location:home.html");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Password does not match</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>Invalid email or role</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Database error</div>";
    }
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
        <h2 class="heading">User Login</h2>

        <form action="login.php" method="post">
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
        <div><p>Not registered yet? <a href="registration.php">Register Here</a></p></div>
    </div>
</body>
</html>
