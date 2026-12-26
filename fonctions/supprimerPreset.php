<?php
require "../config.php";

$stmt = $pdo->prepare("DELETE FROM event_preset WHERE title = :nom");
$stmt->execute([':nom' => $_POST["id"]]);
?>