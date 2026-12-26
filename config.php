<?php

$host = "localhost";
$dbname = "test";
$user = "root";
$password = "";


try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connexion réussie !";
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

$stmt = $pdo->query("
    SELECT id, title, start, end
    FROM rdv_calendar
"); 

$stmt2 = $pdo->query("
    SELECT id, title, start, end
    FROM rdv_calendar
"); 

//Evenements pour le calendrier Admin
$events = $stmt->fetchAll();

//Evenements pour le calenrier client
$eventsClient = $events;
for ($i=0; $i < count($events) ; $i++) { 
    $eventsClient[$i]["title"] = "occupe";
}

//Preset
$stmt = $pdo->prepare("SELECT title FROM event_preset");
$preset = $stmt->execute();

//Clients
$client = $pdo->query("SELECT `id`,`last_name`, `first_name` FROM `client`");
$client = $client->fetchAll();

//Pop up supprimer
$eventSupprimer = $pdo->query("SELECT title,EXTRACT(day FROM start) AS jourDebut, EXTRACT(month FROM start) AS moisDebut,EXTRACT(hour FROM start) AS heureDebutRDVdebut, EXTRACT(minute FROM start) AS minDebutRDVdebut, EXTRACT(day FROM end) AS jourFin, EXTRACT(month FROM end) AS moisFin, EXTRACT(hour FROM end) AS hourFin, EXTRACT(minute FROM end) AS minFin, id FROM `rdv_calendar` WHERE start > NOW() ORDER BY UNIX_TIMESTAMP(start) ASC ");
$eventSupprimer = $eventSupprimer->fetchAll();

//Id de l event pour la suppression
$idSupprime = $pdo->query("SELECT title FROM event_preset");
$idSupprime = $idSupprime->fetchAll();
?>