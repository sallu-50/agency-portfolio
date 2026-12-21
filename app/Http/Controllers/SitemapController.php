<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\PortfolioItem;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $staticUrls = [
            ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('services.index'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('industries'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('portfolio'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('free-trial'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('team'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('resources.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('careers'), 'changefreq' => 'weekly', 'priority' => '0.6'],
            ['loc' => route('contact'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('privacy-policy'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => route('terms-of-service'), 'changefreq' => 'yearly', 'priority' => '0.3'],
        ];

        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $projects = PortfolioItem::where('is_active', true)->orderBy('sort_order')->get();
        $articles = Article::published()->orderByDesc('published_at')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($staticUrls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e($item['loc'])."</loc>\n";
            $xml .= '    <changefreq>'.$item['changefreq']."</changefreq>\n";
            $xml .= '    <priority>'.$item['priority']."</priority>\n";
            $xml .= "  </url>\n";
        }

        foreach ($services as $service) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e(route('services.show', $service->slug))."</loc>\n";
            if ($service->updated_at) {
                $xml .= '    <lastmod>'.$service->updated_at->toAtomString()."</lastmod>\n";
            }
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.9</priority>\n";
            $xml .= "  </url>\n";
        }

        foreach ($projects as $project) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e(route('portfolio.show', $project->slug))."</loc>\n";
            if ($project->updated_at) {
                $xml .= '    <lastmod>'.$project->updated_at->toAtomString()."</lastmod>\n";
            }
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.7</priority>\n";
            $xml .= "  </url>\n";
        }

        foreach ($articles as $article) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e(route('resources.show', $article->slug))."</loc>\n";
            $lastmod = $article->updated_at ?? $article->published_at;
            if ($lastmod) {
                $xml .= '    <lastmod>'.$lastmod->toAtomString()."</lastmod>\n";
            }
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.7</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
