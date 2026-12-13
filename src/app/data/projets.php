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
        'portfolio' => '',
        'scripts-shell' => '',
        'cuppersAutomotive' => '',
        'oms' => 'assets/images/projets/oms.png',
        'bento' => 'assets/images/projets/bento.png',
        'java-books' => '',
        'rust-calc' => '',
    ];
    
    return $images[$name] ?? '';
}
