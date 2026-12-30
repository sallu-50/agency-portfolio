<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    @php
        $seoSiteName = \App\Models\SiteSetting::get('site_name', config('app.name', 'Marveit AI'));
        $seoTitle = html_entity_decode(trim($__env->yieldContent('title', $seoSiteName . ' - High-Quality Data Annotation & AI Solutions')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $seoDescription = html_entity_decode(trim($__env->yieldContent('meta_description', 'Marveit AI delivers enterprise-grade human-in-the-loop data annotation, computer vision labeling, NLP text annotation, and audio transcription to accelerate ML models.')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $seoCanonical = trim($__env->yieldContent('canonical')) ?: url()->current();
        $seoRobots = trim($__env->yieldContent('meta_robots', 'index, follow, max-image-preview:large'));
        $seoOgType = trim($__env->yieldContent('og_type', 'website'));
        $seoOgImage = trim($__env->yieldContent('og_image')) ?: asset('image/team-1.jpg');

        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type' => ['Organization', 'ProfessionalService'],
            'name' => $seoSiteName,
            'url' => url('/'),
            'logo' => asset('image/Marveit ABCD.svg'),
            'email' => \App\Models\SiteSetting::get('contact_email', 'ebrahim@marveit.com'),
            'telephone' => \App\Models\SiteSetting::get('contact_phone', '+880 1753 499696'),
            'areaServed' => 'Worldwide',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => \App\Models\SiteSetting::get('office_address', 'Netrakona, Bangladesh'),
                'addressCountry' => 'BD',
            ],
            'sameAs' => array_values(array_filter([
                \App\Models\SiteSetting::get('linkedin_url'),
                \App\Models\SiteSetting::get('facebook_url'),
                \App\Models\SiteSetting::get('twitter_url'),
                \App\Models\SiteSetting::get('github_url'),
            ])),
        ];

        $websiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $seoSiteName,
            'url' => url('/'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('resources.index').'?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{!! str_replace(['<', '>'], ['&lt;', '&gt;'], $seoTitle) !!}</title>

    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ trim($__env->yieldContent('meta_keywords', 'Data annotation, computer vision, NLP annotation, audio transcription, LiDAR annotation, machine learning datasets')) }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">

    <!-- Open Graph / Social Meta -->
    <meta property="og:site_name" content="{{ $seoSiteName }}">
    <meta property="og:type" content="{{ $seoOgType }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoOgImage }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoOgImage }}">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')
    @stack('head')

    @php
        $ga4Id = trim((string) \App\Models\SiteSetting::get('ga4_measurement_id', ''));
        $gtmId = trim((string) \App\Models\SiteSetting::get('gtm_container_id', ''));
        $gscToken = trim((string) \App\Models\SiteSetting::get('google_site_verification', ''));
    @endphp
    @if ($gscToken !== '')
        <meta name="google-site-verification" content="{{ $gscToken }}">
    @endif
    @if ($gtmId !== '')
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',{{ json_encode($gtmId) }});</script>
    @endif
    @if ($ga4Id !== '')
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($ga4Id) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', {{ json_encode($ga4Id) }});
        </script>
    @endif

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#0E5EDD">

    <!-- Google Fonts: Plus Jakarta Sans & Inter (Non-blocking preload) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    </noscript>

    <!-- Stylesheets -->
    <link href="{{ asset('dist/output.css') }}?v={{ filemtime(public_path('dist/output.css')) }}" rel="stylesheet">

    <!-- Feather Icons CDN (Deferred to avoid render-blocking) -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js" defer></script>

    <style>
        :root {
            --font-sans: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 70px;
            font-family: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        body, input, button, select, textarea {
            font-family: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            letter-spacing: -0.011em;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        body,
        #main-content {
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            min-height: 100vh;
        }
        h1, h2, h3, h4, h5, h6 {
            letter-spacing: -0.025em;
            font-feature-settings: "cv02", "cv03", "cv04", "cv11";
        }
        .team-filter-btn.active {
            background-color: #0E5EDD;
            color: #ffffff;
            border-color: #0E5EDD;
            box-shadow: 0 4px 14px rgba(14, 94, 221, 0.25);
        }

        /* Subtle Interactive Button Hover Movement */
        button:not(#mobile-menu-button),
        [role="button"],
        .btn,
        .ft-submit-btn,
        .team-filter-btn,
        a.inline-flex[class*="rounded-full"],
        a.inline-flex[class*="rounded-lg"],
        a.inline-flex[class*="rounded-xl"],
        a.inline-block[class*="rounded-full"],
        a.inline-block[class*="rounded-lg"],
        a[class*="bg-blue-600"],
        a[class*="bg-gradient-to-r"],
        a[class*="bg-blue-50"][class*="rounded-full"],
        a[href*="free-trial"],
        a[href*="wa.me"] {
            transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s ease, background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
            will-change: transform;
        }

        button:not(#mobile-menu-button):hover,
        [role="button"]:hover,
        .btn:hover,
        .ft-submit-btn:hover,
        .team-filter-btn:hover,
        a.inline-flex[class*="rounded-full"]:hover,
        a.inline-flex[class*="rounded-lg"]:hover,
        a.inline-flex[class*="rounded-xl"]:hover,
        a.inline-block[class*="rounded-full"]:hover,
        a.inline-block[class*="rounded-lg"]:hover,
        a[class*="bg-blue-600"]:hover,
        a[class*="bg-gradient-to-r"]:hover,
        a[class*="bg-blue-50"][class*="rounded-full"]:hover,
        a[href*="free-trial"]:hover,
        a[href*="wa.me"]:hover {
            transform: translateY(-2px);
        }

        button:not(#mobile-menu-button):active,
        [role="button"]:active,
        .btn:active,
        .ft-submit-btn:active,
        .team-filter-btn:active,
        a.inline-flex[class*="rounded-full"]:active,
        a.inline-flex[class*="rounded-lg"]:active,
        a.inline-flex[class*="rounded-xl"]:active,
        a.inline-block[class*="rounded-full"]:active,
        a.inline-block[class*="rounded-lg"]:active,
        a[class*="bg-blue-600"]:active,
        a[class*="bg-gradient-to-r"]:active,
        a[class*="bg-blue-50"][class*="rounded-full"]:active,
        a[href*="free-trial"]:active,
        a[href*="wa.me"]:active {
            transform: translateY(0);
        }

        /* Subtle Arrow Nudge inside Buttons on Hover */
        button:hover i[data-feather="arrow-right"],
        button:hover svg.feather-arrow-right,
        a[class*="rounded-"]:hover i[data-feather="arrow-right"],
        a[class*="rounded-"]:hover svg.feather-arrow-right,
        a[class*="bg-"]:hover i[data-feather="arrow-right"],
        a[class*="bg-"]:hover svg.feather-arrow-right {
            transform: translateX(3px);
        }

        i[data-feather="arrow-right"],
        svg.feather-arrow-right {
            transition: transform 0.2s ease;
        }
    </style>

    @stack('styles')
</head>

<body class="font-sans @yield('body_class') text-gray-800 antialiased selection:bg-blue-600 selection:text-white" style="background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%); min-height: 100vh;">
    @if ($gtmId !== '')
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($gtmId) }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    <!-- Header Navigation -->
    @include('partials.header')

    <!-- Main Content -->
    <main id="main-content" class="@yield('main_class')">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Base Scripts -->
    <script>
        // Feather Icons initialization
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof feather !== 'undefined') {
                feather.replace();
            }

            // Mobile menu toggle
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function () {
                    mobileMenu.classList.toggle('hidden');
                });

                mobileMenu.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        mobileMenu.classList.add('hidden');
                    });
                });
            }

            // Conversion tracking helper (GA4 / GTM dataLayer)
            window.marveitTrackEvent = function (eventName, params) {
                if (typeof window.gtag === 'function') {
                    window.gtag('event', eventName, params || {});
                }
                if (Array.isArray(window.dataLayer)) {
                    window.dataLayer.push(Object.assign({ event: eventName }, params || {}));
                }
            };

            @if (session('conversion_event'))
                window.marveitTrackEvent({{ json_encode(session('conversion_event')) }}, { page_path: window.location.pathname });
            @endif

            @if (isset($errors) && $errors->any())
                window.marveitTrackEvent('form_validation_error', {
                    page_path: window.location.pathname,
                    error_fields: {{ json_encode($errors->keys()) }}
                });
            @endif

            document.querySelectorAll('form').forEach(function (formEl) {
                var started = false;
                formEl.addEventListener('focusin', function () {
                    if (!started) {
                        started = true;
                        window.marveitTrackEvent('form_start', {
                            page_path: window.location.pathname,
                            form_action: formEl.getAttribute('action') || ''
                        });
                    }
                });
            });

            document.querySelectorAll('a[href*="wa.me"]').forEach(function (el) {
                el.addEventListener('click', function () {
                    window.marveitTrackEvent('whatsapp_click', { link_url: el.href });
                });
            });

            document.querySelectorAll('a[href*="free-trial"], a[href*="contact"]').forEach(function (el) {
                el.addEventListener('click', function () {
                    window.marveitTrackEvent('cta_click', { cta_text: (el.textContent || '').trim(), target_url: el.href });
                });
            });
        });
    </script>

    @stack('scripts')
</body>

</html>
