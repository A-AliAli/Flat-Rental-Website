<?php
session_start();
include 'dbconfig.inc.php';

$flat_id = $_GET['id'];

$sql = "SELECT * FROM flats WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $flat_id]);
$flat = $stmt->fetch();

if (!$flat) {
    echo "Flat not found.";
    exit;
}

$user_type = '';
$user_id = '';

if (isset($_SESSION['customer_id'])) {
    $user_type = 'customer';
    $user_id = $_SESSION['customer_id'];
} elseif (isset($_SESSION['owner_id'])) {
    $user_type = 'owner';
    $user_id = $_SESSION['owner_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flat Details</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .flatcard {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
        }

        .flat-images {
            display: flex;
            gap: 10px;
            flex: 1 1 60%;
        }

        .flat-images img {
            width: 100%;
            max-width: 300px;
            height: auto;
            border-radius: 8px;
        }

        .flat-description {
            flex: 1 1 35%;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .flat-description p {
            font-size: 1em;
            line-height: 1.6;
            margin: 10px 0;
        }

        .flat-description strong {
            font-weight: bold;
            color: #00796b;
        }

        aside {
            float: right;
            width: 30%;
            background-color: #f1f1f1;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        .side-nav {
            margin-top: 20px;
        }

        .side-nav a {
            display: block;
            padding: 12px;
            background-color: #00796b;
            color: white;
            text-decoration: none;
            margin-bottom: 10px;
            border-radius: 5px;
            text-align: center;
        }

        .side-nav a:hover {
            background-color: #004d40;
        }
    </style>
</head>
<body>

<header>
    <h1>Flat Details</h1>
</header>

<section>
    <div class="flatcard">
        <div class="flat-images">
            <img src="uploads/<?php echo $flat['image1']; ?>" alt="Flat Image 1">
            <img src="uploads/<?php echo $flat['image2']; ?>" alt="Flat Image 2">
            <img src="uploads/<?php echo $flat['image3']; ?>" alt="Flat Image 3">
        </div>

        <div class="flat-description">
            <p><strong>Address:</strong> <?php echo $flat['location']; ?></p>
            <p><strong>Price:</strong> <?php echo $flat['rent_price']; ?> Dinar</p>
            <p><strong>Rental Conditions:</strong> Available from <?php echo $flat['availability_start']; ?> to <?php echo $flat['availability_end']; ?></p>
            <p><strong>Bedrooms:</strong> <?php echo $flat['bedrooms']; ?></p>
            <p><strong>Bathrooms:</strong> <?php echo $flat['bathrooms']; ?></p>
            <p><strong>Size:</strong> <?php echo $flat['size']; ?> m²</p>
            <p><strong>Heating System:</strong> <?php echo $flat['has_heating'] ? 'Yes' : 'No'; ?></p>
            <p><strong>Air Conditioning:</strong> <?php echo $flat['has_air_conditioning'] ? 'Yes' : 'No'; ?></p>
            <p><strong>Access Control:</strong> <?php echo $flat['has_access_control'] ? 'Yes' : 'No'; ?></p>
            <p><strong>Car Parking:</strong> <?php echo $flat['car_parking'] ? 'Yes' : 'No'; ?></p>
            <p><strong>Backyard:</strong> <?php echo $flat['backyard']; ?></p>
            <p><strong>Playing Ground:</strong> <?php echo $flat['playing_ground'] ? 'Yes' : 'No'; ?></p>
            <p><strong>Storage:</strong> <?php echo $flat['storage'] ? 'Yes' : 'No'; ?></p>
            <p>user <?php echo $flat['owner_email']; ?></p>
        </div>
    </div>

    <div class="side-nav">
        <a href="appointment.php?flat_id=<?php echo $flat['id']; ?>&owner_email=<?php echo $flat['owner_email']; ?>">Request Flat Viewing Appointment</a>
        <a href="rent.php?flat_id=<?php echo $flat['id']; ?>">Rent This Flat</a>
        <a href="javascript:history.back()" class="back-btn">Back</a>
    </div>
</section>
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
