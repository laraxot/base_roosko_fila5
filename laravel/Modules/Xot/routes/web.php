<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Xot\Actions\Seo\GetRobotsTxtAction;
use Modules\Xot\Actions\Seo\GetSecurityTxtAction;
use Modules\Xot\Actions\Seo\GetSitemapXmlAction;

// File pubblici SEO/sicurezza (finding front office 2026-12-24, fo-fix-alta):
// prima robots.txt, sitemap.xml e security.txt rispondevano 404.
Route::get('/robots.txt', [GetRobotsTxtAction::class, 'execute'])->name('robots_txt');
Route::get('/sitemap.xml', [GetSitemapXmlAction::class, 'execute'])->name('sitemap_xml');
Route::get('/.well-known/security.txt', [GetSecurityTxtAction::class, 'execute'])->name('security_txt');
