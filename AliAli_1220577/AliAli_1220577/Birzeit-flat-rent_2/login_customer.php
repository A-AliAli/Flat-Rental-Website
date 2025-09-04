<?php 
session_start();
if (!isset($_SESSION['customer_id'])) {
    header('Location: login.php');
    exit;
}
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Main Navigation -->
    <header>
        <div class="title-container">
            <a href="Profile.php?id=<?php echo $_SESSION['customer_id']; ?>">
                <img src="logo.png" alt="Logo" style="width: 50px; height: auto; vertical-align: middle; margin-right: 10px;">
            </a>
            <h1 class="main-title">Birzeit Flat Rent</h1>
        </div>
    </header>

    <!-- Sidebar Navigation -->
    <nav class="sidebar">
        <ul>
            <li><a href="aboutus.html">About Us</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="search.php">Search</a></li>
            <li><a href="profile_customer.php?email=<?php echo $_SESSION['email']; ?>" class="btn">Profile</a></li> <!-- Profile Button -->
            <li><a href="logout.php">Log Out</a></li> <!-- Log out button -->
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="profile-container">
            <a href="Profile.php?id=<?php echo $_SESSION['customer_id']; ?>">
                <img src="MyPic.png" alt="My Picture" class="profile-pic">
            </a>
            <p class="profile-name">Welcome, Customer: <?php echo $_SESSION['customer_name']; ?></p>
        </div>

        <!-- Success Message Display -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="success-message">
                <?php echo $_SESSION['success_message']; ?>
                <?php unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <!-- Content Options (Centered Buttons) -->
        <div class="content-options" style="display: flex; justify-content: center; margin-top: 50px;">
            <div class="option-box" style="margin: 0 20px;">
                <!-- <a href="search.php" class="btn">Search And Rent Flat</a> -->
                <a href="search.php?customer_id=<?php echo $_SESSION['customer_id']; ?>" class="btn">Search And Rent Flat</a>

            </div>
            <div class="option-box" style="margin: 0 20px;">
                <a href="messages_customers.php" class="btn">Messages</a>
            </div>
            
        </div>
    </main>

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