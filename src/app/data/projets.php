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

