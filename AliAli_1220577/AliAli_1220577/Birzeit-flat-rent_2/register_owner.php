<?php
session_start();
include 'dbconfig.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['round1'])) {
    $_SESSION['owner_name'] = $_POST['name'];
    $_SESSION['owner_email'] = $_POST['email'];
    $_SESSION['owner_phone'] = $_POST['phone'];
    $_SESSION['owner_national_id'] = $_POST['national_id'];
    $_SESSION['owner_address'] = $_POST['address'];

    if (!is_numeric($_SESSION['owner_phone']) || strlen($_SESSION['owner_phone']) < 10 || strlen($_SESSION['owner_phone']) > 15) {
        $_SESSION['error_message'] = "Invalid phone number!";
        header('Location: register_owner.php?round=1');
        exit;
    }

    if (!is_numeric($_SESSION['owner_national_id']) || strlen($_SESSION['owner_national_id']) != 9) {
        $_SESSION['error_message'] = "Invalid National ID!";
        header('Location: register_owner.php?round=1');
        exit;
    }

    header('Location: register_owner.php?round=2');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['round2'])) {
    $_SESSION['owner_username'] = $_POST['username'];

    $password = $_POST['password'];

    if (strlen($password) < 6 || strlen($password) > 15 || !preg_match('/^\d.*[a-z]$/', $password)) {
        $_SESSION['error_message'] = "Invalid password! Password should be between 6-15 characters, start with a digit, and end with a lowercase letter.";
        header('Location: register_owner.php?round=2');
        exit;
    }

    $_SESSION['owner_password'] = password_hash($password, PASSWORD_BCRYPT);
    $_SESSION['owner_bank_name'] = $_POST['bank_name'];
    $_SESSION['owner_bank_branch'] = $_POST['bank_branch'];
    $_SESSION['owner_account_number'] = $_POST['account_number'];

    header('Location: register_owner.php?round=3');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['round3'])) {
    if (!is_numeric($_SESSION['owner_phone']) || strlen($_SESSION['owner_phone']) < 10 || strlen($_SESSION['owner_phone']) > 10) {
        $_SESSION['error_message'] = "Invalid phone number!";
        header('Location: register_owner.php?round=1');
        exit;
    }

    if (!is_numeric($_SESSION['owner_national_id']) || strlen($_SESSION['owner_national_id']) != 9) {
        $_SESSION['error_message'] = "Invalid National ID!";
        header('Location: register_owner.php?round=1');
        exit;
    }

    if (!is_numeric($_SESSION['owner_account_number']) || strlen($_SESSION['owner_account_number']) < 6) {
        $_SESSION['error_message'] = "Invalid Account Number!";
        header('Location: register_owner.php?round=1');
        exit;
    }

    $sql = "INSERT INTO owners (name, address, email, phone, password, national_id, username, bank_name, bank_branch, account_number) 
            VALUES (:name, :address, :email, :phone, :password, :national_id, :username, :bank_name, :bank_branch, :account_number)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $_SESSION['owner_name'],
        ':address' => $_SESSION['owner_address'],
        ':email' => $_SESSION['owner_email'],
        ':phone' => $_SESSION['owner_phone'],
        ':password' => $_SESSION['owner_password'],
        ':national_id' => $_SESSION['owner_national_id'],
        ':username' => $_SESSION['owner_username'],
        ':bank_name' => $_SESSION['owner_bank_name'],
        ':bank_branch' => $_SESSION['owner_bank_branch'],
        ':account_number' => $_SESSION['owner_account_number']
    ]);

    $_SESSION['success_message'] = "Owner registration successful!";
    
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Owner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Register Owner</h1>
    </header>

    <section class="form-container">
        <?php if (!isset($_GET['round']) || $_GET['round'] == '1'): ?>
            <form method="POST" action="register_owner.php?round=1" class="register-form">
                <div class="form-field">
                    <label for="name">Name:</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-field">
                    <label for="email">Email:</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-field">
                    <label for="phone">Phone :</label>
                    <input type="tel" name="phone" pattern="\d*" maxlength="10" required>
                </div>

                <div class="form-field">
                    <label for="national_id">National ID :</label>
                    <input type="tel" name="national_id" pattern="\d*" maxlength="9" required>
                </div>

                <div class="form-field">
                    <label for="address">Address:</label>
                    <input type="text" name="address" required>
                </div>

                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="error-message">
                        <?php echo $_SESSION['error_message']; ?>
                        <?php unset($_SESSION['error_message']); ?>
                    </div>
                <?php endif; ?>

                <button type="submit" name="round1">Next</button>
                <a href="index.php" class="back-btn">Back</a>
            </form>
        <?php endif; ?>

        <?php if (isset($_GET['round']) && $_GET['round'] == '2'): ?>
            <form method="POST" action="register_owner.php?round=2" class="register-form">
                <label for="username">Username (Email):</label>
                <input type="email" name="username" required>

                <label for="password">Password:</label>
                <input type="password" name="password" required>

                <label for="bank_name">Bank Name:</label>
                <input type="text" name="bank_name" required>

                <label for="bank_branch">Bank Branch:</label>
                <input type="text" name="bank_branch" required>

                <label for="account_number">Account Number :</label>
                <input type="tel" name="account_number" pattern="\d*" maxlength="20" required>

                <button type="submit" name="round2">Next</button>
                <a href="index.php" class="back-btn">Back</a>
            </form>
        <?php endif; ?>

        <?php if (isset($_GET['round']) && $_GET['round'] == '3'): ?>
            <form method="POST" action="register_owner.php?round=3" class="register-form">
                <h3>Confirm Details</h3>
                <p>Name: <?php echo $_SESSION['owner_name']; ?></p>
                <p>Email: <?php echo $_SESSION['owner_email']; ?></p>
                <p>Phone: <?php echo $_SESSION['owner_phone']; ?></p>
                <p>National ID: <?php echo $_SESSION['owner_national_id']; ?></p>
                <p>Address: <?php echo $_SESSION['owner_address']; ?></p>
                <p>Bank Name: <?php echo $_SESSION['owner_bank_name']; ?></p>
                <p>Bank Branch: <?php echo $_SESSION['owner_bank_branch']; ?></p>
                <p>Account Number: <?php echo $_SESSION['owner_account_number']; ?></p>

                <button type="submit" name="round3">Confirm and Register</button>
            </form>
        <?php endif; ?>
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
