@extends('layouts.app')

@section('title', 'About Us - Marveit AI | Human-in-the-Loop Data Annotation')
@section('meta_description', 'Learn about Marveit AI—multi-stage QA, NDA-protected data annotation from ' . \App\Models\SiteSetting::get('office_address', 'Mymensingh, Bangladesh') . ', and 24-hour pilot turnaround.')

@push('styles')
    <style>
        .about-page-bg {
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            min-height: 100vh;
            padding-top: 6rem;
        }

        @media (min-width: 768px) {
            .about-page-bg {
                padding-top: 7rem;
            }
        }

        .about-hero-section {
            padding-top: 4rem;
            padding-bottom: 3.5rem;
        }

        @media (min-width: 768px) {
            .about-hero-section {
                padding-top: 5rem;
                padding-bottom: 4.5rem;
            }
        }

        /* Mission Section Spacing */
        .about-mission-section {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }

        @media (min-width: 768px) {
            .about-mission-section {
                padding-top: 4rem;
                padding-bottom: 4rem;
            }
        }

        @media (min-width: 1024px) {
            .about-mission-section {
                padding-top: 5rem;
                padding-bottom: 5rem;
            }
        }

        .about-pillars-section {
            padding-top: 3rem;
            padding-bottom: 3.5rem;
        }

        @media (min-width: 768px) {
            .about-pillars-section {
                padding-top: 4rem;
                padding-bottom: 4.5rem;
            }
        }

        .about-cta-section {
            padding-top: 1.5rem;
            padding-bottom: 5rem;
        }

        .about-metric-card {
            background-color: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.75);
            border-radius: 1rem;
            padding: 1.35rem 1.25rem;
            box-shadow: 0 2px 8px -2px rgba(15, 23, 42, 0.03);
        }

        /* Company Profile Card */
        .about-profile-card {
            background-color: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.85);
            border-radius: 1.25rem;
            padding: 1.5rem;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
        }

        @media (min-width: 768px) {
            .about-profile-card {
                padding: 2rem;
            }
        }

        .about-card {
            background-color: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 1.25rem;
            padding: 2rem;
            box-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.04), 0 1px 3px 0 rgba(15, 23, 42, 0.02);
            transition: all 0.25s ease;
        }

        .about-card:hover {
            background-color: #ffffff;
            border-color: rgba(147, 197, 253, 0.9);
            box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.08), 0 4px 10px -2px rgba(15, 23, 42, 0.03);
            transform: translateY(-3px);
        }

        .about-icon-box {
            width: 3.25rem;
            height: 3.25rem;
            padding: 0.75rem;
            border-radius: 0.875rem;
            background-color: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-bottom: 1.5rem;
        }

        /* Profile Icons & Row Spacing */
        .about-profile-list {
            display: flex;
            flex-direction: column;
            gap: 1.35rem;
        }

        .about-profile-row {
            display: flex;
            align-items: flex-start;
            gap: 1.125rem;
        }

        .about-profile-icon {
            width: 2.75rem;
            height: 2.75rem;
            min-width: 2.75rem;
            padding: 0;
            border-radius: 0.875rem;
            background-color: #eff6ff;
            color: #2563eb;
            border: 1px solid #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .about-profile-icon svg {
            width: 1.125rem;
            height: 1.125rem;
        }

        .about-cta-card {
            background-color: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.85);
            border-radius: 1.5rem;
            padding: 3rem 1.75rem;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
        }

        @media (min-width: 768px) {
            .about-cta-card {
                padding: 4rem 3rem;
            }
        }

        .about-cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.875rem 2.25rem;
            border-radius: 9999px;
            font-size: 0.9375rem;
            font-weight: 600;
            color: #ffffff;
            background-color: #2563eb;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.25);
            transition: all 0.2s ease;
        }

        .about-cta-btn:hover {
            background-color: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.32);
        }
    </style>
@endpush

