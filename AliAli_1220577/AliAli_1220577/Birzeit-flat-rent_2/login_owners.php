<?php 
session_start();
if (!isset($_SESSION['owner_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="title-container">
            <a href="Profile.php?id=<?php echo $_SESSION['owner_id']; ?>">
                <img src="logo.png" alt="Logo" style="width: 50px; height: auto; vertical-align: middle; margin-right: 10px;">
            </a>
            <h1 class="main-title">Birzeit Flat Rent</h1>
        </div>
    </header>

    <nav class="sidebar">
        <ul>
            <li><a href="aboutus.html">About Us</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="search.php">Search</a></li>
            <li><a href="insert_flat.php">Offer Flat</a></li>
            <li><a href="profile_owner.php?email=<?php echo $_SESSION['email']; ?>" class="btn">Profile</a></li>
            <li><a href="logout.php">Log Out</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="profile-container">
            <a href="Profile.php?id=<?php echo $_SESSION['owner_id']; ?>">
                <img src="MyPic.png" alt="My Picture" class="profile-pic">
            </a>
            <p class="profile-name">Welcome, Owner: <?php echo $_SESSION['owner_name']; ?></p>
        </div>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="success-message">
                <?php 
                echo $_SESSION['success_message']; 
                unset($_SESSION['success_message']); 
                ?>
            </div>
        <?php endif; ?>

        <div class="content-options">
            <div class="option-box">
                <a href="search.php" class="btn">Search</a>
            </div>
            <div class="option-box">
                <a href="messages_owners.php" class="btn">Messages</a>
            </div>
            <div class="option-box">
                <a href="insert_flat.php?owner_id=<?php echo $_SESSION['email']; ?>" class="btn">Offer Flat</a>
            </div>
            <div class="option-box">
                <a href="insert_date.php" class="btn">Insert Flat Viewing Appointment</a>
            </div>
        </div>
    </main>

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
