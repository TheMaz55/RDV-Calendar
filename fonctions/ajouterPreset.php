<?php
require "../config.php";

$stmt = $pdo->prepare("INSERT INTO event_preset (title) VALUES (:title)");
$stmt->execute([':title' => $_POST["nom"]]);
?>
