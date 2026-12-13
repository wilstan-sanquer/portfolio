<!DOCTYPE html>
<!--
    Author     : Wilstan Sanquer
-->
<html>
    <footer>
        <div class="container-footer">
            <div class="links">
                <h3>Me contacter</h3>
                <div class="link-pages">
                <?php echo icon('mail'); ?>
                    <a href="<?php echo $email ?>" target="_blank">Par email</a>
                </div>
                <div class="link-pages">
                    <?php echo icon('github'); ?>
                    <a href="<?php echo $github ?>" target="_blank">Github</a>
                </div>
                <div class="link-pages">
                    <?php echo icon('linkedin'); ?>
                    <a href="<?php echo $linkedin ?>" target="_blank">LinkedIn</a>
                </div>
                <div class="link-pages">
                    <?php echo icon('information'); ?>
                    <a href="a-propos.php">A propos</a>
                </div>
                <div class="link-pages">
                    <?php echo icon('projets'); ?>
                    <a href="mes-projets.php">Mes projets</a>
                </div>
            </div>
        </div>
        <p class="date">Copyright © 2026 - <?php echo date("Y"); ?> Wilstan Sanquer. Tous droits réservés</p>
    </footer>
</html>