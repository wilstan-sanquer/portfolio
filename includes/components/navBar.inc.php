<!DOCTYPE html>
<!--
    Author     : Wilstan Sanquer
-->
<nav>
    <div class="menu">
        <a href="url"><?= icon('home') ?><span>Accueil</span></a>
        <a href="url"><?= icon('information') ?><span>À propos</span></a>
        <a href="url"><?= icon('projets') ?><span>Mes Projets</span></a>
    </div>
    <div class="contact">
        <a href="<?php echo $email?>"><?= icon('mail') ?><span><?php echo $mail?></span></a>
    </div>
    
</nav>
