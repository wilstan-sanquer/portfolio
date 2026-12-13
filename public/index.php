<!DOCTYPE html>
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
                        J’aime programmer en <span class="accent">Java</span> et découvrir comment les langages fonctionnent. 
                        Je m’intéresse aussi au <span class="accent">C</span> et je crée des sites web avec <span class="accent">HTML</span>, <span class="accent">CSS</span> et <span class="accent">PHP</span>, comme ce <a href="<?php echo repos('portfolio')?>" class="souligne" target="_blank">portfolio</a>.
                    </p>
                    <p>
                        Je travaille également sur un <a href="<?php echo repos('cuppersAutomotive')?>" class="souligne" target="_blank">projet de concession automobile</a>, 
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
                        J’ai déjà <span class="accent">créé et dépanné des réseaux</span>. Chaque problème résolu m’aide à mieux comprendre 
                        comment les appareils et les services échangent des données.
                    </p>
                    
                    <h3>Administration système et serveurs</h3>
                    <p>
                        <span class="accent">Linux</span> est un domaine qui me passionne. J’aime héberger mes projets web et mes outils sur mon <span class="accent">Raspberry Pi</span>,
                        qui me sert de serveur personnel.
                    </p>
                    <p>Je crée aussi des <a href="<?php echo repos('scripts-shell'); ?>" class="souligne" target="_blank">scripts Shell</a> pour automatiser certaines tâches et mieux gérer mon serveur.
                        Découvrir comment un service fonctionne de bout en bout, de sa configuration jusqu’à son hébergement,
                        me motive à continuer d’apprendre.
                    </p>
                </div>
            </div>
        </section>
        <section class="projets">
            <div class="container-projets">
                <h2>Projets sélectionnés</h2>
                <div class="grid-projets">
                    <div class="projet">
                        <a href="<?php echo linksProjets('portfolio'); ?>" target="_blank">
                            <img src="<?php echo imagesProjets('portfolio'); ?>" alt="projet 1"/>
                        </a>
                        <h3>Portfolio (2026 - <?php echo date("Y"); ?>)</h3>
                    </div>
                    <div class="projet">
                        <a href="<?php echo linksProjets('bento'); ?>" target="_blank">
                            <img src="<?php echo imagesProjets('bento'); ?>" alt="projet 2"/>
                        </a>
                        <h3>Bento - ancien portfolio (2026)</h3>
                    </div>
                    <div class="projet">
                        <a href="<?php echo linksProjets('cuppersAutomotive'); ?>" target="_blank">
                            <img src="<?php echo imagesProjets('cuppersAutomotive'); ?>" alt="projet 3"/>
                        </a>
                        <h3>Cüppers Automotive (2026)</h3>
                    </div>
                </div>
                <h2>Plus de projets</h2>
                <div class="grid-other-projets">
                    <div class="other-projet">
                        <img src="<?php echo skill('php'); ?>" alt="php"/>
                        <div>
                            <a href="<?php echo repos('oms'); ?>" target="_blank"><h3>Office Municipal des Sports</h3></a>
                            <p>Plateforme web et système d’inventaire pour concessionnaires de voitures de sport.</p>
                        </div>
                    </div>
                    <div class="other-projet">
                        <img src="<?php echo skill('java'); ?>" alt="java"/>
                        <div>
                            <a href="<?php echo repos('java-books'); ?>" target="_blank"><h3>Java-Books</h3></a>
                            <p>Mon premier projet Java : un gestionnaire de bibliothèque en CLI.</p>
                        </div>
                    </div>
                    <div class="other-projet">
                        <img src="<?php echo skill('rust'); ?>" alt="rust"/>
                        <div>
                            <a href="<?php echo repos('rust-calc'); ?>" target="_blank"><h3>Rust-Calc</h3></a>
                            <p>Mon premier projet Rust : une calculatrice en CLI.</p>
                        </div>
                    </div>
                    <div class="other-projet">
                        <img src="<?php echo skill('bash'); ?>" alt="shell"/>
                        <div>
                            <a href="<?php echo repos('scripts-shell'); ?>" target="_blank"><h3>Scripts-Shell</h3></a>
                            <p>Scripts shell pour la maintenance et l’administration Linux.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php require_once '../includes/components/footer.inc.php'; ?>
    </body>
</html>