@section('content')
    <div class="about-page-bg">

        <!-- Hero Section -->
        <section class="about-hero-section">
            <div class="container mx-auto px-6">
                <div class="max-w-3xl mx-auto text-center">

                    <h1
                        class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight mb-5 leading-tight">
                        About Marveit AI: <span class="text-blue-600">Human-in-the-Loop Precision for Production AI</span>
                    </h1>

                    <p class="text-base md:text-lg text-gray-600 leading-relaxed mb-10">
                        Operating from {{ \App\Models\SiteSetting::get('office_address', 'Mymensingh, Bangladesh') }} and
                        partnering with machine learning teams worldwide, Marveit AI builds auditable, high-accuracy
                        training datasets across computer vision, NLP, audio, video, and LiDAR.
                    </p>

                    <!-- Key Metrics Strip -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 max-w-3xl mx-auto">

                        <div class="about-metric-card">
                            <div class="text-2xl md:text-3xl font-extrabold text-blue-600">99.8%</div>
                            <div class="text-xs text-gray-500 font-medium mt-1">Precision Quality SLA</div>
                        </div>

                        <div class="about-metric-card">
                            <div class="text-2xl md:text-3xl font-extrabold text-gray-900">24h</div>
                            <div class="text-xs text-gray-500 font-medium mt-1">Within 24 Hours Turnaround</div>
                        </div>

                        <div class="about-metric-card">
                            <div class="text-2xl md:text-3xl font-extrabold text-blue-600">{{ $teamCount }}</div>
                            <div class="text-xs text-gray-500 font-medium mt-1">Core Specialists &amp; Leads</div>
                        </div>

                        <div class="about-metric-card">
                            <div class="text-2xl md:text-3xl font-extrabold text-gray-900">100%</div>
                            <div class="text-xs text-gray-500 font-medium mt-1">NDA &amp; Client IP Ownership</div>
                        </div>

                    </div>
                </div>
            </div>
        </section>


        <!-- Mission & Operational Overview -->
        <section class="about-mission-section">
            <div class="container mx-auto px-5 sm:px-6 lg:px-8">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

                    <!-- Left Content -->
                    <div class="lg:col-span-7 space-y-5">

                        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 leading-snug">
                            Why AI Teams Choose Marveit for Mission-Critical Ground Truth
                        </h2>

                        <p class="text-sm md:text-base text-gray-600 leading-7">
                            Machine learning models are only as reliable as the labels they train on. Instead of
                            crowdsourcing to unverified workers, Marveit AI organizes dedicated, calibrated annotation pods
                            led by experienced team leads and senior QA engineers.
                        </p>

                        <p class="text-sm md:text-base text-gray-600 leading-7">
                            Across {{ $serviceCount }} specialized annotation workflows or custom multi-modal labeling
                            schemas, every batch moves through annotator execution, peer review, and senior QA
                            verification—delivered with an accuracy report and backed by a signed mutual NDA.
                        </p>

                    </div>

                    <!-- Company Snapshot Card -->
                    <div class="lg:col-span-5">

                        <div class="about-profile-card">

                            <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-4 mb-6">
                                Company &amp; Operations Profile
                            </h3>

                            <div class="about-profile-list">

                                <!-- Office Address -->
                                <div class="about-profile-row">

                                    <div class="about-profile-icon">
                                        <i data-feather="map-pin"></i>
                                    </div>

                                    <div class="min-w-0 flex-1 pt-0.5">
                                        <div class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">
                                            Office Address
                                        </div>

                                        <div class="text-sm font-semibold text-gray-900 leading-relaxed break-words">
                                            {{ \App\Models\SiteSetting::get('office_address', 'Mymensingh, Bangladesh') }}
                                        </div>
                                    </div>

                                </div>

                                <!-- Response & Pilot SLA -->
                                <div class="about-profile-row">

                                    <div class="about-profile-icon">
                                        <i data-feather="clock"></i>
                                    </div>

                                    <div class="min-w-0 flex-1 pt-0.5">
                                        <div class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">
                                            Response &amp; Pilot SLA
                                        </div>

                                        <div class="text-sm font-semibold text-gray-900 leading-relaxed">
                                            {{ \App\Models\SiteSetting::get('sla_response_time', 'Within 24 hours') }}
                                        </div>
                                    </div>

                                </div>

                                <!-- Security & Confidentiality -->
                                <div class="about-profile-row">

                                    <div class="about-profile-icon">
                                        <i data-feather="shield"></i>
                                    </div>

                                    <div class="min-w-0 flex-1 pt-0.5">
                                        <div class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">
                                            Security &amp; Confidentiality
                                        </div>

                                        <div class="text-sm font-semibold text-gray-900 leading-relaxed">
                                            Mutual NDA, RBAC &amp; Zero Public Model Training
                                        </div>
                                    </div>

                                </div>

                                <!-- Direct Contact -->
                                <div class="about-profile-row">

                                    <div class="about-profile-icon">
                                        <i data-feather="mail"></i>
                                    </div>

                                    <div class="min-w-0 flex-1 pt-0.5">
                                        <div class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">
                                            Direct Contact
                                        </div>

                                        <a href="mailto:{{ \App\Models\SiteSetting::get('contact_email', 'ebrahim@marveit.com') }}"
                                            class="text-sm font-semibold text-blue-600 hover:text-blue-700 hover:underline break-all inline-block">
                                            {{ \App\Models\SiteSetting::get('contact_email', 'ebrahim@marveit.com') }}
                                        </a>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- 6 Operational Pillars -->
        <section class="about-pillars-section">
            <div class="container mx-auto px-6">

                <div class="max-w-2xl mx-auto text-center mb-12">

                    <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mb-3">
                        How We Guarantee Reliable Labels
                    </h2>

                    <p class="text-sm md:text-base text-gray-600 leading-relaxed">
                        Accurate labels, predictable delivery, and careful data handling—backed by an auditable process from
                        pilot to full scale.
                    </p>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                    @php
                        $pillars = $qualityPillars ?? \App\Models\QualityPillar::where('is_active', true)->whereIn('target_page', ['about', 'both'])->orderBy('sort_order')->get();
                    @endphp

                    @foreach ($pillars as $pillar)

                        <div class="about-card flex flex-col">

                            <div class="about-icon-box">
                                <i data-feather="{{ $pillar->icon ?? 'check-circle' }}" class="w-6 h-6"></i>
                            </div>

                            <h3 class="text-lg font-bold text-gray-900 mb-2">
                                {{ $pillar->title }}
                            </h3>

                            <p class="text-sm text-gray-600 leading-relaxed">
                                {{ $pillar->description }}
                            </p>

                        </div>

                    @endforeach

                </div>
            </div>
        </section>


        <!-- Bottom CTA -->
        <section class="about-cta-section">
            <div class="container mx-auto px-6">

                <div class="about-cta-card text-center max-w-4xl mx-auto">

                    <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mb-4">
                        Ready to Evaluate Our Quality on Your Own Data?
                    </h2>

                    <p class="text-sm md:text-base text-gray-600 leading-relaxed max-w-2xl mx-auto mb-8">
                        Send a small sample and your guidelines. We sign an NDA first and deliver your pilot along with a QA
                        accuracy report within 24 hours.
                    </p>

                    <div>
                        <a href="{{ route('free-trial') }}" class="about-cta-btn">
                            <span>Start Free Trial</span>
                            <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>

                </div>
            </div>
        </section>

    </div>
@endsection