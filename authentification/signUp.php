<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="./login.css">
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
    notification.textContent = message;
    notification.className = `notification ${type} show`;

    setTimeout(() => {
        notification.className = `notification ${type}`;
    }, duration);
}
</script>
</head>
<body>
      <div id="notification" class="notification"></div>
    <?php
        if (isset($_SESSION['notif'])):
            $notif = $_SESSION['notif'];
            unset($_SESSION['notif']); // Supprimer le message pour qu'il ne réapparaisse pas
        ?>
        <script>
            showNotification(<?= json_encode($notif['message']) ?>, <?= json_encode($notif['type']) ?>, 3000);
        </script>
        <?php endif; ?>
    <div class="auth-container">
        <h1>Inscription</h1>

        <a href="./../accueil.php" class="auth-link">← Retour à l'accueil</a>

        <form action="./../traitement/traitement_signup.php" method="post" class="auth-form">

            <label>Nom</label>
            <input type="text" name="nom_membre" required>

            <label>Prénom</label>
            <input type="text" name="prenom_membre" required>

            <label>Email</label>
            <input type="email" name="email_membre" required>

            <label>Mot de passe</label>
            <input type="password" name="mdp_membre" required>

            <button type="submit" name="btn">Enregistrer</button>

        </form>
    </div>

</body>
</html>
