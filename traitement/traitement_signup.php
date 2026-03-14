<?php
require_once('./../configDb/database.php');
session_start();

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn'])) {

        $nom_membre    = trim($_POST['nom_membre'] ?? '');
        $prenom_membre = trim($_POST['prenom_membre'] ?? '');
        $email_membre  = trim($_POST['email_membre'] ?? '');
        $mdp_membre    = trim($_POST['mdp_membre'] ?? '');

        if (empty($nom_membre) || empty($prenom_membre) || empty($email_membre) || empty($mdp_membre)) {
            $_SESSION['notif'] = ['message' => 'Veuillez remplir tous les champs.', 'type' => 'error'];
            header('Location: ./../authentification/signUp.php');
            exit;
        }

        if ($nom_membre === "admin" || $email_membre === "admin@gmail.com") {
            $_SESSION['notif'] = ['message' => 'Ce nom ou cet email existe déjà, choisissez un autre.', 'type' => 'error'];
            header('Location: ./../authentification/signUp.php');
            exit;
        }

        $query = "INSERT INTO membre (nom_membre, prenom_membre, email_membre, role_membre, mdp_membre) 
                  VALUES (:nom_membre, :prenom_membre, :email_membre, 'membre', :mdp_membre)";
        $stmt = $connection->prepare($query);
        $stmt->bindValue(':nom_membre', $nom_membre);
        $stmt->bindValue(':prenom_membre', $prenom_membre);
        $stmt->bindValue(':email_membre', $email_membre);
        $stmt->bindValue(':mdp_membre', $mdp_membre);
        $stmt->execute();

        $_SESSION['notif'] = ['message' => 'Inscription réussie ! Vous pouvez maintenant vous connecter.', 'type' => 'success'];
        header('Location: ./../authentification/login.php');
        exit;

    } else {
        $_SESSION['notif'] = ['message' => 'Formulaire non soumis correctement.', 'type' => 'error'];
        header('Location: ./../authentification/signUp.php');
        exit;
    }
} catch (PDOException $e) {
    $_SESSION['notif'] = ['message' => 'Erreur : ' . $e->getMessage(), 'type' => 'error'];
    header('Location: ./../authentification/signUp.php');
    exit;
}