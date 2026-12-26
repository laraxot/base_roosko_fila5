<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Seo;

use Illuminate\Http\Response;
use Spatie\QueueableAction\QueueableAction;

/**
 * robots.txt dinamico: le aree riservate non si indicizzano, allineato a
 * Modules\Cms\Actions\Head\GetRobotsPolicyAction::HIDDEN_SEGMENTS.
 */
final class GetRobotsTxtAction
{
    use QueueableAction;

    public function execute(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin/',
            'Disallow: /api/',
        ];

        foreach (['area-personale', 'auth', 'coming-soon', 'dashboard', 'notifications', 'preview-content', 'profile'] as $segment) {
            $lines[] = 'Disallow: /*/'.$segment.'/';
        }

        $lines[] = 'Allow: /';
        $lines[] = 'Sitemap: '.url('/sitemap.xml');

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
