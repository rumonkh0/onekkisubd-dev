@php
    $carouselReviews = isset($reviews) ? collect($reviews)->values() : collect();
    $carouselUid = $carouselId ?? ('tea-rev-carousel-' . uniqid());
    $showProductBadge = $showProductLink ?? false;
@endphp

@if($carouselReviews->count() > 0)
    @once
        <style>
            .tea-rev-carousel,
            .claude-theme .tea-rev-carousel {
                position: relative !important;
                width: 100% !important;
                margin: 0 auto !important;
                padding: 0 !important;
                box-sizing: border-box !important;
            }

            .tea-rev-carousel *,
            .claude-theme .tea-rev-carousel * {
                box-sizing: border-box !important;
            }

            .tea-rev-carousel .tea-rev-viewport,
            .claude-theme .tea-rev-carousel .tea-rev-viewport {
                position: relative !important;
                overflow: hidden !important;
                width: 100% !important;
                padding: 6px 2px 10px !important;
                margin: 0 !important;
                touch-action: pan-y !important;
                cursor: grab !important;
                user-select: none !important;
                -webkit-user-select: none !important;
            }

            .tea-rev-carousel .tea-rev-viewport.is-dragging,
            .claude-theme .tea-rev-carousel .tea-rev-viewport.is-dragging {
                cursor: grabbing !important;
            }

            .tea-rev-carousel .tea-rev-track,
            .claude-theme .tea-rev-carousel .tea-rev-track {
                display: flex !important;
                align-items: stretch !important;
                gap: 20px !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                transition: transform 0.42s cubic-bezier(0.22, 1, 0.36, 1) !important;
                will-change: transform;
            }

            .tea-rev-carousel .tea-rev-track.no-transition,
            .claude-theme .tea-rev-carousel .tea-rev-track.no-transition {
                transition: none !important;
            }

            .tea-rev-carousel .tea-rev-slide,
            .claude-theme .tea-rev-carousel .tea-rev-slide {
                flex: 0 0 100% !important;
                width: 100% !important;
                min-width: 0 !important;
                display: flex !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            @media (min-width: 640px) {
                .tea-rev-carousel .tea-rev-slide,
                .claude-theme .tea-rev-carousel .tea-rev-slide {
                    flex: 0 0 calc((100% - 20px) / 2) !important;
                    width: calc((100% - 20px) / 2) !important;
                }
            }

            @media (min-width: 1024px) {
                .tea-rev-carousel .tea-rev-slide,
                .claude-theme .tea-rev-carousel .tea-rev-slide {
                    flex: 0 0 calc((100% - 40px) / 3) !important;
                    width: calc((100% - 40px) / 3) !important;
                }
            }

            .tea-rev-carousel .tea-rev-card,
            .claude-theme .tea-rev-carousel .tea-rev-card {
                width: 100% !important;
                background-color: #ffffff !important;
                border: 1px solid #e5e7eb !important;
                border-radius: 12px !important;
                padding: 22px 24px !important;
                margin: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-between !important;
                gap: 16px !important;
                box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03) !important;
                transition: box-shadow 0.25s ease, border-color 0.25s ease !important;
            }

            .tea-rev-carousel .tea-rev-card:hover,
            .claude-theme .tea-rev-carousel .tea-rev-card:hover {
                border-color: #d1d5db !important;
                box-shadow: 0 8px 24px rgba(10, 33, 27, 0.07) !important;
            }

            .tea-rev-carousel .tea-rev-text,
            .claude-theme .tea-rev-carousel .tea-rev-text {
                font-size: 14px !important;
                line-height: 1.65 !important;
                color: #4b5563 !important;
                margin: 0 !important;
                padding: 0 !important;
                display: -webkit-box !important;
                -webkit-line-clamp: 4 !important;
                -webkit-box-orient: vertical !important;
                overflow: hidden !important;
                word-break: break-word !important;
            }

            .tea-rev-carousel .tea-rev-bottom,
            .claude-theme .tea-rev-carousel .tea-rev-bottom {
                display: flex !important;
                align-items: flex-end !important;
                justify-content: space-between !important;
                gap: 14px !important;
                margin-top: auto !important;
                padding: 0 !important;
                min-width: 0 !important;
                width: 100% !important;
            }

            @media (max-width: 480px) {
                .tea-rev-carousel .tea-rev-card,
                .claude-theme .tea-rev-carousel .tea-rev-card {
                    padding: 18px !important;
                }
                .tea-rev-carousel .tea-rev-avatar,
                .claude-theme .tea-rev-carousel .tea-rev-avatar {
                    width: 44px !important;
                    height: 44px !important;
                    min-width: 44px !important;
                    min-height: 44px !important;
                }
            }

            .tea-rev-carousel .tea-rev-meta,
            .claude-theme .tea-rev-carousel .tea-rev-meta {
                flex: 1 1 auto !important;
                min-width: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .tea-rev-carousel .tea-rev-stars,
            .claude-theme .tea-rev-carousel .tea-rev-stars {
                display: flex !important;
                align-items: center !important;
                gap: 3px !important;
                margin: 0 0 12px 0 !important;
                padding: 0 !important;
            }

            .tea-rev-carousel .tea-rev-star-svg,
            .claude-theme .tea-rev-carousel .tea-rev-star-svg {
                width: 16px !important;
                height: 16px !important;
                flex-shrink: 0 !important;
                display: block !important;
            }

            .tea-rev-carousel .tea-rev-author,
            .claude-theme .tea-rev-carousel .tea-rev-author {
                display: flex !important;
                align-items: center !important;
                gap: 12px !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .tea-rev-carousel .tea-rev-avatar,
            .claude-theme .tea-rev-carousel .tea-rev-avatar {
                width: 52px !important;
                height: 52px !important;
                min-width: 52px !important;
                min-height: 52px !important;
                border-radius: 50% !important;
                overflow: hidden !important;
                background-color: #e5e7eb !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                flex-shrink: 0 !important;
                border: 1px solid #e5e7eb !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .tea-rev-carousel .tea-rev-avatar img,
            .claude-theme .tea-rev-carousel .tea-rev-avatar img {
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
                border-radius: 50% !important;
                display: block !important;
            }

            .tea-rev-carousel .tea-rev-avatar-fallback,
            .claude-theme .tea-rev-carousel .tea-rev-avatar-fallback {
                width: 30px !important;
                height: 30px !important;
                color: #9ca3af !important;
                display: block !important;
            }

            .tea-rev-carousel .tea-rev-author-text,
            .claude-theme .tea-rev-carousel .tea-rev-author-text {
                min-width: 0 !important;
                flex: 1 1 auto !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .tea-rev-carousel .tea-rev-name,
            .claude-theme .tea-rev-carousel .tea-rev-name {
                display: block !important;
                font-size: 14.5px !important;
                font-weight: 700 !important;
                color: #1f2937 !important;
                line-height: 1.3 !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .tea-rev-carousel .tea-rev-subtitle,
            .claude-theme .tea-rev-carousel .tea-rev-subtitle {
                display: block !important;
                font-size: 12.5px !important;
                font-weight: 400 !important;
                color: #6b7280 !important;
                line-height: 1.35 !important;
                margin: 2px 0 0 0 !important;
                padding: 0 !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }

            .tea-rev-carousel .tea-rev-product-link,
            .claude-theme .tea-rev-carousel .tea-rev-product-link {
                display: inline-block !important;
                font-size: 11px !important;
                font-weight: 600 !important;
                color: #173f2c !important;
                text-decoration: none !important;
                margin: 3px 0 0 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }

            .tea-rev-carousel .tea-rev-product-link:hover,
            .claude-theme .tea-rev-carousel .tea-rev-product-link:hover {
                text-decoration: underline !important;
            }

            /* Attachment Screenshot Slot (Green-marked placement) */
            .tea-rev-carousel .tea-rev-ss-btn,
            .claude-theme .tea-rev-carousel .tea-rev-ss-btn {
                position: relative !important;
                width: 92px !important;
                height: 92px !important;
                min-width: 92px !important;
                min-height: 92px !important;
                border-radius: 10px !important;
                overflow: hidden !important;
                border: 1px solid #e5e7eb !important;
                background-color: #f9fafb !important;
                flex-shrink: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
                cursor: zoom-in !important;
                display: block !important;
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06) !important;
                transition: transform 0.2s ease, box-shadow 0.2s ease !important;
            }

            @media (max-width: 480px) {
                .tea-rev-carousel .tea-rev-ss-btn,
                .claude-theme .tea-rev-carousel .tea-rev-ss-btn {
                    width: 82px !important;
                    height: 82px !important;
                    min-width: 82px !important;
                    min-height: 82px !important;
                }
            }

            .tea-rev-carousel .tea-rev-ss-btn:hover,
            .claude-theme .tea-rev-carousel .tea-rev-ss-btn:hover {
                transform: scale(1.03) !important;
                box-shadow: 0 6px 16px rgba(10, 33, 27, 0.14) !important;
            }

            .tea-rev-carousel .tea-rev-ss-btn img,
            .claude-theme .tea-rev-carousel .tea-rev-ss-btn img {
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
                display: block !important;
                pointer-events: none !important;
            }

            .tea-rev-carousel .tea-rev-ss-count,
            .claude-theme .tea-rev-carousel .tea-rev-ss-count {
                position: absolute !important;
                right: 5px !important;
                bottom: 5px !important;
                background-color: rgba(17, 24, 39, 0.78) !important;
                color: #ffffff !important;
                font-size: 10.5px !important;
                font-weight: 700 !important;
                line-height: 1 !important;
                padding: 3px 6px !important;
                border-radius: 6px !important;
                margin: 0 !important;
            }

            .tea-rev-carousel .tea-rev-ss-zoom,
            .claude-theme .tea-rev-carousel .tea-rev-ss-zoom {
                position: absolute !important;
                inset: 0 !important;
                background-color: rgba(10, 33, 27, 0.28) !important;
                color: #ffffff !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                opacity: 0 !important;
                transition: opacity 0.2s ease !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .tea-rev-carousel .tea-rev-ss-btn:hover .tea-rev-ss-zoom,
            .claude-theme .tea-rev-carousel .tea-rev-ss-btn:hover .tea-rev-ss-zoom {
                opacity: 1 !important;
            }

            /* Navigation Arrows (Desktop hover) */
            .tea-rev-carousel .tea-rev-nav-btn,
            .claude-theme .tea-rev-carousel .tea-rev-nav-btn {
                position: absolute !important;
                top: 44% !important;
                transform: translateY(-50%) !important;
                z-index: 10 !important;
                width: 36px !important;
                height: 36px !important;
                border-radius: 50% !important;
                border: 1px solid #e5e7eb !important;
                background-color: rgba(255, 255, 255, 0.95) !important;
                color: #1f2937 !important;
                display: none !important;
                align-items: center !important;
                justify-content: center !important;
                cursor: pointer !important;
                box-shadow: 0 3px 12px rgba(15, 23, 42, 0.12) !important;
                opacity: 0 !important;
                transition: opacity 0.2s ease, background-color 0.2s ease !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            @media (min-width: 1024px) {
                .tea-rev-carousel .tea-rev-nav-btn.is-visible,
                .claude-theme .tea-rev-carousel .tea-rev-nav-btn.is-visible {
                    display: flex !important;
                }
                .tea-rev-carousel:hover .tea-rev-nav-btn.is-visible,
                .claude-theme .tea-rev-carousel:hover .tea-rev-nav-btn.is-visible {
                    opacity: 1 !important;
                }
            }

            .tea-rev-carousel .tea-rev-nav-btn.prev,
            .claude-theme .tea-rev-carousel .tea-rev-nav-btn.prev {
                left: -14px !important;
            }

            .tea-rev-carousel .tea-rev-nav-btn.next,
            .claude-theme .tea-rev-carousel .tea-rev-nav-btn.next {
                right: -14px !important;
            }

            .tea-rev-carousel .tea-rev-nav-btn:hover,
            .claude-theme .tea-rev-carousel .tea-rev-nav-btn:hover {
                background-color: #ffffff !important;
                color: #173f2c !important;
            }

            /* Pagination Dots */
            .tea-rev-carousel .tea-rev-dots,
            .claude-theme .tea-rev-carousel .tea-rev-dots {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 8px !important;
                margin: 18px 0 0 0 !important;
                padding: 0 !important;
            }

            .tea-rev-carousel .tea-rev-dots.is-hidden,
            .claude-theme .tea-rev-carousel .tea-rev-dots.is-hidden {
                display: none !important;
            }

            .tea-rev-carousel .tea-rev-dot,
            .claude-theme .tea-rev-carousel .tea-rev-dot {
                display: block !important;
                width: 9px !important;
                height: 9px !important;
                min-width: 9px !important;
                min-height: 9px !important;
                border-radius: 999px !important;
                border: 1.5px solid #e67e22 !important;
                background-color: transparent !important;
                padding: 0 !important;
                margin: 0 !important;
                cursor: pointer !important;
                transition: background-color 0.25s ease, transform 0.25s ease !important;
            }

            .tea-rev-carousel .tea-rev-dot.is-active,
            .claude-theme .tea-rev-carousel .tea-rev-dot.is-active {
                background-color: #e67e22 !important;
                transform: scale(1.1) !important;
            }

            /* Attachment Lightbox Modal */
            .tea-rev-lightbox {
                position: fixed !important;
                inset: 0 !important;
                z-index: 99999 !important;
                background-color: rgba(10, 20, 16, 0.85) !important;
                backdrop-filter: blur(4px);
                display: none;
                align-items: center !important;
                justify-content: center !important;
                padding: 20px !important;
            }

            .tea-rev-lightbox.is-open {
                display: flex !important;
            }

            .tea-rev-lightbox-dialog {
                position: relative !important;
                max-width: 680px !important;
                width: 100% !important;
                background-color: #ffffff !important;
                border-radius: 16px !important;
                overflow: hidden !important;
                box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45) !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .tea-rev-lightbox-media {
                position: relative !important;
                background-color: #111827 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                max-height: 70vh !important;
                min-height: 240px !important;
            }

            .tea-rev-lightbox-media img {
                max-width: 100% !important;
                max-height: 70vh !important;
                width: auto !important;
                height: auto !important;
                object-fit: contain !important;
                display: block !important;
            }

            .tea-rev-lightbox-close {
                position: absolute !important;
                top: 12px !important;
                right: 12px !important;
                z-index: 5 !important;
                width: 36px !important;
                height: 36px !important;
                border-radius: 50% !important;
                border: none !important;
                background-color: rgba(0, 0, 0, 0.65) !important;
                color: #ffffff !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                cursor: pointer !important;
                font-size: 18px !important;
                line-height: 1 !important;
            }

            .tea-rev-lightbox-arrow {
                position: absolute !important;
                top: 50% !important;
                transform: translateY(-50%) !important;
                z-index: 5 !important;
                width: 38px !important;
                height: 38px !important;
                border-radius: 50% !important;
                border: none !important;
                background-color: rgba(255, 255, 255, 0.9) !important;
                color: #111827 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                cursor: pointer !important;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.25) !important;
            }

            .tea-rev-lightbox-arrow.prev { left: 12px !important; }
            .tea-rev-lightbox-arrow.next { right: 12px !important; }
            .tea-rev-lightbox-arrow.is-hidden { display: none !important; }

            .tea-rev-lightbox-caption {
                padding: 14px 20px !important;
                background-color: #ffffff !important;
                border-top: 1px solid #e5e7eb !important;
            }

            .tea-rev-lightbox-caption-author {
                font-size: 14px !important;
                font-weight: 700 !important;
                color: #111827 !important;
                margin-bottom: 4px !important;
            }

            .tea-rev-lightbox-caption-text {
                font-size: 13px !important;
                color: #4b5563 !important;
                line-height: 1.5 !important;
                margin: 0 !important;
            }
        </style>
    @endonce

    <div class="tea-rev-carousel" id="{{ $carouselUid }}" data-tea-review-carousel>
        <div class="tea-rev-viewport">
            <div class="tea-rev-track">
                @foreach($carouselReviews as $review)
                    @php
                        $rating = max(1, min(5, (int) ($review->ratting ?? 5)));
                        $attachmentImages = $review->attachment_images ?? [];
                        $rawLoc = trim((string) ($review->email ?? ''));
                        $isLocation = $rawLoc !== '' && strtoupper($rawLoc) !== 'N/A' && !str_contains($rawLoc, '@');
                        $dateText = $review->created_at ? $review->created_at->format('d M, Y') : '';
                        if ($isLocation) {
                            $subtitle = $rawLoc . ' • Verified Buyer';
                        } else {
                            $subtitle = $dateText !== '' ? ('Verified Buyer • ' . $dateText) : 'Verified Buyer';
                        }
                        $attachmentUrls = array_map(fn($p) => asset($p), $attachmentImages);
                    @endphp
                    <div class="tea-rev-slide">
                        <article class="tea-rev-card">
                            @if(!empty(trim((string) $review->review)))
                                <p class="tea-rev-text">{{ $review->review }}</p>
                            @endif

                            <div class="tea-rev-bottom">
                                <div class="tea-rev-meta">
                                    <div class="tea-rev-stars" aria-label="{{ $rating }} out of 5 stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="tea-rev-star-svg" viewBox="0 0 24 24" fill="{{ $i <= $rating ? '#f59e0b' : '#e5e7eb' }}" aria-hidden="true">
                                                <path d="M12 2l2.92 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.08-1.01L12 2z"/>
                                            </svg>
                                        @endfor
                                    </div>

                                    <div class="tea-rev-author">
                                        <div class="tea-rev-avatar">
                                            @if(!empty($review->reviewer_image))
                                                <img src="{{ asset($review->reviewer_image) }}"
                                                     alt="{{ $review->name }}"
                                                     loading="lazy"
                                                     onerror="this.style.setProperty('display','none','important'); if(this.nextElementSibling){this.nextElementSibling.style.setProperty('display','block','important');}">
                                                <svg class="tea-rev-avatar-fallback" style="display:none;" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/>
                                                </svg>
                                            @else
                                                <svg class="tea-rev-avatar-fallback" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/>
                                                </svg>
                                            @endif
                                        </div>

                                        <div class="tea-rev-author-text">
                                            <strong class="tea-rev-name">{{ $review->name }}</strong>
                                            <span class="tea-rev-subtitle">{{ $subtitle }}</span>
                                            @if($showProductBadge && $review->relationLoaded('product') && $review->product)
                                                <a href="{{ route('product', $review->product->slug) }}" class="tea-rev-product-link">
                                                    {{ Str::limit($review->product->name, 28) }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if(count($attachmentImages) > 0)
                                    <button type="button"
                                            class="tea-rev-ss-btn"
                                            aria-label="View review attachment screenshot"
                                            data-review-attachments="{{ implode('|', $attachmentUrls) }}"
                                            data-review-author="{{ $review->name }}"
                                            data-review-text="{{ $review->review }}">
                                        <img src="{{ $attachmentUrls[0] }}" alt="Review attachment" loading="lazy">
                                        <span class="tea-rev-ss-zoom" aria-hidden="true">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/>
                                            </svg>
                                        </span>
                                        @if(count($attachmentImages) > 1)
                                            <span class="tea-rev-ss-count">+{{ count($attachmentImages) - 1 }}</span>
                                        @endif
                                    </button>
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="button" class="tea-rev-nav-btn prev" aria-label="Previous reviews">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <button type="button" class="tea-rev-nav-btn next" aria-label="Next reviews">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
        </button>

        <div class="tea-rev-dots" aria-label="Review pagination"></div>
    </div>

    @once
        <div id="tea-rev-lightbox" class="tea-rev-lightbox" role="dialog" aria-modal="true" aria-label="Review attachment preview">
            <div class="tea-rev-lightbox-dialog">
                <div class="tea-rev-lightbox-media">
                    <button type="button" class="tea-rev-lightbox-close" aria-label="Close preview">&times;</button>
                    <button type="button" class="tea-rev-lightbox-arrow prev" aria-label="Previous image">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <img id="tea-rev-lightbox-img" src="" alt="Review attachment full view">
                    <button type="button" class="tea-rev-lightbox-arrow next" aria-label="Next image">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
                <div class="tea-rev-lightbox-caption">
                    <div id="tea-rev-lightbox-author" class="tea-rev-lightbox-caption-author"></div>
                    <p id="tea-rev-lightbox-text" class="tea-rev-lightbox-caption-text"></p>
                </div>
            </div>
        </div>

        <script>
            (function () {
                if (window.__teaRevCarouselInit) return;
                window.__teaRevCarouselInit = true;

                // Lightbox controller
                const lightbox = document.getElementById('tea-rev-lightbox');
                const lbImg = document.getElementById('tea-rev-lightbox-img');
                const lbAuthor = document.getElementById('tea-rev-lightbox-author');
                const lbText = document.getElementById('tea-rev-lightbox-text');
                const lbPrev = lightbox ? lightbox.querySelector('.tea-rev-lightbox-arrow.prev') : null;
                const lbNext = lightbox ? lightbox.querySelector('.tea-rev-lightbox-arrow.next') : null;
                const lbClose = lightbox ? lightbox.querySelector('.tea-rev-lightbox-close') : null;
                let lbImages = [];
                let lbIndex = 0;

                function renderLightboxImage() {
                    if (!lbImg || !lbImages.length) return;
                    lbImg.src = lbImages[lbIndex];
                    const multi = lbImages.length > 1;
                    if (lbPrev) lbPrev.classList.toggle('is-hidden', !multi);
                    if (lbNext) lbNext.classList.toggle('is-hidden', !multi);
                }

                function openLightbox(images, author, text) {
                    if (!lightbox || !images.length) return;
                    lbImages = images;
                    lbIndex = 0;
                    renderLightboxImage();
                    if (lbAuthor) lbAuthor.textContent = author || '';
                    if (lbText) {
                        lbText.textContent = text || '';
                        lbText.style.display = text ? 'block' : 'none';
                    }
                    lightbox.classList.add('is-open');
                    document.body.style.overflow = 'hidden';
                }

                function closeLightbox() {
                    if (!lightbox) return;
                    lightbox.classList.remove('is-open');
                    document.body.style.overflow = '';
                }

                if (lbClose) lbClose.addEventListener('click', closeLightbox);
                if (lbPrev) lbPrev.addEventListener('click', function () {
                    if (!lbImages.length) return;
                    lbIndex = (lbIndex - 1 + lbImages.length) % lbImages.length;
                    renderLightboxImage();
                });
                if (lbNext) lbNext.addEventListener('click', function () {
                    if (!lbImages.length) return;
                    lbIndex = (lbIndex + 1) % lbImages.length;
                    renderLightboxImage();
                });
                if (lightbox) {
                    lightbox.addEventListener('click', function (e) {
                        if (e.target === lightbox) closeLightbox();
                    });
                }
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && lightbox && lightbox.classList.contains('is-open')) {
                        closeLightbox();
                    }
                });

                // Carousel controller
                function initCarousel(root) {
                    const viewport = root.querySelector('.tea-rev-viewport');
                    const track = root.querySelector('.tea-rev-track');
                    const slides = Array.from(root.querySelectorAll('.tea-rev-slide'));
                    const dotsWrap = root.querySelector('.tea-rev-dots');
                    const prevBtn = root.querySelector('.tea-rev-nav-btn.prev');
                    const nextBtn = root.querySelector('.tea-rev-nav-btn.next');
                    if (!viewport || !track || !slides.length) return;

                    let current = 0;
                    let visibleCount = 3;
                    let maxIndex = 0;
                    let stepWidth = 0;
                    let isDragging = false;
                    let hasDragged = false;
                    let startX = 0;
                    let startY = 0;
                    let dragDeltaX = 0;
                    let isHorizontalLock = null;

                    function computeMetrics() {
                        const w = window.innerWidth;
                        if (w >= 1024) visibleCount = 3;
                        else if (w >= 640) visibleCount = 2;
                        else visibleCount = 1;

                        maxIndex = Math.max(0, slides.length - visibleCount);
                        if (current > maxIndex) current = maxIndex;

                        const gap = 20;
                        stepWidth = slides[0].getBoundingClientRect().width + gap;
                    }

                    function buildDots() {
                        if (!dotsWrap) return;
                        dotsWrap.innerHTML = '';
                        const count = maxIndex + 1;
                        dotsWrap.classList.toggle('is-hidden', count <= 1);
                        if (prevBtn) prevBtn.classList.toggle('is-visible', count > 1);
                        if (nextBtn) nextBtn.classList.toggle('is-visible', count > 1);
                        if (count <= 1) return;

                        for (let i = 0; i < count; i++) {
                            const dot = document.createElement('button');
                            dot.type = 'button';
                            dot.className = 'tea-rev-dot' + (i === current ? ' is-active' : '');
                            dot.setAttribute('aria-label', 'Go to review slide ' + (i + 1));
                            dot.addEventListener('click', function () {
                                goTo(i);
                            });
                            dotsWrap.appendChild(dot);
                        }
                    }

                    function updatePosition(extraPx) {
                        const offset = -(current * stepWidth) + (extraPx || 0);
                        track.style.transform = 'translate3d(' + offset + 'px, 0, 0)';
                    }

                    function updateDots() {
                        if (!dotsWrap) return;
                        const dots = dotsWrap.querySelectorAll('.tea-rev-dot');
                        dots.forEach(function (dot, idx) {
                            dot.classList.toggle('is-active', idx === current);
                        });
                    }

                    function goTo(index) {
                        if (maxIndex === 0) {
                            current = 0;
                        } else if (index < 0) {
                            current = maxIndex;
                        } else if (index > maxIndex) {
                            current = 0;
                        } else {
                            current = index;
                        }
                        track.classList.remove('no-transition');
                        updatePosition(0);
                        updateDots();
                    }

                    function onStart(clientX, clientY) {
                        if (maxIndex === 0) return;
                        isDragging = true;
                        hasDragged = false;
                        startX = clientX;
                        startY = clientY;
                        dragDeltaX = 0;
                        isHorizontalLock = null;
                        viewport.classList.add('is-dragging');
                    }

                    function onMove(clientX, clientY, e) {
                        if (!isDragging) return;
                        const dx = clientX - startX;
                        const dy = clientY - startY;

                        if (isHorizontalLock === null && (Math.abs(dx) > 6 || Math.abs(dy) > 6)) {
                            isHorizontalLock = Math.abs(dx) >= Math.abs(dy);
                        }

                        if (isHorizontalLock === false) {
                            isDragging = false;
                            viewport.classList.remove('is-dragging');
                            return;
                        }

                        if (isHorizontalLock) {
                            if (e && e.cancelable) e.preventDefault();
                            if (Math.abs(dx) > 5) hasDragged = true;
                            dragDeltaX = dx;
                            track.classList.add('no-transition');

                            // Gentle resistance at edges
                            let damped = dx;
                            if ((current === 0 && dx > 0) || (current === maxIndex && dx < 0)) {
                                damped = dx * 0.35;
                            }
                            updatePosition(damped);
                        }
                    }

                    function onEnd() {
                        if (!isDragging) return;
                        isDragging = false;
                        viewport.classList.remove('is-dragging');
                        track.classList.remove('no-transition');

                        const threshold = Math.min(55, stepWidth * 0.18);
                        if (dragDeltaX < -threshold) {
                            goTo(current + 1);
                        } else if (dragDeltaX > threshold) {
                            goTo(current - 1);
                        } else {
                            updatePosition(0);
                        }

                        if (hasDragged) {
                            setTimeout(function () { hasDragged = false; }, 60);
                        }
                    }

                    // Touch events
                    viewport.addEventListener('touchstart', function (e) {
                        if (e.touches.length === 1) {
                            onStart(e.touches[0].clientX, e.touches[0].clientY);
                        }
                    }, { passive: true });

                    viewport.addEventListener('touchmove', function (e) {
                        if (e.touches.length === 1) {
                            onMove(e.touches[0].clientX, e.touches[0].clientY, e);
                        }
                    }, { passive: false });

                    viewport.addEventListener('touchend', onEnd, { passive: true });
                    viewport.addEventListener('touchcancel', onEnd, { passive: true });

                    // Mouse drag events
                    viewport.addEventListener('mousedown', function (e) {
                        if (e.button !== 0) return;
                        onStart(e.clientX, e.clientY);
                    });

                    window.addEventListener('mousemove', function (e) {
                        if (!isDragging) return;
                        onMove(e.clientX, e.clientY, e);
                    });

                    window.addEventListener('mouseup', onEnd);

                    if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); });
                    if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); });

                    // Screenshot lightbox trigger (ignore if user just dragged)
                    root.addEventListener('click', function (e) {
                        const btn = e.target.closest('.tea-rev-ss-btn');
                        if (!btn) return;
                        if (hasDragged) {
                            e.preventDefault();
                            e.stopPropagation();
                            return;
                        }
                        const raw = btn.getAttribute('data-review-attachments') || '';
                        const list = raw.split('|').filter(Boolean);
                        if (list.length) {
                            openLightbox(
                                list,
                                btn.getAttribute('data-review-author') || '',
                                btn.getAttribute('data-review-text') || ''
                            );
                        }
                    });

                    function refresh() {
                        computeMetrics();
                        buildDots();
                        track.classList.add('no-transition');
                        updatePosition(0);
                        requestAnimationFrame(function () {
                            track.classList.remove('no-transition');
                        });
                    }

                    refresh();
                    window.addEventListener('resize', refresh);
                }

                function bootAll() {
                    document.querySelectorAll('[data-tea-review-carousel]').forEach(initCarousel);
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', bootAll);
                } else {
                    bootAll();
                }
            })();
        </script>
    @endonce
@endif
