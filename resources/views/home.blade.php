@extends('layouts.app')

@section('title', \App\Models\SiteSetting::get('home_meta_title', 'Data Annotation Services for AI & Machine Learning | Marveit'))
@section('meta_description', \App\Models\SiteSetting::get('home_meta_description', 'Human-verified data annotation services for AI & ML. 99.8% precision SLA, 24-hour pilot turnaround and scalable teams. Get your free pilot!'))

@section('main_class', 'pt-20 md:pt-24 pb-16')

@if (isset($heroVideo) && $heroVideo && $heroVideo->poster_url)
    @push('head')
        <link rel="preload" as="image" href="{{ $heroVideo->poster_url }}" fetchpriority="high">
    @endpush
@endif

@php
    $homeFaqs = \App\Models\SiteSetting::getJson('home_faq_items', \App\Filament\Pages\ManageHomepageContent::defaultFaqs());

    $faqSchemaJson = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['a'],
            ],
        ], $homeFaqs),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

@push('schema')
    <script type="application/ld+json">{!! $faqSchemaJson !!}</script>
@endpush

@push('styles')
    <style>
        .home-section {
            background-color: #f8fafc;
            border-radius: 1.25rem;
            border: 1px solid rgba(226, 232, 240, 0.6);
            box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.02);
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
            transition: box-shadow 0.3s ease;
        }
        @media (min-width: 768px) {
            .home-section {
                border-radius: 1.75rem;
                margin-top: 2rem;
                margin-bottom: 2rem;
                box-shadow: 0 2px 6px -1px rgba(15, 23, 42, 0.02);
            }
        }
        .home-hero-section {
            padding-top: 2.5rem;
            padding-bottom: 2.5rem;
        }
        @media (min-width: 768px) {
            .home-hero-section {
                padding-top: 3.25rem;
                padding-bottom: 3.25rem;
            }
        }
        @media (min-width: 1024px) {
            .home-hero-section {
                padding-top: 3.75rem;
                padding-bottom: 3.75rem;
            }
        }
        .home-cta-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.875rem;
            margin-top: 0.5rem;
        }
        .home-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.8125rem 1.75rem;
            border-radius: 9999px;
            font-size: 0.9375rem;
            font-weight: 600;
            color: #ffffff;
            background-color: #2563eb;
            box-shadow: 0 8px 20px -4px rgba(37, 99, 235, 0.35);
            transition: all 0.2s ease;
        }
        .home-btn-primary:hover {
            background-color: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -4px rgba(37, 99, 235, 0.42);
        }
        .home-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.8125rem 1.5rem;
            border-radius: 9999px;
            font-size: 0.9375rem;
            font-weight: 600;
            color: #1f2937;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            transition: all 0.2s ease;
        }
        .home-btn-secondary:hover {
            color: #2563eb;
            border-color: #bfdbfe;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.08);
        }
        .home-section .rounded-2xl.bg-white {
            background-color: rgba(255, 255, 255, 0.85) !important;
            box-shadow: 0 1px 2px 0 rgba(15, 23, 42, 0.03), 0 0 1px 0 rgba(15, 23, 42, 0.02) !important;
            transition: all 0.25s ease;
        }
        .home-section .rounded-2xl.bg-white:hover {
            background-color: #ffffff !important;
            box-shadow: 0 3px 8px -1px rgba(15, 23, 42, 0.05), 0 1px 2px 0 rgba(15, 23, 42, 0.02) !important;
        }
    </style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="home-section home-hero-section w-[calc(100%-1.5rem)] sm:w-auto container mx-auto px-6">
        <div class="flex flex-col md:flex-row items-center gap-12">
            <div class="w-full md:w-1/2 text-left">
                <h1 class="font-bold text-gray-900 leading-tight mb-5 tracking-tight"
                    style="font-size: 32px; line-height: 1.25;">
                    {{ \App\Models\SiteSetting::get('home_hero_title_prefix', 'AI Data Annotation Services That Power') }} <span class="text-blue-600">{{ \App\Models\SiteSetting::get('home_hero_title_highlight', 'Better Machine Learning') }}</span>
                </h1>

                <p class="text-base md:text-lg text-gray-600 mb-4 max-w-xl leading-relaxed">
                    {{ \App\Models\SiteSetting::get('home_hero_para_1', 'Building reliable AI starts with high-quality training data. At Marveit, we help businesses transform raw data into accurate, structured and AI-ready datasets through professional data annotation and data collection services.') }}
                </p>

                <p class="text-sm md:text-base text-gray-600 mb-4 max-w-xl leading-relaxed">
                    {{ \App\Models\SiteSetting::get('home_hero_para_2', 'From image and video annotation to audio, NLP and LiDAR labeling, our human-verified annotation teams deliver quality-focused data solutions designed around your machine learning requirements.') }}
                </p>

                <p class="text-sm md:text-base text-gray-600 mb-6 max-w-xl leading-relaxed">
                    {{ \App\Models\SiteSetting::get('home_hero_para_3', "Whether you're developing computer vision systems, autonomous driving technology, healthcare AI or large language models, we provide the dedicated expertise, scalable workforce and multi-stage quality assurance your projects need.") }}
                </p>

                @php
                    $heroBadges = \App\Models\SiteSetting::getJson('home_hero_badges', \App\Filament\Pages\ManageHomepageContent::defaultHeroBadges());
                @endphp
                <div class="flex flex-wrap gap-2 mb-6 text-xs font-semibold text-gray-700">
                    @foreach ($heroBadges as $badge)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white shadow-xs">
                            <i data-feather="{{ $badge['icon'] ?? 'check-circle' }}" class="w-3.5 h-3.5 text-blue-600"></i>
                            {{ $badge['text'] ?? '' }}
                        </span>
                    @endforeach
                </div>

                <div class="home-cta-group">
                    <a href="{{ route('free-trial') }}" class="home-btn-primary">
                        <span>{{ \App\Models\SiteSetting::get('home_hero_btn_primary', 'Request a Free Pilot') }}</span>
                        <i data-feather="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="home-btn-secondary">
                        <span>{{ \App\Models\SiteSetting::get('home_hero_btn_secondary', 'Talk to Our Team') }}</span>
                    </a>
                </div>
            </div>

            <!-- Video / Visual Section -->
            <div class="w-full md:w-1/2">
                <div id="hero-video-wrapper"
                    class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white bg-gray-950 aspect-video group cursor-pointer hover:shadow-3xl transition duration-300">

                    @if ($heroVideo && $heroVideo->video_url)
                        <!-- Native HTML5 Video Element -->
                        <video id="hero-native-video" class="w-full h-full select-none"
                            style="width: 100%; height: 100%; object-fit: contain; background-color: #030712;"
                            poster="{{ $heroVideo->poster_url ?? '' }}" preload="metadata" playsinline>
                            <source src="{{ $heroVideo->video_url }}">
                            Your browser does not support the video tag.
                        </video>
                    @endif

                    <!-- Cover Overlay: Fades out smoothly when video plays -->
                    <div id="hero-video-overlay"
                        class="absolute inset-0 z-10 flex flex-col justify-between transition-opacity duration-500">
                        @if ($heroVideo && $heroVideo->poster_url)
                            <div class="absolute inset-0 -z-10 flex items-center justify-center bg-gray-950">
                                <img src="{{ $heroVideo->poster_url }}" alt="{{ $heroVideo->title ?? 'Hero Video Thumbnail' }}"
                                    fetchpriority="high" decoding="async"
                                    style="width: 100%; height: 100%; object-fit: contain; object-position: center; display: block;">
                            </div>
                            <div class="absolute inset-0 -z-10"
                                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.78) 0%, rgba(0, 0, 0, 0.22) 35%, transparent 65%);"></div>
                        @else
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-gray-900 via-blue-950 to-gray-900 opacity-95 -z-10">
                            </div>
                            <div class="absolute inset-0 opacity-15 -z-10"
                                style="background-image: radial-gradient(circle at 1px 1px, #3b82f6 1px, transparent 0); background-size: 24px 24px;">
                            </div>
                        @endif

                        <div class="p-6"></div>

                        <!-- Center Play Button -->
                        <div class="flex items-center justify-center my-auto">
                            <button type="button" aria-label="Play video"
                                class="w-20 h-20 bg-blue-600/90 hover:bg-blue-600 backdrop-blur rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300 shadow-xl ring-8 ring-blue-500/20 focus:outline-none cursor-pointer">
                                <i data-feather="play" class="text-white fill-current ml-1 w-8 h-8"></i>
                            </button>
                        </div>

                        <!-- Overlay Caption -->
                        <div class="p-6 bg-gradient-to-t from-black/90 via-black/60 to-transparent">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-white font-bold text-base">
                                        {{ $heroVideo->title ?? 'Watch our workflow' }}
                                    </p>
                                    <p class="text-gray-100 text-xs">
                                        {{ $heroVideo->sub_caption ?? 'See how we label data with precision & strict SLAs' }}
                                    </p>
                                </div>
                                @if (filled($heroVideo->badge_text ?? '99.8% Precision'))
                                    <span
                                        class="text-xs bg-blue-500/30 text-blue-200 px-2.5 py-1 rounded-md border border-blue-400/30 font-medium shrink-0">
                                        {{ $heroVideo->badge_text ?? '99.8% Precision' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reliable Data Annotation Services Intro Section -->
    @php
        $introParagraphs = array_filter(array_map('trim', explode("\n", \App\Models\SiteSetting::get('home_intro_paragraphs', implode("\n", [
            'Your AI model is only as reliable as the data used to train it.',
            'Poorly labeled datasets, inconsistent annotations and inadequate quality control can affect model performance and increase development costs.',
            'Marveit provides professional data annotation services that help AI and machine learning teams build high-quality training datasets with consistency, precision and scalability.',
            'Our human-in-the-loop approach combines trained annotators, structured annotation guidelines and multi-stage quality checks to ensure every dataset meets your project requirements.',
            'We work with businesses at different stages of AI development, from early-stage model training and pilot projects to large-scale enterprise data annotation operations.',
        ])))));
        $introItems = array_filter(array_map('trim', explode("\n", \App\Models\SiteSetting::get('home_intro_card_items', implode("\n", [
            'Human-verified annotations for quality-focused datasets.',
            'Custom annotation guidelines based on project requirements.',
            'Multi-stage quality assurance and validation.',
            'Dedicated teams for consistent project execution.',
            'Flexible capacity for growing annotation workloads.',
            'Secure handling of confidential project data.',
        ])))));
    @endphp
    <section class="home-section w-[calc(100%-1.5rem)] sm:w-auto container mx-auto px-6 py-16 md:py-20 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-4 text-left">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight leading-snug">
                    {{ \App\Models\SiteSetting::get('home_intro_title', 'Reliable Data Annotation Services for AI & Machine Learning') }}
                </h2>
                @foreach ($introParagraphs as $para)
                    <p class="text-sm md:text-base text-gray-600 leading-relaxed">
                        {{ $para }}
                    </p>
                @endforeach
                <div class="pt-2">
                    <a href="{{ route('services.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-xs sm:text-sm font-semibold bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white border border-blue-100 hover:border-blue-600 transition-all duration-200 hover:-translate-y-0.5">
                        <span>{{ \App\Models\SiteSetting::get('home_intro_btn', 'Explore Our Data Annotation Services') }}</span>
                        <i data-feather="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="p-8 rounded-2xl bg-white shadow-sm">
                    <h3 class="text-lg font-bold text-gray-900 mb-5">{{ \App\Models\SiteSetting::get('home_intro_card_title', 'What makes our approach different?') }}</h3>
                    <ul class="space-y-3 text-sm text-gray-600">
                        @foreach ($introItems as $item)
                            <li class="flex items-start gap-3">
                                <i data-feather="check-circle" class="w-4 h-4 text-blue-600 flex-shrink-0 mt-0.5"></i>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
 

<section id="services"
    class="home-section w-[calc(100%-1.5rem)] sm:w-auto container mx-auto px-6 py-20 md:py-28 relative z-10">

    <div class="max-w-2xl mx-auto text-center mb-14">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight mb-4">
            {{ \App\Models\SiteSetting::get('home_services_title', 'Our AI Data Annotation Services') }}
        </h2>
        <p class="text-base md:text-lg text-gray-600">
            {{ \App\Models\SiteSetting::get('home_services_subtitle', "Every AI project has different data requirements. That's why Marveit provides specialized annotation solutions across multiple data types and machine learning applications.") }}
        </p>
    </div>

    @php
        $serviceMeta = [
            'computer-vision' => [
                'capabilities_heading' => 'Our image annotation capabilities include:',
                'intro' => 'Transform raw images into structured training data for computer vision and image recognition models.',
                'description' => 'Our image annotation services help AI developers identify, classify and understand objects, people and visual elements within images.',
                'ideal_for' => 'Ideal for: Computer vision, medical imaging, retail analytics, agriculture and autonomous systems.',
                'button_text' => 'Explore Image Annotation Services',
            ],

            'video-annotation' => [
                'capabilities_heading' => 'Our video annotation capabilities include:',
                'intro' => 'Turn video footage into structured, frame-level datasets for intelligent video analysis and computer vision applications.',
                'description' => 'Marveit helps AI teams label objects, track movements and identify activities across video sequences.',
                'ideal_for' => 'Ideal for: Autonomous driving, surveillance analytics, sports analytics, smart retail and video intelligence.',
                'button_text' => 'Explore Video Annotation Services',
            ],

            'nlp' => [
                'capabilities_heading' => 'Our text annotation capabilities include:',
                'intro' => 'Build smarter language models with accurately labeled text datasets.',
                'description' => 'Our NLP annotation services support natural language processing, conversational AI and large language model development through structured human-reviewed text annotation.',
                'ideal_for' => 'Ideal for: Chatbots, virtual assistants, conversational AI, search engines and generative AI applications.',
                'button_text' => 'Explore NLP Annotation Services',
            ],

            'audio-annotation' => [
                'capabilities_heading' => 'Our audio annotation capabilities include:',
                'intro' => 'Convert raw audio recordings into structured datasets for speech recognition, voice assistants and audio intelligence systems.',
                'description' => 'Our audio annotation teams help organize and label speech and sound data according to your project guidelines.',
                'ideal_for' => 'Ideal for: Speech recognition, voice AI, conversational assistants and audio processing systems.',
                'button_text' => 'Explore Audio Annotation Services',
            ],

            'lidar-3d' => [
                'capabilities_heading' => 'Our LiDAR and 3D annotation capabilities include:',
                'intro' => 'Develop more reliable spatial AI datasets with specialized LiDAR and 3D point cloud annotation.',
                'description' => 'We help AI developers transform complex spatial data into structured labels for object detection, scene understanding and autonomous systems.',
                'ideal_for' => 'Ideal for: Autonomous vehicles, robotics, smart transportation and advanced computer vision.',
                'button_text' => 'Explore LiDAR & 3D Annotation Services',
            ],

            'data-collection' => [
                'capabilities_heading' => 'Our data collection capabilities include:',
                'intro' => 'Quality AI training begins with the right dataset.',
                'description' => 'Marveit provides custom data collection solutions to help businesses acquire relevant, diverse and structured datasets for machine learning and artificial intelligence applications.',
                'ideal_for' => 'We align collection requirements with your project objectives, dataset specifications and applicable privacy requirements.',
                'button_text' => 'Explore AI Data Collection Services',
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        @forelse ($services as $service)

            @php
                $meta = $serviceMeta[$service->slug] ?? [];

                // Safely handle features from Admin Panel
                $features = $service->features ?? [];

                if (is_string($features)) {
                    $decodedFeatures = json_decode($features, true);

                    if (json_last_error() === JSON_ERROR_NONE && is_array($decodedFeatures)) {
                        $features = $decodedFeatures;
                    } else {
                        $features = preg_split('/[\r\n]+/', $features, -1, PREG_SPLIT_NO_EMPTY);
                    }
                }

                if (!is_array($features) && !($features instanceof \Traversable)) {
                    $features = [];
                }

                $features = collect($features)
                    ->filter(fn ($feature) => is_string($feature) || is_numeric($feature))
                    ->map(fn ($feature) => trim((string) $feature))
                    ->filter()
                    ->values();
            @endphp

            <div class="p-8 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between bg-white group text-left h-full">

                <div class="flex-grow flex flex-col">

                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center justify-center h-14 w-14 p-3.5 rounded-xl bg-blue-100 text-blue-600 transition-transform group-hover:scale-105">
                            <i data-feather="{{ $service->icon ?: 'database' }}" class="w-6 h-6"></i>
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-blue-600 mb-3 hover:text-blue-700 transition-colors leading-snug">
                        {{ $service->title }}
                    </h3>

                    @php
                        $shortText = trim((string) ($service->short_description ?? ''));
                        $fullText = trim((string) ($service->description ?? ''));
                        $capHeading = $service->capabilities_heading ?: ($meta['capabilities_heading'] ?? null);
                        $idealFor = $service->ideal_for ?: ($meta['ideal_for'] ?? null);
                        $normalizedShort = preg_replace('/\s+/', ' ', $shortText);
                        $normalizedFull = preg_replace('/\s+/', ' ', $fullText);
                        $showFullBelowShort = $fullText !== '' && $normalizedFull !== $normalizedShort && !str_contains($normalizedFull, $normalizedShort);
                    @endphp

                    @if ($shortText !== '' || $fullText !== '')
                        <div class="space-y-2.5 mb-4 text-gray-600 text-sm leading-relaxed">
                            @if ($shortText !== '')
                                @foreach (array_filter(array_map('trim', explode("\n", $shortText))) as $descLine)
                                    <p>{{ $descLine }}</p>
                                @endforeach
                            @endif
                            @if ($showFullBelowShort || ($shortText === '' && $fullText !== ''))
                                @foreach (array_filter(array_map('trim', explode("\n", $fullText))) as $fullLine)
                                    <p>{{ $fullLine }}</p>
                                @endforeach
                            @endif
                        </div>
                    @else
                        @if (!empty($meta['intro']))
                            <p class="text-sm text-gray-700 leading-relaxed mb-3">
                                {{ $meta['intro'] }}
                            </p>
                        @endif
                        @if (!empty($meta['description']))
                            <p class="text-sm text-gray-600 leading-relaxed mb-4">
                                {{ $meta['description'] }}
                            </p>
                        @endif
                    @endif

                    @if ($features->isNotEmpty())

                        @if (!empty($capHeading))
                            <p class="text-xs font-semibold text-gray-800 mb-2">
                                {{ $capHeading }}
                            </p>
                        @endif

                        <ul class="space-y-1.5 mb-4 text-xs text-gray-600">
                            @foreach ($features as $feature)
                                <li class="flex items-start gap-2">
                                    <i data-feather="check" class="w-3.5 h-3.5 text-blue-500 flex-shrink-0 mt-0.5"></i>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>

                    @endif

                    @if (!empty($idealFor))
                        <p class="text-xs text-gray-600 leading-relaxed pt-3 border-t border-gray-100 mb-6">
                            {{ $idealFor }}
                        </p>
                    @endif

                </div>

                <a href="{{ route('services.show', $service->slug) }}"
                    class="mt-auto self-start inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white border border-blue-100 hover:border-blue-600 transition-all duration-200 hover:-translate-y-0.5">

                    <span>{{ $service->button_text ?: ($meta['button_text'] ?? 'Explore service') }}</span>

                    <i data-feather="arrow-right" class="w-3.5 h-3.5"></i>
                </a>

            </div>

        @empty

            <div class="col-span-3 text-center py-12 text-gray-500">
                No services configured yet.
            </div>

        @endforelse

    </div>

    <div class="text-center mt-12">
        <a href="{{ route('services.index') }}"
            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-xs sm:text-sm font-medium bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white border border-blue-100 hover:border-blue-600 transition-all duration-200 hover:-translate-y-0.5">

            <span>{{ \App\Models\SiteSetting::get('home_services_btn', 'View All Data Annotation Services') }}</span>

            <i data-feather="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>

</section>



    <!-- Why Choose Us / Quality Pillars -->
    <section id="about" class="home-section w-[calc(100%-1.5rem)] sm:w-auto container mx-auto px-6 py-20 md:py-28 relative z-10">
        <div class="max-w-3xl mx-auto text-center mb-14">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight mb-4">
                {{ \App\Models\SiteSetting::get('home_why_title', 'Why Choose Marveit for Data Annotation Services?') }}
            </h2>
            <p class="text-base md:text-lg text-gray-600 leading-relaxed">
                {{ \App\Models\SiteSetting::get('home_why_subtitle', 'Choosing the right data annotation company can directly influence your AI development workflow, dataset quality and project efficiency. At Marveit, we combine human expertise, structured workflows and quality-focused operations to deliver annotation solutions that align with your business objectives.') }}
            </p>
        </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $pillars = $qualityPillars ?? null;
                    if (empty($pillars) || (is_countable($pillars) && count($pillars) === 0)) {
                        $pillars = \App\Models\QualityPillar::where('is_active', true)->whereIn('target_page', ['home', 'both'])->orderBy('sort_order')->get();
                        if ($pillars->isEmpty()) {
                            $pillars = \App\Models\QualityPillar::orderBy('sort_order')->get();
                        }
                    }
                @endphp
                @foreach ($pillars as $pillar)
                    <div class="p-8 rounded-2xl bg-white shadow-sm hover:shadow-md transition-all duration-300 flex flex-col text-left h-full">
                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-6">
                            <i data-feather="{{ $pillar->icon ?? 'check-circle' }}" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-xl font-bold text-blue-600 mb-3 hover:text-blue-700 transition-colors leading-snug">
                            {{ $pillar->title }}
                        </h3>
                        <div class="space-y-2.5 text-gray-600 text-sm leading-relaxed">
                            @php
                                $pillarLines = array_filter(array_map('trim', explode("\n", (string) $pillar->description)));
                                $inList = false;
                            @endphp
                            @foreach ($pillarLines as $line)
                                @if (str_starts_with($line, '- ') || str_starts_with($line, '* '))
                                    @if (!$inList)
                                        @php $inList = true; @endphp
                                        <ul class="space-y-1.5 text-xs text-gray-600 py-1">
                                    @endif
                                    <li class="flex items-start gap-2">
                                        <i data-feather="check" class="w-3.5 h-3.5 text-blue-500 flex-shrink-0 mt-0.5"></i>
                                        <span>{{ trim(substr($line, 2)) }}</span>
                                    </li>
                                @else
                                    @if ($inList)
                                        @php $inList = false; @endphp
                                        </ul>
                                    @endif
                                    <p>{{ $line }}</p>
                                @endif
                            @endforeach
                            @if ($inList)
                                </ul>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Bottom CTA Sub-block -->
            <div class="mt-12 text-center max-w-xl mx-auto">
                <div class="inline-flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center gap-1.5 px-6 py-3 rounded-full text-xs md:text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                        <span>{{ \App\Models\SiteSetting::get('home_why_btn', 'Discuss Your Project With Marveit') }}</span>
                        <i data-feather="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>
    </section>

    <!-- Our Data Annotation Process -->
    @php
        $processSteps = \App\Models\SiteSetting::getJson('home_process_steps', \App\Filament\Pages\ManageHomepageContent::defaultProcessSteps());
    @endphp
    <section id="process" class="home-section w-[calc(100%-1.5rem)] sm:w-auto container mx-auto px-6 py-20 md:py-28 relative z-10">
        <div class="max-w-3xl mx-auto text-center mb-14">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight mb-4">
                {{ \App\Models\SiteSetting::get('home_process_title', 'Our Data Annotation Process') }}
            </h2>
            <p class="text-base md:text-lg text-gray-600 leading-relaxed">
                {{ \App\Models\SiteSetting::get('home_process_para_1', 'A reliable annotation project needs more than skilled annotators. It requires a clear process, consistent communication and measurable quality standards.') }}
            </p>
            <p class="text-base md:text-lg text-gray-600 leading-relaxed mt-2">
                {{ \App\Models\SiteSetting::get('home_process_para_2', 'At Marveit, we follow a structured workflow designed to keep your project organized from initial requirements to final dataset delivery.') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($processSteps as $proc)
                <div class="p-8 rounded-2xl bg-white shadow-sm hover:shadow-md transition-all duration-300 flex flex-col text-left h-full">
                    <span class="inline-flex items-center self-start px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 mb-4">
                        {{ $proc['step'] ?? '' }}
                    </span>
                    <h3 class="text-lg font-bold text-gray-900 mb-3 leading-snug">
                        {{ $proc['title'] ?? '' }}
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {{ $proc['desc'] ?? '' }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 text-center max-w-xl mx-auto">
            <p class="text-sm text-gray-600 mb-5">
                {{ \App\Models\SiteSetting::get('home_process_bottom_text', 'From pilot to production, Marveit keeps your data annotation workflow organized, measurable and scalable.') }}
            </p>
            <a href="{{ route('free-trial') }}"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full text-xs md:text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span>{{ \App\Models\SiteSetting::get('home_process_btn', 'Start Your Pilot Project') }}</span>
                <i data-feather="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </section>

    <!-- Industries Section -->
    <section id="industries" class="home-section w-[calc(100%-1.5rem)] sm:w-auto container mx-auto px-6 py-20 md:py-28 relative z-10">
        <div class="max-w-3xl mx-auto text-center mb-14">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight mb-4">
                {{ \App\Models\SiteSetting::get('home_industries_title', 'Data Annotation Solutions Across Industries') }}
            </h2>
            <p class="text-base md:text-lg text-gray-600 leading-relaxed">
                {{ \App\Models\SiteSetting::get('home_industries_subtitle', 'Different industries require different types of training data, annotation standards and quality controls. Marveit supports businesses across multiple sectors with specialized data annotation and collection services.') }}
            </p>
        </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $industriesList = $industries ?? null;
                    if (empty($industriesList) || (is_countable($industriesList) && count($industriesList) === 0)) {
                        $industriesList = \App\Models\Industry::where('is_active', true)->orderBy('sort_order')->get();
                        if ($industriesList->isEmpty()) {
                            $industriesList = \App\Models\Industry::orderBy('sort_order')->get();
                        }
                    }
                @endphp
                @foreach ($industriesList as $industry)
                    <div id="{{ $industry->slug }}"
                        class="scroll-mt-28 bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between text-left group h-full">
                        <div class="flex-grow flex flex-col">
                            <div
                                class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-6 group-hover:scale-105 transition-transform">
                                <i data-feather="{{ $industry->icon ?? 'box' }}" class="w-6 h-6"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors mb-3 leading-snug"
                                style="min-height: 56px;">
                                {{ $industry->name }}
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6" style="min-height: 48px;">
                                {{ $industry->short_description }}
                            </p>
                            @if (!empty($industry->what_we_label))
                                <div class="pt-4 border-t border-gray-100 mb-6 flex-grow flex flex-col">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-600 block mb-2">What we label:</span>
                                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed" style="min-height: 72px;">
                                        {{ implode(', ', (array) $industry->what_we_label) }}
                                    </p>
                                </div>
                            @endif
                        </div>
                        @if (!empty($industry->tags))
                            <div class="flex flex-wrap gap-2 pt-4 mt-auto" style="min-height: 70px; align-content: flex-start;">
                                @foreach ((array) $industry->tags as $tag)
                                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                        {{ $tag }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Bottom CTA Sub-block -->
            <div class="mt-16 text-center max-w-xl mx-auto">
                <a href="{{ route('industries') }}"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full text-xs md:text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <span>{{ \App\Models\SiteSetting::get('home_industries_btn', 'Find the Right Annotation Solution for Your Industry') }}</span>
                    <i data-feather="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
    </section>

    <!-- Annotation Tools and Platforms We Work With -->
    @include('partials.annotation-tools')

    <!-- Quality-Driven Capabilities Metrics Strip -->
    @php
        $metricsItems = \App\Models\SiteSetting::getJson('home_metrics_items', \App\Filament\Pages\ManageHomepageContent::defaultMetricsItems());
    @endphp
    <section class="home-section w-[calc(100%-1.5rem)] sm:w-auto container mx-auto px-6 py-16 md:py-20 relative z-10">
        <div class="max-w-3xl mx-auto text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight mb-4">
                {{ \App\Models\SiteSetting::get('home_metrics_title', 'Quality-Driven Data Annotation Backed by Real Capabilities') }}
            </h2>
            <p class="text-sm md:text-base text-gray-600 leading-relaxed">
                {{ \App\Models\SiteSetting::get('home_metrics_subtitle', 'At Marveit, we focus on combining skilled human resources, structured workflows and quality assurance to support demanding AI data requirements.') }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-center">
            @foreach ($metricsItems as $metric)
                <div class="p-6 rounded-2xl bg-white shadow-sm">
                    <div class="text-3xl font-extrabold text-blue-600 mb-1">{{ $metric['value'] ?? '' }}</div>
                    <h3 class="text-sm font-bold text-gray-900 mb-1">{{ $metric['title'] ?? '' }}</h3>
                    <p class="text-xs text-gray-600">{{ $metric['desc'] ?? '' }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <p class="text-sm text-gray-600 mb-5">
                {{ \App\Models\SiteSetting::get('home_metrics_bottom_text', 'We believe meaningful results come from consistent processes, transparent communication and measurable quality standards.') }}
            </p>
            <a href="{{ route('contact') }}"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full text-xs md:text-sm font-semibold bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white border border-blue-100 hover:border-blue-600 transition-all duration-200 hover:-translate-y-0.5">
                <span>{{ \App\Models\SiteSetting::get('home_metrics_btn', 'Discuss Your AI Data Requirements') }}</span>
                <i data-feather="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </section>

    <!-- Built for Your AI Training Data Requirements -->
    @php
        $reqParagraphs = array_filter(array_map('trim', explode("\n", \App\Models\SiteSetting::get('home_req_paragraphs', implode("\n", [
            'Not every AI project follows the same annotation workflow.',
            'Some require precise object detection across thousands of images. Others need multilingual speech transcription, complex 3D point cloud labeling or human feedback for large language models.',
            "That's why we adapt our annotation approach around your actual requirements.",
            'Your AI project has unique requirements. Your data annotation partner should understand them.',
        ])))));
        $reqItems = array_filter(array_map('trim', explode("\n", \App\Models\SiteSetting::get('home_req_card_items', implode("\n", [
            'Custom annotation guidelines.',
            'Project-specific quality benchmarks.',
            'Dedicated project management.',
            'Scalable annotation capacity.',
            'Flexible delivery formats.',
            'Consistent quality review.',
            'Secure and confidential project handling.',
        ])))));
    @endphp
    <section class="home-section w-[calc(100%-1.5rem)] sm:w-auto container mx-auto px-6 py-16 md:py-20 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-4 text-left">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight leading-snug">
                    {{ \App\Models\SiteSetting::get('home_req_title', 'Built for Your AI Training Data Requirements') }}
                </h2>
                @foreach ($reqParagraphs as $reqPara)
                    <p class="text-sm md:text-base {{ $loop->last ? 'font-medium text-gray-700' : 'text-gray-600' }} leading-relaxed">
                        {{ $reqPara }}
                    </p>
                @endforeach
                <div class="pt-2">
                    <a href="{{ route('free-trial') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-xs sm:text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                        <span>{{ \App\Models\SiteSetting::get('home_req_btn', 'Request Your Free Pilot') }}</span>
                        <i data-feather="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="p-8 rounded-2xl bg-white shadow-sm">
                    <h3 class="text-base md:text-lg font-bold text-gray-900 mb-5">{{ \App\Models\SiteSetting::get('home_req_card_title', "Whether you're developing an early-stage AI model or managing an enterprise machine learning pipeline, Marveit works to provide:") }}</h3>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-gray-600">
                        @foreach ($reqItems as $item)
                            <li class="flex items-start gap-2.5">
                                <i data-feather="check" class="w-4 h-4 text-blue-600 flex-shrink-0 mt-0.5"></i>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Frequently Asked Questions -->
    <section id="faq" class="home-section w-[calc(100%-1.5rem)] sm:w-auto container mx-auto px-6 py-16 md:py-24 relative z-10">
        <div class="max-w-3xl mx-auto text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight mb-4">
                {{ \App\Models\SiteSetting::get('home_faq_title', 'Frequently Asked Questions About Data Annotation Services') }}
            </h2>
        </div>

        <div class="max-w-4xl mx-auto grid grid-cols-1 gap-4">
            @foreach ($homeFaqs as $idx => $faq)
                <details class="group rounded-2xl bg-white p-6 shadow-sm" {{ $idx === 0 ? 'open' : '' }}>
                    <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-gray-900 text-sm md:text-base">
                        <h3>{{ $faq['q'] ?? '' }}</h3>
                        <i data-feather="chevron-down" class="w-4 h-4 text-blue-600 flex-shrink-0 transition-transform group-open:rotate-180"></i>
                    </summary>
                    <p class="mt-3 text-xs md:text-sm text-gray-600 leading-relaxed">
                        {{ $faq['a'] ?? '' }}
                    </p>
                </details>
            @endforeach
        </div>
    </section>

    <!-- Bottom CTA Section -->
    <section id="sample-data-cta" class="home-section w-[calc(100%-1.5rem)] sm:w-auto container mx-auto px-6 text-center relative z-10"
             style="padding: clamp(64px, 8vw, 110px) 24px;">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight mb-4">
                {{ \App\Models\SiteSetting::get('home_cta_title', "Let's Build Better AI With High-Quality Training Data") }}
            </h2>
            <p class="text-base md:text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed mb-4">
                {{ \App\Models\SiteSetting::get('home_cta_description', 'Your AI models deserve more than just labeled datasets. They need structured, reliable and quality-verified training data. At Marveit, we combine human expertise, dedicated annotation teams and multi-stage quality assurance to help businesses develop better AI training datasets.') }}
            </p>
            <p class="text-sm md:text-base font-semibold text-gray-800 mb-8">
                {{ \App\Models\SiteSetting::get('home_cta_subtext', 'Start with a pilot. Evaluate our quality. Scale with confidence.') }}
            </p>
            <div class="home-cta-group justify-center pt-1">
                <a href="{{ route('free-trial') }}" class="home-btn-primary">
                    <span>{{ \App\Models\SiteSetting::get('home_cta_btn_primary', 'Request a Free Pilot') }}</span>
                    <i data-feather="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('contact') }}" class="home-btn-secondary">
                    <span>{{ \App\Models\SiteSetting::get('home_cta_btn_secondary', 'Get a Custom Quote') }}</span>
                </a>
            </div>
            <p class="mt-6 text-xs md:text-sm font-semibold text-blue-700 tracking-wide">
                {{ \App\Models\SiteSetting::get('home_cta_tagline', 'MARVEIT AI – Your Trusted Partner for AI Data Annotation & Collection.') }}
            </p>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const videoWrapper = document.getElementById('hero-video-wrapper');
            const video = document.getElementById('hero-native-video');
            const overlay = document.getElementById('hero-video-overlay');

            if (videoWrapper && video && overlay) {
                const playVideo = function () {
                    overlay.style.opacity = '0';
                    overlay.style.pointerEvents = 'none';
                    video.setAttribute('controls', 'controls');
                    video.play().catch(function (err) {
                        console.log('Video playback error:', err);
                    });
                };

                videoWrapper.addEventListener('click', function () {
                    if (video.paused) {
                        playVideo();
                    }
                });

                video.addEventListener('pause', function () {
                    if (video.currentTime === 0 || video.ended) {
                        overlay.style.opacity = '1';
                        overlay.style.pointerEvents = 'auto';
                        video.removeAttribute('controls');
                    }
                });

                video.addEventListener('ended', function () {
                    overlay.style.opacity = '1';
                    overlay.style.pointerEvents = 'auto';
                    video.removeAttribute('controls');
                });
            }
        });
    </script>
@endpush
