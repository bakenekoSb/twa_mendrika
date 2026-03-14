<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajout livre</title>

<link rel="stylesheet" href="./../assets/theme.css">

<script>
function showNotification(message, type='success', duration=3000){
    const notification = document.getElementById("notification");

    notification.textContent = message;
    notification.className = "notification " + type;

    notification.style.display="block";

    setTimeout(()=>{
        notification.style.display="none";
    },duration);
}
</script>

</head>

<body>

<div id="notification" class="notification"></div>

<?php
if(isset($_SESSION['notif'])):
$notif = $_SESSION['notif'];
unset($_SESSION['notif']);
?>

<script>
document.addEventListener("DOMContentLoaded",function(){
showNotification(
<?= json_encode($notif['message']) ?>,
<?= json_encode($notif['type']) ?>,
3000
);
});
</script>

<?php endif; ?>

<h1>Ajout des livres</h1>

<form action="./../traitement/traitement_crud_livre.php" method="post">

<label>Image</label>
<input type="text" name="image_livre" required><br>

<label>Titre</label>
<input type="text" name="titre_livre" required><br>

<label>Description</label>
<textarea name="description_livre" rows="3" cols="50" required></textarea><br>

<label>Auteur</label>
<input type="text" name="auteur_livre" required><br>

<button type="submit" name="btn_ajout">Ajouter</button>

</form>

</body>
</html>