<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
            color: #333;
        }
        
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: row; /* Horizontal alignment */
            gap: 55px; /* Increase space between the boxes */
        }

        .box {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px; /* Adjust width as needed */
            width: 100%;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .box:hover {
            transform: scale(1.05);
        }

        .image-container {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color:#6d69aa;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px auto;
            overflow: hidden;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ensure the image covers the entire container */
        }

        h3 {
            margin-bottom: 20px;
            color:  #5a4979;
        }

        .form-btn {
            margin-bottom: 20px;
            color: #5a4979;
        }

        .form-btn a {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            font-weight: bold;
            background-color: #5a4979 !important; /* Set the button background color */
            color: #ffffff !important; /* Set the text color to white */
            border: none; /* Remove border */
        }

        .form-btn a:hover {
            background-color: #463761 !important; /* Optional hover effect */
        }
        
    </style>
</head>

<body>
    <div class="container">
        <div class="box">
            <div class="image-container">
                <img src="user.jpeg" alt="User Image"> <!-- Replace with actual image path -->
            </div>
            <h3>User Login</h3>
            <div class="form-btn">
                <a class="btn" href="login.php">Students, Parents</a>
            </div>
        </div>

        <div class="box">
            <div class="image-container">
                <img src="staff.jpeg" alt="Staff Image"> <!-- Replace with actual image path -->
            </div>
            <h3>Staff Login</h3>
            <div class="form-btn">
                <a class="btn" href="loginstaff.php">Staff</a>
            </div>
        </div>

        <div class="box">
            <div class="image-container">
                <img src="admin.jpeg" alt="Admin Image"> <!-- Replace with actual image path -->
            </div>
            <h3>Admin Login</h3>
            <div class="form-btn">
                <a class="btn" href="adminlogin.php">Admin</a>
            </div>
        </div>
    </div>
</body>
</html>
