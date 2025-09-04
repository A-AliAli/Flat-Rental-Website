<?php
session_start();
include 'dbconfig.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email == 'ali@birzeit' && $password == '00000000q') {
        $_SESSION['email'] = $email;
        header('Location: managers.php');
        exit;
    }

    $sql_customer = "SELECT * FROM customers WHERE email = :email";
    $stmt_customer = $pdo->prepare($sql_customer);
    $stmt_customer->execute([':email' => $email]);
    $user_customer = $stmt_customer->fetch();

    $sql_owner = "SELECT * FROM owners WHERE email = :email";
    $stmt_owner = $pdo->prepare($sql_owner);
    $stmt_owner->execute([':email' => $email]);
    $user_owner = $stmt_owner->fetch();

    if ($user_customer && password_verify($password, $user_customer['password'])) {
        $_SESSION['customer_id'] = $user_customer['email'];
        $_SESSION['email'] = $user_customer['email'];
        $_SESSION['customer_name'] = $user_customer['name'];
        header('Location: login_customer.php');
        exit;
    }
    elseif ($user_owner && password_verify($password, $user_owner['password'])) {
        $_SESSION['owner_id'] = $user_owner['email'];
        $_SESSION['email'] = $user_owner['email'];
        $_SESSION['owner_name'] = $user_owner['name'];
        header('Location: login_owners.php');
        exit;
    } else {
        echo "Invalid login credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Login</h1>
    </header>

    <section class="form-container">
        <form method="POST" action="login.php" class="register-form">
            <div class="form-field">
                <label for="email">Email:</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-field">
                <label for="password">Password:</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit">Login</button>
            <a href="index.php" class="back-btn">Back</a>
        </form>
    </section>
</body>
</html>
