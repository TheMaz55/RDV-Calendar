<?php
require "../config.php";

$stmt = $pdo->prepare(" INSERT INTO `rdv_calendar` (`start`, `end`, `id_client` , `title`) VALUES (:start, :end, :id_client, :title)");
$stmt->execute([':start' => $_POST['debutRDV'],':end' => $_POST['finRDV'],':title' => $_POST['title'],':id_client' => $_POST['client']]);
?>