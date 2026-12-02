@extends('frontEnd.layouts.master')

@section('title', 'Pure Taste of Nature - ' . ($generalsetting->name ?? 'OnekkisuBD'))

@push('seo')
    <meta name="app-url" content="{{ url('/') }}" />
    <meta name="robots" content="index, follow" />
    <meta name="description"
        content="Handcrafted premium tea, collected from authentic sources to bring you a healthier and happier life. 100% Organic & Natural." />
    <meta name="keywords" content="tea, organic tea, green tea, roselle tea, orthodox black tea, bangladesh tea" />
    <meta property="og:title" content="OnekkisuBD - Experience The Pure Taste Of Nature" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url('/') }}" />
    @php
        $firstHeroSlide = isset($sliders) && $sliders->count() > 0 ? $sliders->first() : null;
        $preloadDesktopHero = $firstHeroSlide && $firstHeroSlide->image ? asset($firstHeroSlide->image) : asset('images/hero.webp');
        $preloadTabletHero = $firstHeroSlide && $firstHeroSlide->tablet_image ? asset($firstHeroSlide->tablet_image) : $preloadDesktopHero;
        $preloadMobileHero = $firstHeroSlide && $firstHeroSlide->mobile_image ? asset($firstHeroSlide->mobile_image) : $preloadDesktopHero;
    @endphp
    <meta property="og:image" content="{{ $preloadDesktopHero }}" />
    <meta property="og:description"
        content="Handcrafted premium tea, collected from authentic sources to bring you a healthier and happier life." />
    <!-- Preload LCP Hero Banner for immediate discovery (Mobile, Tablet & Desktop) -->
    <link rel="preload" as="image" href="{{ $preloadMobileHero }}" media="(max-width: 767px)" fetchpriority="high" />
    <link rel="preload" as="image" href="{{ $preloadTabletHero }}" media="(min-width: 768px) and (max-width: 1023px)" fetchpriority="high" />
    <link rel="preload" as="image" href="{{ $preloadDesktopHero }}" media="(min-width: 1024px)" fetchpriority="high" />
@endpush

