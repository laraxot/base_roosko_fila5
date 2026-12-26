<?php

declare(strict_types=1);

/*
 * Configurazione unica di PHPInsights per il progetto (strumento standalone: tools/phpinsights.sh).
 *
 * Gli insight tolti qui sotto contraddicono una regola già decisa altrove nel progetto, oppure danno
 * falsi positivi misurati: ognuno ha il suo perché. Tutto il resto del preset `laravel` resta attivo.
 * Le soglie minime per modulo stanno nella CI (.github/workflows/tests.yml, job phpinsights) e sono i
 * punteggi misurati: un punteggio può solo salire. Rapporto: Modules/Roosko/docs/audit/phpmd-phpinsights.md
 */

use NunoMaduro\PhpInsights\Domain\Insights\ForbiddenDefineFunctions;
use NunoMaduro\PhpInsights\Domain\Insights\ForbiddenNormalClasses;
use NunoMaduro\PhpInsights\Domain\Insights\ForbiddenSecurityIssues;
use NunoMaduro\PhpInsights\Domain\Insights\ForbiddenTraits;
use PHP_CodeSniffer\Standards\Generic\Sniffs\Files\LineLengthSniff;
use PHP_CodeSniffer\Standards\PEAR\Sniffs\WhiteSpace\ScopeClosingBraceSniff;
use PHP_CodeSniffer\Standards\PSR12\Sniffs\Classes\ClassInstantiationSniff;
use PhpCsFixer\Fixer\Basic\BracesFixer;
use PhpCsFixer\Fixer\ClassNotation\OrderedClassElementsFixer;
use PhpCsFixer\Fixer\Import\OrderedImportsFixer;
use PhpCsFixer\Fixer\Operator\NewWithBracesFixer;
use SlevomatCodingStandard\Sniffs\Classes\ForbiddenPublicPropertySniff;
use SlevomatCodingStandard\Sniffs\Classes\SuperfluousExceptionNamingSniff;
use SlevomatCodingStandard\Sniffs\Namespaces\AlphabeticallySortedUsesSniff;
use SlevomatCodingStandard\Sniffs\TypeHints\ParameterTypeHintSniff;
use SlevomatCodingStandard\Sniffs\TypeHints\PropertyTypeHintSniff;
use SlevomatCodingStandard\Sniffs\TypeHints\ReturnTypeHintSniff;

return [
    'preset' => 'laravel',
    'ide' => null,
    'exclude' => [
        'vendor',
        'node_modules',
        'storage',
        'bootstrap',
        'database',
        'config',
        'routes',
        'tests',
    ],
    'add' => [],
    'remove' => [
        // Il controllo di sicurezza interroga un servizio esterno sulle dipendenze di composer.lock:
        // non riguarda il codice analizzato e renderebbe il gate dipendente dalla rete.
        ForbiddenSecurityIssues::class,

        // Architettura Laraxot: le classi estendono le basi XotBase* e i progetti estendono le classi
        // dei moduli; modelli, risorse e pagine Filament nascono per essere estesi. `final` non è la regola.
        ForbiddenNormalClasses::class,
        // I trait `Concerns` sono il meccanismo di riuso dei moduli (policy, azioni, modelli) e di Laravel/Filament.
        ForbiddenTraits::class,
        // Convenzione PHP/Laravel: le eccezioni si chiamano `*Exception`.
        SuperfluousExceptionNamingSniff::class,
        // Livewire e Filament tengono lo stato della pagina in proprietà pubbliche; i DTO spatie/laravel-data
        // espongono proprietà `public readonly`. Il framework le richiede.
        ForbiddenPublicPropertySniff::class,
        // Falso positivo: il collector (phploc) conta i metodi degli enum come funzioni globali; nel codice
        // dei moduli non ci sono define() né helper globali.
        ForbiddenDefineFunctions::class,

        // Lo stile lo decide Pint (laravel/pint.json, preset laravel): `new Foo` senza parentesi
        // (new_with_braces false), corpo vuoto `) {}` (single_line_empty_body), ordine di import e membri
        // di Pint. Questi insight chiedono il contrario e due strumenti in disaccordo non sono un controllo.
        NewWithBracesFixer::class,
        ClassInstantiationSniff::class,
        BracesFixer::class,
        ScopeClosingBraceSniff::class,
        OrderedImportsFixer::class,
        AlphabeticallySortedUsesSniff::class,
        OrderedClassElementsFixer::class,

        // I tipi li verifica PHPStan a livello max, che segue anche i phpdoc ereditati. Questi sniff non
        // li seguono (chiedono @return su override già documentati dal genitore) e chiedono tipi nativi
        // su proprietà ereditate da Laravel non tipate ($fillable, $signature), che PHP rifiuterebbe.
        ReturnTypeHintSniff::class,
        PropertyTypeHintSniff::class,
        ParameterTypeHintSniff::class,
    ],
    'config' => [
        LineLengthSniff::class => [
            'lineLimit' => 120,
            'absoluteLineLimit' => 200,
        ],
    ],
    // Nessuna soglia qui: le minime per modulo le passa la CI (--min-*), misurate. In locale passale
    // sempre, perché senza soglie PHPInsights esce 0 anche con punteggi bassi.
    'requirements' => [],
    'threads' => null,
];
