<?php

declare(strict_types=1);

/*
 * Bootstrap Pest — modulo Cms.
 *
 * Pest legge solo `laravel/tests/Pest.php`: questo file NON viene caricato quando la suite
 * gira dalla root. Per questo:
 * - ogni file di test dichiara `uses(TestCase::class)` (il binding con ->in() qui non arriverebbe mai);
 * - gli helper globali (cmsGet, cmsSkipTest, …) stanno in PestHelpers.php, caricato da
 *   composer (autoload-dev.files) con guardia function_exists.
 *
 * Resta per i runner lanciati dentro il modulo: include gli helper e non dichiara binding,
 * altrimenti Pest segnalerebbe il TestCase usato due volte.
 */
require_once __DIR__.'/PestHelpers.php';

/*
 * |--------------------------------------------------------------------------
 * | Expectations
 * |--------------------------------------------------------------------------
 * |
 * | Qui puoi definire aspettative globali per il modulo Cms.
 * | Quando definisci here expectation globali, saranno disponibili
 * | in tutti i test del modulo.
 * |
 */

// expect()->extend('toBeValidHtml', function () {
//     return $this->toContain('<html');
// });

/*
 * |--------------------------------------------------------------------------
 * | Functions
 * |--------------------------------------------------------------------------
 * |
 * | Qui puoi definire funzioni helper globali per i test del modulo.
 * | Queste funzioni saranno disponibili in tutti i test.
 * |
 */

// function createTestUser() {
//     return User::factory()->create();
// }
