<?php

function repos(string $name): string
{
    $repos = [
        'scripts-shell' => 'https://github.com/wilstan-sanquer/scripts-shell',
        'cuppersAutomotive' => 'https://github.com/wilstan-sanquer/cuppersAutomotive',
        'portfolio' => 'https://github.com/wilstan-sanquer/portfolio',
    ];
    
    return $repos[$name] ?? '';
}

