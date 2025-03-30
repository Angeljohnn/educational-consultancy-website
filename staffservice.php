<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>service Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }/* Navbar styling */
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
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align:center;
        }
       .container h1 {
            text-align: center;
            color: #333;
        }
        form {
            margin-bottom: 20px;
            border: 1px solid #e3e3e3;
            border-radius: 5px;
            padding: 15px;
            background-color: #fafafa;
        }
        input[type="text"], textarea, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #00802b;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3;
        }
        .alert {
            padding: 10px;
            margin-top: 10px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .remove-btn {
            background-color: #dc3545;
        }
        .remove-btn:hover {
            background-color: #c82333;
        }
        @media (max-width: 600px) {
            .container {
                width: 90%;
            }
        }
    </style>
     <script>
        // Function to validate form fields
        function validateForm() {
            // Get the form fields
            const serviceName = document.getElementById("servicename").value;
            const price = document.getElementById("price").value;
            
            // Regular expression for service name (letters and spaces only)
            const namePattern = /^[A-Za-z\s]+$/;
            
            // Check if the service name contains only letters and spaces
            if (!namePattern.test(serviceName)) {
                alert("Service Name should contain only letters and spaces.");
                return false;
            }

            // Check if the price contains only numbers
            if (isNaN(price) || price === "") {
                alert("Price should contain only numbers.");
                return false;
            }

            // If all validations pass
            return true;
        }
    </script>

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
            <li><a href="http://localhost:8012/miniproject/query.php">View Queries</a></li>
            <li><a href="http://localhost:8012/miniproject/staffreview.php">Reviews</a></li>
            <li><a href="http://localhost:8012/miniproject/transaction.php">Transaction History</a></li>
            <li><a href="stafflogout.php">Logout</a></li>
        </ul>
    </div>

    <div class="container">
        <h1>Manage Services</h1>
        
        <!-- Form to Add New Service -->
        <form action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
            <input type="text" id="servicename" name="servicename" placeholder="Service Name">
            <textarea id="description" name="description" placeholder="Description"></textarea>
            <input type="file" name="images" required>
            <input type="text" id="price" name="price" placeholder="Price">
            <button type="submit" name="add_service">Add Service</button>
        </form>

        <!-- Form to Edit Service -->
        <form action="" method="POST" enctype="multipart/form-data">
            <select name="service_id" id="service_id" required>
                <option value="">Select Service to Edit</option>
                <?php
                    require_once "database.php";
                    $result = mysqli_query($conn, "SELECT s_id, name FROM services");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='{$row['s_id']}'>{$row['name']}";
                    }
                ?>
             </option>   
            </select>
            <input type="text" id="new_servicename" name="new_servicename" placeholder="New Service Name">
            <textarea id="new_description" name="new_description" placeholder="New Description"></textarea>
            <input type="file" id="images" name="images" accept="image/*" aria-label="Upload Image">
            <input type="text" id="new_price" name="new_price" placeholder="New Price">
            <button type="submit" name="edit_service">Update Service</button>
        </form>

         <!-- Form to Remove Service -->
    <form action="" method="POST">
    <select name="servicename_remove" id="servicename_remove" required>
        <option value="">Select Service to Remove</option>
        <?php
            $result = mysqli_query($conn, "SELECT s_id, name FROM services");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='{$row['s_id']}'>{$row['name']}</option>";
            }
        ?>
    </select>
    <button type="submit" name="remove_service" class="remove-btn">Remove Service</button>
</form>



                
<?php
require_once "database.php";

if (isset($_POST["add_service"])) {
    $service = $_POST["servicename"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $errors = array();

    // Validate required fields
    if (empty($service) || empty($description) || empty($price)) {
        $errors[] = "All fields are required.";
    }

    // File upload handling
    if (!empty($_FILES["images"]["name"])) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES["images"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        // Allowed file types
        $allowedTypes = array("jpg", "jpeg", "png", "gif");
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        if (in_array($fileType, $allowedTypes)) {
            // Move file to server
            if (move_uploaded_file($_FILES["images"]["tmp_name"], $targetFilePath)) {
                $imagePath = $targetFilePath;
            } else {
                $errors[] = "Failed to upload image.";
            }
        } else {
            $errors[] = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    } else {
        $errors[] = "Please upload an image file.";
    }

    // If no errors, insert data into the database
    if (empty($errors)) {
        $sql = "INSERT INTO services (name, description, images, price) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_stmt_init($conn);

        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "sssi", $service, $description, $imagePath, $price);
            if (mysqli_stmt_execute($stmt)) {
                echo "<div class='alert alert-success'>Service added successfully.</div>";
            } else {
                echo "<div class='alert alert-danger'>Something went wrong. Please try again.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>Failed to prepare the SQL statement.</div>";
        }

        mysqli_stmt_close($stmt);
    } else {
        foreach ($errors as $error) {
            echo "<div class='alert alert-danger'>{$error}</div>";
        }
    }
}
//remove the service
if (isset($_POST["remove_service"])) {
    $serviceId = $_POST["servicename_remove"]; // This now stores s_id
    $sql = "DELETE FROM services WHERE s_id = ?";
    $stmt = mysqli_stmt_init($conn);

    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $serviceId); // Use "i" for integer type
        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
            echo "<div class='alert alert-success'>Service removed successfully.</div>";
        } else {
            echo "<div class='alert alert-danger'>Service not found or could not be removed.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Failed to prepare the statement. Please try again.</div>";
    }

    mysqli_stmt_close($stmt);
}
// Edit Service Logic
if (isset($_POST["edit_service"])) {
    $service_id = $_POST["service_id"];
    $new_service_name = $_POST["new_servicename"];
    $new_description = $_POST["new_description"];
    $new_price = $_POST["new_price"];
    $new_image_path = "";

    // Handle new image upload if provided
    if (isset($_FILES["new_images"]) && $_FILES["new_images"]["error"] === 0) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES["new_images"]["name"]);
        $new_image_path = $targetDir . $fileName;
        $fileType = pathinfo($new_image_path, PATHINFO_EXTENSION);

        if (in_array(strtolower($fileType), ["jpg", "jpeg", "png", "gif"])) {
            if (!move_uploaded_file($_FILES["new_images"]["tmp_name"], $new_image_path)) {
                echo "<div class='alert alert-danger'>Failed to upload new image. Keeping existing image.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>Invalid image format for the new image.</div>";
        }
    }

    if (empty($service_id) || empty($new_service_name) || empty($new_description) || empty($new_price)) {
        echo "<div class='alert alert-danger'>All fields are required.</div>";
    } else {
        // If a new image is uploaded, update it; otherwise, keep the current image
        $sql = $new_image_path ? 
               "UPDATE services SET name = ?, description = ?, images = ?, price = ? WHERE s_id = ?" : 
               "UPDATE services SET name = ?, description = ?, price = ? WHERE s_id = ?";

        $stmt = mysqli_stmt_init($conn);

        if (mysqli_stmt_prepare($stmt, $sql)) {
            if ($new_image_path) {
                mysqli_stmt_bind_param($stmt, "sssii", $new_service_name, $new_description, $new_image_path, $new_price, $service_id);
            } else {
                mysqli_stmt_bind_param($stmt, "ssii", $new_service_name, $new_description, $new_price, $service_id);
            }

            if (mysqli_stmt_execute($stmt)) {
                echo "<div class='alert alert-success'>Service updated successfully.</div>";
            } else {
                echo "<div class='alert alert-danger'>Failed to update service. Please try again.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>Failed to prepare the statement. Please try again.</div>";
        }

        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conn);
?>

    </div>
</body>
</html>
