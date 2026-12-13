<!DOCTYPE html>

<!--
    Author     : Wilstan Sanquer
-->
<?php
    require_once '../includes/config/icons.inc.php'; 
    require_once '../includes/config/profil.inc.php'; 
    require_once '../src/app/data/projets.php';
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title><?php echo $nom ?> <?php echo $prenom ?> - <?php echo $poste ?>, <?php echo $localisation ?></title>
        <link rel="stylesheet" href="assets/styles/index.css"/>
        <link rel="stylesheet" href="assets/styles/a-propos.css"/>
        <link rel="stylesheet" href="assets/styles/mes-projets.css"/>
        <link rel="stylesheet" href="assets/styles/includes/footer.inc.css"/>
        <link rel="stylesheet" href="assets/styles/includes/head.inc.css"/>
        <link rel="stylesheet" href="assets/styles/includes/navBar.inc.css"/>
        
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="stylesheet" href="https://fonts.bunny.net/css?family=Crimson+Pro:400,700|Inter:400,500,700">
    </head>
</html>
