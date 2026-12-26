<?php

declare(strict_types=1);

use Modules\Lang\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\glob;
use function Safe\putenv;

uses(TestCase::class);

/*
 * #1284 (VIV-NT, «chiavi di traduzione spazzatura»): AutoLabelAction ricava la chiave dalla classe che chiama, quindi le
 * voci del menu utente (profile, billing, register, logout) venivano cercate nel namespace della pagina aperta; in locale
 * SaveTransAction le scriveva con il nome come valore. 171 file del repository ne contenevano, tutte inerti
 * (un valore uguale al nome non viene applicato) e tutte da rileggere a ogni diff.
 *
 * Il controllo legge i file di lingua veri: una voce di quel tipo che torna vuol dire che qualcuno ha riacceso la scrittura
 * automatica e ha committato il risultato.
 */

/**
 * @return list<string> voci `file:actions.nome` il cui valore e' solo il nome ripetuto (label/icon/tooltip)
 */
function autoWrittenUserMenuEntries(): array
{
    $files = array_merge(
        glob(base_path('Modules/*/lang/*/*.php')),
        glob(base_path('Modules/*/lang/*/.php')),
        glob(base_path('lang/*/*.php')),
    );

    $found = [];
    foreach ($files as $file) {
        try {
            $content = require $file;
        } catch (Throwable) {
            // File composti (merge_translation_files) o rotti: le loro parti sono lette a parte.
            continue;
        }
        if (! is_array($content) || ! isset($content['actions']) || ! is_array($content['actions'])) {
            continue;
        }
        foreach (['billing', 'profile', 'register', 'logout'] as $name) {
            $entry = $content['actions'][$name] ?? null;
            if (! is_array($entry) || $entry === []) {
                continue;
            }
            $onlyName = true;
            foreach ($entry as $key => $value) {
                if (! in_array($key, ['label', 'icon', 'tooltip'], true) || $value !== $name) {
                    $onlyName = false;
                }
            }
            if ($onlyName) {
                $found[] = str_replace(base_path().'/', '', $file).':actions.'.$name;
            }
        }
    }

    return $found;
}

it('has no user-menu action keys written automatically in the language files', function (): void {
    Assert::assertSame([], autoWrittenUserMenuEntries());
})->group('LANG-SAVETRANS-INV-11');

it('keeps the automatic writing switched off in the shipped configuration', function (): void {
    $previous = $_ENV['LANG_SAVE_MISSING_TRANSLATIONS'] ?? null;
    unset($_ENV['LANG_SAVE_MISSING_TRANSLATIONS'], $_SERVER['LANG_SAVE_MISSING_TRANSLATIONS']);
    putenv('LANG_SAVE_MISSING_TRANSLATIONS');

    try {
        /** @var array<string, mixed> $config */
        $config = require config_path('lang.php');
    } finally {
        if ($previous !== null) {
            $_ENV['LANG_SAVE_MISSING_TRANSLATIONS'] = $previous;
        }
    }

    Assert::assertFalse($config['save_missing_translations']);
})->group('LANG-SAVETRANS-INV-1');
