<?php
session_start();
include 'dbconfig.inc.php';

if (!isset($_SESSION['owner_id'])) {
    header('Location: login.php');
    exit;
}

$sql = "SELECT * FROM messages_2 WHERE receiver_id = :receiver_id AND message_type = 'owner'";
$stmt = $pdo->prepare($sql);
$stmt->execute([':receiver_id' => $_SESSION['owner_id']]);
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Owners</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Your Messages</h1>
    </header>

    <main>
        <section>
            <?php if (count($messages) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Sender</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Message</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $message): ?>
                            <tr>
                                <td><?php echo $message['sender_id']; ?></td>
                                <td><?php echo $message['message_title']; ?></td>
                                <td><?php echo $message['message_date']; ?></td>
                                <td><?php echo $message['message_body']; ?></td>
                                <td>
                                    <a href="approve_rental.php?flat_id=<?php echo $message['flat_id']; ?>&action=approve">Approve</a> |
                                    <a href="approve_rental.php?flat_id=<?php echo $message['flat_id']; ?>&action=reject">Reject</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No messages found.</p>
            <?php endif; ?>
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
