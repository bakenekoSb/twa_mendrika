<?php

require_once('./../configDb/database.php');
session_start();

try{

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['btn_ajout'])){

$image_livre = trim($_POST['image_livre']);
$titre_livre = trim($_POST['titre_livre']);
$description_livre = trim($_POST['description_livre']);
$auteur_livre = trim($_POST['auteur_livre']);

$query = "INSERT INTO livres
(image_livre,titre_livre,description_livre,auteur_livre,etat_livre)
VALUES (:image,:titre,:description,:auteur,'libre')";

$stmt = $connection->prepare($query);

$stmt->execute([
'image'=>$image_livre,
'titre'=>$titre_livre,
'description'=>$description_livre,
'auteur'=>$auteur_livre
]);

$_SESSION['notif']=[
'message'=>'Livre ajouté avec succès',
'type'=>'success'
];

header("Location: ../admin.php");
exit();

}

}catch(PDOException $e){

$_SESSION['notif']=[
'message'=>'Erreur : '.$e->getMessage(),
'type'=>'error'
];

header("Location: ../admin.php");
exit();

}