<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Seo;

use Illuminate\Http\Response;
use Spatie\QueueableAction\QueueableAction;

/**
 * sitemap.xml dinamica con il dominio reale della richiesta (mai un dominio inventato).
 *
 * Finche' la root resta l'ingresso dell'applicazione interna (decisione Marco pendente:
 * vetrina pubblica /it oppure app interna), l'unico URL canonico pubblico e' la root:
 * nessuna pagina riservata o scaffold finisce in sitemap.
 */
final class GetSitemapXmlAction
{
    use QueueableAction;

    public function execute(): Response
    {
        $loc = htmlspecialchars(url('/'), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n"
            .'  <url><loc>'.$loc.'</loc></url>'."\n"
            .'</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
