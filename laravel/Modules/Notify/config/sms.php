<?php

declare(strict_types=1);

return [
    'default' => 'smsfactor',

    'drivers' => [
        'smsfactor' => [
            'token' => null,
            'base_url' => 'https://api.smsfactor.com']],

    // Chiave di configurazione senza lettori: nessuna Action SMS la consulta piu'. Era copiata in
    // una proprieta' `$debug` che nessun ramo leggeva (`grep 'this->debug' app/` -> 0), quindi il
    // flag non aveva effetto e la proprieta' e' stata rimossa (#800). La chiave resta per non
    // rompere gli .env esistenti: chi vuole una modalita' simulazione deve prima implementarla.
    'debug' => false,
    'queue' => 'default',
    'retry' => [
        'attempts' => 3,
        'delay' => 60],
    'rate_limit' => [
        'enabled' => true,
        'max_attempts' => 60,
        'decay_minutes' => 1],
    'circuit_breaker' => [
        'enabled' => true,
        'threshold' => 5,
        'timeout' => 60],
    'timeout' => 30,
    'logging' => [
        'enabled' => true,
        'channel' => 'stack'],
    'validation' => [
        'enabled' => true,
        'pattern' => '/^\+[1-9]\d{1,14}$/']];
