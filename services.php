<?php
// Database connection
require_once "database.php";

// Query to fetch services including the image path
$sql = "SELECT name, description, images FROM services";
$result = mysqli_query($conn, $sql);

// Check for errors
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Fetch all services
$services = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Close the connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background-color: #7FA1C3;
            color: white;
            padding: 1em 0;
            text-align: center;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px;
        }
        .service {
            background-color: white;
            margin: 20px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            flex: 0 1 calc(33% - 40px);
            box-sizing: border-box;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .service h2 {
            color: #6482AD;
            margin-top: 10px;
        }
        .service p {
            color: #555;
        }
       
        .service img {
            width: 150px;
            height: 150px;
            margin-bottom: 10px;
            border-radius: 50%; /* Makes the image round */
        }
        .service:hover {
            transform: translateY(-10px);
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
        }
        @media (max-width: 768px) {
            .service {
                flex: 0 1 calc(50% - 40px);
            }
        }
        @media (max-width: 480px) {
            .service {
                flex: 0 1 calc(100% - 40px);
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Our Services</h1>
    </header>
    <div class="container">
        <?php if (empty($services)): ?>
            <p>No services found.</p>
        <?php else: ?>
            <?php foreach ($services as $service): ?>
                <div class="service">
                    <!-- Display the image associated with the service -->
                    <img src="<?php echo htmlspecialchars($service['images']); ?>" alt="<?php echo htmlspecialchars($service['name']); ?>">
                    <h2><?php echo htmlspecialchars($service['name']); ?></h2>
                    <p><?php echo htmlspecialchars($service['description']); ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>