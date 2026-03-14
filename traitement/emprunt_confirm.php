<?php
<<<<<<< HEAD
    
=======
>>>>>>> c27df6d0db2983335dfb3ed81edef331fd8ecf26
    require_once('./../configDb/database.php');
    session_start();

    $livre_id = $_GET['livre_id'];
    $membre_id = $_SESSION['id_membre'];

    $livre_id = $_GET['livre_id'];
    $membre_id = $_SESSION['id_membre'];
    $date_debut = date('Y-m-d');
    $timestamp = strtotime('+14 days');
    $date_fin = date('Y-m-d', $timestamp);

<<<<<<< HEAD
try {
=======
>>>>>>> c27df6d0db2983335dfb3ed81edef331fd8ecf26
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
<<<<<<< HEAD
  //Notification de succès + redirection après 3s
    $_SESSION['notif'] = ['message' => 'Emprunt réussi !', 'type' => 'success'];

} catch (Exception $e) {
    //Notification d'erreur
        $_SESSION['notif'] = ['message' => 'Erreur lors de l’emprunt : ' . $e->getMessage(), 'type' => 'error'];
}    
header('Location: ./../accueil.php');
$_SESSION['just_borrowed'] = true;  // Flag pour afficher la modal des emprunts

exit;
=======
    
    echo "<script>
            alert('Emprunt réussi !');
            window.location.href='./../accueil.php';
        </script>";
>>>>>>> c27df6d0db2983335dfb3ed81edef331fd8ecf26
?>