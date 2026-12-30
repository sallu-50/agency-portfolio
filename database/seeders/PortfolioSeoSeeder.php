<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class PortfolioSeoSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'portfolio_meta_title' => [
                'value' => 'AI Data Annotation Case Studies & Portfolio | Marveit AI',
                'label' => 'Portfolio SEO Title',
            ],
            'portfolio_meta_description' => [
                'value' => 'Explore AI data annotation case studies in computer vision, LiDAR, medical imaging, NLP, audio and data collection. See Marveit AI projects.',
                'label' => 'Portfolio Meta Description',
            ],
            'portfolio_canonical_url' => [
                'value' => 'https://marveit.com/portfolio',
                'label' => 'Portfolio Canonical URL',
            ],
            'portfolio_meta_keywords' => [
                'value' => 'AI Data Annotation Case Studies, Data Annotation Case Studies, AI Data Annotation Portfolio, Data Labeling Projects, Computer Vision Case Studies, Image Annotation Projects, LiDAR Annotation Projects, NLP Annotation Case Studies, Audio Annotation Projects, AI Training Data Projects, Data Collection Case Studies',
                'label' => 'Portfolio SEO Keywords',
            ],
        ];

        foreach ($settings as $key => $item) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $item['value'],
                    'group' => 'seo',
                    'label' => $item['label'],
                    'type' => 'textarea',
                ]
            );
        }

        SiteSetting::clearMemoryCache();
    }
}
