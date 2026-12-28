<?php

namespace Database\Seeders;

use App\Models\QualityPillar;
use Illuminate\Database\Seeder;

class QualityPillarSeeder extends Seeder
{
    public function run(): void
    {
        // Keep home pillars cleanly aligned with the homepage specification
        QualityPillar::where('target_page', 'home')->delete();

        $pillars = [
            // Home Page Pillars (7 Pillars)
            [
                'title' => 'Human-Verified Data Annotation',
                'description' => 'We believe quality data requires human expertise. Our annotation workflow combines trained annotators and human review to help identify inconsistencies, improve labeling quality and maintain annotation standards.',
                'icon' => 'check-circle',
                'target_page' => 'home',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => '99.8% Precision Quality SLA',
                'description' => 'Quality is central to every annotation project. Our stated 99.8% precision quality SLA reflects our commitment to maintaining high annotation standards through structured guidelines, validation and quality assurance.',
                'icon' => 'award',
                'target_page' => 'home',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => '24-Hour Pilot Turnaround',
                'description' => 'You shouldn\'t have to wait weeks to evaluate a data annotation partner. Our 24-hour pilot turnaround helps eligible projects move quickly from initial requirements to sample annotation and evaluation.',
                'icon' => 'clock',
                'target_page' => 'home',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Multi-Stage Quality Assurance',
                'description' => 'Our quality assurance workflow includes annotator-level quality checks, peer review and annotation validation, senior QA verification, and final quality review before delivery.',
                'icon' => 'sliders',
                'target_page' => 'home',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Dedicated & Scalable Annotation Teams',
                'description' => 'We provide dedicated annotation teams supported by experienced team leads and senior QA professionals—scaling from hundreds of files to millions of annotations around your requirements.',
                'icon' => 'users',
                'target_page' => 'home',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Enterprise Data Security & Confidentiality',
                'description' => 'Non-disclosure agreements (NDAs), encrypted data transfers, role-based access control, client IP ownership, zero public model training, and private VPN workflows where required.',
                'icon' => 'shield',
                'target_page' => 'home',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'title' => 'Free QA Rework',
                'description' => 'Our commitment doesn\'t end when the annotated data is delivered. If agreed accuracy targets are missed, we provide corrective QA rework at no additional cost under the applicable project agreement.',
                'icon' => 'refresh-cw',
                'target_page' => 'home',
                'sort_order' => 7,
                'is_active' => true,
            ],

            // About Page Pillars
            [
                'title' => 'Multi-Stage Quality Control',
                'description' => 'Every batch undergoes primary annotation, peer consensus review, and senior QA sign-off against your exact edge-case guidelines.',
                'icon' => 'check-circle',
                'target_page' => 'about',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Pilot First, Then Scale',
                'description' => 'We deliver a labeled pilot sample within 24 hours so you can audit our precision on gold-standard examples before committing.',
                'icon' => 'trending-up',
                'target_page' => 'about',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Dedicated Domain Pods',
                'description' => 'Scale from hundreds of validation frames to millions of production annotations with calibrated teams trained specifically on your ontology.',
                'icon' => 'users',
                'target_page' => 'about',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Enterprise Data Isolation',
                'description' => 'Bilateral NDA signed upfront, encrypted transfers, strict role-based access control, and optional work directly inside your private VPN.',
                'icon' => 'lock',
                'target_page' => 'about',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Seamless Tooling Integration',
                'description' => 'We operate natively in CVAT, Label Studio, Labelbox, V7, SuperAnnotate, Prodigy, Doccano, or your proprietary annotation pipeline.',
                'icon' => 'sliders',
                'target_page' => 'about',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Direct Technical Communication',
                'description' => 'Work directly with a dedicated project manager via Slack, Teams, or email—with responses within 24 hours and free QA rework if targets miss.',
                'icon' => 'message-square',
                'target_page' => 'about',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($pillars as $pillar) {
            QualityPillar::updateOrCreate(
                [
                    'title' => $pillar['title'],
                    'target_page' => $pillar['target_page'],
                ],
                $pillar
            );
        }
    }
}
