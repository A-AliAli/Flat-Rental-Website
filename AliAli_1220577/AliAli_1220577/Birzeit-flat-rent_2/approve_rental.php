<?php
session_start();
include 'dbconfig.inc.php';

if (!isset($_SESSION['owner_id'])) {
    header('Location: login.php');
    exit;
}

$flat_id = $_GET['flat_id'];
$action = $_GET['action'];

if ($action == 'approve') {
    $sql = "UPDATE flats SET manager_approval = 1 WHERE id = :flat_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':flat_id' => $flat_id]);

    $sql_msg = "INSERT INTO messages_2 (sender_id, receiver_id, message_title, message_body, message_type) 
                VALUES (:sender_id, :receiver_id, 'Rental Request Approved', 'Your rental request has been approved by the owner.', 'customer')";
    $stmt_msg = $pdo->prepare($sql_msg);
    $stmt_msg->execute([
        ':sender_id' => $_SESSION['owner_id'],
        ':receiver_id' => $flat_id
    ]);

    $_SESSION['success_message'] = "Rental request approved successfully.";
} elseif ($action == 'reject') {
    $sql = "UPDATE flats SET manager_approval = 0 WHERE id = :flat_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':flat_id' => $flat_id]);

    $sql_msg = "INSERT INTO messages_2 (sender_id, receiver_id, message_title, message_body, message_type) 
                VALUES (:sender_id, :receiver_id, 'Rental Request Rejected', 'Your rental request has been rejected by the owner.', 'customer')";
    $stmt_msg = $pdo->prepare($sql_msg);
    $stmt_msg->execute([
        ':sender_id' => $_SESSION['owner_id'],
        ':receiver_id' => $flat_id
    ]);

    $_SESSION['success_message'] = "Rental request rejected successfully.";
}

header('Location: login_owners.php');
exit;
