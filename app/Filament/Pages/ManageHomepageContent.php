<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageHomepageContent extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Homepage';

    protected static ?string $navigationLabel = 'Homepage Content (হোমপেজ কনটেন্ট)';

    protected static ?string $title = 'হোমপেজ কনটেন্ট ম্যানেজমেন্ট (Homepage Content)';

    protected static ?string $slug = 'homepage-content';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament-panels::pages.page';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->fillForm();
    }

    public static function defaultHeroBadges(): array
    {
        return [
            ['icon' => 'check-circle', 'text' => '99.8% Precision Quality SLA'],
            ['icon' => 'clock', 'text' => '24-Hour Pilot Turnaround'],
            ['icon' => 'shield', 'text' => 'Human-Verified Annotation'],
            ['icon' => 'users', 'text' => 'Scalable Annotation Teams'],
        ];
    }

    public static function defaultProcessSteps(): array
    {
        return [
            [
                'step' => 'Step 1',
                'title' => 'Understand Your Project Requirements',
                'desc' => 'We begin by understanding your AI application, data types, annotation requirements, expected volumes and delivery specifications. Our team reviews your project objectives and identifies the appropriate annotation workflow.',
            ],
            [
                'step' => 'Step 2',
                'title' => 'Annotation Guidelines & Pilot Project',
                'desc' => 'We establish annotation guidelines, labeling rules, quality benchmarks and project-specific requirements. We then prepare a pilot annotation sample so you can evaluate the quality and consistency before moving into full production.',
            ],
            [
                'step' => 'Step 3',
                'title' => 'Data Annotation & Quality Review',
                'desc' => 'Our dedicated annotation team works according to the approved guidelines. Annotations go through structured quality checks and review processes to identify errors, inconsistencies and deviations from project requirements.',
            ],
            [
                'step' => 'Step 4',
                'title' => 'Senior QA Verification',
                'desc' => 'Senior QA professionals review the annotated datasets against established quality standards. Any identified issues are addressed through the appropriate correction and validation process.',
            ],
            [
                'step' => 'Step 5',
                'title' => 'Final Delivery & Ongoing Support',
                'desc' => 'Once the dataset passes the agreed quality checks, we prepare the final deliverables in your required formats. We also maintain communication and provide project progress updates throughout the engagement.',
            ],
        ];
    }

    public static function defaultMetricsItems(): array
    {
        return [
            [
                'value' => '100K+',
                'title' => 'Annotations Delivered',
                'desc' => 'Experience with large-scale data annotation workflows and structured dataset production.',
            ],
            [
                'value' => '33',
                'title' => 'Specialists & Leads',
                'desc' => 'A team profile built around annotation specialists, team leadership and quality assurance.',
            ],
            [
                'value' => '99.8%',
                'title' => 'Precision Quality SLA',
                'desc' => 'A stated quality commitment supported by structured validation processes.',
            ],
            [
                'value' => '24h',
                'title' => '24-Hour Pilot Turnaround',
                'desc' => 'A pilot-first approach designed to help clients evaluate our capabilities quickly.',
            ],
        ];
    }

    public static function defaultFaqs(): array
    {
        return [
            [
                'q' => 'What are data annotation services?',
                'a' => 'Data annotation services involve labeling and organizing raw data such as images, videos, audio recordings and text so that machine learning models can learn from structured examples. These services are commonly used in computer vision, natural language processing, speech recognition and generative AI development.',
            ],
            [
                'q' => 'What types of data annotation does Marveit provide?',
                'a' => 'Marveit provides image annotation, video annotation, text and NLP annotation, audio annotation, LiDAR and 3D annotation, and AI data collection services. Our solutions are designed around different machine learning and artificial intelligence applications.',
            ],
            [
                'q' => 'Why should I choose a professional data annotation company?',
                'a' => 'A professional data annotation company can provide trained annotators, structured guidelines, quality assurance, scalable resources and consistent dataset delivery. This helps AI development teams manage annotation workloads without building every part of the annotation operation internally.',
            ],
            [
                'q' => 'How does Marveit maintain data annotation quality?',
                'a' => 'We follow a multi-stage quality assurance process involving annotator checks, peer review and senior QA verification. Project-specific guidelines and quality benchmarks help maintain consistency throughout the annotation workflow.',
            ],
            [
                'q' => 'Can Marveit handle large-scale data annotation projects?',
                'a' => 'Yes. Marveit offers scalable annotation teams to support projects ranging from smaller datasets to large-scale annotation requirements. The appropriate team capacity and delivery schedule are established based on project scope.',
            ],
            [
                'q' => 'Can I start with a small pilot project?',
                'a' => 'Yes. We encourage a pilot-first approach so that clients can review sample annotations, evaluate quality and confirm project requirements before moving into full production. Our stated pilot turnaround is 24 hours, subject to project requirements and feasibility.',
            ],
            [
                'q' => 'What annotation tools and platforms does Marveit support?',
                'a' => 'We support platforms such as CVAT, Label Studio, Labelbox, V7, SuperAnnotate, Supervisely, Audacity, Praat, Prodigy and Doccano, depending on project requirements.',
            ],
            [
                'q' => 'How does Marveit protect confidential project data?',
                'a' => 'Our security practices include NDAs, encrypted data transfers, role-based access control and controlled project access. We also follow client-specific data handling requirements agreed upon during project onboarding.',
            ],
            [
                'q' => 'Does Marveit provide custom data annotation guidelines?',
                'a' => 'Yes. We can work with client-provided guidelines or develop project-specific annotation instructions, labeling rules and quality benchmarks.',
            ],
            [
                'q' => 'What happens if the annotation quality does not meet the agreed target?',
                'a' => 'We provide corrective QA rework at no additional cost when agreed accuracy targets are missed, subject to the applicable project agreement.',
            ],
            [
                'q' => 'How can I get a quote for data annotation services?',
                'a' => 'You can contact our team through the Marveit website and share your project requirements, data type, estimated volume, annotation guidelines and expected delivery timeline. Our team can review the scope and discuss an appropriate project approach.',
            ],
        ];
    }

    protected function fillForm(): void
    {
        $this->form->fill([
            // SEO
            'home_meta_title' => SiteSetting::get('home_meta_title', 'Data Annotation Services for AI & Machine Learning | Marveit'),
            'home_meta_description' => SiteSetting::get('home_meta_description', 'Human-verified data annotation services for AI & ML. 99.8% precision SLA, 24-hour pilot turnaround and scalable teams. Get your free pilot!'),

            // Hero
            'home_hero_title_prefix' => SiteSetting::get('home_hero_title_prefix', 'AI Data Annotation Services That Power'),
            'home_hero_title_highlight' => SiteSetting::get('home_hero_title_highlight', 'Better Machine Learning'),
            'home_hero_para_1' => SiteSetting::get('home_hero_para_1', 'Building reliable AI starts with high-quality training data. At Marveit, we help businesses transform raw data into accurate, structured and AI-ready datasets through professional data annotation and data collection services.'),
            'home_hero_para_2' => SiteSetting::get('home_hero_para_2', 'From image and video annotation to audio, NLP and LiDAR labeling, our human-verified annotation teams deliver quality-focused data solutions designed around your machine learning requirements.'),
            'home_hero_para_3' => SiteSetting::get('home_hero_para_3', "Whether you're developing computer vision systems, autonomous driving technology, healthcare AI or large language models, we provide the dedicated expertise, scalable workforce and multi-stage quality assurance your projects need."),
            'home_hero_badges' => SiteSetting::getJson('home_hero_badges', static::defaultHeroBadges()),
            'home_hero_btn_primary' => SiteSetting::get('home_hero_btn_primary', 'Request a Free Pilot'),
            'home_hero_btn_secondary' => SiteSetting::get('home_hero_btn_secondary', 'Talk to Our Team'),

            // Intro
            'home_intro_title' => SiteSetting::get('home_intro_title', 'Reliable Data Annotation Services for AI & Machine Learning'),
            'home_intro_paragraphs' => SiteSetting::get('home_intro_paragraphs', implode("\n", [
                'Your AI model is only as reliable as the data used to train it.',
                'Poorly labeled datasets, inconsistent annotations and inadequate quality control can affect model performance and increase development costs.',
                'Marveit provides professional data annotation services that help AI and machine learning teams build high-quality training datasets with consistency, precision and scalability.',
                'Our human-in-the-loop approach combines trained annotators, structured annotation guidelines and multi-stage quality checks to ensure every dataset meets your project requirements.',
                'We work with businesses at different stages of AI development, from early-stage model training and pilot projects to large-scale enterprise data annotation operations.',
            ])),
            'home_intro_btn' => SiteSetting::get('home_intro_btn', 'Explore Our Data Annotation Services'),
            'home_intro_card_title' => SiteSetting::get('home_intro_card_title', 'What makes our approach different?'),
            'home_intro_card_items' => SiteSetting::get('home_intro_card_items', implode("\n", [
                'Human-verified annotations for quality-focused datasets.',
                'Custom annotation guidelines based on project requirements.',
                'Multi-stage quality assurance and validation.',
                'Dedicated teams for consistent project execution.',
                'Flexible capacity for growing annotation workloads.',
                'Secure handling of confidential project data.',
            ])),

            // Services Header
            'home_services_title' => SiteSetting::get('home_services_title', 'Our AI Data Annotation Services'),
            'home_services_subtitle' => SiteSetting::get('home_services_subtitle', "Every AI project has different data requirements. That's why Marveit provides specialized annotation solutions across multiple data types and machine learning applications."),
            'home_services_btn' => SiteSetting::get('home_services_btn', 'View All Data Annotation Services'),

            // Why Choose Marveit Header
            'home_why_title' => SiteSetting::get('home_why_title', 'Why Choose Marveit for Data Annotation Services?'),
            'home_why_subtitle' => SiteSetting::get('home_why_subtitle', 'Choosing the right data annotation company can directly influence your AI development workflow, dataset quality and project efficiency. At Marveit, we combine human expertise, structured workflows and quality-focused operations to deliver annotation solutions that align with your business objectives.'),
            'home_why_btn' => SiteSetting::get('home_why_btn', 'Discuss Your Project With Marveit'),

            // Process
            'home_process_title' => SiteSetting::get('home_process_title', 'Our Data Annotation Process'),
            'home_process_para_1' => SiteSetting::get('home_process_para_1', 'A reliable annotation project needs more than skilled annotators. It requires a clear process, consistent communication and measurable quality standards.'),
            'home_process_para_2' => SiteSetting::get('home_process_para_2', 'At Marveit, we follow a structured workflow designed to keep your project organized from initial requirements to final dataset delivery.'),
            'home_process_steps' => SiteSetting::getJson('home_process_steps', static::defaultProcessSteps()),
            'home_process_bottom_text' => SiteSetting::get('home_process_bottom_text', 'From pilot to production, Marveit keeps your data annotation workflow organized, measurable and scalable.'),
            'home_process_btn' => SiteSetting::get('home_process_btn', 'Start Your Pilot Project'),

            // Industries Header
            'home_industries_title' => SiteSetting::get('home_industries_title', 'Data Annotation Solutions Across Industries'),
            'home_industries_subtitle' => SiteSetting::get('home_industries_subtitle', 'Different industries require different types of training data, annotation standards and quality controls. Marveit supports businesses across multiple sectors with specialized data annotation and collection services.'),
            'home_industries_btn' => SiteSetting::get('home_industries_btn', 'Find the Right Annotation Solution for Your Industry'),

            // Tools Section
            'home_tools_title' => SiteSetting::get('home_tools_title', 'Annotation Tools & Platforms We Support'),
            'home_tools_subtitle' => SiteSetting::get('home_tools_subtitle', 'Your annotation workflow should work with your existing technology stack. Marveit supports multiple annotation tools and platforms to help clients maintain their existing workflows and reduce unnecessary operational changes.'),
            'home_tools_formats_label' => SiteSetting::get('home_tools_formats_label', 'Supported Annotation Export Formats'),
            'home_tools_formats' => SiteSetting::get('home_tools_formats', "COCO JSON\nYOLO\nPascal VOC XML"),
            'home_tools_bottom_note' => SiteSetting::get('home_tools_bottom_note', 'Our team can align project workflows with your preferred platform and data delivery requirements, subject to technical compatibility.'),

            // Metrics Section
            'home_metrics_title' => SiteSetting::get('home_metrics_title', 'Quality-Driven Data Annotation Backed by Real Capabilities'),
            'home_metrics_subtitle' => SiteSetting::get('home_metrics_subtitle', 'At Marveit, we focus on combining skilled human resources, structured workflows and quality assurance to support demanding AI data requirements.'),
            'home_metrics_items' => SiteSetting::getJson('home_metrics_items', static::defaultMetricsItems()),
            'home_metrics_bottom_text' => SiteSetting::get('home_metrics_bottom_text', 'We believe meaningful results come from consistent processes, transparent communication and measurable quality standards.'),
            'home_metrics_btn' => SiteSetting::get('home_metrics_btn', 'Discuss Your AI Data Requirements'),

            // Requirements Section
            'home_req_title' => SiteSetting::get('home_req_title', 'Built for Your AI Training Data Requirements'),
            'home_req_paragraphs' => SiteSetting::get('home_req_paragraphs', implode("\n", [
                'Not every AI project follows the same annotation workflow.',
                'Some require precise object detection across thousands of images. Others need multilingual speech transcription, complex 3D point cloud labeling or human feedback for large language models.',
                "That's why we adapt our annotation approach around your actual requirements.",
                'Your AI project has unique requirements. Your data annotation partner should understand them.',
            ])),
            'home_req_btn' => SiteSetting::get('home_req_btn', 'Request Your Free Pilot'),
            'home_req_card_title' => SiteSetting::get('home_req_card_title', "Whether you're developing an early-stage AI model or managing an enterprise machine learning pipeline, Marveit works to provide:"),
            'home_req_card_items' => SiteSetting::get('home_req_card_items', implode("\n", [
                'Custom annotation guidelines.',
                'Project-specific quality benchmarks.',
                'Dedicated project management.',
                'Scalable annotation capacity.',
                'Flexible delivery formats.',
                'Consistent quality review.',
                'Secure and confidential project handling.',
            ])),

            // FAQ Section
            'home_faq_title' => SiteSetting::get('home_faq_title', 'Frequently Asked Questions About Data Annotation Services'),
            'home_faq_items' => SiteSetting::getJson('home_faq_items', static::defaultFaqs()),

            // Bottom CTA
            'home_cta_title' => SiteSetting::get('home_cta_title', "Let's Build Better AI With High-Quality Training Data"),
            'home_cta_description' => SiteSetting::get('home_cta_description', "Your AI models deserve more than just labeled datasets. They need structured, reliable and quality-verified training data. At Marveit, we combine human expertise, dedicated annotation teams and multi-stage quality assurance to help businesses develop better AI training datasets."),
            'home_cta_subtext' => SiteSetting::get('home_cta_subtext', 'Start with a pilot. Evaluate our quality. Scale with confidence.'),
            'home_cta_btn_primary' => SiteSetting::get('home_cta_btn_primary', 'Request a Free Pilot'),
            'home_cta_btn_secondary' => SiteSetting::get('home_cta_btn_secondary', 'Get a Custom Quote'),
            'home_cta_tagline' => SiteSetting::get('home_cta_tagline', 'MARVEIT AI – Your Trusted Partner for AI Data Annotation & Collection.'),
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('১. SEO ও মেটা তথ্য (Homepage SEO)')
                    ->description('গুগল সার্চ এবং ব্রাউজার ট্যাবের টাইটেল ও মেটা বিবরণ।')
                    ->collapsible()
                    ->components([
                        TextInput::make('home_meta_title')
                            ->label('পেজ টাইটেল (Title Tag)')
                            ->required(),
                        Textarea::make('home_meta_description')
                            ->label('মেটা বিবরণ (Meta Description)')
                            ->rows(2)
                            ->required(),
                    ]),

                Section::make('২. হিরো সেকশন (Hero Section)')
                    ->description('হোমপেজের একদম উপরের হেডিং, প্যারাগ্রাফ, ব্যাজ এবং বাটন। (হিরো ভিডিও Hero Videos মেনু থেকে আপডেট হবে)')
                    ->collapsible()
                    ->components([
                        Grid::make(2)->schema([
                            TextInput::make('home_hero_title_prefix')
                                ->label('H1 শিরোনামের প্রথম অংশ (Normal Text)')
                                ->required(),
                            TextInput::make('home_hero_title_highlight')
                                ->label('H1 শিরোনামের নীল হাইলাইট অংশ (Blue Highlight)')
                                ->required(),
                        ]),
                        Textarea::make('home_hero_para_1')->label('প্যারাগ্রাফ ১')->rows(2)->required(),
                        Textarea::make('home_hero_para_2')->label('প্যারাগ্রাফ ২')->rows(2)->required(),
                        Textarea::make('home_hero_para_3')->label('প্যারাগ্রাফ ৩')->rows(2)->required(),
                        Repeater::make('home_hero_badges')
                            ->label('হিরো ব্যাজসমূহ (Trust Badges)')
                            ->schema([
                                TextInput::make('icon')->label('Feather Icon')->default('check-circle')->required(),
                                TextInput::make('text')->label('ব্যাজ টেক্সট')->required(),
                            ])
                            ->columns(2)
                            ->collapsible(),
                        Grid::make(2)->schema([
                            TextInput::make('home_hero_btn_primary')->label('প্রাইমারি বাটন টেক্সট')->required(),
                            TextInput::make('home_hero_btn_secondary')->label('সেকেন্ডারি বাটন টেক্সট')->required(),
                        ]),
                    ]),

                Section::make('৩. ইন্ট্রো সেকশন (Reliable Data Annotation Services)')
                    ->collapsible()
                    ->collapsed()
                    ->components([
                        TextInput::make('home_intro_title')->label('সেকশন শিরোনাম (H2)')->required(),
                        Textarea::make('home_intro_paragraphs')
                            ->label('প্যারাগ্রাফসমূহ (প্রতি লাইনে একটি প্যারাগ্রাফ)')
                            ->rows(6)
                            ->required(),
                        TextInput::make('home_intro_btn')->label('বাটন টেক্সট')->required(),
                        TextInput::make('home_intro_card_title')->label('ডানপাশের কার্ড শিরোনাম (H3)')->required(),
                        Textarea::make('home_intro_card_items')
                            ->label('বুলেট পয়েন্টসমূহ (প্রতি লাইনে একটি)')
                            ->rows(6)
                            ->required(),
                    ]),

                Section::make('৪. সার্ভিস সেকশন হেডার (Our AI Data Annotation Services)')
                    ->description('সার্ভিস কার্ডগুলো বামপাশের Services মেনু থেকে আপডেট করতে পারবেন।')
                    ->collapsible()
                    ->collapsed()
                    ->components([
                        TextInput::make('home_services_title')->label('সেকশন শিরোনাম (H2)')->required(),
                        Textarea::make('home_services_subtitle')->label('সাব-টাইটেল')->rows(2)->required(),
                        TextInput::make('home_services_btn')->label('নিচের বাটন টেক্সট')->required(),
                    ]),

                Section::make('৫. হোয়াই চুজ মারভেইট হেডার (Why Choose Marveit)')
                    ->description('কার্ডগুলো বামপাশের Quality Pillars মেনু থেকে আপডেট করতে পারবেন।')
                    ->collapsible()
                    ->collapsed()
                    ->components([
                        TextInput::make('home_why_title')->label('সেকশন শিরোনাম (H2)')->required(),
                        Textarea::make('home_why_subtitle')->label('সাব-টাইটেল')->rows(3)->required(),
                        TextInput::make('home_why_btn')->label('নিচের বাটন টেক্সট')->required(),
                    ]),

                Section::make('৬. প্রসেস সেকশন (Our Data Annotation Process)')
                    ->collapsible()
                    ->collapsed()
                    ->components([
                        TextInput::make('home_process_title')->label('সেকশন শিরোনাম (H2)')->required(),
                        Textarea::make('home_process_para_1')->label('ইন্ট্রো লাইন ১')->rows(2)->required(),
                        Textarea::make('home_process_para_2')->label('ইন্ট্রো লাইন ২')->rows(2)->required(),
                        Repeater::make('home_process_steps')
                            ->label('প্রসেস ধাপসমূহ (Process Steps)')
                            ->schema([
                                TextInput::make('step')->label('ধাপ লেবেল (e.g. Step 1)')->required(),
                                TextInput::make('title')->label('শিরোনাম')->required(),
                                Textarea::make('desc')->label('বিবরণ')->rows(2)->required(),
                            ])
                            ->columns(1)
                            ->collapsible(),
                        Textarea::make('home_process_bottom_text')->label('নিচের নোট')->rows(2)->required(),
                        TextInput::make('home_process_btn')->label('নিচের বাটন টেক্সট')->required(),
                    ]),

                Section::make('৭. ইন্ডাস্ট্রি সেকশন হেডার (Industries)')
                    ->description('ইন্ডাস্ট্রি কার্ডগুলো বামপাশের Industries মেনু থেকে আপডেট করতে পারবেন।')
                    ->collapsible()
                    ->collapsed()
                    ->components([
                        TextInput::make('home_industries_title')->label('সেকশন শিরোনাম (H2)')->required(),
                        Textarea::make('home_industries_subtitle')->label('সাব-টাইটেল')->rows(2)->required(),
                        TextInput::make('home_industries_btn')->label('নিচের বাটন টেক্সট')->required(),
                    ]),

                Section::make('৮. টুলস ও এক্সপোর্ট ফরম্যাট (Annotation Tools & Platforms)')
                    ->description('টুলের লোগোগুলো বামপাশের Annotation Tools মেনু থেকে আপডেট করতে পারবেন।')
                    ->collapsible()
                    ->collapsed()
                    ->components([
                        TextInput::make('home_tools_title')->label('সেকশন শিরোনাম (H2)')->required(),
                        Textarea::make('home_tools_subtitle')->label('সাব-টাইটেল')->rows(2)->required(),
                        TextInput::make('home_tools_formats_label')->label('এক্সপোর্ট ফরম্যাট লেবেল')->required(),
                        Textarea::make('home_tools_formats')
                            ->label('সাপোর্টেড ফরম্যাটসমূহ (প্রতি লাইনে একটি)')
                            ->rows(3)
                            ->required(),
                        Textarea::make('home_tools_bottom_note')->label('নিচের নোট')->rows(2)->required(),
                    ]),

                Section::make('৯. মেট্রিক্স সেকশন (Quality-Driven Capabilities)')
                    ->collapsible()
                    ->collapsed()
                    ->components([
                        TextInput::make('home_metrics_title')->label('সেকশন শিরোনাম (H2)')->required(),
                        Textarea::make('home_metrics_subtitle')->label('সাব-টাইটেল')->rows(2)->required(),
                        Repeater::make('home_metrics_items')
                            ->label('মেট্রিক্স কার্ডসমূহ (Metrics Cards)')
                            ->schema([
                                TextInput::make('value')->label('সংখ্যা (e.g. 100K+)')->required(),
                                TextInput::make('title')->label('শিরোনাম')->required(),
                                Textarea::make('desc')->label('বিবরণ')->rows(2)->required(),
                            ])
                            ->columns(3)
                            ->collapsible(),
                        Textarea::make('home_metrics_bottom_text')->label('নিচের নোট')->rows(2)->required(),
                        TextInput::make('home_metrics_btn')->label('নিচের বাটন টেক্সট')->required(),
                    ]),

                Section::make('১০. রিকোয়ারমেন্টস সেকশন (Built for Your AI Training Data Requirements)')
                    ->collapsible()
                    ->collapsed()
                    ->components([
                        TextInput::make('home_req_title')->label('সেকশন শিরোনাম (H2)')->required(),
                        Textarea::make('home_req_paragraphs')
                            ->label('প্যারাগ্রাফসমূহ (প্রতি লাইনে একটি প্যারাগ্রাফ)')
                            ->rows(5)
                            ->required(),
                        TextInput::make('home_req_btn')->label('বাটন টেক্সট')->required(),
                        Textarea::make('home_req_card_title')->label('ডানপাশের কার্ড শিরোনাম')->rows(2)->required(),
                        Textarea::make('home_req_card_items')
                            ->label('পয়েন্টসমূহ (প্রতি লাইনে একটি)')
                            ->rows(7)
                            ->required(),
                    ]),

                Section::make('১১. প্রশ্নোত্তর সেকশন (FAQ)')
                    ->collapsible()
                    ->collapsed()
                    ->components([
                        TextInput::make('home_faq_title')->label('সেকশন শিরোনাম (H2)')->required(),
                        Repeater::make('home_faq_items')
                            ->label('প্রশ্ন ও উত্তর (FAQ Items)')
                            ->schema([
                                TextInput::make('q')->label('প্রশ্ন (Question)')->required(),
                                Textarea::make('a')->label('উত্তর (Answer)')->rows(3)->required(),
                            ])
                            ->collapsible(),
                    ]),

                Section::make('১২. বটম CTA সেকশন (Let\'s Build Better AI)')
                    ->collapsible()
                    ->collapsed()
                    ->components([
                        TextInput::make('home_cta_title')->label('সেকশন শিরোনাম (H2)')->required(),
                        Textarea::make('home_cta_description')->label('বিবরণ')->rows(3)->required(),
                        TextInput::make('home_cta_subtext')->label('বোল্ড সাব-টেক্সট')->required(),
                        Grid::make(2)->schema([
                            TextInput::make('home_cta_btn_primary')->label('প্রাইমারি বাটন')->required(),
                            TextInput::make('home_cta_btn_secondary')->label('সেকেন্ডারি বাটন')->required(),
                        ]),
                        TextInput::make('home_cta_tagline')->label('নিচের ট্যাগলাইন')->required(),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions())
                    ->alignment(Alignment::Start)
                    ->key('form-actions'),
            ]);
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('হোমপেজ কনটেন্ট সংরক্ষণ করুন (Save Homepage Content)')
                ->submit('save')
                ->color('primary')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            $storedValue = is_array($value)
                ? json_encode(array_values($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : (string) $value;

            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $storedValue,
                    'group' => 'homepage',
                    'label' => ucwords(str_replace('_', ' ', $key)),
                    'type' => is_array($value) ? 'json' : 'textarea',
                ]
            );
        }

        SiteSetting::clearMemoryCache();

        Notification::make()
            ->title('হোমপেজের সকল সেকশন সফলভাবে আপডেট ও সংরক্ষিত হয়েছে!')
            ->success()
            ->send();
    }
}
