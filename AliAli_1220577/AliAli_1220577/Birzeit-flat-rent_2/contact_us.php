<?php
session_start();
include 'dbconfig.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "INSERT INTO messages (name, email, subject, message) 
            VALUES (:name, :email, :subject, :message)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message
    ]);

    $_SESSION['contact_message'] = "Your message has been sent successfully!";
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Contact Us</h1>
</header>

<main>
    <section>
        <?php if (isset($_SESSION['contact_message'])): ?>
            <div class="success-message">
                <?php 
                    echo $_SESSION['contact_message']; 
                    unset($_SESSION['contact_message']); 
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="contact.php" class="contact-form">
            <div class="form-field">
                <label for="name">Name:</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-field">
                <label for="email">Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-field">
                <label for="subject">Subject:</label>
                <input type="text" name="subject" required>
            </div>
            <div class="form-field">
                <label for="message">Message:</label>
                <textarea name="message" rows="4" required></textarea>
            </div>
            <button type="submit">Send Message</button>
        </form>
    </section>

    <section>
        <h2>Contact Information</h2>
        <p>Phone: 0594465114</p>
        <p>Email: asmarali@gmail.com</p>
        <p>Address: Palestine - Nablus - Jama'in - Old Mosque Street</p>
    </section>
</main>

<footer>
    <img src="logo.png" alt="Logo" style="width: 50px; height: auto; vertical-align: middle; margin-right: 10px;">  
    <p>&copy; 2025 Birzeit Flat Rent</p>
    <p>Palestine - Nablus - Jama'in - Old Mosque Street</p>
    <p>Email: asmarali@gmail.com</p>
    <p>Phone Number: 0594465114</p>
    <a href="contact.php" class="btn">Contact Us</a><br>
</footer>

</body>
</html>
