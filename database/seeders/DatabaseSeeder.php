<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Services
        $services = [
            [
                'slug' => 'computer-vision',
                'title' => 'Image Annotation Services',
                'category' => 'Core',
                'icon' => 'image',
                'badge_color' => 'blue',
                'short_description' => 'Transform raw images into structured training data for computer vision and image recognition models.',
                'description' => 'Transform raw images into structured training data for computer vision and image recognition models. Our image annotation services help AI developers identify, classify and understand objects, people and visual elements within images. Ideal for: Computer vision, medical imaging, retail analytics, agriculture and autonomous systems.',
                'features' => [
                    'Bounding Box & Polygon Annotation',
                    'Semantic & Instance Segmentation',
                    'Keypoint, Object Detection & Classification',
                ],
                'button_text' => 'Explore Image Annotation Services',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'slug' => 'video-annotation',
                'title' => 'Video Annotation Services',
                'category' => 'Specialized',
                'icon' => 'video',
                'badge_color' => 'blue',
                'short_description' => 'Turn video footage into structured, frame-level datasets for intelligent video analysis and computer vision applications.',
                'description' => 'Turn video footage into structured, frame-level datasets for intelligent video analysis and computer vision applications. Marveit helps AI teams label objects, track movements and identify activities across video sequences. Ideal for: Autonomous driving, surveillance analytics, sports analytics, smart retail and video intelligence.',
                'features' => [
                    'Frame-by-Frame & Multi-Object Tracking',
                    'Video Segmentation & Event Detection',
                    'Action Recognition & Activity Classification',
                ],
                'button_text' => 'Explore Video Annotation Services',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'slug' => 'lidar-3d',
                'title' => 'LiDAR & 3D Annotation Services',
                'category' => 'Specialized',
                'icon' => 'box',
                'badge_color' => 'blue',
                'short_description' => 'Develop more reliable spatial AI datasets with specialized LiDAR and 3D point cloud annotation.',
                'description' => 'Develop more reliable spatial AI datasets with specialized LiDAR and 3D point cloud annotation. We help AI developers transform complex spatial data into structured labels for object detection, scene understanding and autonomous systems. Ideal for: Autonomous vehicles, robotics, smart transportation and advanced computer vision.',
                'features' => [
                    '3D Bounding Box & 3D Cuboid Annotation',
                    'Point Cloud Segmentation & Labeling',
                    'Object Classification & Sensor Fusion Annotation',
                ],
                'button_text' => 'Explore LiDAR & 3D Annotation Services',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'slug' => 'nlp',
                'title' => 'Text & NLP Annotation Services',
                'category' => 'Core',
                'icon' => 'type',
                'badge_color' => 'blue',
                'short_description' => 'Build smarter language models with accurately labeled text datasets.',
                'description' => 'Build smarter language models with accurately labeled text datasets. Our NLP annotation services support natural language processing, conversational AI and large language model development through structured human-reviewed text annotation. Ideal for: Chatbots, virtual assistants, conversational AI, search engines and generative AI applications.',
                'features' => [
                    'Named Entity Recognition (NER) & Entity Linking',
                    'Sentiment Analysis, Intent & Text Classification',
                    'RLHF Data Annotation & LLM Preference Ranking',
                ],
                'button_text' => 'Explore NLP Annotation Services',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'slug' => 'audio-annotation',
                'title' => 'Audio Annotation Services',
                'category' => 'Specialized',
                'icon' => 'mic',
                'badge_color' => 'blue',
                'short_description' => 'Convert raw audio recordings into structured datasets for speech recognition, voice assistants and audio intelligence systems.',
                'description' => 'Convert raw audio recordings into structured datasets for speech recognition, voice assistants and audio intelligence systems. Our audio annotation teams help organize and label speech and sound data according to your project guidelines. Ideal for: Speech recognition, voice AI, conversational assistants and audio processing systems.',
                'features' => [
                    'Audio & Multilingual Transcription',
                    'Speaker Diarization & Identification',
                    'Speech Segmentation, Sound Event & Audio Classification',
                ],
                'button_text' => 'Explore Audio Annotation Services',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'slug' => 'data-collection',
                'title' => 'AI Data Collection Services',
                'category' => 'Core',
                'icon' => 'database',
                'badge_color' => 'blue',
                'short_description' => 'Custom data collection solutions to help businesses acquire relevant, diverse and structured datasets for AI applications.',
                'description' => 'Quality AI training begins with the right dataset. Marveit provides custom data collection solutions to help businesses acquire relevant, diverse and structured datasets for machine learning and artificial intelligence applications. We align collection requirements with your project objectives, dataset specifications and applicable privacy requirements.',
                'features' => [
                    'Image, Video, Audio & Text Data Collection',
                    'Custom Dataset Collection',
                    'Domain-Specific Data Collection',
                ],
                'button_text' => 'Explore AI Data Collection Services',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }

        // 2. Seed Designations
        $this->call(DesignationSeeder::class);

        // 3. Seed Team Members
        $team = [
            [
                'name' => 'Ebrahim Khalil',
                'role' => 'CEO',
                'gender' => 'man',
                'department_badge' => 'Executive',
                'badge_color' => 'blue',
                'category' => 'leadership',
                'image' => 'image/team-1.jpg',
                'bio' => 'Over 10 years scaling human-in-the-loop AI annotation workflows for global enterprises and autonomous systems.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Abdullah Al Salman',
                'role' => 'Project Manager',
                'gender' => 'man',
                'department_badge' => 'Management',
                'badge_color' => 'purple',
                'category' => 'leadership',
                'image' => 'image/team-2.jpg',
                'bio' => 'Spearheads client deliverables, project timelines, multi-disciplinary pod workflows, and milestone completion.',
                'sort_order' => 1,
            ],
            [
                'name' => 'David Wong',
                'role' => 'Operation Manager',
                'gender' => 'man',
                'department_badge' => 'Operations',
                'badge_color' => 'yellow',
                'category' => 'leadership',
                'image' => 'image/team-4.jpg',
                'bio' => 'Oversees 24/7 turnaround pipelines, SLA enforcement, annotator training curricula, and SOC 2 adherence.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Marcus Vance',
                'role' => 'Team Lead',
                'gender' => 'man',
                'department_badge' => 'Team Lead',
                'badge_color' => 'green',
                'category' => 'leadership cv',
                'image' => 'image/team-6.jpg',
                'bio' => 'Leads daily annotation pods, task assignments, edge-case resolution, and annotator performance benchmarking.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Dr. Sarah Chen',
                'role' => 'QA Lead',
                'gender' => 'women',
                'department_badge' => 'Quality Assurance',
                'badge_color' => 'purple',
                'category' => 'leadership qa',
                'image' => 'image/team-3.jpg',
                'bio' => 'PhD in Cognitive ML. Architect of multi-tier consensus algorithms, ground-truth validation, and 99.8% precision SLA.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Farhan Kabir',
                'role' => 'Senior Data Annotator',
                'gender' => 'man',
                'department_badge' => 'Data Annotation',
                'badge_color' => 'green',
                'category' => 'cv',
                'image' => 'image/team-2.jpg',
                'bio' => 'Expert in 3D sensor fusion, complex LiDAR point clouds, polygon segmentation, and multimodal data labeling.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Amina Begum',
                'role' => 'Data Annotator',
                'gender' => 'women',
                'department_badge' => 'Data Annotation',
                'badge_color' => 'blue',
                'category' => 'nlp cv',
                'image' => 'image/team-3.jpg',
                'bio' => 'Specializes in high-accuracy bounding boxes, conversational text sentiment classification, and semantic masks.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Linnea Zhang',
                'role' => 'Team Lead',
                'gender' => 'women',
                'department_badge' => 'Computer Vision',
                'badge_color' => 'green',
                'category' => 'cv',
                'image' => 'image/team-5.jpg',
                'bio' => 'Expert in semantic segmentation, polygon masks, and 3D bounding cubes for autonomous vehicle vision datasets.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Elena Rostova',
                'role' => 'Team Lead',
                'gender' => 'women',
                'department_badge' => 'Audio & Speech',
                'badge_color' => 'yellow',
                'category' => 'audio',
                'image' => 'image/team-7.jpg',
                'bio' => 'Supervises phonetic alignments, noise classification, multi-speaker diarization, and acoustic event tagging.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Rajesh Patel',
                'role' => 'QA Lead',
                'gender' => 'man',
                'department_badge' => 'Compliance & QA',
                'badge_color' => 'blue',
                'category' => 'qa',
                'image' => 'image/team-8.jpg',
                'bio' => 'Enforces GDPR, HIPAA, and ISO 27001 data masking, managing independent consensus arbitration panels.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Tasnim Ahmed',
                'role' => 'QA Lead',
                'gender' => 'women',
                'department_badge' => 'Quality Assurance',
                'badge_color' => 'blue',
                'category' => 'qa',
                'image' => 'image/team-8.jpg',
                'bio' => 'Automated and manual cross-checks to ensure client deliverables consistently meet 99.8% precision SLA.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Michael Scott',
                'role' => 'Data Annotator',
                'gender' => 'man',
                'department_badge' => 'Audio & Speech',
                'badge_color' => 'yellow',
                'category' => 'audio',
                'image' => 'image/team-6.jpg',
                'bio' => 'Accurate timestamping, multi-lingual transcription, and conversational speech datasets for voice AI models.',
                'sort_order' => 2,
            ],
        ];

        // 2a. Seed Designations first so Team Members have foreign keys
        $this->call(DesignationSeeder::class);
        $designationMap = \App\Models\Designation::pluck('id', 'name')->toArray();

        foreach ($team as $member) {
            $memberData = $member;
            if (isset($designationMap[$member['role']])) {
                $memberData['designation_id'] = $designationMap[$member['role']];
            }
            TeamMember::updateOrCreate(['name' => $member['name']], $memberData);
        }

        // 3. Seed Default Admin User
        User::updateOrCreate(
            ['email' => 'admin@marveit.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // 4. Seed Portfolio Projects
        $this->call(PortfolioItemSeeder::class);

        // 5. Seed Before & After Sliders
        $this->call(BeforeAfterSliderSeeder::class);

        // 6. Seed Articles & Resources
        $this->call(ArticleSeeder::class);

        // 7. Seed Hero Video
        $this->call(HeroVideoSeeder::class);

        // 8. Seed Dynamic Agency Site Data
        $this->call(SiteSettingSeeder::class);
        $this->call(JobOpeningSeeder::class);
        $this->call(IndustrySeeder::class);
        $this->call(AnnotationToolSeeder::class);
        $this->call(QualityPillarSeeder::class);
    }
}
