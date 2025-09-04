<?php
session_start();
include 'dbconfig.inc.php';

if (isset($_GET['flat_id'])) {
    $flat_id = $_GET['flat_id'];

    $query = "SELECT * FROM flats WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':id' => $flat_id]);
    $flat = $stmt->fetch();

    if (!$flat) {
        echo "Flat not found.";
        exit;
    }

    $ownerEmail = $flat['owner_email'];
    $daysList = explode(',', $flat['preview_days']);
    $timeSlots = explode(',', $flat['preview_times']);

} else {
    echo "Flat id is missing.";
    exit;
}

$failNote = '';
$successNote = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_booking'])) {
    $subject = "New Flat Viewing Request";
    $message = "You have a new request for flat viewing. The customer would like to view the flat with reference number: " . $flat['reference_number'] . ". Please confirm or deny the request.";
    $headers = "From: no-reply@yourwebsite.com";

    if (mail($ownerEmail, $subject, $message, $headers)) {
        $successNote = "Your request has been sent to the owner. Awaiting their response.";
    } else {
        $failNote = "Failed to send email to the owner.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flat Viewing Appointment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Flat Viewing Appointment</h1>
    </header>

    <main>
        <section>
            <?php if (!empty($failNote)): ?>
                <div class="error-message" style="color: red; font-size: 1.2em; margin-bottom: 20px;">
                    <?php echo $failNote; ?>
                </div>
            <?php elseif (!empty($successNote)): ?>
                <div class="success-message" style="color: green; font-size: 1.2em; margin-bottom: 20px;">
                    <?php echo $successNote; ?>
                </div>
            <?php endif; ?>

            <h2>Available Appointment Slots for Flat: <?php echo $flat['reference_number']; ?></h2>

            <?php 
            if (empty($daysList) || empty($timeSlots)) {
                echo "<p>No available appointment slots for this flat.</p>";
            } else { 
            ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($flat['manager_approval'] != 2): ?>
                            <?php foreach ($daysList as $i => $day): ?>
                                <tr>
                                    <td><?php echo $day; ?></td>
                                    <td><?php echo $timeSlots[$i]; ?></td>
                                    <td>
                                        <form method="POST" action="appointment.php?flat_id=<?php echo $flat_id; ?>">
                                            <button type="submit" name="confirm_booking">Confirm Booking</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3">No available appointment slots.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            <?php } ?>

            <div class="back-button-container" style="text-align: center; margin-top: 20px;">
                <a href="javascript:history.back()" class="back-btn">Back</a>
            </div>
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
