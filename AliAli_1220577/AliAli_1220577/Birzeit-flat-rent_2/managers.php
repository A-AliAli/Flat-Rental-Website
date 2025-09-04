<?php
session_start();
include 'dbconfig.inc.php';

$sql_messages = "SELECT * FROM messages ORDER BY sent_at DESC";
$stmt_messages = $pdo->prepare($sql_messages);
$stmt_messages->execute();
$messages = $stmt_messages->fetchAll();

$sql_rentals = "SELECT * FROM rental_requests ORDER BY rental_start_date DESC";
$stmt_rentals = $pdo->prepare($sql_rentals);
$stmt_rentals->execute();
$rental_requests = $stmt_rentals->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
        }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 200px;
            height: 100%;
            background-color: #00796b;
            padding: 20px;
            color: white;
            border-radius: 8px;
            z-index: 1;
        }
        .sidebar ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        .sidebar ul li {
            margin: 10px 0;
        }
        .sidebar ul li a {
            color: white;
            text-decoration: none;
            padding: 10px;
            display: block;
            border-radius: 4px;
            background-color: #004d40;
            transition: background-color 0.3s ease;
        }
        .sidebar ul li a:hover {
            background-color: #003e33;
        }
        .content {
            margin-left: 220px;
            padding: 20px;
            flex: 1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            margin: 0 auto;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #00796b;
            color: white;
        }
        tr:nth-child(even) td {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        .btn {
            padding: 10px 20px;
            background-color: #00796b;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 1em;
            margin-top: 10px;
        }
        .btn:hover {
            background-color: #004d40;
        }
        .header {
            background-color: #00796b;
            color: white;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <ul>
            <li><a href="aboutus.html">About Us</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="logout.php">Log Out</a></li>
        </ul>
    </div>

    <div class="content">
        <header class="header">
            <h1>Manager Dashboard</h1>
        </header>

        <h2>Messages</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Sent At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $message): ?>
                    <tr>
                        <td><?php echo $message['id']; ?></td>
                        <td><?php echo $message['name']; ?></td>
                        <td><?php echo $message['email']; ?></td>
                        <td><?php echo $message['subject']; ?></td>
                        <td><?php echo $message['message']; ?></td>
                        <td><?php echo $message['sent_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Rental Requests</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Flat ID</th>
                    <th>Email</th>
                    <th>Rental Start Date</th>
                    <th>Rental End Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rental_requests as $rental_request): ?>
                    <tr>
                        <td><?php echo $rental_request['id']; ?></td>
                        <td><?php echo $rental_request['flat_id']; ?></td>
                        <td><?php echo $rental_request['email']; ?></td>
                        <td><?php echo $rental_request['rental_start_date']; ?></td>
                        <td><?php echo $rental_request['rental_end_date']; ?></td>
                        <td><?php echo $rental_request['status']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<footer>
    <img src="logo.png" alt="Logo" style="width: 50px; height: auto; vertical-align: middle; margin-right: 10px;">  
    <p>&copy; 2025 Birzeit Flat Rent</p>
    <p>Palestine - Nablus - Jama'in - Old Mosque Street</p>
    <p>Email : asmarali@gmail.com</p>
    <p>Phone Number : 0594465114</p>
    <a href="contact.php" class="btn">Contact Us</a><br>
</footer>
</body>
</html>
