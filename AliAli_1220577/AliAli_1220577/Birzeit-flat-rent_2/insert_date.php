<?php
session_start();
include 'dbconfig.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $preview_date = $_POST['preview_date'];
    $preview_time = $_POST['preview_time'];
    
    $sql = "UPDATE flats SET preview_days = :preview_date, preview_times = :preview_time";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':preview_date' => $preview_date,
        ':preview_time' => $preview_time
    ]);

    $_SESSION['success_message'] = "Preview date and time successfully updated!";
    
    header("Location: login_owners.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Preview Date and Time</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Insert Preview Date and Time</h1>
    </header>

    <main>
        <section>
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="success-message">
                    <?php echo $_SESSION['success_message']; ?>
                    <?php unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="insert_date.php" class="register-form">
                <div class="form-field">
                    <label for="preview_date">Preview Date:</label>
                    <input type="date" name="preview_date" required>
                </div>

                <div class="form-field">
                    <label for="preview_time">Preview Time:</label>
                    <input type="time" name="preview_time" required>
                </div>

                <button type="submit">Submit</button>
                <a href="login_owners.php" class="back-btn">Back</a>
            </form>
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
