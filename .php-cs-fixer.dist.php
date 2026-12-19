<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return new Config()
    // PHP CS Fixer 3.95 supports syntax only through PHP 8.5.
    ->setUnsupportedPhpVersionAllowed(str_starts_with(PHP_VERSION, '8.6.'))
    ->setRiskyAllowed(true)
    ->setRules([
        'array_syntax' => [
            'syntax' => 'short',
        ],
        'no_unused_imports' => true,
        'no_useless_else' => true,
        'no_useless_return' => true,
        'strict_comparison' => true,
        'strict_param' => true,
    ])
    ->setFinder(
        Finder::create()
            ->exclude('vendor')
            ->exclude('tests')
            ->exclude('var')
            ->in(__DIR__),
    );
