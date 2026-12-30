<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\Page;
use App\Models\PrivateTransfer;
use App\Models\Region;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\VisaService;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('tours.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('destinations.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('visa.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('uae-visa.index'), 'priority' => '0.85', 'changefreq' => 'weekly'],
            ['loc' => route('transfers.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('flights.index'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('medical.index'), 'priority' => '0.85', 'changefreq' => 'weekly'],
            ['loc' => route('blog.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('gallery'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('about'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('contact'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ]);

        foreach (Tour::published()->get(['slug', 'updated_at']) as $t) {
            $urls->push(['loc' => route('tours.show', $t->slug), 'lastmod' => $t->updated_at?->toAtomString(), 'priority' => '0.85']);
        }
        foreach (TourCategory::active()->get(['slug', 'updated_at']) as $c) {
            $urls->push(['loc' => route('experiences.show', $c->slug), 'lastmod' => $c->updated_at?->toAtomString(), 'priority' => '0.8']);
        }
        foreach (Region::published()->get(['slug', 'updated_at']) as $r) {
            $urls->push(['loc' => route('regions.show', $r->slug), 'lastmod' => $r->updated_at?->toAtomString(), 'priority' => '0.75']);
        }
        foreach (Destination::published()->get(['slug', 'updated_at']) as $d) {
            $urls->push(['loc' => route('destinations.show', $d->slug), 'lastmod' => $d->updated_at?->toAtomString(), 'priority' => '0.85']);
        }
        foreach (VisaService::published()->get(['slug', 'updated_at']) as $v) {
            $urls->push(['loc' => route('visa.show', $v->slug), 'lastmod' => $v->updated_at?->toAtomString(), 'priority' => '0.8']);
        }
        foreach (PrivateTransfer::published()->get(['slug', 'updated_at']) as $tr) {
            $urls->push(['loc' => route('transfers.show', $tr->slug), 'lastmod' => $tr->updated_at?->toAtomString(), 'priority' => '0.7']);
        }
        foreach (BlogPost::published()->get(['slug', 'updated_at']) as $p) {
            $urls->push(['loc' => route('blog.show', $p->slug), 'lastmod' => $p->updated_at?->toAtomString(), 'priority' => '0.75']);
        }
        foreach (array_keys(config('borderless.legal_pages', [])) as $slug) {
            $page = Page::query()->where('slug', $slug)->first();
            if (! $page || $page->is_published) {
                $urls->push(['loc' => route('legal.'.$slug), 'priority' => '0.4']);
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= '  <url>'."\n";
            $xml .= '    <loc>'.htmlspecialchars($u['loc'], ENT_XML1).'</loc>'."\n";
            if (! empty($u['lastmod'])) {
                $xml .= '    <lastmod>'.$u['lastmod'].'</lastmod>'."\n";
            }
            if (! empty($u['changefreq'])) {
                $xml .= '    <changefreq>'.$u['changefreq'].'</changefreq>'."\n";
            }
            if (! empty($u['priority'])) {
                $xml .= '    <priority>'.$u['priority'].'</priority>'."\n";
            }
            $xml .= '  </url>'."\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $allow = (string) setting('seo_allow_indexing', '1') === '1';
        $lines = [
            'User-agent: *',
            $allow ? 'Allow: /' : 'Disallow: /',
            'Disallow: /admin',
            'Disallow: /admin/*',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}

