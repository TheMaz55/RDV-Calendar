<?php
require "../config.php";

$stmt = $pdo->prepare("UPDATE `rdv_calendar` SET `start`=:start,`end`= :end,`id_client`= :id_client,`title`= :title WHERE `id`=:id");
$stmt->execute([':start' => $_POST['debutRDV'],':end' => $_POST['finRDV'],':title' => $_POST['title'],':id_client' => $_POST['client'], ':id' => $_POST['id']]);
?>