<?php
session_start();
include 'dbconfig.inc.php';

if (!isset($_SESSION['email'])) {
    echo "Owner email is missing.";
    exit;
}

$owner_email = $_SESSION['email'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $location = $_POST['location'];
    $rent_price = $_POST['rent_price'];
    $availability_start = $_POST['availability_start'];
    $availability_end = $_POST['availability_end'];
    $bedrooms = $_POST['bedrooms'];
    $bathrooms = $_POST['bathrooms'];
    $size = $_POST['size'];
    $has_heating = isset($_POST['has_heating']) ? 1 : 0;
    $has_air_conditioning = isset($_POST['has_air_conditioning']) ? 1 : 0;
    $has_access_control = isset($_POST['has_access_control']) ? 1 : 0;
    $car_parking = isset($_POST['car_parking']) ? 1 : 0;
    $backyard = $_POST['backyard'];
    $playing_ground = isset($_POST['playing_ground']) ? 1 : 0;
    $storage = isset($_POST['storage']) ? 1 : 0;
    $description = $_POST['description'];

    $image1 = $_FILES['image1']['name'];
    $image2 = $_FILES['image2']['name'];
    $image3 = $_FILES['image3']['name'];

    $image1 = str_replace(' ', '_', $image1);
    $image2 = str_replace(' ', '_', $image2);
    $image3 = str_replace(' ', '_', $image3);

    move_uploaded_file($_FILES['image1']['tmp_name'], "uploads/" . $image1);
    move_uploaded_file($_FILES['image2']['tmp_name'], "uploads/" . $image2);
    move_uploaded_file($_FILES['image3']['tmp_name'], "uploads/" . $image3);

    $reference_number = mt_rand(100000, 999999);

    $sql = "INSERT INTO flats 
            (reference_number, location, rent_price, availability_start, availability_end, bedrooms, bathrooms, size, 
            has_heating, has_air_conditioning, has_access_control, car_parking, backyard, playing_ground, storage, description, 
            image1, image2, image3, owner_email) 
            VALUES 
            (:reference_number, :location, :rent_price, :availability_start, :availability_end, :bedrooms, :bathrooms, :size, 
            :has_heating, :has_air_conditioning, :has_access_control, :car_parking, :backyard, :playing_ground, :storage, :description, 
            :image1, :image2, :image3, :owner_email)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([ 
        ':reference_number' => $reference_number,
        ':location' => $location,
        ':rent_price' => $rent_price,
        ':availability_start' => $availability_start,
        ':availability_end' => $availability_end,
        ':bedrooms' => $bedrooms,
        ':bathrooms' => $bathrooms,
        ':size' => $size,
        ':has_heating' => $has_heating,
        ':has_air_conditioning' => $has_air_conditioning,
        ':has_access_control' => $has_access_control,
        ':car_parking' => $car_parking,
        ':backyard' => $backyard,
        ':playing_ground' => $playing_ground,
        ':storage' => $storage,
        ':description' => $description,
        ':image1' => $image1,
        ':image2' => $image2,
        ':image3' => $image3,
        ':owner_email' => $owner_email
    ]);

    $_SESSION['success_message'] = "Your flat has been successfully listed. Await manager approval.";
    header('Location: login_owners.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offer Flat for Rent</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Offer Flat for Rent</h1>
    </header>

    <section class="form-container">
        <form method="POST" action="insert_flat.php" enctype="multipart/form-data" class="register-form">
            <div class="form-field">
                <label for="location">Flat Location:</label>
                <input type="text" name="location" required>
            </div>
            <div class="form-field">
                <label for="rent_price">Rent Price (per month):</label>
                <input type="text" name="rent_price" required>
            </div>
            <div class="form-field">
                <label for="availability_start">Available From:</label>
                <input type="date" name="availability_start" required>
            </div>
            <div class="form-field">
                <label for="availability_end">Available Until:</label>
                <input type="date" name="availability_end" required>
            </div>
            <div class="form-field">
                <label for="bedrooms">Number of Bedrooms:</label>
                <input type="number" name="bedrooms" required>
            </div>
            <div class="form-field">
                <label for="bathrooms">Number of Bathrooms:</label>
                <input type="number" name="bathrooms" required>
            </div>
            <div class="form-field">
                <label for="size">Size (in m²):</label>
                <input type="number" name="size" required>
            </div>
            <div class="form-field">
                <label for="has_heating">Has Heating:</label>
                <input type="checkbox" name="has_heating">
            </div>
            <div class="form-field">
                <label for="has_air_conditioning">Has Air Conditioning:</label>
                <input type="checkbox" name="has_air_conditioning">
            </div>
            <div class="form-field">
                <label for="has_access_control">Has Access Control:</label>
                <input type="checkbox" name="has_access_control">
            </div>
            <div class="form-field">
                <label for="car_parking">Car Parking:</label>
                <input type="checkbox" name="car_parking">
            </div>
            <div class="form-field">
                <label for="backyard">Backyard (Individual/Shared/None):</label>
                <select name="backyard">
                    <option value="individual">Individual</option>
                    <option value="shared">Shared</option>
                    <option value="none">None</option>
                </select>
            </div>
            <div class="form-field">
                <label for="playing_ground">Playing Ground:</label>
                <input type="checkbox" name="playing_ground">
            </div>
            <div class="form-field">
                <label for="storage">Storage:</label>
                <input type="checkbox" name="storage">
            </div>
            <div class="form-field">
                <label for="description">Description:</label>
                <textarea name="description" required></textarea>
            </div>
            <div class="form-field">
                <label for="image1">Image 1:</label>
                <input type="file" name="image1" required>
            </div>
            <div class="form-field">
                <label for="image2">Image 2:</label>
                <input type="file" name="image2" required>
            </div>
            <div class="form-field">
                <label for="image3">Image 3:</label>
                <input type="file" name="image3" required>
            </div>

            <button type="submit">Submit Flat</button>
         <a href="javascript:history.back()" class="back-btn">Back</a>
        </form>
    </section>
    <footer>
         <img src="logo.png" alt="Logo" style="width: 50px; height: auto; vertical-align: middle; margin-right: 10px;">  
        <p>&copy; 2025 Birzeit Flat Rent  </p>
        <p>Palestine - Nablus - Jama'in - Old Mosque Street </p>
        <p>Email : asmarali@gmail.com</p>
        <p>Phone Number : 0594465114</p>
        <a href="contact.php" class="btn">Contact Us</a><br>
        
    </footer>
</body>
</html>
