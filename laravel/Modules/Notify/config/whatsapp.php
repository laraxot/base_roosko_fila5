<?php

declare(strict_types=1);

return [
    'default' => 'twilio',

    'drivers' => [
        'twilio' => [
            'account_sid' => null,
            'auth_token' => null,
            'from' => null],
        'vonage' => [
            'api_key' => null,
            'api_secret' => null,
            'from' => null],
        'facebook' => [
            'app_id' => null,
            'app_secret' => null,
            'access_token' => null,
            'phone_number_id' => null],
        '360dialog' => [
            'api_key' => null,
            'phone_number_id' => null],
        // Migrato da iTER7 (gestionale_commesse) con permesso autore:
        // YCloud e' un BSP Meta, canale dentro Notify. Valori veri
        // solo da notify-env dell'ospite, mai in repo.
        'ycloud' => [
            'api_key' => null,
            'webhook_secret' => null,
            'base_url' => 'https://api.ycloud.com/v2',
            'from' => null]],

    // Webhook in ingresso (inbox unificata WhatsApp/Email).
    // verify_token: handshake Meta hub.challenge. Secret firma:
    // drivers.facebook.app_secret (Meta) e
    // drivers.ycloud.webhook_secret (YCloud), fail-closed.
    'inbound' => [
        'enabled' => true,
        'verify_token' => null],

    // Come in config/sms.php: nessuna Action WhatsApp legge questa chiave (#800).
    'debug' => false,
    'queue' => 'default',
    'timeout' => 30,
    'from' => null,
    'retry' => [
        'attempts' => 3,
        'delay' => 60],
    'rate_limit' => [
        'enabled' => true,
        'max_attempts' => 60,
        'decay_minutes' => 1]];
