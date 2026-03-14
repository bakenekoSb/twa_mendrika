<?php
require_once('./../configDb/database.php');
session_start();

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_login'])) {
        $nom_membre = trim($_POST['nom_membre'] ?? '');
        $mdp_membre = trim($_POST['mdp_membre'] ?? '');

        if (!empty($nom_membre) && !empty($mdp_membre)) {
            $query = "SELECT * FROM membre WHERE nom_membre = :nom_membre AND mdp_membre = :mdp_membre";
            $stmt = $connection->prepare($query);
            $stmt->bindValue(':nom_membre', $nom_membre);
            $stmt->bindValue(':mdp_membre', $mdp_membre);
            $stmt->execute();
            $membre = $stmt->fetch();

            if ($membre) {
                $_SESSION['id_membre'] = $membre['id_membre'];
                $_SESSION['nom_membre'] = $membre['nom_membre'];
                $_SESSION['role_membre'] = $membre['role_membre'];

<<<<<<< HEAD
                $_SESSION['notif'] = [
                    'message' => "Connexion réussie, {$membre['nom_membre']}",
                    'type' => 'success'
                ];
=======
                        if ($membre) {
                            $_SESSION['id_membre'] = $membre['id_membre'];
                            $_SESSION['nom_membre'] = $membre['nom_membre'];
                            $_SESSION['role_membre'] = $membre['role_membre'];
                            if ($_SESSION['nom_membre'] !== "admin" && $_SESSION['role_membre'] !== 'admin'){
                                echo "<script>
                                        alert('Connexion réussie $_SESSION[nom_membre]');
                                        window.location.href = './../accueil.php';
                                        </script>";
                            } else {
                                echo "<script>
                                alert('Connexion réussie $_SESSION[nom_membre]');
                                window.location.href = './../livre/admin.php';
                              </script>";
                            }
                        }else {
                            echo "<script>
                                alert('information incompatible, vérifiez votre mot de passe ou votre nom ou inscrivez vous');
                                window.location.href = './../authentification/login.php';
                              </script>";
                        }
                    }
>>>>>>> c27df6d0db2983335dfb3ed81edef331fd8ecf26

                // Redirection selon rôle
                if ($membre['role_membre'] === 'admin' || $membre['nom_membre'] === 'admin') {
                    header('Location: ./../livre/admin.php');
                } else {
                    header('Location: ./../accueil.php');
                }
                exit;

            } else {
                $_SESSION['notif'] = [
                    'message' => "Informations incompatibles, vérifiez votre mot de passe ou votre nom ou inscrivez-vous.",
                    'type' => 'error'
                ];
                header('Location: ./../authentification/login.php');
                exit;
            }
        } /*else {
            $_SESSION['notif'] = [
                'message' => "Veuillez remplir tous les champs.",
                'type' => 'error'
            ];
            header('Location: ./../authentification/login.php');
            exit;
        }*/
    }
} catch (\Throwable $th) {
    $_SESSION['notif'] = [
        'message' => "Erreur serveur : " . $th->getMessage(),
        'type' => 'error'
    ];
    header('Location: ./../authentification/login.php');
    exit;
}
?>