<?php
require "../config.php";

$stmt = $pdo->prepare(" DELETE FROM `rdv_calendar` WHERE `id`=:id ");
$stmt->execute([':id' => $_POST["id"]]);

echo "l id: ".$_POST["id"]." a ete supprime"
?>
