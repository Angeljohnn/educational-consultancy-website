<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        form {
            margin-bottom: 20px;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin: 5px 0 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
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
        .service-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .service-item:last-child {
            border-bottom: none;
        }
        .remove-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            padding: 5px 10px;
        }
        .remove-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Manage Services</h1>
        
        <!-- Form to Add New Service -->
        <form action="" method="POST">
            <input type="text" id="servicename" name="servicename" placeholder="Service Name" required>
            <textarea id="description" name="description" placeholder="Description"></textarea>
            <button type="submit" name="add_service">Add Service</button>
        </form>

        <!-- Form to Remove Service -->
        <form action="" method="POST">
            <input type="text" id="servicename_remove" name="servicename_remove" placeholder="Service Name to Remove" required>
            <button type="submit" name="remove_service" class="remove-btn">Remove Service</button>
        </form>

        <?php
            // Display errors and success messages
            if (isset($_POST["add_service"])) {
                $service = $_POST["servicename"];
                $description = $_POST["description"];
                
                $errors = array();

                if (empty($service) || empty($description)) {
                    array_push($errors, "All fields are required");
                }

                if (empty($errors)) {
                    require_once "database.php";
                    
                    $sql = "INSERT INTO services (name, description) VALUES (?, ?)";
                    $stmt = mysqli_stmt_init($conn);
                    
                    if (mysqli_stmt_prepare($stmt, $sql)) {
                        mysqli_stmt_bind_param($stmt, "ss", $service, $description);
                        mysqli_stmt_execute($stmt);
                        echo "<div class='alert alert-success'>Service added successfully.</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Something went wrong. Please try again.</div>";
                    }
                    
                    mysqli_stmt_close($stmt);
                } else {
                    foreach ($errors as $error) {
                        echo "<div class='alert alert-danger'>{$error}</div>";
                    }
                }

                mysqli_close($conn);
            }

            // Remove Service Logic
            if (isset($_POST["remove_service"])) {
                $service = $_POST["servicename_remove"];
                
                require_once "database.php";
                
                $sql = "DELETE FROM services WHERE name = ?";
                $stmt = mysqli_stmt_init($conn);
                
                if (mysqli_stmt_prepare($stmt, $sql)) {
                    mysqli_stmt_bind_param($stmt, "s", $service);
                    if (mysqli_stmt_execute($stmt)) {
                        echo "<div class='alert alert-success'>Service removed successfully.</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Failed to execute query. Please try again.</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>Failed to prepare the statement. Please try again.</div>";
                }
                
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
            }
        ?>
    </div>
</body>
</html>