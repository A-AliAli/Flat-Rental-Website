<?php
$db_host = "176.119.254.176";
$db_name = "web1220577_flat"; 
$db_user = "web1220577_ali2";
$db_pass = "Anawalashe24";

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Failed to connect to the database: " . $e->getMessage();
}
?>
