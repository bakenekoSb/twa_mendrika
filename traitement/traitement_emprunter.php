<?php

   require_once('./../configDb/database.php');
   session_start();

    try {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['id_livre'])) {
                    
                $livre_id = $_POST['id_livre'];
                $membre_id = $_SESSION['id_membre'];
                // Verifie si le nombre de livre emprunter est inferieur a 3
                $queryCount = "SELECT COUNT(*) 
                    FROM emprunts
                    WHERE membre_id = :id_membre
                    AND date_fin >= CURDATE()";

                $stmtCount = $connection->prepare($queryCount);
                $stmtCount->bindValue(':id_membre', $membre_id);
                $stmtCount->execute();

                $nbr_livres = $stmtCount->fetchColumn();

                if($nbr_livres >= 3){
                    echo "<script>
                            alert('Vous avez déjà emprunté 3 livres maximum veuillez retourner un livre avant de pouvoir emprunter');
                            window.location.href='../accueil.php';
                        </script>";
                    exit;
                }
                //Vérifier l'etat
                $query = "SELECT etat_livre FROM livres where id_livre = :id_livre";
                $stmt = $connection->prepare($query);
                $stmt->bindValue(':id_livre', $livre_id);
                $stmt->execute();
                $etat = $stmt->fetchColumn(); //ceci retourne tout seumplement la valeur qu lieu de tableau avec clé et valeur
                
                if ($etat == 'emprunte') {

                    echo "<script>
                            alert('Ce livre a deja ete emprunte');
                            window.location.href = './../accueil.php';
                        </script>";
                        exit;

                }else {

                    if (!isset($_SESSION['id_membre'])) {

                        header('Location: ./../authentification/login.php');
                        exit;

                    }
                    // Afficher une confirmation avant de procéder à l'emprunt
                    echo "<script>
                            if(confirm('Voulez-vous confirmer cet emprunt ?')){
                                window.location.href='emprunt_confirm.php?livre_id=$livre_id';
                            } else {
                                alert('Emprunt annulé.');
                                window.location.href = './../accueil.php';
                            }
                        </script>";


                    $_SESSION['just_borrowed'] = true;  // Flag pour afficher la modal des emprunts
                    exit;
                }

            }
        }
    
    }catch (PDOException $e) {

        echo "Error" . $e;

    }

?>