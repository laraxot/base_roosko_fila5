<?php

declare(strict_types=1);

use Modules\Activity\Actions\Log\MaskLogPiiAction;
use Modules\Activity\Tests\TestCase;

uses(TestCase::class);

/*
 * Dati sintetici di esempio, nessun log reale (#49, secondo giro).
 */

it('masks email, phone, codice fiscale, iban, card, ip and secrets', function (): void {
    $action = new MaskLogPiiAction;
    $masked = $action->execute(implode("\n", [
        'contatto mario.rossi@example.com tel +39 333 1234567 cell 333 123 4567 fisso 06 12345678',
        'cf RSSMRA80A01H501U iban IT60X0542811101000000123456 carta 4111 1111 1111 1111 ip 192.168.10.25',
        'password=hunter2 token: abc123secret api_key="xyz-987" Authorization: Bearer aaa.bbb.ccc',
        '{"email":"a@example.org","phone":"3331234567","password":"jsonsecret"}',
    ]));

    foreach (['mario.rossi@example.com', '333 1234567', '3331234567', '06 12345678', 'RSSMRA80A01H501U',
        'IT60X0542811101000000123456', '4111 1111 1111 1111', '192.168.10.25', 'hunter2', 'abc123secret',
        'xyz-987', 'aaa.bbb.ccc', 'jsonsecret'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
    expect($masked)->toContain('[masked-email]')
        ->toContain('[masked-phone]')
        ->toContain('[masked-cf]')
        ->toContain('[masked-iban]')
        ->toContain('[masked-card]')
        ->toContain('[masked-ip]')
        ->toContain('password=[masked]');
});

it('keeps timestamps, levels and stack traces readable', function (): void {
    $line = '[2026-09-20 10:05:00] production.ERROR: SMTP non raggiungibile #0 /var/www/vendor/symfony/mailer/Transport.php(12): connect() survey 252';

    expect((new MaskLogPiiAction)->execute($line))->toBe($line);
});

it('is fail-closed: only an explicit false disables masking', function (): void {
    $action = new MaskLogPiiAction;

    foreach ([true, 1, null, 'true', 'yes', 'refuso', '', [], 'on'] as $value) {
        config(['activity.log_viewer.mask_pii' => $value]);
        expect($action->isEnabled())->toBeTrue()
            ->and($action->execute('a@example.com'))->not->toContain('a@example.com');
    }

    foreach ([false, 0, 'false', '0', 'no', 'off', ' FALSE '] as $value) {
        config(['activity.log_viewer.mask_pii' => $value]);
        expect($action->isEnabled())->toBeFalse()
            ->and($action->execute('a@example.com'))->toBe('a@example.com');
    }
});

it('masks by default when the config key is missing', function (): void {
    config(['activity.log_viewer' => []]);

    expect((new MaskLogPiiAction)->isEnabled())->toBeTrue();
});

it('masks adversarial variants: compound keys, Basic auth, quoted secrets with spaces', function (): void {
    $action = new MaskLogPiiAction;
    $masked = $action->execute(implode("\n", [
        'access_token=fake-access-111 refresh_token: fake-refresh-222 client_secret=fake-client-333',
        'private_key=fake-private-444 password_confirmation=fake-confirm-555 auth_token=fake-auth-666',
        'x-api-key: fake-xkey-777 api_secret=fake-apisecret-888 session_id=fake-session-999',
        'Authorization: Basic ZmFrZS11c2VyOmZha2UtcGFzcw==',
        'Authorization: Digest username="fakeadmin", response="fake-digest-response"',
        'Cookie: laravel_session=fake-cookie-value; theme=dark',
        '{"password": "correct horse battery staple", "token": "two words here"}',
        'url https://fakeadmin:fake-url-pass@example.com/path?next=/home',
    ]));

    foreach (['fake-access-111', 'fake-refresh-222', 'fake-client-333', 'fake-private-444',
        'fake-confirm-555', 'fake-auth-666', 'fake-xkey-777', 'fake-apisecret-888', 'fake-session-999',
        'ZmFrZS11c2VyOmZha2UtcGFzcw==', 'fake-digest-response', 'fake-cookie-value',
        'correct horse battery staple', 'horse battery', 'two words here', 'words here',
        'fake-url-pass'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
});

it('masks adversarial PII formats: lowercase iban, continuous card, ipv6, jwt, pem, encoded email', function (): void {
    $action = new MaskLogPiiAction;
    $masked = $action->execute(implode("\n", [
        'iban it60x0542811101000000123456 carta 4111111111111111 amex 3782 822463 10005',
        'ip6 2001:db8:85a3:0000:0000:8a2e:0370:7334 link fe80::1a2b:3c4d',
        'jwt eyJhbGciOiJIUzI1NiJ9.eyJzdWIiOiIxMjM0NTY3ODkwIn0.fake-signature-part',
        'contatto mario.rossi%40example.com tel +393331234567 fisso 0612345678 cell (333) 123 4567',
        "-----BEGIN PRIVATE KEY-----\nFAKEKEYMATERIAL0123456789abcdef\n-----END PRIVATE KEY-----",
    ]));

    foreach (['it60x0542811101000000123456', '4111111111111111', '3782 822463 10005',
        '2001:db8:85a3', 'fe80::1a2b', 'eyJhbGciOiJIUzI1NiJ9', 'fake-signature-part',
        'mario.rossi%40example.com', '+393331234567', '0612345678', '(333) 123 4567',
        'FAKEKEYMATERIAL0123456789abcdef'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
});

it('masks adversarial variants quarto giro: auth schemes, known key prefixes, dotted card, dashed iban, otp', function (): void {
    $action = new MaskLogPiiAction;
    $masked = $action->execute(implode("\n", [
        'Authorization: Token fake-token-scheme-1',
        'Authorization: ApiKey fake-apikey-scheme-2',
        'header Basic ZmFrZS11c2VyOmZha2UtcGFzcw== fine',
        'Bearer: fake-bearer-colon-3 fine',
        'chiavi sk-fakeopenai1234567890abcd sk-ant-fakeanthropic1234567890 glpat-fakegitlab1234567890',
        'iban IT60-X054-2811-1010-0000-0123-456 carta 4111.1111.1111.1111',
        'otp=482916 cvv: 987 redis://:fake-redis-pass@localhost:6379/0',
        '-----BEGIN PGP PRIVATE KEY BLOCK-----',
    ]));

    foreach (['fake-token-scheme-1', 'fake-apikey-scheme-2', 'ZmFrZS11c2VyOmZha2UtcGFzcw==',
        'fake-bearer-colon-3', 'sk-fakeopenai1234567890abcd', 'sk-ant-fakeanthropic1234567890',
        'glpat-fakegitlab1234567890', 'IT60-X054', '2811-1010', '4111.1111.1111.1111',
        '482916', 'fake-redis-pass', 'PGP PRIVATE KEY'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
    expect($masked)->not->toContain('cvv: 987');
});

it('masks adversarial variants quinto giro: escaped json, xml, 0039 phone, dotted iban', function (): void {
    $action = new MaskLogPiiAction;
    $masked = $action->execute(implode("\n", [
        'ctx {\"password\": \"fake-escaped-json-1\", \"email\": \"mario.rossi@example.it\"}',
        '<user><password>fake-xml-pass-2</password><access_token>fake-xml-token-3</access_token></user>',
        'db_pass=fake-db-pass-4 pass=fake-pass-5 Bearer:fake-bearer-nospace-6',
        'tel 00393331234567 e 0039 333 1234567 e 0039-333-1234567 e (+39) 333 1234567',
        'tel 333/1234567 e +39/333/1234567',
        'iban IT60.X054.2811.1010.0000.0123.456 cf RSSMRA 80A01 H501U carta 4111_1111_1111_1111',
        'contatto mario.rossi%40example%2Eit',
    ]));

    foreach (['fake-escaped-json-1', 'fake-xml-pass-2', 'fake-xml-token-3', 'fake-db-pass-4',
        'fake-pass-5', 'fake-bearer-nospace-6', '00393331234567', '0039 333 1234567',
        '0039-333-1234567', '(+39) 333 1234567', '333/1234567', '+39/333/1234567',
        'IT60.X054', '2811.1010', 'RSSMRA 80A01 H501U', '4111_1111_1111_1111',
        'mario.rossi%40example%2Eit'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
});

it('masks adversarial variants sesto giro: cookie json, cdata, bearer tilde, chiavi camel', function (): void {
    $action = new MaskLogPiiAction;
    $masked = $action->execute(implode("\n", [
        '{"cookie": "session=fake-json-cookie-1; theme=dark", "ok": true}',
        'ctx {\\"set-cookie\\": \\"session=fake-escaped-cookie-2\\"}',
        '<user><password><![CDATA[fake-cdata-pass-3]]></password></user>',
        'Bearer fake-bearer~tilde-4 fine',
        'secretKey=fake-secretkey-5 masterPassword=fake-master-6 session=fake-session-7 pin=918273',
        'url https://example.com/f?X-Amz-Signature=fake-signature-8&expires=1',
        'webhook https://hooks.slack.com/services/T00000000/B00000000/fake-webhook-9',
        'password&#61;fake-entity-10 password%3Dfake-urlencoded-11',
    ]));

    foreach (['fake-json-cookie-1', 'fake-escaped-cookie-2', 'fake-cdata-pass-3',
        'fake-bearer~tilde-4', 'tilde-4', 'fake-secretkey-5', 'fake-master-6',
        'fake-session-7', '918273', 'fake-signature-8', 'fake-webhook-9',
        'fake-entity-10', 'fake-urlencoded-11'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
});
