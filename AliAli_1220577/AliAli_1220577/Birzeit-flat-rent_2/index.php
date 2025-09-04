<?php 
session_start(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birzeit Flat Rent</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="title-container">
            <h1 class="main-title"><img src="logo.png" alt="Logo" style="width: 50px; height: auto; vertical-align: middle; margin-right: 10px;"> Birzeit Flat Rent</h1>
        </div>
    </header>

    <nav class="sidebar">
        <ul>
            <li><a href="aboutus.html">About Us</a></li>
            <li><a href="register_customer.php">Register Customer</a></li>
            <li><a href="register_owner.php">Register Owner</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="../../index.html">Main Page</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="profile-container">
            <img src="MyPic.png" alt="My Picture" class="profile-pic">
            <p class="profile-name">Student Name: Ali Ali</p>
            <p class="profile-phone">Student ID: 1220577</p>
        </div>

        <div class="content-options">
            <div class="option-box">
                <a href="login.php" class="btn">Login</a>
            </div>
            <div class="option-box">
                <a href="register_customer.php" class="btn">Sign Up Customer</a>
            </div>
            <div class="option-box">
                <a href="register_owner.php" class="btn">Sign Up Owner</a><br>
            </div>
        </div>
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="success-message">
                <?php 
                echo $_SESSION['success_message']; 
                unset($_SESSION['success_message']); 
                ?>
            </div>
        <?php endif; ?>

        <section>
            <h2>Database Information</h2>
            <table>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                </tr>
                <tr>
                    <td>Password</td>
                    <td>Anawalashe24</td>
                </tr>
                <tr>
                    <td>Database Name</td>
                    <td>web1220577_flat</td>
                </tr>
                <tr>
                    <td>User</td>
                    <td>web1220577_ali2</td>
                </tr>
            </table>
        </section>

        <section>
            <h2>Test Users</h2>
            <table>
                <tr>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Status</th>
                </tr>
                <tr>
                    <td>111@qqq</td>
                    <td>12345678q</td>
                    <td>Customer</td>
                </tr>
                <tr>
                    <td>222@www</td>
                    <td>12345678q</td>
                    <td>Owners</td>
                </tr>
                <tr>
                    <td>ali@birzeit</td>
                    <td>00000000q</td>
                    <td>CEO</td>
                </tr>
            </table>
        </section>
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
