<?php

function repos(string $name): string
{
    $repos = [
        'portfolio' => 'https://github.com/wilstan-sanquer/portfolio',
        'scripts-shell' => 'https://github.com/wilstan-sanquer/scripts-shell',
        'cuppersAutomotive' => 'https://github.com/wilstan-sanquer/cuppersAutomotive',
        'oms' => 'https://github.com/wilstan-sanquer/oms',
        'bento' => 'https://github.com/wilstan-sanquer/bento',
        'java-books' => 'https://github.com/wilstan-sanquer/java-books',
        'rust-calc' => 'https://github.com/wilstan-sanquer/rust-calc',
    ];
    
    return $repos[$name] ?? '';
}

function imagesProjets(string $name): string
{
    $images = [
        'portfolio' => 'assets/images/projets/portfolio.png',
        'scripts-shell' => '',
        'cuppersAutomotive' => '',
        'oms' => 'assets/images/projets/oms.png',
        'bento' => 'assets/images/projets/bento.png',
        'java-books' => '',
        'rust-calc' => '',
    ];
    
    return $images[$name] ?? '';
}

function linksProjets(string $name): string
{
    $links = [
        'portfolio' => 'http://wilstan.alwaysdata.net/',
        'cuppersAutomotive' => '',
        'oms' => 'https://ciel.campus-sfls.fr/2627/oms/a1/frontend/index.php',
        'bento' => 'https://wilstan-sanquer.vercel.app/',
    ];
    
    return $links[$name] ?? '';
}