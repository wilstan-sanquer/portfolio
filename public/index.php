<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<!--
    Author     : Wilstan Sanquer
-->
<?php require_once '../includes/components/head.inc.php'; ?>
<html>
    <body>
        <section class="hero">
            <div class="container-hero">
                <?php require_once '../includes/components/navBar.inc.php'; ?>
                <img src="assets/images/hero_illustration.jpg" alt="hero illustration"/>
                <div class="text-hero">
                    <h1><?php echo $nom ?><br><?php echo $prenom ?></h1>
                    <h2><?php echo $poste ?></h2>
                </div>
            </div>
        </section>
        <section class="a-propos">
            <div class="container-a-propos">
                <h2>Ce que je fais concrètement</h2>
                <div class="description">
                    <h3>Programmation</h3>
                    <p>
                        J’aime programmer en Java et découvrir comment les langages fonctionnent. 
                        Je m’intéresse aussi au C et je crée des sites web avec HTML, CSS et PHP, comme ce portfolio.
                    </p>
                    <p>
                        Je travaille également sur un projet de concession automobile, 
                        réalisé en collaboration avec des élèves de l’école Adam-Joseph-Cüppers, en Allemagne. 
                        Ce projet me permet de développer mes compétences tout en travaillant en équipe.
                    </p>
                    
                    <h3>Réseaux</h3>
                    <p>
                        J’aime configurer des appareils et les voir communiquer entre eux. 
                        Créer un réseau fonctionnel, comprendre comment ses éléments s’organisent 
                        et trouver l’origine d’un problème : c’est ce qui me plaît dans les réseaux.
                    </p>
                    <p>
                        J’ai déjà créé et dépanné des réseaux. Chaque problème résolu m’aide à mieux comprendre 
                        comment les appareils et les services échangent des données.
                    </p>
                    
                    <h3>Administration système et serveurs</h3>
                    <p>
                        Linux est un domaine qui me passionne. J’aime héberger mes projets web et mes outils sur mon Raspberry Pi,
                        qui me sert de serveur personnel.
                    </p>
                    <p>Je crée aussi des scripts Shell pour automatiser certaines tâches et mieux gérer mon serveur.
                        Découvrir comment un service fonctionne de bout en bout, de sa configuration jusqu’à son hébergement,
                        me motive à continuer d’apprendre.
                    </p>
                </div>
            </div>
        </section>
        <section class="projets">
            <div class="container-projets">
                <div></div>
                <div></div>
                <div></div>
            </div>
        </section>
        <section class="contact">
            <div class="container-contact">
                
            </div>
        </section>
        <?php require_once '../includes/components/footer.inc.php'; ?>
    </body>
</html>
