<?php
session_start();
include 'dbconfig.inc.php';

if (isset($_GET['email'])) {
    $email = $_GET['email'];

    $sql_owner = "SELECT * FROM owners WHERE email = :email";
    $stmt_owner = $pdo->prepare($sql_owner);
    $stmt_owner->execute([':email' => $email]);
    $owner = $stmt_owner->fetch();

    if (!$owner) {
        echo "Owner not found.";
        exit;
    }
} else {
    echo "No email provided.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Profile</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 12px;
            text-align: left;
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

        .back-btn {
            display: inline-block;
            background-color: #00796b;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 1.2em;
            text-decoration: none;
            margin-top: 20px;
            text-align: center;
        }

        .back-btn:hover {
            background-color: #004d40;
        }
    </style>
</head>
<body>
    <header>
        <h1>Owner Profile</h1>
    </header>

    <section>
        <h2>Owner Information</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $owner['name']; ?></td>
                    <td><?php echo $owner['email']; ?></td>
                    <td><?php echo $owner['phone']; ?></td>
                    <td><?php echo $owner['address']; ?></td>
                </tr>
            </tbody>
        </table>
        
    </section>

    <a href="login_owners.php" class="back-btn">Back</a><br>

    <footer>
        <p>&copy; 2025 Birzeit Flat Rent</p>
        <p>Palestine - Nablus - Jama'in - Old Mosque Street</p>
        <p>Email : asmarali@gmail.com</p>
        <p>Phone Number : 0594465114</p>
        <a href="contact.php" class="btn">Contact Us</a><br>
    </footer>
</body>
</html>
