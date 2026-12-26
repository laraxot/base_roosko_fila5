<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\preg_match;

/*
 * Chi estende XotBasePage / XotBaseResourcePage / XotBaseField non dichiara `$view`: la base la calcola dal nome della classe
 * (`{modulo}::filament.pages.{classe-kebab}` o per namespace con GetViewByClassAction). Dichiararla duplica
 * un'informazione e scavalca la convenzione. Test sorgente, nessun bootstrap.
 *
 * Cricchetto: le dichiarazioni legacy (view in percorsi non convenzionali) possono solo diminuire.
 * Quando ne sistemi una (sposti la view nel percorso convenzionale e togli `$view`) abbassa il numero.
 *
 * @see Modules/Xot/docs/adr/0050-view-per-convenzione-mai-dichiarata.md
 */

/**
 * @return list<string>
 */
function xotBaseSubclassesDeclaringView(): array
{
    $root = dirname(__DIR__, 5);
    $finder = Finder::create()->files()->in($root.'/Modules/*/app')->name('*.php')
        ->contains('/extends (XotBasePage|XotBaseResourcePage|XotBaseField)\b/');

    // `contains()` ripetuto e' in OR: la seconda condizione si controlla qui.
    $found = [];
    foreach ($finder as $file) {
        if (preg_match('/(protected|public) (static )?string \$view\s*=/', $file->getContents()) === 1) {
            $found[] = substr($file->getPathname(), strlen($root) + 1);
        }
    }

    return $found;
}

it('le sottoclassi di XotBasePage/XotBaseField non aggiungono dichiarazioni di $view', function (): void {
    $found = xotBaseSubclassesDeclaringView();

    // Dichiarazioni legacy al 2026-12-09 (Trade azzerato: blade spostati nel percorso convenzionale e
    // XotBasePage::getView risale la gerarchia; restano Cms/Notify/UI/Xot fuori convenzione, da migrare
    // spostando i blade, una alla volta): abbassare quando se ne sistema una, mai alzare.
    $legacyMax = 15;

    expect(count($found))->toBeLessThanOrEqual($legacyMax, implode("\n", $found));
});

it('la pagina base di compilazione Ptv usa la view per convenzione', function (): void {
    expect(xotBaseSubclassesDeclaringView())
        ->not->toContain('Modules/Ptv/app/Filament/Resources/SchedaResource/Pages/BaseCompilaRatingsScheda.php');
});
