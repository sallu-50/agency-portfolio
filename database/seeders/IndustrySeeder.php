<?php

namespace Database\Seeders;

use App\Models\Industry;
use Illuminate\Database\Seeder;

class IndustrySeeder extends Seeder
{
    public function run(): void
    {
        $industries = [
            [
                'name' => 'Automotive & Autonomous Driving',
                'slug' => 'automotive',
                'icon' => 'truck',
                'badge_color' => 'blue',
                'short_description' => 'Support intelligent transportation systems with accurately annotated visual and spatial datasets.',
                'what_we_label' => [
                    'Our solutions include vehicle detection, pedestrian labeling, traffic object classification, LiDAR annotation and 3D point cloud segmentation.',
                ],
                'tags' => [
                    'LiDAR Annotation',
                    'Video Annotation',
                    'Image Annotation',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Healthcare & Medical AI',
                'slug' => 'healthcare',
                'icon' => 'activity',
                'badge_color' => 'blue',
                'short_description' => 'Support healthcare AI development with structured medical image annotation and labeling workflows.',
                'what_we_label' => [
                    'Our capabilities include medical image segmentation, image classification and specialized labeling according to client-defined clinical annotation guidelines.',
                ],
                'tags' => [
                    'Image Segmentation',
                    'Text Annotation',
                    'Data Collection',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Retail & E-commerce',
                'slug' => 'retail',
                'icon' => 'shopping-bag',
                'badge_color' => 'blue',
                'short_description' => 'Help AI systems understand products, shelves and customer-facing retail environments.',
                'what_we_label' => [
                    'Our solutions support product identification, object detection, image classification and visual data labeling.',
                ],
                'tags' => [
                    'Image Annotation',
                    'NLP Annotation',
                    'Data Collection',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Agriculture & Farming',
                'slug' => 'agriculture',
                'icon' => 'sun',
                'badge_color' => 'blue',
                'short_description' => 'Build training datasets for agricultural computer vision and smart farming applications.',
                'what_we_label' => [
                    'Our annotation capabilities include crop identification, weed detection, plant segmentation and agricultural image classification.',
                ],
                'tags' => [
                    'Image Segmentation',
                    'Polygon Annotation',
                    'Video Annotation',
                ],
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Voice AI & Conversational AI',
                'slug' => 'voice-ai',
                'icon' => 'mic',
                'badge_color' => 'blue',
                'short_description' => 'Support speech recognition and conversational AI systems with structured audio and text datasets.',
                'what_we_label' => [
                    'Our services include transcription, speaker diarization, intent classification and NLP annotation.',
                ],
                'tags' => [
                    'Audio Transcription',
                    'NLP Annotation',
                ],
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'LLM & Generative AI',
                'slug' => 'llm',
                'icon' => 'cpu',
                'badge_color' => 'blue',
                'short_description' => 'Improve language model training and evaluation with human-reviewed text datasets.',
                'what_we_label' => [
                    'Our solutions support RLHF, preference ranking, response evaluation and text classification according to project-specific guidelines.',
                ],
                'tags' => [
                    'RLHF',
                    'Text Annotation',
                    'Data Collection',
                ],
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($industries as $industry) {
            Industry::updateOrCreate(
                ['slug' => $industry['slug']],
                $industry
            );
        }

        Industry::whereNotIn('slug', array_column($industries, 'slug'))
            ->update(['is_active' => false]);
    }
}
