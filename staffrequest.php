<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduGuide Request Management</title>
</head>
<style>
    /* styles.css */

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.container {
    width: 80%;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h1 {
    text-align: center;
    color: #333;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

button {
    padding: 8px 16px;
    margin-right: 8px;
    border: none;
    border-radius: 4px;
    color: #fff;
    cursor: pointer;
}

button[type="submit"][name="action"][value="accept"] {
    background-color: #4CAF50;
}

button[type="submit"][name="action"][value="reject"] {
    background-color: #f44336;
}

</style>
<body>
    <div class="container">
        <h1>EduGuide - Manage User Requests</h1>
        <table>
            <tr>
                <th>User Name</th>
                <th>Request Details</th>
                <th>Action</th>
            </tr>
            <!-- Example request -->
                    <form action="process_request.php" method="post">
                        <input type="hidden" name="user_id" value="1">
                        <button type="submit" name="action" value="accept">Accept</button>
                        <button type="submit" name="action" value="reject">Reject</button>
                    </form>
                </td>
            </tr>
            <!-- Repeat similar rows for other requests -->
        </table>
    </div>
</body>
</html>