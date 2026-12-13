<!DOCTYPE html>
<!--
    Author     : Wilstan Sanquer
-->
<nav>
    <div class="menu">
        <a href="index.php"><?= icon('home') ?><span>Accueil</span></a>
        <a href="a-propos.php"><?= icon('information') ?><span>À propos</span></a>
        <a href="mes-projets.php"><?= icon('projets') ?><span>Mes Projets</span></a>
    </div>
    <div class="contact">
        <a href="<?php echo $email?>"><?= icon('mail') ?><span><?php echo $mail?></span></a>
        <a href="url"><?= icon('login') ?><span>Administration</span></a>
    </div>
    
</nav>
