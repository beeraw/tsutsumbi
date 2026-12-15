<?php

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude('var')
    ->exclude('vendor')
    ->notPath([
        'config/bundles.php',
        'config/reference.php',
    ])
;

return (new PhpCsFixer\Config())
    ->setRules([
        '@Symfony' => true,
        '@PHP83Migration' => true,
        'declare_strict_types' => true,
        'global_namespace_import' => [
            'import_classes' => true,
            'import_constants' => true,
            'import_functions' => true,
        ],
        'ordered_class_elements' => true,
        'no_superfluous_phpdoc_tags' => ['allow_mixed' => true],
        'phpdoc_to_comment' => false,
    ])
    ->setRiskyAllowed(true)
    // shortcut: PHP-CS-Fixer parses syntax up to PHP 8.5 only and the code uses no 8.6 syntax yet; drop once it supports 8.6.
    ->setUnsupportedPhpVersionAllowed(true)
    ->setFinder($finder)
;
