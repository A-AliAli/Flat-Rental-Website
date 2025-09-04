<?php
session_start();
include 'dbconfig.inc.php';

if (!isset($_SESSION['customer_id'])) {
    header('Location: login.php');
}

$sql = "SELECT * FROM customers WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $_SESSION['customer_id']]);
$user = $stmt->fetch();
?>

<h2>Profile</h2>
<p>Name: <?php echo $user['name']; ?></p>
<p>Email: <?php echo $user['email']; ?></p>
<p>Phone: <?php echo $user['phone']; ?></p>

<form method="POST" action="update_profile.php">
    <label for="name">Name:</label>
    <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
    
    <label for="phone">Phone:</label>
    <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required>
    
    <button type="submit">Update Profile</button>
</form>
