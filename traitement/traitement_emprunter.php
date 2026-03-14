<?php
require_once('./../configDb/database.php');
session_start();

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['id_livre'])) {

            $livre_id = $_POST['id_livre'];
            $membre_id = $_SESSION['id_membre'] ?? null;

            // Vérifier si membre connecté
            if (!$membre_id) {
                $_SESSION['notif'] = [
                    'message' => "Vous devez être connecté pour emprunter un livre.",
                    'type' => 'error'
                ];
                header('Location: ./../authentification/login.php');
                exit;
            }

            // Vérifie si le nombre de livres empruntés est inférieur à 3
            $queryCount = "SELECT COUNT(*) 
                           FROM emprunts
                           WHERE membre_id = :id_membre
                           AND date_fin >= CURDATE()";
            $stmtCount = $connection->prepare($queryCount);
            $stmtCount->bindValue(':id_membre', $membre_id);
            $stmtCount->execute();
            $nbr_livres = $stmtCount->fetchColumn();

            if ($nbr_livres >= 3) {
                $_SESSION['notif'] = [
                    'message' => "Vous avez déjà emprunté 3 livres maximum. Veuillez retourner un livre avant de pouvoir emprunter.",
                    'type' => 'error'
                ];
                header('Location: ./../accueil.php');
                exit;
            }

            // Vérifier l'état du livre
            $queryEtat = "SELECT etat_livre FROM livres WHERE id_livre = :id_livre";
            $stmtEtat = $connection->prepare($queryEtat);
            $stmtEtat->bindValue(':id_livre', $livre_id);
            $stmtEtat->execute();
            $etat = $stmtEtat->fetchColumn();

            if ($etat === 'emprunte') {
                $_SESSION['notif'] = [
                    'message' => "Ce livre a déjà été emprunté.",
                    'type' => 'error'
                ];
                header('Location: ./../accueil.php');
                exit;
            }

            // Tout est OK -> redirection vers confirmation
            echo "<script>
                        if(confirm('Voulez-vous confirmer cet emprunt ?')){
                            window.location.href='emprunt_confirm.php?livre_id=$livre_id';
                        } else {
                            window.location.href='emprunt_annule.php';
                        }
                    </script>";
            exit;
        }
    }
} catch (PDOException $e) {
    $_SESSION['notif'] = [
        'message' => "Erreur : " . $e->getMessage(),
        'type' => 'error'
    ];
    header('Location: ./../accueil.php');
    exit;
}
?>