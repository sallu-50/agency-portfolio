@extends('layouts.app')

@section('title', \App\Models\SiteSetting::get('portfolio_meta_title', 'AI Data Annotation Case Studies & Portfolio | Marveit AI'))
@section('meta_description', \App\Models\SiteSetting::get('portfolio_meta_description', 'Explore AI data annotation case studies in computer vision, LiDAR, medical imaging, NLP, audio and data collection. See Marveit AI projects.'))
@section('canonical', \App\Models\SiteSetting::get('portfolio_canonical_url', 'https://marveit.com/portfolio'))
@section('meta_keywords', \App\Models\SiteSetting::get('portfolio_meta_keywords', 'AI Data Annotation Case Studies, Data Annotation Case Studies, AI Data Annotation Portfolio, Data Labeling Projects, Computer Vision Case Studies, Image Annotation Projects, LiDAR Annotation Projects, NLP Annotation Case Studies, Audio Annotation Projects, AI Training Data Projects, Data Collection Case Studies'))

@push('schema')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Portfolio', 'item' => route('portfolio')],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <div class="portfolio-showcase-wrapper pt-20 md:pt-24 pb-16 md:pb-24">
        <style>
            .portfolio-showcase-wrapper {
                background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
                min-height: 100vh;
            }
            .comparison-section-item {
                margin: 0 8px 44px 8px;
                padding-top: 36px;
                padding-bottom: 56px;
                background-color: #ffffff;
                border: none !important;
                outline: none !important;
                border-radius: 24px;
                box-shadow: 0 10px 30px -4px rgba(15, 23, 42, 0.08), 0 20px 40px -12px rgba(15, 23, 42, 0.06), 0 1px 3px rgba(15, 23, 42, 0.03);
                transition: box-shadow 0.3s ease;
            }
            .comparison-section-item:last-child {
                margin-bottom: 24px;
            }
            @media (min-width: 640px) {
                .comparison-section-item {
                    margin: 0 16px 52px 16px;
                    padding-top: 40px;
                    padding-bottom: 64px;
                }
            }
            @media (min-width: 1024px) {
                .comparison-section-item {
                    margin: 0 24px 60px 24px;
                    padding-top: 48px;
                    padding-bottom: 72px;
                }
            }
            .comparison-grid {
                display: grid;
                grid-template-columns: 1fr;
                gap: 24px;
                align-items: start;
                width: 100%;
            }
            @media (min-width: 640px) {
                .comparison-grid {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 24px;
                }
            }
            @media (min-width: 1024px) {
                .comparison-grid {
                    grid-template-columns: repeat(3, 1fr);
                    gap: 28px;
                }
            }
        </style>

        <!-- Page H1 Header (On-Page SEO & Accessibility) -->
        <section class="pt-4 pb-8 px-4 sm:px-6 md:px-8 text-center">
            <div class="container mx-auto max-w-4xl">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight mb-3">
                    AI Annotation <span class="text-blue-600">Case Studies &amp; Portfolio</span>
                </h1>
                <p class="text-sm sm:text-base text-gray-600 max-w-2xl mx-auto">
                    Explore interactive before-and-after annotation comparisons and verified production datasets across Computer Vision, LiDAR 3D, NLP, and Audio AI.
                </p>
            </div>
        </section>

        @if (isset($comparisons) && $comparisons->isNotEmpty())
            <!-- Dedicated Before & After Image Comparison Sections -->
            <div id="comparisons-showcase" class="w-full">
                @foreach ($comparisons as $section)
                    <section id="comparison-section-{{ $section->id }}"
                        class="comparison-section-item px-4 sm:px-6 md:px-8 relative overflow-hidden">
                        <div class="container mx-auto max-w-7xl">
                            <div class="text-left max-w-4xl mb-6 md:mb-8">
                                @if (filled($section->title))
                                    <h2
                                        class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight leading-tight mb-2.5">
                                        {{ $section->title }}
                                    </h2>
                                @endif

                                @if (filled($section->description))
                                    <p class="text-sm sm:text-base text-gray-600 leading-relaxed font-normal">
                                        {{ $section->description }}
                                    </p>
                                @endif
                            </div>

                            @php
                                $sliderItems = $section->getSliderItems();
                            @endphp

                            @if (!empty($sliderItems))
                                <div class="comparison-grid">
                                    @foreach ($sliderItems as $item)
                                        <div class="w-full overflow-hidden rounded-[18px]">
                                            @include('partials.before-after-slider', [
                                                'id' => $item['id'],
                                                'beforeImage' => $item['before'],
                                                'afterImage' => $item['after'],
                                                'beforeLabel' => '',
                                                'afterLabel' => '',
                                                'alt' => $item['alt'],
                                                'height' => '300px',
                                            ])
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </section>
                @endforeach
            </div>
        @endif

        <!-- Projects Grid Section -->
        <section id="portfolio-projects" class="py-12 md:py-16 px-4 sm:px-6 md:px-8">
            <div class="container mx-auto max-w-7xl">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                    <div class="max-w-2xl">
                        <span class="text-xs font-bold text-blue-600 uppercase tracking-wider block mb-2">
                            Our Portfolio Case Studies
                        </span>
                        <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">
                            Verified Production Datasets
                        </h2>
                    </div>

                    @if (isset($categories) && count($categories) > 1)
                        <div class="flex flex-wrap gap-2">
                            @foreach ($categories as $catKey => $catCount)
                                <a href="{{ route('portfolio', $catKey === 'all' ? [] : ['category' => $catKey]) }}#portfolio-projects"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold transition-all duration-200 {{ ($activeCategory ?? 'all') === $catKey ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-blue-50 hover:text-blue-600 shadow-xs' }}">
                                    <span>{{ $catKey === 'all' ? 'All Projects' : $catKey }}</span>
                                    <span class="text-[11px] opacity-75">({{ $catCount }})</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse ($projects as $project)
                        <div
                            class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 overflow-hidden flex flex-col group h-full">
                            <!-- Image Container -->
                            <div class="relative aspect-video overflow-hidden bg-gray-900">
                                <img src="{{ $project->image_url }}" alt="{{ $project->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-80">
                                </div>

                                <!-- Category Badge -->
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="inline-block px-3 py-1 rounded-full text-[11px] font-bold backdrop-blur-md bg-white/95 text-gray-800 shadow-xs">
                                        {{ $project->category }}
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="p-6 md:p-7 flex flex-col flex-grow justify-between">
                                <div>
                                    <h3
                                        class="text-lg md:text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors leading-snug">
                                        <a href="{{ route('portfolio.show', $project->slug) }}">
                                            {{ $project->title }}
                                        </a>
                                    </h3>

                                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed mb-6">
                                        {{ $project->short_description ?: Str::limit($project->description, 130) }}
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                                    <a href="{{ route('portfolio.show', $project->slug) }}"
                                        class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-700 transition">
                                        <span>Read Case Study</span>
                                        <i data-feather="arrow-right" class="w-3.5 h-3.5"></i>
                                    </a>

                                    <a href="{{ route('contact', ['service' => $project->category]) }}"
                                        class="text-xs bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white font-semibold px-3.5 py-1.5 rounded-full transition">
                                        Request Similar
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-16 bg-white rounded-2xl shadow-sm p-8">
                            <i data-feather="inbox" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
                            <h4 class="text-lg font-bold text-gray-700 mb-1">No Projects Found</h4>
                            <p class="text-xs text-gray-500 mb-4">No portfolio items found for this category at the moment.</p>
                            <a href="{{ route('portfolio', ['category' => 'all']) }}"
                                class="text-xs font-bold text-blue-600 hover:underline">
                                View all projects
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if ($projects->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $projects->links() }}
                    </div>
                @endif
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-16 md:py-20 mx-2 sm:mx-4 lg:mx-6 mt-6 bg-white rounded-3xl shadow-sm">
            <div class="container mx-auto px-6 text-center max-w-3xl">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight mb-4">
                    Ready to Scale Your Dataset Annotation?
                </h2>
                <p class="text-sm sm:text-base text-gray-600 mb-8 leading-relaxed">
                    Discuss your volume, guidelines, and deadlines with our technical architects for a fast 24-hour
                    turnaround pilot.
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('contact') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 px-8 rounded-full shadow-md hover:shadow-lg transition">
                        Speak to an Expert
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/before-after-slider.js') }}?v={{ filemtime(public_path('js/before-after-slider.js')) }}" defer></script>
@endpush
