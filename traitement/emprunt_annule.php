<?php
    require_once('./../configDb/database.php');
    session_start();

    $_SESSION['notif'] = [
        'message' => "Emprunt anuulé",
        'type' => 'error'
    ];
    header('Location: ./../accueil.php');
?>