<?php
session_start();
include 'dbconfig.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['round1'])) {
    $_SESSION['customer_name'] = $_POST['name'];
    $_SESSION['customer_email'] = $_POST['email'];
    $_SESSION['customer_phone'] = $_POST['phone'];

   if (!is_numeric($_SESSION['customer_phone']) || strlen($_SESSION['customer_phone']) < 10 || strlen($_SESSION['customer_phone']) > 10) {
        $_SESSION['error_message'] = "Invalid phone number!";
        header('Location: register_owner.php?round=1');
        exit;
}
    header('Location: register_customer.php?round=2');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['round2'])) {
    $_SESSION['customer_username'] = $_POST['username'];
    $password = $_POST['password'];

    if (strlen($password) < 6 || strlen($password) > 15 || !preg_match('/^\d.*[a-z]$/', $password)) {
        $_SESSION['error_message'] = "Invalid password! Password should be between 6-15 characters, start with a digit and end with a lowercase letter.";
        header('Location: register_customer.php?round=2');
        exit;
    }

    $_SESSION['customer_password'] = password_hash($password, PASSWORD_BCRYPT);

    header('Location: register_customer.php?round=3');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['round3'])) {
    $sql = "INSERT INTO customers (name, email, phone, username, password) 
            VALUES (:name, :email, :phone, :username, :password)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $_SESSION['customer_name'],
        ':email' => $_SESSION['customer_email'],
        ':phone' => $_SESSION['customer_phone'],
        ':username' => $_SESSION['customer_username'],
        ':password' => $_SESSION['customer_password']
    ]);

    $_SESSION['success_message'] = "Customer registration successful!";
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Customer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Register Customer</h1>
</header>

<section class="form-container">
    <?php if (!isset($_GET['round']) || $_GET['round'] == '1'): ?>
        <form method="POST" action="register_customer.php?round=1" class="register-form">
            <div class="form-field">
                <label for="name">Name:</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-field">
                <label for="email">Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-field">
                <label for="phone">Phone:</label>
                <input type="text" name="phone" required>
            </div>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="error-message"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
            <?php endif; ?>

            <button type="submit" name="round1">Next</button>
            <a href="index.php" class="back-btn">Back</a>
        </form>
    <?php endif; ?>

    <?php if (isset($_GET['round']) && $_GET['round'] == '2'): ?>
        <form method="POST" action="register_customer.php?round=2" class="register-form">
            <div class="form-field">
                <label for="username">Username (Email):</label>
                <input type="email" name="username" required>
            </div>
            <div class="form-field">
                <label for="password">Password (6-15 characters, starts with a digit and ends with a lowercase letter):</label>
                <input type="password" name="password" required>
            </div>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="error-message"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
            <?php endif; ?>

            <button type="submit" name="round2">Next</button>
            <a href="index.php" class="back-btn">Back</a>
        </form>
    <?php endif; ?>

    <?php if (isset($_GET['round']) && $_GET['round'] == '3'): ?>
        <form method="POST" action="register_customer.php?round=3" class="register-form">
            <h3>Confirm Details</h3>
            <p>Name: <?php echo htmlspecialchars($_SESSION['customer_name']); ?></p>
            <p>Email: <?php echo htmlspecialchars($_SESSION['customer_email']); ?></p>
            <p>Phone: <?php echo htmlspecialchars($_SESSION['customer_phone']); ?></p>

            <button type="submit" name="round3">Confirm and Register</button>
            <a href="index.php" class="back-btn">Back</a>
        </form>
    <?php endif; ?>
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
