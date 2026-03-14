<?php
require_once('./../configDb/database.php');
session_start();

$action = $_GET['action'] ?? '';

// AJOUT
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre_livre = $_POST['titre_livre'];
    $description_livre = $_POST['description_livre'];
    $auteur_livre = $_POST['auteur_livre'];

    $query = "INSERT INTO livres (titre_livre, description_livre, auteur_livre, etat_livre)
              VALUES (:titre, :description, :auteur, 'libre')";
    $stmt = $connection->prepare($query);
    $stmt->execute([
        'titre' => $titre_livre,
        'description' => $description_livre,
        'auteur' => $auteur_livre
    ]);

    $_SESSION['notif'] = [
        'message' => 'Livre ajouté avec succès !',
        'type' => 'success'
    ];
    header("Location: admin.php");
    exit;
}

// SUPPRESSION
if ($action === 'delete' && isset($_GET['id_livre'])) {
    $id_livre = intval($_GET['id_livre']);
    $connection->exec("DELETE FROM livres WHERE id_livre = $id_livre");

    $_SESSION['notif'] = [
        'message' => 'Livre supprimé avec succès !',
        'type' => 'success'
    ];
    header("Location: admin.php");
    exit;
}

// MODIFICATION
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $connection->prepare(
        "UPDATE livres SET titre_livre=?, description_livre=?, auteur_livre=? WHERE id_livre=?"
    );
    $stmt->execute([
        $_POST['titre_livre'],
        $_POST['description_livre'],
        $_POST['auteur_livre'],
        $_POST['id_livre']
    ]);

    $_SESSION['notif'] = [
        'message' => 'Livre modifié avec succès !',
        'type' => 'success'
    ];
    header("Location: admin.php");
    exit;
}

// LECTURE
$stmt = $connection->query("SELECT * FROM livres");
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestion des Livres</title>
    <link rel="stylesheet" href="./admin.css">
    <link rel="stylesheet" href="./../assets/theme.css">
<<<<<<< HEAD

    <style>
        /* Notification globale */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            min-width: 250px;
            padding: 15px 20px;
            border-radius: 8px;
            color: #fff;
            font-family: Arial, sans-serif;
            font-size: 14px;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s, transform 0.5s;
            z-index: 9999;
        }
        .notification.success { background-color: #4CAF50; }
        .notification.error { background-color: #f44336; }
        .notification.show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
    </style>

    <script>
        function showNotification(message, type = 'success', duration = 3000) {
            const notification = document.getElementById('notification');
            if (!notification) return;
            notification.textContent = message;
            notification.className = "notification " + type;

            setTimeout(() => {
                notification.classList.add("show");
            }, 50);

            setTimeout(() => {
                notification.classList.remove("show");
            }, duration);
        }
    </script>
=======
>>>>>>> c27df6d0db2983335dfb3ed81edef331fd8ecf26
</head>
<body>
    <div id="notification" class="notification"></div>

    <?php
        if (isset($_SESSION['notif'])):
            $notif = $_SESSION['notif'];
            unset($_SESSION['notif']);
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            showNotification(
                <?= json_encode($notif['message']) ?>,
                <?= json_encode($notif['type']) ?>,
                3000
            );
        });
    </script>
    <?php endif; ?>

<header>
    <nav>
        <div class="logo"><img src="./../fond3.png" alt="erreur" width="50px" height="30px"> Admin Bibliothèque</div>
        <div class="menu">
            <button id="theme-toggle">🌙 / ☀️</button>
            <a href="?action=add">Ajouter un livre</a>
            <a href="./../authentification/deconnexion.php">Déconnexion</a>
        </div>
    </nav>
</header>

<main>
    <h1>Gestion des Livres</h1>

    <!-- FORM AJOUT / MODIFICATION -->
    <?php if ($action === 'add' || ($action === 'update' && isset($_GET['id_livre']))): 
        $book = null;
        if ($action === 'update') {
            $stmt = $connection->prepare("SELECT * FROM livres WHERE id_livre=?");
            $stmt->execute([$_GET['id_livre']]);
            $book = $stmt->fetch();
        }
    ?>
        <div class="form-card">
            <h2><?= $action === 'add' ? 'Ajouter un livre' : 'Modifier un livre' ?></h2>

            <form method="POST">
                <?php if ($book): ?>
                    <input type="hidden" name="id_livre" value="<?= $book['id_livre'] ?>">
                <?php endif; ?>

                <label>Titre</label>
                <input type="text" name="titre_livre" required value="<?= $book['titre_livre'] ?? '' ?>">

                <label>Description</label>
                <textarea name="description_livre"><?= $book['description_livre'] ?? '' ?></textarea>

                <label>Auteur</label>
                <input type="text" name="auteur_livre" required value="<?= $book['auteur_livre'] ?? '' ?>">

                <button type="submit" class="btn-primary">
                    <?= $action === 'add' ? 'Ajouter' : 'Modifier' ?>
                </button>
            </form>
        </div>
    <?php endif; ?>

    <!-- LISTE DES LIVRES -->
    <div class="table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>État</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $l): ?>
                    <tr>
                        <td><?= $l['id_livre'] ?></td>
                        <td><?= htmlspecialchars($l['titre_livre']) ?></td>
                        <td><?= htmlspecialchars($l['auteur_livre']) ?></td>
                        <td>
                            <span class="etat <?= $l['etat_livre'] === 'libre' ? 'libre' : 'emprunte' ?>">
                                <?= htmlspecialchars($l['etat_livre']) ?>
                            </span>
                        </td>
                        <td class="desc-cell">
                            <?= htmlspecialchars(substr($l['description_livre'], 0, 60)) ?>…
                        </td>
                        <td class="actions">
                            <a class="btn-edit" href="?action=update&id_livre=<?= $l['id_livre'] ?>">Modifier</a>
                            <a class="btn-delete"
                               href="?action=delete&id_livre=<?= $l['id_livre'] ?>"
                               onclick="return confirm('Supprimer ce livre ?')">
                               Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<script src="./../assets/theme.js"></script>
<<<<<<< HEAD
=======

>>>>>>> c27df6d0db2983335dfb3ed81edef331fd8ecf26
</body>
</html>