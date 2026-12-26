<?php

declare(strict_types=1);
use Mockery\CompositeExpectation;
use Mockery\Expectation;

/*
 * Copia storica: la versione caricata davvero è in tests/Support/helpers.php (autoload composer).
 */

/**
 * Mockery 1.6 returns a CompositeExpectation from shouldReceive()/allows(), which forwards
 * once()/with()/andReturn() via __call and so is opaque to PHPStan. The composite holds no
 * public accessor, so its single Expectation is read once here to keep chained calls typed.
 */
if (! function_exists('mockeryExpect')) {
    function mockeryExpect(object $expectation): Expectation
    {
        if ($expectation instanceof CompositeExpectation) {
            $expectations = (fn (): array => $this->_expectations)->call($expectation);
            \assert(count($expectations) === 1, 'mockeryExpect() supports a single expected method');
            $expectation = reset($expectations);
        }

        \assert($expectation instanceof Expectation);

        return $expectation;
    }
}
