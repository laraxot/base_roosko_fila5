<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Seo;

use Illuminate\Http\Response;
use Spatie\QueueableAction\QueueableAction;

/**
 * /.well-known/security.txt (RFC 9116).
 *
 * Il contatto non si inventa: arriva da SECURITY_TXT_CONTACT (config app.security_contact).
 * Senza contatto configurato il file resta servito con gli altri campi e il residuo e'
 * dichiarato: impostare SECURITY_TXT_CONTACT per la conformita' RFC 9116 completa.
 */
final class GetSecurityTxtAction
{
    use QueueableAction;

    public function execute(): Response
    {
        $lines = [];

        $contact = config('app.security_contact');
        if (is_string($contact) && $contact !== '') {
            $lines[] = 'Contact: '.$contact;
        }

        $lines[] = 'Expires: '.now()->addYear()->utc()->format('Y-m-d\TH:i:s\Z');
        $lines[] = 'Preferred-Languages: it, en';
        $lines[] = 'Canonical: '.url('/.well-known/security.txt');

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
