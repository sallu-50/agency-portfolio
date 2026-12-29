<!-- Annotation Tools and Platforms We Work With (Auto-Scrolling Marquee) -->
<section id="annotation-tools" class="home-section tools-section-pad w-[calc(100%-1.5rem)] sm:w-auto container mx-auto relative overflow-hidden">
    <style>
        .tools-section-pad {
            padding: 3.25rem 1.5rem;
        }

        @media (min-width: 768px) {
            .tools-section-pad {
                padding: 4.5rem 2rem;
            }
        }

        .tools-header {
            max-width: 48rem;
            margin: 0 auto 2rem auto;
            text-align: center;
            padding: 0 1rem;
        }

        .tools-marquee-wrap {
            position: relative;
            overflow: hidden;
            width: 100%;
            padding: 0.75rem 0;
        }

        .tools-formats-box {
            margin: 2.25rem auto 0 auto;
            padding: 1.75rem 1rem 0 1rem;
            border-top: 1px solid rgba(226, 232, 240, 0.8);
            text-align: center;
            max-width: 42rem;
        }

        .tools-formats-list {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 0.625rem;
            margin-bottom: 0.875rem;
        }

        .tools-format-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.4375rem 1rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            background-color: #ffffff;
            color: #1f2937;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
        }
        @keyframes tools-marquee-scroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .tools-marquee-track {
            display: flex;
            width: max-content;
            animation: tools-marquee-scroll 32s linear infinite;
            will-change: transform;
        }

        #annotation-tools:hover .tools-marquee-track {
            animation-play-state: paused;
        }

        @media (prefers-reduced-motion: reduce) {
            .tools-marquee-track {
                animation: none;
                overflow-x: auto;
            }
        }

        .tools-marquee-set {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            gap: 2.5rem;
            padding-right: 2.5rem;
        }

        @media (min-width: 640px) {
            .tools-marquee-set {
                gap: 3.5rem;
                padding-right: 3.5rem;
            }
        }

        @media (min-width: 768px) {
            .tools-marquee-set {
                gap: 4rem;
                padding-right: 4rem;
            }
        }
    </style>

    <div>
        <div class="w-full relative overflow-hidden">

            <!-- Header (Inside the Shadow Card) -->
            <div class="tools-header">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight mb-3">
                    {{ \App\Models\SiteSetting::get('home_tools_title', 'Annotation Tools & Platforms We Support') }}
                </h2>
                <p class="text-sm md:text-base text-gray-600 max-w-2xl mx-auto leading-relaxed">
                    {{ \App\Models\SiteSetting::get('home_tools_subtitle', 'Your annotation workflow should work with your existing technology stack. Marveit supports multiple annotation tools and platforms to help clients maintain their existing workflows and reduce unnecessary operational changes.') }}
                </p>
            </div>

            <!-- Marquee Container -->
            <div class="tools-marquee-wrap">
                <!-- Left Gradient Fade Mask -->
                <div class="pointer-events-none absolute left-0 top-0 bottom-0 w-16 sm:w-28 z-10" style="background: linear-gradient(to right, #f8fafc, rgba(248, 250, 252, 0.8), transparent);"></div>

                <!-- Right Gradient Fade Mask -->
                <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-16 sm:w-28 z-10" style="background: linear-gradient(to left, #f8fafc, rgba(248, 250, 252, 0.8), transparent);"></div>

                <!-- Scrolling Track -->
                <div class="overflow-hidden w-full relative">
                    <div class="tools-marquee-track flex items-center">
                        @php
                            $toolsList = $annotationTools ?? null;
                            if (empty($toolsList) || (is_countable($toolsList) && count($toolsList) === 0)) {
                                if (\App\Models\AnnotationTool::count() === 0) {
                                    (new \Database\Seeders\AnnotationToolSeeder())->run();
                                }
                                $toolsList = \App\Models\AnnotationTool::where('is_active', true)->orderBy('sort_order')->get();
                                if ($toolsList->isEmpty()) {
                                    $toolsList = \App\Models\AnnotationTool::orderBy('sort_order')->get();
                                }
                            }
                        @endphp
                        @for ($set = 0; $set < 2; $set++)
                            <div class="tools-marquee-set" {!! $set > 0 ? 'aria-hidden="true"' : '' !!}>
                                @foreach ($toolsList as $tool)
                                    <div class="inline-flex items-center gap-2.5 shrink-0 transition-transform duration-200 hover:scale-105 cursor-default">
                                        {!! $tool->svg_logo !!}
                                        <span class="font-bold text-base md:text-lg tracking-tight text-gray-900">{{ $tool->name }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Export Formats -->
            @php
                $exportFormats = array_filter(array_map('trim', explode("\n", \App\Models\SiteSetting::get('home_tools_formats', "COCO JSON\nYOLO\nPascal VOC XML"))));
            @endphp
            <div class="tools-formats-box">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-600 mb-3">
                    {{ \App\Models\SiteSetting::get('home_tools_formats_label', 'Supported Annotation Export Formats') }}
                </p>
                <div class="tools-formats-list">
                    @foreach ($exportFormats as $format)
                        <span class="tools-format-pill">{{ $format }}</span>
                    @endforeach
                </div>
                <p class="text-xs text-gray-600">
                    {{ \App\Models\SiteSetting::get('home_tools_bottom_note', 'Our team can align project workflows with your preferred platform and data delivery requirements, subject to technical compatibility.') }}
                </p>
            </div>
        </div>
    </div>
</section>
