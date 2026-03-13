<?php
    require_once('./../configDb/database.php');
    session_start();

    $livre_id = $_GET['livre_id'];
    $membre_id = $_SESSION['id_membre'];

    $livre_id = $_GET['livre_id'];
    $membre_id = $_SESSION['id_membre'];
    $date_debut = date('Y-m-d');
    $timestamp = strtotime('+14 days');
    $date_fin = date('Y-m-d', $timestamp);

    $query = "INSERT INTO emprunts (livre_id, membre_id, date_debut, date_fin) VALUES (:livre_id, :membre_id, :date_debut, :date_fin)";
    $stmt = $connection->prepare($query);
    $stmt->bindValue(':livre_id', $livre_id);
    $stmt->bindValue(':membre_id', $membre_id);
    $stmt->bindValue(':date_debut', $date_debut);
    $stmt->bindValue(':date_fin', $date_fin);
    $stmt->execute();

    $queryEtat = "UPDATE livres SET etat_livre = 'emprunte' WHERE id_livre = :livre_id";
    $stmtEtat = $connection->prepare($queryEtat);
    $stmtEtat->bindValue(':livre_id', $livre_id);
    $stmtEtat->execute();
    
    echo "<script>
            alert('Emprunt réussi !');
            window.location.href='./../accueil.php';
        </script>";
?>