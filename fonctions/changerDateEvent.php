<?php
require "../config.php";


$stmt = $pdo->prepare(" UPDATE `rdv_calendar` SET `start`=:start,`end`=:end WHERE `id`=:id");
$stmt->execute([':start' => $_POST['NouveauDebut'],':end' => $_POST['NouveauFin'],':id' => $_POST['id']]);
?>