@section('content')
    <div class="claude-theme">

        @php
            $productImages = [
                29 => 'images/products/black-tea.webp',
                11 => 'images/products/green-tea-jar.webp',
                10 => 'images/products/roselle-tea.webp',
                9 => 'images/products/green-tea-cup.webp',
                6 => 'images/products/gold-tea.webp',
                43 => 'images/products/roselle-pack.webp',
                38 => 'images/products/chamomile.webp',
                36 => 'images/products/tea-jar.webp',
            ];
        @endphp

        <!-- ==========================================================================
                         SECTION 1: BENTO 4-IMAGE HERO SLIDER & PROMO BANNERS
                         ========================================================================== -->
        <style>
            .bento-hero-section {
                background: #faf8f4;
                padding: 16px 0 28px;
            }
            .bento-hero-container {
                width: 100%;
                max-width: 100%;
                margin: 0 auto;
                padding: 0 12px;
            }
            @media (min-width: 640px) {
                .bento-hero-container {
                    padding: 0 20px;
                }
            }
            .bento-hero-grid {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
                align-items: start;
            }
            @media (min-width: 1024px) {
                .bento-hero-grid {
                    grid-template-columns: 1080fr 770fr;
                    gap: 16px;
                    align-items: start;
                }
            }
            .bento-slider-box {
                position: relative;
                width: 100%;
                aspect-ratio: 750 / 480;
                overflow: hidden;
                border-radius: 16px;
                background: #f3f1eb;
                box-shadow: 0 4px 16px rgba(10, 33, 27, 0.06);
            }
            @media (min-width: 768px) and (max-width: 1023px) {
                .bento-slider-box {
                    aspect-ratio: 960 / 580;
                }
            }
            @media (min-width: 1024px) {
                .bento-slider-box {
                    aspect-ratio: 1080 / 640;
                }
            }
            .claude-theme .bento-slider-track {
                position: absolute !important;
                inset: 0 !important;
                display: flex !important;
                width: 100% !important;
                height: 100% !important;
                transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1) !important;
                will-change: transform;
            }
            .claude-theme .bento-slider-slide {
                display: block !important;
                flex: 0 0 100% !important;
                width: 100% !important;
                height: 100% !important;
                overflow: hidden;
            }
            .claude-theme .bento-slider-slide picture,
            .claude-theme .bento-promo-card picture {
                display: block !important;
                width: 100% !important;
                height: 100% !important;
            }
            .claude-theme .bento-slider-slide img,
            .claude-theme .bento-promo-card img {
                display: block !important;
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
            }
            .bento-promo-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                align-content: start;
            }
            @media (min-width: 1024px) {
                .bento-promo-grid {
                    gap: 16px;
                }
            }
            .bento-promo-card {
                display: block;
                overflow: hidden;
                border-radius: 16px;
                background: #ffffff;
                box-shadow: 0 4px 16px rgba(10, 33, 27, 0.06);
            }
            .bento-promo-card img {
                transition: transform 0.3s ease;
            }
            .bento-promo-card:hover img {
                transform: scale(1.02);
            }
            .bento-promo-top {
                grid-column: 1 / -1;
                aspect-ratio: 750 / 286;
                width: 100%;
            }
            .bento-promo-bottom {
                grid-column: span 1;
                aspect-ratio: 365 / 286;
                width: 100%;
            }
            @media (min-width: 768px) and (max-width: 1023px) {
                .bento-promo-top {
                    aspect-ratio: 960 / 366;
                }
                .bento-promo-bottom {
                    aspect-ratio: 470 / 368;
                }
            }
            @media (min-width: 1024px) {
                .bento-promo-top {
                    aspect-ratio: 770 / 312;
                }
                .bento-promo-bottom {
                    aspect-ratio: 377 / 312;
                }
            }
            .claude-theme .bento-nav-btn {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                z-index: 15;
                width: 36px !important;
                height: 36px !important;
                border-radius: 50% !important;
                border: none !important;
                background-color: rgba(255, 255, 255, 0.92) !important;
                color: #0a211b !important;
                display: flex !important;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                opacity: 0;
                transition: opacity 0.2s ease, background-color 0.2s ease;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.18);
            }
            .claude-theme .bento-nav-btn.prev { left: 12px; }
            .claude-theme .bento-nav-btn.next { right: 12px; }
            .claude-theme .bento-slider-box:hover .bento-nav-btn {
                opacity: 1 !important;
            }
            .claude-theme .bento-nav-btn:hover {
                background-color: #ffffff !important;
            }
            .claude-theme .bento-dots {
                position: absolute;
                bottom: 14px;
                left: 50%;
                transform: translateX(-50%);
                z-index: 15;
                display: flex !important;
                align-items: center;
                gap: 6px;
                padding: 6px 10px;
                border-radius: 999px !important;
                background-color: rgba(10, 33, 27, 0.45) !important;
                backdrop-filter: blur(4px);
            }
            .claude-theme .bento-dot {
                display: block !important;
                flex-shrink: 0 !important;
                height: 8px !important;
                width: 8px !important;
                border-radius: 999px !important;
                border: none !important;
                padding: 0 !important;
                background-color: rgba(255, 255, 255, 0.72) !important;
                cursor: pointer;
                transition: width 0.45s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.4s ease, opacity 0.3s ease !important;
                will-change: width;
            }
            .claude-theme .bento-dot.active {
                width: 26px !important;
                background-color: #eab308 !important;
            }
        </style>
        <section id="home" class="bento-hero-section">
            <div class="bento-hero-container">
                @php
                    $heroSlidesList = isset($sliders) && $sliders->count() > 0 ? $sliders : collect([
                        (object) [
                            'image' => 'images/hero.webp',
                            'tablet_image' => null,
                            'mobile_image' => 'images/hero-mobile.webp',
                            'link' => url('shop'),
                        ]
                    ]);
                    $promoList = isset($sliderbottomads) ? $sliderbottomads->values() : collect();
                    $promoTop = $promoList->get(0);
                    $promoBottomLeft = $promoList->get(1);
                    $promoBottomRight = $promoList->get(2);
                @endphp

                <div class="bento-hero-grid">
                    <!-- SLOT 1 (LEFT): Main Hero Image Slider -->
                    <div id="hero-bento-slider" class="bento-slider-box">
                        <div id="hero-slider-track" class="bento-slider-track" style="transform: translateX(0%);">
                            @foreach($heroSlidesList as $idx => $slide)
                                @php
                                    $pcImg = asset($slide->image);
                                    $tabImg = !empty($slide->tablet_image) ? asset($slide->tablet_image) : $pcImg;
                                    $mobImg = !empty($slide->mobile_image) ? asset($slide->mobile_image) : $pcImg;
                                    $slideLink = !empty($slide->link) ? $slide->link : url('shop');
                                @endphp
                                <a href="{{ $slideLink }}" class="bento-slider-slide" aria-label="Hero Slide {{ $idx + 1 }}">
                                    <picture>
                                        <source media="(max-width: 767px)" srcset="{{ $mobImg }}">
                                        <source media="(min-width: 768px) and (max-width: 1023px)" srcset="{{ $tabImg }}">
                                        <img src="{{ $pcImg }}"
                                            alt="Featured Offer {{ $idx + 1 }}"
                                            @if($idx === 0) fetchpriority="high" @else loading="lazy" @endif
                                            decoding="async" />
                                    </picture>
                                </a>
                            @endforeach
                        </div>

                        @if($heroSlidesList->count() > 1)
                            <button type="button" id="hero-prev-btn" class="bento-nav-btn prev" aria-label="Previous slide">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                            </button>
                            <button type="button" id="hero-next-btn" class="bento-nav-btn next" aria-label="Next slide">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            </button>

                            <div id="hero-slider-dots" class="bento-dots">
                                @foreach($heroSlidesList as $idx => $slide)
                                    <button type="button"
                                        data-slide-to="{{ $idx }}"
                                        aria-label="Go to slide {{ $idx + 1 }}"
                                        class="bento-dot {{ $idx === 0 ? 'active' : '' }}">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- SLOTS 2, 3, 4 (RIGHT): 3 Clickable Promo Image Templates -->
                    <div class="bento-promo-grid">
                        <!-- SLOT 2: Top Wide Banner -->
                        @php
                            $topPc = $promoTop && $promoTop->image ? asset($promoTop->image) : asset('images/hero.webp');
                            $topTab = $promoTop && !empty($promoTop->tablet_image) ? asset($promoTop->tablet_image) : $topPc;
                            $topMob = $promoTop && !empty($promoTop->mobile_image) ? asset($promoTop->mobile_image) : $topPc;
                            $topLink = $promoTop && !empty($promoTop->link) ? $promoTop->link : url('shop');
                        @endphp
                        <a href="{{ $topLink }}" class="bento-promo-card bento-promo-top">
                            <picture>
                                <source media="(max-width: 767px)" srcset="{{ $topMob }}">
                                <source media="(min-width: 768px) and (max-width: 1023px)" srcset="{{ $topTab }}">
                                <img src="{{ $topPc }}" alt="Featured Promo Banner 1" />
                            </picture>
                        </a>

                        <!-- SLOT 3: Bottom Left Banner -->
                        @php
                            $blPc = $promoBottomLeft && $promoBottomLeft->image ? asset($promoBottomLeft->image) : asset('images/products/roselle-tea.webp');
                            $blTab = $promoBottomLeft && !empty($promoBottomLeft->tablet_image) ? asset($promoBottomLeft->tablet_image) : $blPc;
                            $blMob = $promoBottomLeft && !empty($promoBottomLeft->mobile_image) ? asset($promoBottomLeft->mobile_image) : $blPc;
                            $blLink = $promoBottomLeft && !empty($promoBottomLeft->link) ? $promoBottomLeft->link : url('shop');
                        @endphp
                        <a href="{{ $blLink }}" class="bento-promo-card bento-promo-bottom">
                            <picture>
                                <source media="(max-width: 767px)" srcset="{{ $blMob }}">
                                <source media="(min-width: 768px) and (max-width: 1023px)" srcset="{{ $blTab }}">
                                <img src="{{ $blPc }}" alt="Featured Promo Banner 2" />
                            </picture>
                        </a>

                        <!-- SLOT 4: Bottom Right Banner -->
                        @php
                            $brPc = $promoBottomRight && $promoBottomRight->image ? asset($promoBottomRight->image) : asset('images/products/chamomile.webp');
                            $brTab = $promoBottomRight && !empty($promoBottomRight->tablet_image) ? asset($promoBottomRight->tablet_image) : $brPc;
                            $brMob = $promoBottomRight && !empty($promoBottomRight->mobile_image) ? asset($promoBottomRight->mobile_image) : $brPc;
                            $brLink = $promoBottomRight && !empty($promoBottomRight->link) ? $promoBottomRight->link : url('shop');
                        @endphp
                        <a href="{{ $brLink }}" class="bento-promo-card bento-promo-bottom">
                            <picture>
                                <source media="(max-width: 767px)" srcset="{{ $brMob }}">
                                <source media="(min-width: 768px) and (max-width: 1023px)" srcset="{{ $brTab }}">
                                <img src="{{ $brPc }}" alt="Featured Promo Banner 3" />
                            </picture>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================================================
                     SECTION 2: FLASH SALES (topsale = 1)
                     ========================================================================== -->
        @if(isset($hotdeal_top) && $hotdeal_top->count() > 0)
            <section id="flash-sales" class="relative overflow-hidden bg-cream py-12 lg:py-16">
                <!-- Floating decorative leaf -->
                <svg viewBox="0 0 64 64"
                    class="pointer-events-none absolute -left-6 bottom-10 h-20 w-20 rotate-45 opacity-30 animate-float-slow"
                    fill="none" aria-hidden="true">
                    <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#flashLeafGrad)" />
                    <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                    <defs>
                        <linearGradient id="flashLeafGrad" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#2f6f37" />
                            <stop offset="1" stop-color="#6ba367" />
                        </linearGradient>
                    </defs>
                </svg>

                <!-- Side scripts -->
                <div
                    class="tea-side-watermark pointer-events-none absolute left-6 top-14 text-[10px] font-semibold tracking-[0.3em] text-tea-900/40 uppercase">
                    <p>Limited</p>
                    <p class="mt-1">Fresh</p>
                    <p class="mt-1">Special</p>
                </div>
                <p
                    class="tea-side-watermark pointer-events-none absolute right-10 top-12 -rotate-6 font-script text-3xl leading-tight text-tea-900/30">
                    Brew Fast
                    <br />
                    Sip Slow
                </p>

                <div class="mx-auto max-w-[1400px] px-4 sm:px-6">
                    <!-- Header -->
                    <div class="mb-8 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <h2
                                class="flex items-center gap-2 font-serif text-3xl font-bold tracking-wide text-tea-950 sm:text-4xl">
                                FLASH <span class="text-tea-700">SALES</span>
                                <svg class="h-7 w-7 fill-tea-500 text-tea-500" viewBox="0 0 24 24" fill="currentColor"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
                                </svg>
                            </h2>
                            <p class="mt-1 text-sm text-tea-900/70">
                                Premium Teas at Special Prices <span class="mx-2 text-tea-300">|</span> Limited Time Offer
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-5 sm:gap-8">
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-10 w-10 items-center justify-center rounded-full border border-tea-200 bg-white text-tea-700 shadow-sm">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="13" r="8" />
                                        <path d="M12 9v4l2 2" />
                                        <path d="m5 3 2 2" />
                                        <path d="m19 3-2 2" />
                                        <path d="m6 19-2 2" />
                                        <path d="m18 19 2 2" />
                                    </svg>
                                </span>
                                <span class="text-sm font-medium text-tea-900/80">Deal Ends In</span>
                                <div class="flex items-start gap-2">
                                    <div class="flex flex-col items-center">
                                        <span id="flash-hours"
                                            class="flex h-11 w-12 items-center justify-center rounded-lg bg-tea-700 font-serif text-lg font-bold text-white shadow-inner tabular-nums">
                                            11
                                        </span>
                                        <span class="mt-1 text-[10px] font-medium text-tea-900/70">Hours</span>
                                    </div>
                                    <div class="flex flex-col items-center">
                                        <span id="flash-mins"
                                            class="flex h-11 w-12 items-center justify-center rounded-lg bg-tea-700 font-serif text-lg font-bold text-white shadow-inner tabular-nums">
                                            56
                                        </span>
                                        <span class="mt-1 text-[10px] font-medium text-tea-900/70">Minutes</span>
                                    </div>
                                    <div class="flex flex-col items-center">
                                        <span id="flash-secs"
                                            class="flex h-11 w-12 items-center justify-center rounded-lg bg-tea-700 font-serif text-lg font-bold text-white shadow-inner tabular-nums">
                                            23
                                        </span>
                                        <span class="mt-1 text-[10px] font-medium text-tea-900/70">Seconds</span>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('hotdeals') }}"
                                class="group inline-flex items-center gap-1.5 rounded-full border border-tea-700 px-5 py-2 text-sm font-semibold text-tea-800 transition-colors hover:bg-tea-700 hover:text-white">
                                View All Deals
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Carousel Side Slide -->
                    <div class="relative">
                        <button type="button" onclick="scrollFlash(-1)" aria-label="Previous slide"
                            class="absolute -left-3 top-1/2 z-10 hidden h-11 w-11 min-h-[44px] min-w-[44px] -translate-y-1/2 items-center justify-center rounded-full border border-tea-200 bg-white text-tea-800 shadow-md transition-colors hover:bg-tea-700 hover:text-white md:flex xl:-left-5">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button type="button" onclick="scrollFlash(1)" aria-label="Next slide"
                            class="absolute -right-3 top-1/2 z-10 hidden h-11 w-11 min-h-[44px] min-w-[44px] -translate-y-1/2 items-center justify-center rounded-full border border-tea-200 bg-white text-tea-800 shadow-md transition-colors hover:bg-tea-700 hover:text-white md:flex xl:-right-5">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>

                        <div id="flash-track"
                            class="no-scrollbar flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth py-2">
                            @foreach($hotdeal_top as $prod)
                                <div data-card
                                    class="w-[calc(50%-8px)] shrink-0 snap-start sm:w-[calc(33.333%-11px)] lg:w-[calc(25%-12px)] xl:w-[calc(16.666%-14px)]">
                                    @include('frontEnd.layouts.partials.product_card', ['prod' => $prod, 'productImages' => $productImages])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- ==========================================================================
                 SECTION 3: TOP TRENDING (feature_product = 1)
                 ========================================================================== -->
        @if(isset($feature_products) && $feature_products->count() > 0)
            <section id="top-trending"
                class="relative overflow-hidden bg-gradient-to-b from-[#f8faf6] via-white to-[#f8faf6] py-12 lg:py-16 border-t border-tea-100/60">
                <!-- Floating decorative leaves -->
                <svg viewBox="0 0 64 64"
                    class="pointer-events-none absolute -left-4 bottom-10 h-20 w-20 rotate-[130deg] opacity-35 animate-float-slow"
                    fill="none" aria-hidden="true">
                    <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#trendLeafGrad1)" />
                    <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                    <defs>
                        <linearGradient id="trendLeafGrad1" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#15803d" />
                            <stop offset="1" stop-color="#86efac" />
                        </linearGradient>
                    </defs>
                </svg>

                <svg viewBox="0 0 64 64"
                    class="pointer-events-none absolute -right-4 top-10 h-20 w-20 -rotate-45 opacity-35 animate-float-slow"
                    style="animation-delay: 2.5s;" fill="none" aria-hidden="true">
                    <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#trendLeafGrad2)" />
                    <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                    <defs>
                        <linearGradient id="trendLeafGrad2" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#2f6f37" />
                            <stop offset="1" stop-color="#4ade80" />
                        </linearGradient>
                    </defs>
                </svg>

                <!-- Side scripts -->
                <div
                    class="tea-side-watermark pointer-events-none absolute left-6 top-14 text-[10px] font-semibold tracking-[0.3em] text-tea-900/40 uppercase">
                    <p>Artisan</p>
                    <p class="mt-1">Beloved</p>
                    <p class="mt-1">Choice</p>
                </div>
                <p
                    class="tea-side-watermark pointer-events-none absolute right-10 top-12 -rotate-6 font-script text-3xl leading-tight text-tea-900/30">
                    Pure Taste
                    <br />
                    Pure Bliss
                </p>

                <div class="relative mx-auto max-w-[1400px] px-4 sm:px-6">
                    <!-- Header -->
                    <div class="mb-8 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <span class="text-[10px] font-semibold tracking-[0.25em] text-tea-900/60 uppercase">
                                Connoisseurs' Favorites <span class="mx-1 text-tea-400 font-normal">|</span> <span
                                    class="font-bengali tracking-normal text-tea-800/80">সর্বাধিক প্রশংসিত</span>
                            </span>
                            <h2
                                class="mt-1 flex items-center gap-2 font-serif text-3xl font-bold tracking-wide text-tea-950 sm:text-4xl">
                                TOP <span class="text-tea-700">TRENDING</span>
                                <!-- Artisanal Trending Sprout SVG -->
                                <svg class="h-7 w-7 text-tea-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2v8" />
                                    <path d="m4.93 10.93 1.41 1.41" />
                                    <path d="M2 18h2" />
                                    <path d="M20 18h2" />
                                    <path d="m19.07 10.93-1.41 1.41" />
                                    <path d="M22 22H2" />
                                    <path d="m16 6-4-4-4 4" />
                                    <path d="M16 18a4 4 0 0 0-8 0" />
                                </svg>
                            </h2>
                            <p class="mt-1 text-sm text-tea-900/70">
                                Our most requested artisanal harvests and beloved customer favorites
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                            <ul class="hidden sm:flex items-center gap-5">
                                <li class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-tea-100 text-tea-800">
                                        <svg class="h-4 w-4 fill-gold-500 text-gold-500" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                        </svg>
                                    </span>
                                    <span class="text-left text-[12px] leading-tight">
                                        <span class="block font-semibold text-tea-950">Top Rated 4.9★</span>
                                        <span class="text-tea-800/80">Customer Approved</span>
                                    </span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-tea-100 text-tea-800">
                                        <svg class="h-4 w-4 text-tea-700" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                        </svg>
                                    </span>
                                    <span class="text-left text-[12px] leading-tight">
                                        <span class="block font-semibold text-tea-950">100% Estate Fresh</span>
                                        <span class="text-tea-800/80">Pure Harvest</span>
                                    </span>
                                </li>
                            </ul>
                            <a href="{{ url('shop') }}"
                                class="group inline-flex items-center gap-1.5 rounded-full border border-tea-700 bg-white px-5 py-2 text-sm font-semibold text-tea-800 shadow-sm transition-colors hover:bg-tea-700 hover:text-white">
                                View All Trending
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Carousel Slider -->
                    <div class="relative">
                        <button type="button" onclick="scrollTrending(-1)" aria-label="Previous slide"
                            class="absolute -left-3 top-1/2 z-10 hidden h-11 w-11 min-h-[44px] min-w-[44px] -translate-y-1/2 items-center justify-center rounded-full border border-tea-200 bg-white text-tea-800 shadow-md transition-colors hover:bg-tea-700 hover:text-white md:flex xl:-left-5">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button type="button" onclick="scrollTrending(1)" aria-label="Next slide"
                            class="absolute -right-3 top-1/2 z-10 hidden h-11 w-11 min-h-[44px] min-w-[44px] -translate-y-1/2 items-center justify-center rounded-full border border-tea-200 bg-white text-tea-800 shadow-md transition-colors hover:bg-tea-700 hover:text-white md:flex xl:-right-5">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>

                        <div id="trending-track"
                            class="no-scrollbar flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth py-2">
                            @foreach($feature_products as $prod)
                                <div data-card
                                    class="w-[calc(50%-8px)] shrink-0 snap-start sm:w-[calc(33.333%-11px)] lg:w-[calc(25%-12px)] xl:w-[calc(16.666%-14px)]">
                                    @include('frontEnd.layouts.partials.product_card', ['prod' => $prod, 'productImages' => $productImages])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- ==========================================================================
                 SECTION 4: DEAL OF THE DAY (deal_of_theday = 1)
                 ========================================================================== -->
        @if(isset($dealofthe_products) && $dealofthe_products->count() > 0)
            <section id="deal-of-the-day"
                class="relative overflow-hidden bg-sand py-12 lg:py-16 border-y border-amber-200/70">
                <!-- Background texture (matching Top Categories) -->
                <div class="pointer-events-none absolute inset-0 opacity-70"
                    style="background-image: radial-gradient(ellipse at 20% 20%, rgba(255,255,255,0.9), transparent 50%), radial-gradient(ellipse at 80% 80%, rgba(255,255,255,0.8), transparent 55%);">
                </div>
                <!-- Warm decorative tea sunbeam watermark -->
                <svg viewBox="0 0 64 64"
                    class="pointer-events-none absolute -right-5 top-8 h-24 w-24 rotate-[25deg] opacity-25 animate-float-slow"
                    fill="none" aria-hidden="true">
                    <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#dealLeafGrad)" />
                    <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                    <defs>
                        <linearGradient id="dealLeafGrad" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#b45309" />
                            <stop offset="1" stop-color="#fbbf24" />
                        </linearGradient>
                    </defs>
                </svg>

                <!-- Side scripts -->
                <div
                    class="tea-side-watermark pointer-events-none absolute left-6 top-14 text-[10px] font-semibold tracking-[0.3em] text-amber-900/40 uppercase">
                    <p>Daily</p>
                    <p class="mt-1">Golden</p>
                    <p class="mt-1">Harvest</p>
                </div>
                <p
                    class="tea-side-watermark pointer-events-none absolute right-10 top-12 -rotate-6 font-script text-3xl leading-tight text-tea-900/30">
                    Golden Brew
                    <br />
                    Daily Joy
                </p>

                <div class="relative mx-auto max-w-[1400px] px-4 sm:px-6">
                    <!-- Header -->
                    <div class="mb-8 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-gold-300/40 px-3 py-0.5 text-[10px] font-bold tracking-[0.2em] text-tea-900 uppercase border border-gold-500/60 shadow-xs">
                                <span class="relative flex h-2 w-2">
                                    <span
                                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-gold-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-gold-500"></span>
                                </span>
                                DAILY SPECIAL HARVEST • আজকের বিশেষ অফার
                            </span>
                            <h2
                                class="mt-2 flex items-center gap-2 font-serif text-3xl font-bold tracking-wide text-tea-950 sm:text-4xl">
                                DEAL OF THE <span class="text-gold-500">DAY</span>
                                <svg class="h-7 w-7 fill-gold-500 text-gold-500" viewBox="0 0 24 24" fill="currentColor">
                                    <polygon
                                        points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                </svg>
                            </h2>
                            <p class="mt-1 text-sm text-tea-900/80">
                                Handpicked signature blends refreshed daily with exclusive limited savings
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                            <div
                                class="hidden sm:flex items-center gap-2.5 rounded-full border border-gold-500/60 bg-white/95 px-4 py-2 shadow-xs backdrop-blur">
                                <span
                                    class="flex h-7 w-7 items-center justify-center rounded-full bg-gold-500 text-white shadow-xs">
                                    <svg class="h-4 w-4 stroke-white text-white" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                </span>
                                <span class="text-left text-[12px] leading-tight">
                                    <span class="block font-bold text-tea-950">Refreshed Daily</span>
                                    <span class="text-tea-800/80">Valid Till Midnight</span>
                                </span>
                            </div>
                            <a href="{{ route('hotdeals') }}"
                                class="group inline-flex items-center gap-1.5 rounded-full border border-amber-800 bg-amber-800 px-5 py-2 text-sm font-semibold text-white shadow-sm transition-all hover:bg-amber-900">
                                View All Deals
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Carousel Slider -->
                    <div class="relative">
                        <button type="button" onclick="scrollDeals(-1)" aria-label="Previous slide"
                            class="absolute -left-3 top-1/2 z-10 hidden h-11 w-11 min-h-[44px] min-w-[44px] -translate-y-1/2 items-center justify-center rounded-full border border-amber-300 bg-white text-amber-900 shadow-md transition-colors hover:bg-amber-800 hover:text-white md:flex xl:-left-5">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button type="button" onclick="scrollDeals(1)" aria-label="Next slide"
                            class="absolute -right-3 top-1/2 z-10 hidden h-11 w-11 min-h-[44px] min-w-[44px] -translate-y-1/2 items-center justify-center rounded-full border border-amber-300 bg-white text-amber-900 shadow-md transition-colors hover:bg-amber-800 hover:text-white md:flex xl:-right-5">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>

                        <div id="deal-track"
                            class="no-scrollbar flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth py-2">
                            @foreach($dealofthe_products as $prod)
                                <div data-card
                                    class="w-[calc(50%-8px)] shrink-0 snap-start sm:w-[calc(33.333%-11px)] lg:w-[calc(25%-12px)] xl:w-[calc(16.666%-14px)]">
                                    @include('frontEnd.layouts.partials.product_card', ['prod' => $prod, 'productImages' => $productImages])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- ==========================================================================
                     SECTION 5: NEW ARRIVALS (latest products)
                     ========================================================================== -->
        @if(isset($new_products) && $new_products->count() > 0)
            <section id="new-arrivals" class="relative overflow-hidden bg-white py-12 lg:py-16">
                <!-- Floating decorative leaves -->
                <svg viewBox="0 0 64 64"
                    class="pointer-events-none absolute -left-6 bottom-10 h-24 w-24 rotate-[150deg] opacity-40 animate-float-slow"
                    fill="none" aria-hidden="true">
                    <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#newLeafGrad1)" />
                    <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                    <defs>
                        <linearGradient id="newLeafGrad1" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#2f6f37" />
                            <stop offset="1" stop-color="#6ba367" />
                        </linearGradient>
                    </defs>
                </svg>

                <svg viewBox="0 0 64 64"
                    class="pointer-events-none absolute -right-6 top-6 h-24 w-24 -rotate-12 opacity-40 animate-float-slow"
                    style="animation-delay: 3s;" fill="none" aria-hidden="true">
                    <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#newLeafGrad2)" />
                    <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                    <defs>
                        <linearGradient id="newLeafGrad2" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#2f6f37" />
                            <stop offset="1" stop-color="#6ba367" />
                        </linearGradient>
                    </defs>
                </svg>

                <!-- Side scripts -->
                <div
                    class="tea-side-watermark pointer-events-none absolute left-6 top-14 text-[10px] font-semibold tracking-[0.3em] text-tea-900/40 uppercase">
                    <p>Fresh</p>
                    <p class="mt-1">Estate</p>
                    <p class="mt-1">Direct</p>
                </div>
                <p
                    class="tea-side-watermark pointer-events-none absolute right-10 top-12 -rotate-6 font-script text-3xl leading-tight text-tea-900/30">
                    Fresh Picked
                    <br />
                    Pure Aroma
                </p>

                <div class="relative mx-auto max-w-[1400px] px-4 sm:px-6">
                    <!-- Header -->
                    <div class="mb-8 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <span class="text-[10px] font-semibold tracking-[0.25em] text-tea-900/50 uppercase">New Blends &
                                Fresh
                                Harvests</span>
                            <h2
                                class="mt-1 flex items-center gap-2 font-serif text-3xl font-bold tracking-wide text-tea-950 sm:text-4xl">
                                NEW <span class="text-tea-700">ARRIVALS</span>
                                <!-- Sprig Leaf SVG -->
                                <svg viewBox="0 0 64 64" class="h-8 w-8 rotate-45" fill="none" aria-hidden="true">
                                    <path d="M32 58C32 40 32 24 34 8" stroke="#2f6f37" stroke-width="2"
                                        stroke-linecap="round" />
                                    <path d="M33 22c-9-1-15-7-16-16 9 1 15 7 16 16z" fill="#468a47" />
                                    <path d="M34 36c9-1 15-7 16-16-9 1-15 7-16 16z" fill="#2f6f37" />
                                    <path d="M32 50c-9-1-15-7-16-16 9 1 15 7 16 16z" fill="#6ba367" />
                                    <path d="M33 22l-9-9M34 36l9-9M32 50l-9-9" stroke="#e5efe2" stroke-width="1"
                                        stroke-linecap="round" />
                                </svg>
                            </h2>
                        </div>

                        <div class="flex flex-wrap items-center gap-6 lg:gap-8">
                            <ul class="flex flex-wrap items-center gap-6">
                                <li class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-tea-700 text-white">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="8" width="18" height="4" rx="1" />
                                            <path d="M12 8v13" />
                                            <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7" />
                                            <path
                                                d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5" />
                                        </svg>
                                    </span>
                                    <span class="text-[12px] leading-tight">
                                        <span class="block font-semibold text-tea-950">Fast Delivery</span>
                                        <span class="text-tea-800">Across Bangladesh</span>
                                    </span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-tea-700 text-white">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                                        </svg>
                                    </span>
                                    <span class="text-[12px] leading-tight">
                                        <span class="block font-semibold text-tea-950">100% Organic</span>
                                        <span class="text-tea-800">Pure & Natural</span>
                                    </span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-tea-700 text-white">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                                            <path d="m9 12 2 2 4-4" />
                                        </svg>
                                    </span>
                                    <span class="text-[12px] leading-tight">
                                        <span class="block font-semibold text-tea-950">Trusted Quality</span>
                                        <span class="text-tea-800">Loved by Tea Lovers</span>
                                    </span>
                                </li>
                            </ul>
                            <a href="{{ url('shop') }}"
                                class="group inline-flex items-center gap-1.5 rounded-full border border-tea-700 px-5 py-2 text-sm font-semibold text-tea-800 transition-colors hover:bg-tea-700 hover:text-white">
                                View All
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Carousel -->
                    <div class="relative">
                        <button type="button" onclick="scrollNewArrivals(-1)" aria-label="Previous slide"
                            class="absolute -left-3 top-1/2 z-10 hidden h-11 w-11 min-h-[44px] min-w-[44px] -translate-y-1/2 items-center justify-center rounded-full border border-tea-200 bg-white text-tea-800 shadow-md transition-colors hover:bg-tea-700 hover:text-white md:flex xl:-left-5">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button type="button" onclick="scrollNewArrivals(1)" aria-label="Next slide"
                            class="absolute -right-3 top-1/2 z-10 hidden h-11 w-11 min-h-[44px] min-w-[44px] -translate-y-1/2 items-center justify-center rounded-full border border-tea-200 bg-white text-tea-800 shadow-md transition-colors hover:bg-tea-700 hover:text-white md:flex xl:-right-5">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>

                        <div id="new-arrivals-track"
                            class="no-scrollbar flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth py-2">
                            @foreach($new_products as $prod)
                                <div data-card
                                    class="w-[calc(50%-8px)] shrink-0 snap-start sm:w-[calc(33.333%-11px)] lg:w-[calc(25%-12px)] xl:w-[calc(16.666%-14px)]">
                                    @include('frontEnd.layouts.partials.product_card', ['prod' => $prod, 'productImages' => $productImages])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- ==========================================================================
                         SECTION 4: FEATURES STRIP (FeaturesStrip.tsx)
                         ========================================================================== -->
        <section id="features" class="border-y border-tea-100 bg-tea-50">
            <div class="mx-auto grid max-w-[1400px] grid-cols-2 gap-y-6 px-4 py-6 sm:px-6 lg:grid-cols-4">
                <!-- 100% Natural Ingredients -->
                <div class="flex items-center gap-3 px-2 lg:justify-center">
                    <span
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-tea-700 text-white shadow-md shadow-tea-900/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-[13px] font-semibold text-tea-950">100% Natural Ingredients</span>
                        <span class="text-[11.5px] text-tea-800">Pure goodness in every cup</span>
                    </span>
                </div>

                <!-- Fast & Reliable Delivery -->
                <div class="flex items-center gap-3 px-2 lg:justify-center lg:border-l lg:border-tea-200">
                    <span
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-tea-700 text-white shadow-md shadow-tea-900/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" />
                            <path d="M15 18H9" />
                            <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14" />
                            <circle cx="17" cy="18.5" r="2.5" />
                            <circle cx="7" cy="18.5" r="2.5" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-[13px] font-semibold text-tea-950">Fast & Reliable Delivery</span>
                        <span class="text-[11.5px] text-tea-800">All over Bangladesh</span>
                    </span>
                </div>

                <!-- Secure Payment -->
                <div class="flex items-center gap-3 px-2 lg:justify-center lg:border-l lg:border-tea-200">
                    <span
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-tea-700 text-white shadow-md shadow-tea-900/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-[13px] font-semibold text-tea-950">Secure Payment</span>
                        <span class="text-[11.5px] text-tea-800">Your information is safe with us</span>
                    </span>
                </div>

                <!-- Happy Customers -->
                <div class="flex items-center gap-3 px-2 lg:justify-center lg:border-l lg:border-tea-200">
                    <span
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-tea-700 text-white shadow-md shadow-tea-900/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-[13px] font-semibold text-tea-950">Happy Customers</span>
                        <span class="text-[11.5px] text-tea-800">Trusted by thousands</span>
                    </span>
                </div>
            </div>
        </section>

        <!-- ==========================================================================
                         SECTION 5: TOP CATEGORIES (TopCategories.tsx)
                         ========================================================================== -->
        <section id="categories" class="relative overflow-hidden bg-sand py-16 lg:py-20">
            <!-- Background texture -->
            <div class="pointer-events-none absolute inset-0 opacity-70"
                style="background-image: radial-gradient(ellipse at 20% 20%, rgba(255,255,255,0.9), transparent 50%), radial-gradient(ellipse at 80% 80%, rgba(255,255,255,0.8), transparent 55%);">
            </div>

            <!-- Decorative leaves -->
            <svg viewBox="0 0 64 64"
                class="pointer-events-none absolute -left-4 top-40 h-16 w-16 rotate-[140deg] opacity-50 animate-float-slow"
                fill="none" aria-hidden="true">
                <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#catLeafGrad1)" />
                <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                <defs>
                    <linearGradient id="catLeafGrad1" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#2f6f37" />
                        <stop offset="1" stop-color="#6ba367" />
                    </linearGradient>
                </defs>
            </svg>

            <svg viewBox="0 0 64 64"
                class="pointer-events-none absolute left-[12%] bottom-10 h-14 w-14 rotate-[30deg] opacity-50 animate-float"
                style="animation-delay: 1s;" fill="none" aria-hidden="true">
                <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#catLeafGrad2)" />
                <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                <defs>
                    <linearGradient id="catLeafGrad2" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#2f6f37" />
                        <stop offset="1" stop-color="#6ba367" />
                    </linearGradient>
                </defs>
            </svg>

            <svg viewBox="0 0 64 64"
                class="pointer-events-none absolute right-[6%] top-1/3 h-12 w-12 -rotate-45 opacity-50 animate-float-slow"
                style="animation-delay: 2s;" fill="none" aria-hidden="true">
                <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#catLeafGrad3)" />
                <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                <defs>
                    <linearGradient id="catLeafGrad3" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#2f6f37" />
                        <stop offset="1" stop-color="#6ba367" />
                    </linearGradient>
                </defs>
            </svg>

            <svg viewBox="0 0 64 64"
                class="pointer-events-none absolute right-8 bottom-8 h-20 w-20 rotate-[100deg] opacity-60 animate-float"
                style="animation-delay: 0.5s;" fill="none" aria-hidden="true">
                <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#catLeafGrad4)" />
                <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                <defs>
                    <linearGradient id="catLeafGrad4" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#2f6f37" />
                        <stop offset="1" stop-color="#6ba367" />
                    </linearGradient>
                </defs>
            </svg>

            <!-- Side scripts -->
            <div
                class="pointer-events-none absolute left-6 top-16 hidden text-[10px] font-semibold tracking-[0.3em] text-tea-900/40 uppercase xl:block">
                <p>Natural</p>
                <p class="mt-1">Pure</p>
                <p class="mt-1">Premium</p>
            </div>
            <p
                class="pointer-events-none absolute right-10 top-14 hidden -rotate-6 font-script text-3xl leading-tight text-tea-900/30 xl:block">
                Good
                <br />
                Tea
                <br />
                Better Days
            </p>

            <div class="relative mx-auto max-w-[1400px] px-4 sm:px-6">
                <!-- Heading -->
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex items-center justify-center gap-4">
                        <span class="h-px w-16 bg-tea-600/60"></span>
                        <span class="text-[11px] font-semibold tracking-[0.35em] text-tea-900 uppercase">Explore our</span>
                        <span class="h-px w-16 bg-tea-600/60"></span>
                    </div>
                    <h2 class="mt-2 font-serif text-5xl font-bold text-tea-950 sm:text-6xl">
                        Top <span class="text-[#854d0e]">Categories</span>
                    </h2>
                    <p class="mt-3 text-[11px] font-medium tracking-[0.3em] text-tea-800 text-center uppercase">
                        Premium teas for a healthier, happier you
                    </p>
                    <div class="mt-3 flex items-center justify-center gap-2">
                        <span class="h-px w-10 bg-gold-500/60"></span>
                        <!-- Sprig Leaf SVG -->
                        <svg viewBox="0 0 64 64" class="h-6 w-6" fill="none" aria-hidden="true">
                            <path d="M32 58C32 40 32 24 34 8" stroke="#2f6f37" stroke-width="2" stroke-linecap="round" />
                            <path d="M33 22c-9-1-15-7-16-16 9 1 15 7 16 16z" fill="#468a47" />
                            <path d="M34 36c9-1 15-7 16-16-9 1-15 7-16 16z" fill="#2f6f37" />
                            <path d="M32 50c-9-1-15-7-16-16 9 1 15 7 16 16z" fill="#6ba367" />
                        </svg>
                        <span class="h-px w-10 bg-gold-500/60"></span>
                    </div>
                </div>

                <!-- Arch cards (6 Categories) -->
                <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-6 xl:grid-cols-6">
                    @php
                        $categoriesList = [
                            [
                                'name' => 'Fruit & Flower Tea',
                                'image' => asset('images/categories/cat-1.webp'),
                                'tone' => 'pink',
                                'slug' => 'fruit-&-flower-(চা)',
                                'icon' => 'flower',
                            ],
                            [
                                'name' => 'Black Tea',
                                'image' => asset('images/categories/cat-2.webp'),
                                'tone' => 'sand',
                                'slug' => 'black-tea(দুধ-চালাল-চা)',
                                'icon' => 'coffee',
                            ],
                            [
                                'name' => 'Green Tea',
                                'image' => asset('images/categories/cat-3.webp'),
                                'tone' => 'sage',
                                'slug' => 'green-tea-(গ্রিন-টি-)',
                                'icon' => 'leaf',
                            ],
                            [
                                'name' => 'Roselle Tea',
                                'image' => asset('images/categories/cat-4.webp'),
                                'tone' => 'rose',
                                'slug' => 'roselle-tea(চাশরবত)',
                                'icon' => 'flower',
                            ],
                            [
                                'name' => 'Masala',
                                'image' => asset('images/categories/cat-5.webp'),
                                'tone' => 'ochre',
                                'slug' => 'masala(মসলা)',
                                'icon' => 'leaf',
                            ],
                            [
                                'name' => 'Tea Jar & Accessories',
                                'image' => asset('images/categories/cat-6.webp'),
                                'tone' => 'olive',
                                'slug' => 'tea-jar-500ml-(সেল🔥)',
                                'icon' => 'coffee',
                            ],
                        ];
                    @endphp

                    <style>
                        .openai-category-item {
                            min-height: 255px;
                            min-width: 0;
                            position: relative;
                            display: flex;
                            align-items: center;
                            flex-direction: column;
                            padding: 6px 6px 12px;
                            border: 0;
                            border-radius: 110px 110px 42px 42px;
                            background: rgba(255, 255, 255, 0.76);
                            box-shadow: 0 9px 22px rgba(42, 45, 34, 0.075);
                            color: #1c2922;
                            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.28s cubic-bezier(0.16, 1, 0.3, 1);
                            text-decoration: none !important;
                        }

                        .openai-category-item:hover {
                            transform: translateY(-7px);
                            box-shadow: 0 15px 28px rgba(42, 64, 39, 0.16);
                            color: #173f2c;
                        }

                        .openai-category-photo {
                            width: 100%;
                            max-width: 160px;
                            aspect-ratio: 1 / 1;
                            border-radius: 50% !important;
                            padding: 4px;
                            border: 1px solid #d8d2c4;
                            background: #ffffff;
                            overflow: hidden;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto;
                            flex: none;
                        }

                        .openai-category-photo img {
                            width: 100% !important;
                            height: 100% !important;
                            border-radius: 50% !important;
                            object-fit: cover !important;
                            object-position: center !important;
                            display: block;
                            transition: transform 0.5s ease;
                        }

                        .openai-category-item:hover .openai-category-photo img {
                            transform: scale(1.08);
                        }

                        .openai-category-icon {
                            width: 38px;
                            height: 38px;
                            margin-top: -20px;
                            position: relative;
                            z-index: 2;
                            border-radius: 50%;
                            color: #fff;
                            display: grid;
                            place-items: center;
                            box-shadow: 0 3px 10px rgba(30, 40, 25, 0.18);
                            border: 2px solid #ffffff;
                        }

                        .openai-category-icon.pink {
                            background: #edaaa8;
                        }

                        .openai-category-icon.sand {
                            background: #d9c49e;
                        }

                        .openai-category-icon.sage {
                            background: #879f7b;
                        }

                        .openai-category-icon.rose {
                            background: #c97878;
                        }

                        .openai-category-icon.ochre {
                            background: #d5ad65;
                        }

                        .openai-category-icon.olive {
                            background: #8c9c67;
                        }

                        .openai-category-item strong {
                            font-family: var(--serif, "Playfair Display", Georgia, serif);
                            font-size: 15px;
                            font-weight: 700;
                            line-height: 1.15;
                            margin-top: 7px;
                            text-align: center;
                            color: #173528;
                            padding: 0 4px;
                        }

                        .openai-category-item small {
                            font-size: 11px;
                            color: #4b5563;
                            margin-top: 3px;
                            font-weight: 500;
                        }

                        .openai-category-arrow {
                            color: #c9c3b6;
                            margin-top: 6px;
                            width: 16px;
                            height: 16px;
                            transition: transform 0.2s, color 0.2s;
                        }

                        .openai-category-item:hover .openai-category-arrow {
                            transform: translateX(3px);
                            color: #d8b77c;
                        }
                    </style>

                    @foreach($categoriesList as $cat)
                        @php
                            $dbCategory = isset($frontcategory) ? $frontcategory->firstWhere('slug', $cat['slug']) : null;
                            if (!$dbCategory) {
                                $dbCategory = \App\Models\Category::where('slug', $cat['slug'])->withCount([
                                    'products' => function ($q) {
                                        $q->where('status', 1);
                                    }
                                ])->first();
                            }
                            $catUrl = $dbCategory ? route('category', $dbCategory->slug) : url('category/' . $cat['slug']);
                            $prodCount = $dbCategory ? ($dbCategory->products_count ?? $dbCategory->products()->where('status', 1)->count()) : 0;
                        @endphp
                        <a href="{{ $catUrl }}" class="group openai-category-item">
                            <div class="openai-category-photo">
                                <img src="{{ $cat['image'] }}" alt="{{ $cat['name'] }}" loading="lazy" decoding="async" />
                            </div>

                            <!-- Icon Badge -->
                            <span class="openai-category-icon {{ $cat['tone'] }}">
                                @if($cat['icon'] === 'coffee')
                                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
                                        <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
                                        <line x1="6" x2="6" y1="2" y2="4" />
                                        <line x1="10" x2="10" y1="2" y2="4" />
                                        <line x1="14" x2="14" y1="2" y2="4" />
                                    </svg>
                                @elseif($cat['icon'] === 'flower')
                                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="3" />
                                        <path
                                            d="M12 16.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 1 1 12 7.5a4.5 4.5 0 1 1 4.5 4.5 4.5 4.5 0 1 1-4.5 4.5" />
                                        <path d="M12 7.5V9" />
                                        <path d="M7.5 12H9" />
                                        <path d="M16.5 12H15" />
                                        <path d="M12 16.5V15" />
                                    </svg>
                                @else
                                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                                    </svg>
                                @endif
                            </span>

                            <strong>{{ $cat['name'] }}</strong>
                            <small>{{ $prodCount }} {{ $prodCount == 1 ? 'Product' : 'Products' }}</small>
                            <svg class="openai-category-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    @endforeach
                </div>

                <div class="mt-12 text-center">
                    <a href="{{ url('shop') }}"
                        class="group inline-flex items-center gap-2 rounded-full bg-tea-700 px-8 py-3.5 text-sm font-semibold text-white shadow-lg shadow-tea-900/25 transition-all hover:bg-tea-800">
                        View All Categories
                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- ==========================================================================
                         SECTION 6: TEA STORIES & KNOWLEDGE BLOG (BlogSection.tsx)
                         ========================================================================== -->
        <section id="blog" class="relative overflow-hidden bg-white py-16 lg:py-20">
            <!-- Floating decorative leaves -->
            <svg viewBox="0 0 64 64"
                class="pointer-events-none absolute -left-8 top-1/3 h-28 w-28 rotate-[150deg] opacity-30 animate-float-slow"
                fill="none" aria-hidden="true">
                <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#blogLeafGrad1)" />
                <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                <defs>
                    <linearGradient id="blogLeafGrad1" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#2f6f37" />
                        <stop offset="1" stop-color="#6ba367" />
                    </linearGradient>
                </defs>
            </svg>

            <svg viewBox="0 0 64 64"
                class="pointer-events-none absolute -right-6 top-10 h-24 w-24 -rotate-12 opacity-30 animate-float"
                style="animation-delay: 2s;" fill="none" aria-hidden="true">
                <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#blogLeafGrad2)" />
                <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                <defs>
                    <linearGradient id="blogLeafGrad2" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#2f6f37" />
                        <stop offset="1" stop-color="#6ba367" />
                    </linearGradient>
                </defs>
            </svg>

            <svg viewBox="0 0 64 64"
                class="pointer-events-none absolute right-[15%] bottom-6 h-14 w-14 rotate-[60deg] opacity-30 animate-float-slow"
                style="animation-delay: 1s;" fill="none" aria-hidden="true">
                <path d="M10 54C12 30 30 12 56 8c-4 26-22 44-46 46z" fill="url(#blogLeafGrad3)" />
                <path d="M12 52L52 12" stroke="#e5efe2" stroke-width="1.5" stroke-linecap="round" />
                <defs>
                    <linearGradient id="blogLeafGrad3" x1="10" y1="54" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#2f6f37" />
                        <stop offset="1" stop-color="#6ba367" />
                    </linearGradient>
                </defs>
            </svg>

            <div class="relative mx-auto max-w-[1400px] px-4 sm:px-6">
                <!-- Header -->
                <div class="mb-10 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div class="relative">
                        <div class="flex items-center gap-3">
                            <span class="text-[10px] font-semibold tracking-[0.3em] text-tea-900/50 uppercase">From our
                                blog</span>
                            <span class="h-px w-16 bg-gold-500/60"></span>
                        </div>
                        <h2 class="mt-2 flex items-center gap-3 font-serif text-4xl font-bold text-tea-950 sm:text-5xl">
                            Tea Stories &amp; Knowledge
                            <!-- Sprig Leaf SVG -->
                            <svg viewBox="0 0 64 64" class="hidden h-10 w-10 rotate-45 sm:block" fill="none"
                                aria-hidden="true">
                                <path d="M32 58C32 40 32 24 34 8" stroke="#2f6f37" stroke-width="2"
                                    stroke-linecap="round" />
                                <path d="M33 22c-9-1-15-7-16-16 9 1 15 7 16 16z" fill="#468a47" />
                                <path d="M34 36c9-1 15-7 16-16-9 1-15 7-16 16z" fill="#2f6f37" />
                                <path d="M32 50c-9-1-15-7-16-16 9 1 15 7 16 16z" fill="#6ba367" />
                                <path d="M33 22l-9-9M34 36l9-9M32 50l-9-9" stroke="#e5efe2" stroke-width="1"
                                    stroke-linecap="round" />
                            </svg>
                        </h2>
                        <p class="mt-2 text-sm text-tea-900/70">
                            Discover health benefits, brewing tips, history and more about your favourite teas.
                        </p>
                    </div>

                    <div class="flex items-center gap-8">
                        <p class="hidden -rotate-6 font-script text-3xl leading-tight text-tea-900/30 lg:block">
                            Good Tea
                            <br />
                            Good Life
                        </p>
                        <a href="{{ url('blog-list') }}"
                            class="group inline-flex items-center gap-2 rounded-full bg-tea-700 px-6 py-2.5 text-sm font-semibold text-white shadow-md shadow-tea-900/20 transition-colors hover:bg-tea-800">
                            View All Articles
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Carousel -->
                <div class="relative">
                    <button type="button" onclick="scrollBlog(-1)" aria-label="Previous story"
                        class="blog-nav-btn -left-3 lg:-left-5 top-1/2 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-tea-200 bg-white text-tea-800 shadow-xl transition-all hover:scale-105 hover:bg-tea-700 hover:text-white md:flex">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </button>
                    <button type="button" onclick="scrollBlog(1)" aria-label="Next story"
                        class="blog-nav-btn -right-3 lg:-right-5 top-1/2 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-tea-200 bg-white text-tea-800 shadow-xl transition-all hover:scale-105 hover:bg-tea-700 hover:text-white md:flex">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>

                    <style>
                        .blog-nav-btn {
                            z-index: 50 !important;
                            position: absolute !important;
                            box-shadow: 0 4px 14px rgba(10, 33, 27, 0.16) !important;
                        }

                        .blog-story-card {
                            border: 1px solid rgba(216, 183, 124, 0.32) !important;
                            box-shadow: 0 4px 20px rgba(10, 33, 27, 0.05) !important;
                            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease !important;
                        }

                        .blog-story-card:hover {
                            transform: translateY(-5px) !important;
                            border-color: rgba(216, 183, 124, 0.75) !important;
                            box-shadow: 0 14px 32px rgba(10, 33, 27, 0.09) !important;
                        }
                    </style>

                    <div id="blog-track"
                        class="no-scrollbar relative z-10 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth py-6 px-1">
                        @php
                            $blogCategoryTags = ['HEALTH', 'LIFESTYLE', 'HISTORY', 'HEALTH', 'GUIDE'];
                            $blogItems = isset($blog) && $blog->count() > 0 ? $blog->take(5) : \App\Models\Blog::where('status', 1)->take(5)->get();
                        @endphp

                        @foreach($blogItems as $idx => $b)
                            @php
                                $tag = $blogCategoryTags[$idx % count($blogCategoryTags)];
                                $blogImgNum = ($idx % 5) + 1;
                                $blogImg = !empty($b->b_image) ? asset($b->b_image) : asset('images/blogs/blog-' . $blogImgNum . '.webp');
                                $bTitle = !empty($b->b_title) ? $b->b_title : 'রোজেলা চায়ের স্বাস্থ্য উপকারিতা (Health Benefits of Hibiscus Roselle)';
                                $bExcerpt = !empty($b->b_short_des)
                                    ? Str::limit(strip_tags($b->b_short_des), 110)
                                    : (!empty($b->b_long_des)
                                        ? Str::limit(strip_tags($b->b_long_des), 110)
                                        : 'রোজেলা চা শুধু সুস্বাদু নয়, এটি স্বাস্থ্যের জন্যও অত্যন্ত উপকারী। এতে রয়েছে প্রাকৃতিক অ্যান্টিঅক্সিডেন্ট...');
                                $bDate = !empty($b->b_date) ? date('d M Y', strtotime($b->b_date)) : '12 Sep 2026';
                                $bAuthor = !empty($b->b_author) ? $b->b_author : 'Admin';
                                $bUrl = route('blog_details', $b->id);
                            @endphp

                            <article data-card
                                class="group blog-story-card flex w-[85%] shrink-0 snap-start flex-col overflow-hidden rounded-2xl bg-white sm:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)] xl:w-[calc(20%-16px)]">
                                <div class="relative aspect-[4/3] overflow-hidden">
                                    <a href="{{ $bUrl }}" class="block h-full w-full" tabindex="-1" aria-hidden="true">
                                        <img src="{{ $blogImg }}" alt="{{ $bTitle }}" loading="lazy" decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110" />
                                    </a>
                                    <span
                                        class="absolute left-3 top-3 rounded-md bg-tea-700 px-2.5 py-1 text-[10px] font-bold tracking-wider text-white">
                                        {{ $tag }}
                                    </span>
                                </div>
                                <div class="flex flex-1 flex-col p-4">
                                    <h3
                                        class="font-bengali line-clamp-3 text-[14px] font-bold leading-snug text-tea-950 transition-colors group-hover:text-tea-700">
                                        <a href="{{ $bUrl }}">{{ $bTitle }}</a>
                                    </h3>
                                    <p class="font-bengali mt-2 line-clamp-4 text-[12.5px] leading-relaxed text-tea-900">
                                        {{ $bExcerpt }}
                                    </p>
                                    <div class="mt-auto flex items-center justify-between pt-4">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="flex h-7 w-7 items-center justify-center rounded-full bg-tea-100 text-tea-700">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                                    <circle cx="12" cy="7" r="4" />
                                                </svg>
                                            </span>
                                            <span class="leading-tight">
                                                <span
                                                    class="block text-[11.5px] font-semibold text-tea-950">{{ $bAuthor }}</span>
                                                <span class="text-[10px] text-tea-800">{{ $bDate }}</span>
                                            </span>
                                        </div>
                                        <a href="{{ $bUrl }}"
                                            class="inline-flex items-center gap-1 text-[12px] font-semibold text-tea-700 hover:text-tea-900">
                                            Read More
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14" />
                                                <path d="m12 5 7 7-7 7" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================================================
                         SECTION 7: CUSTOMER REVIEWS CAROUSEL
                         ========================================================================== -->
        @if(isset($reviews) && $reviews->count() > 0)
            <section id="customer-reviews" class="relative overflow-hidden bg-cream py-14 lg:py-16 border-t border-tea-100/70">
                <div class="relative mx-auto max-w-[1400px] px-4 sm:px-6">
                    <div class="mb-8 text-center">
                        <div class="flex items-center justify-center gap-4">
                            <span class="h-px w-14 bg-tea-600/60"></span>
                            <span class="text-[11px] font-semibold tracking-[0.35em] text-tea-900 uppercase">Verified Voices</span>
                            <span class="h-px w-14 bg-tea-600/60"></span>
                        </div>
                        <h2 class="mt-2 font-serif text-3xl font-bold text-tea-950 sm:text-4xl">
                            Customer <span class="text-tea-700">Reviews</span>
                        </h2>
                        <p class="mt-2 text-xs text-tea-800/80 sm:text-sm">
                            আমাদের সম্মানিত গ্রাহকদের বাস্তব অভিজ্ঞতা ও মতামত
                        </p>
                    </div>

                    @include('frontEnd.layouts.partials.review_carousel', [
                        'reviews' => $reviews,
                        'carouselId' => 'home-reviews-carousel',
                        'showProductLink' => true,
                    ])
                </div>
            </section>
        @endif

    </div>

    <!-- Countdown Timer and Carousel Scroll Scripts -->
    <script>
        // Flash Sale Countdown Timer
        (function () {
            function updateCountdown() {
                const now = new Date();
                const end = new Date(now);
                end.setHours(23, 59, 59, 999);
                const diff = Math.max(0, end.getTime() - now.getTime());
                const h = Math.floor(diff / 3600000);
                const m = Math.floor((diff % 3600000) / 60000);
                const s = Math.floor((diff % 60000) / 1000);

                const elH = document.getElementById('flash-hours');
                const elM = document.getElementById('flash-mins');
                const elS = document.getElementById('flash-secs');

                if (elH) elH.textContent = String(h).padStart(2, '0');
                if (elM) elM.textContent = String(m).padStart(2, '0');
                if (elS) elS.textContent = String(s).padStart(2, '0');
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);
        })();

        // Generic Carousel Track Scroll
        function scrollTrack(trackId, dir) {
            const el = document.getElementById(trackId);
            if (!el) return;
            const card = el.querySelector('[data-card]');
            const step = card ? card.offsetWidth + 16 : 280;
            el.scrollBy({ left: dir * step * 2, behavior: 'smooth' });
        }

        // Section Specific Scroll Handlers
        function scrollFlash(dir) {
            scrollTrack('flash-track', dir);
        }

        function scrollTrending(dir) {
            scrollTrack('trending-track', dir);
        }

        function scrollDeals(dir) {
            scrollTrack('deal-track', dir);
        }

        function scrollNewArrivals(dir) {
            scrollTrack('new-arrivals-track', dir);
        }

        // Blog Carousel Scroll
        function scrollBlog(dir) {
            const el = document.getElementById('blog-track');
            if (!el) return;
            const card = el.querySelector('[data-card]');
            const step = card ? card.offsetWidth + 20 : 300;
            el.scrollBy({ left: dir * step, behavior: 'smooth' });
        }

        // Hero Bento Slider
        (function () {
            const slider = document.getElementById('hero-bento-slider');
            const track = document.getElementById('hero-slider-track');
            if (!slider || !track) return;

            const total = track.children.length;
            if (total <= 1) return;

            const dots = slider.querySelectorAll('.bento-dot');
            const prevBtn = document.getElementById('hero-prev-btn');
            const nextBtn = document.getElementById('hero-next-btn');
            let current = 0;
            let timer = null;

            function goTo(index) {
                current = (index + total) % total;
                track.style.transform = 'translate3d(-' + (current * 100) + '%, 0, 0)';
                dots.forEach((dot, i) => {
                    dot.classList.toggle('active', i === current);
                });
            }

            function startAuto() {
                stopAuto();
                timer = setInterval(() => goTo(current + 1), 5000);
            }

            function stopAuto() {
                if (timer) clearInterval(timer);
            }

            if (prevBtn) prevBtn.addEventListener('click', (e) => { e.preventDefault(); goTo(current - 1); startAuto(); });
            if (nextBtn) nextBtn.addEventListener('click', (e) => { e.preventDefault(); goTo(current + 1); startAuto(); });

            dots.forEach((dot) => {
                dot.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    const idx = parseInt(dot.getAttribute('data-slide-to'), 10);
                    if (!isNaN(idx)) {
                        goTo(idx);
                        startAuto();
                    }
                });
            });

            let touchStartX = 0;
            slider.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].clientX;
                stopAuto();
            }, { passive: true });
            slider.addEventListener('touchend', (e) => {
                const diff = touchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 40) {
                    goTo(diff > 0 ? current + 1 : current - 1);
                }
                startAuto();
            }, { passive: true });

            slider.addEventListener('mouseenter', stopAuto);
            slider.addEventListener('mouseleave', startAuto);

            startAuto();
        })();
    </script>
@endsection