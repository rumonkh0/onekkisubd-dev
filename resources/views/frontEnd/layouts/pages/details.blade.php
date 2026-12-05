@extends('frontEnd.layouts.master')
@section('title', $details->name)

@push('seo')
    <meta name="app-url" content="{{ route('product', $details->slug) }}" />
    <meta name="robots" content="index, follow" />
    <meta name="description" content="{{ $details->meta_description }}" />
    <meta name="keywords" content="{{ $details->slug }}" />

    <!-- Twitter Card data -->
    <meta name="twitter:card" content="product" />
    <meta name="twitter:site" content="{{ $details->name }}" />
    <meta name="twitter:title" content="{{ $details->name }}" />
    <meta name="twitter:description" content="{{ $details->meta_description }}" />
    <meta name="twitter:creator" content="onekkisubd.com" />
    <meta property="og:url" content="{{ route('product', $details->slug) }}" />
    <meta name="twitter:image" content="{{ asset($details->image ? $details->image->image : '') }}" />

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $details->name }}" />
    <meta property="og:type" content="product" />
    <meta property="og:url" content="{{ route('product', $details->slug) }}" />
    <meta property="og:image" content="{{ asset($details->image ? $details->image->image : '') }}" />
    <meta property="og:description" content="{{ $details->meta_description }}" />
    <meta property="og:site_name" content="{{ $details->name }}" />
@endpush

@push('css')
    <link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/frontEnd/css/zoomsl.css') }}">
    <style>
        /* ==========================================================================
           LUXURY TEA BOUTIQUE: PRODUCT DETAILS DESIGN SYSTEM
           ========================================================================== */
        :root {
            --tea-dark: #0a211b;
            --tea-deep: #103426;
            --tea-green: #173f2c;
            --tea-accent: #235d41;
            --tea-gold: #d8b77c;
            --tea-gold-light: #f4e6c3;
            --tea-gold-dark: #b89355;
            --tea-cream: #faf8f5;
            --tea-parchment: #f4f0e6;
            --tea-border: rgba(216, 183, 124, 0.28);
            --tea-text: #1c2826;
            --tea-muted: #5e6d66;
            --font-serif: 'Playfair Display', Georgia, serif;
            --font-sans: 'Plus Jakarta Sans', system-ui, sans-serif;
            --font-bn: 'SolaimanLipi', 'Solaiman Lipi', 'Hind Siliguri', sans-serif;
        }

        .tea-product-page {
            background-color: var(--tea-cream);
            color: var(--tea-text);
            font-family: var(--font-sans);
            padding: 24px 0 60px;
        }

        /* Breadcrumb */
        .tea-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 13px;
            color: var(--tea-muted);
            margin-bottom: 24px;
            padding: 10px 18px;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--tea-border);
            box-shadow: 0 2px 10px rgba(10, 33, 27, 0.03);
        }
        .tea-breadcrumb a {
            color: var(--tea-muted);
            text-decoration: none;
            transition: color 0.2s;
        }
        .tea-breadcrumb a:hover {
            color: var(--tea-accent);
        }
        .tea-breadcrumb .sep {
            color: var(--tea-gold);
            font-size: 11px;
        }
        .tea-breadcrumb .current {
            color: var(--tea-dark);
            font-weight: 600;
        }

        /* Product Main Grid */
        .tea-details-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid var(--tea-border);
            padding: 32px;
            box-shadow: 0 10px 40px rgba(10, 33, 27, 0.05);
            margin-bottom: 40px;
        }

        /* Gallery Showcase */
        .tea-gallery-wrap {
            position: relative;
        }
        .tea-main-slider {
            position: relative;
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid rgba(216, 183, 124, 0.2);
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(10, 33, 27, 0.04);
        }
        .tea-main-slider .dimage_item {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 480px;
            background: radial-gradient(circle at center, #ffffff 60%, #faf8f5 100%);
            padding: 20px;
        }
        .tea-main-slider .dimage_item img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
            transition: transform 0.4s ease;
        }

        /* Luxury Floating Badges */
        .tea-badge-discount {
            position: absolute;
            top: 16px;
            left: 16px;
            z-index: 10;
            background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 6px 14px;
            border-radius: 30px;
            box-shadow: 0 4px 14px rgba(185, 28, 28, 0.35);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .tea-badge-organic {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 10;
            background: rgba(255, 255, 255, 0.95);
            color: var(--tea-green);
            border: 1px solid var(--tea-border);
            font-size: 11px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 30px;
            box-shadow: 0 2px 8px rgba(10, 33, 27, 0.06);
            display: inline-flex;
            align-items: center;
            gap: 5px;
            backdrop-filter: blur(6px);
        }
        .tea-badge-organic svg {
            color: #16a34a;
        }

        /* Thumbnails Strip */
        .tea-thumbs-strip {
            display: flex;
            gap: 12px;
            margin-top: 16px;
            overflow-x: auto;
            padding-bottom: 4px;
        }
        .tea-thumbs-strip::-webkit-scrollbar {
            height: 4px;
        }
        .tea-thumbs-strip::-webkit-scrollbar-thumb {
            background: var(--tea-gold);
            border-radius: 4px;
        }
        .tea-thumb-item {
            flex: 0 0 80px;
            height: 80px;
            border-radius: 12px;
            border: 2px solid rgba(216, 183, 124, 0.3);
            overflow: hidden;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }
        .tea-thumb-item:hover,
        .tea-thumb-item.active {
            border-color: var(--tea-gold);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(216, 183, 124, 0.3);
        }
        .tea-thumb-item img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        /* Purchase & Info Panel */
        .tea-info-panel {
            padding-left: 15px;
        }
        @media (max-width: 991px) {
            .tea-info-panel {
                padding-left: 0;
                margin-top: 30px;
            }
            .tea-main-slider .dimage_item {
                height: 360px;
            }
        }
        @media (max-width: 767px) {
            .tea-breadcrumb {
                margin-bottom: 10px;
                padding: 6px 12px;
                font-size: 12px;
                gap: 6px;
            }
            .tea-details-card {
                padding: 10px;
                border-radius: 16px;
                margin-bottom: 16px;
            }
            .tea-gallery-wrap {
                display: flex;
                flex-direction: row;
                align-items: flex-start;
                gap: 8px;
            }
            .tea-thumbs-strip {
                order: -1;
                flex-direction: column;
                width: 52px;
                flex-shrink: 0;
                margin-top: 0;
                gap: 6px;
                max-height: 220px;
                overflow-y: auto;
                overflow-x: hidden;
                padding-bottom: 0;
                padding-right: 2px;
            }
            .tea-thumbs-strip::-webkit-scrollbar {
                width: 3px;
                height: auto;
            }
            .tea-thumb-item {
                flex: 0 0 50px;
                width: 50px;
                height: 50px;
                border-radius: 8px;
                padding: 2px;
            }
            .tea-main-slider {
                flex: 1;
                min-width: 0;
                border-radius: 14px;
            }
            .tea-main-slider .dimage_item {
                height: 220px;
                padding: 8px;
            }
            .tea-badge-discount {
                left: 68px;
                top: 8px;
                font-size: 10px;
                padding: 3px 8px;
            }
            .tea-badge-organic {
                top: 8px;
                right: 8px;
                font-size: 10px;
                padding: 3px 8px;
            }
            .tea-info-panel {
                display: flex;
                flex-direction: column;
                margin-top: 8px;
            }
            .tea-product-title {
                order: 1;
                font-size: 18px;
                margin-bottom: 3px;
                line-height: 1.2;
            }
            .tea-price-box {
                order: 2;
                background: transparent;
                border: none;
                padding: 0;
                margin-bottom: 6px;
                border-radius: 0;
                align-items: center;
                gap: 8px;
            }
            .tea-savings-pill {
                margin-left: 2px;
                padding: 2px 8px;
                font-size: 11px;
                border-radius: 6px;
            }
            #addcart {
                order: 3;
            }
            .tea-rating-row {
                order: 4;
                margin-top: 10px;
                margin-bottom: 6px;
                font-size: 12px;
            }
            .tea-meta-row {
                order: 5;
                margin-bottom: 6px;
                gap: 6px;
            }
            .tea-short-des {
                order: 6;
                padding: 10px 12px;
                margin-top: 4px;
                margin-bottom: 8px;
                font-size: 12.5px;
                line-height: 1.55;
            }
            .tea-current-price {
                font-size: 21px;
                line-height: 1.2;
            }
            .tea-old-price {
                font-size: 13.5px;
            }
            .tea-selector-group {
                margin-bottom: 6px;
            }
            .tea-selector-label {
                margin-bottom: 5px;
                font-size: 11.5px;
            }
            .tea-weight-options,
            .tea-color-options {
                gap: 6px;
            }
            .tea-weight-option label {
                padding: 5px 12px;
                font-size: 12px;
                border-radius: 8px;
            }
            .tea-color-option label {
                width: 42px;
                height: 42px;
                border-radius: 8px;
            }
            .tea-actions-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                margin-top: 8px;
                gap: 8px;
            }
            .tea-qty-stepper {
                grid-column: 1 / -1;
                justify-content: space-between;
                height: 40px;
                border-radius: 10px;
                padding: 2px 6px;
            }
            .tea-qty-btn {
                width: 38px;
                height: 34px;
                font-size: 16px;
            }
            .tea-qty-input {
                width: 48px;
                height: 34px;
                font-size: 15px;
            }
            .tea-btn-buy,
            .tea-btn-cart {
                height: 44px;
                font-size: 12px;
                border-radius: 10px;
                padding: 0 8px;
                gap: 6px;
            }
            .tea-btn-buy svg,
            .tea-btn-cart svg {
                width: 15px;
                height: 15px;
                flex-shrink: 0;
            }
            .tea-hotline-box {
                margin-top: 10px;
                padding: 8px 12px;
            }
        }

        .tea-meta-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 12px;
        }
        .tea-cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(23, 63, 44, 0.08);
            color: var(--tea-green);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 4px 12px;
            border-radius: 20px;
            border: 1px solid rgba(23, 63, 44, 0.15);
        }
        .tea-sku-pill {
            font-size: 12px;
            color: var(--tea-muted);
            background: #f4f1ea;
            padding: 4px 10px;
            border-radius: 8px;
        }
        .tea-stock-pill {
            font-size: 12px;
            font-weight: 600;
            color: #15803d;
            background: #dcfce7;
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* Title */
        .tea-product-title {
            font-family: var(--font-serif);
            font-size: 32px;
            font-weight: 700;
            color: var(--tea-dark);
            line-height: 1.25;
            margin: 0 0 14px 0;
            letter-spacing: -0.5px;
        }
        @media (max-width: 768px) {
            .tea-product-title {
                font-size: 24px;
            }
        }

        /* Rating Stars Row */
        .tea-rating-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }
        .tea-stars {
            color: #eab308;
            display: inline-flex;
            gap: 2px;
        }
        .tea-rating-count {
            color: var(--tea-muted);
            text-decoration: underline;
            cursor: pointer;
        }

        /* Price Showcase Box */
        .tea-price-box {
            display: flex;
            align-items: baseline;
            gap: 14px;
            padding: 16px 20px;
            background: linear-gradient(135deg, #faf8f5 0%, #f4f0e6 100%);
            border-radius: 16px;
            border: 1px solid var(--tea-border);
            margin-bottom: 22px;
        }
        .tea-current-price {
            font-family: var(--font-sans);
            font-size: 34px;
            font-weight: 800;
            color: var(--tea-dark);
            letter-spacing: -0.5px;
        }
        .tea-current-price .currency {
            font-family: var(--font-bn);
            font-weight: 700;
            margin-right: 2px;
            color: var(--tea-accent);
        }
        .tea-old-price {
            font-size: 18px;
            color: #94a3b8;
            text-decoration: line-through;
        }
        .tea-old-price .currency {
            font-family: var(--font-bn);
        }
        .tea-savings-pill {
            margin-left: auto;
            background: rgba(22, 101, 52, 0.12);
            color: #166534;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 8px;
            border: 1px solid rgba(22, 101, 52, 0.25);
        }

        /* 4-Field Key Info Grid (Product Code, Discount, Discounted Sale Price, Delivery Fee) */
        .tea-product-specs-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 14px;
        }
        .tea-spec-card {
            background: #faf8f5;
            border: 1px solid var(--tea-border);
            border-radius: 10px;
            padding: 8px 11px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .tea-spec-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--tea-muted);
            text-transform: uppercase;
            letter-spacing: 0.3px;
            line-height: 1.2;
        }
        .tea-spec-value {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--tea-dark);
            line-height: 1.3;
            word-break: break-word;
        }
        .tea-spec-sub {
            font-size: 10.5px;
            font-weight: 500;
            color: var(--tea-muted);
            display: block;
        }
        .tea-spec-value.is-discount {
            color: #166534;
        }
        .tea-spec-value.is-sale {
            color: var(--tea-dark);
        }

        /* Compact Short Description / Sensory Highlights */
        .tea-short-des {
            background: #ffffff;
            border-left: 3px solid var(--tea-gold);
            padding: 10px 14px;
            border-radius: 0 10px 10px 0;
            margin-bottom: 16px;
            font-size: 13px;
            line-height: 1.55;
            color: #374151;
            font-family: var(--font-bn);
            box-shadow: 0 2px 8px rgba(10, 33, 27, 0.02);
            border-top: 1px solid rgba(216, 183, 124, 0.15);
            border-right: 1px solid rgba(216, 183, 124, 0.15);
            border-bottom: 1px solid rgba(216, 183, 124, 0.15);
        }
        .tea-short-des-body {
            position: relative;
            max-height: 4.8em;
            overflow: hidden;
            transition: max-height 0.25s ease;
        }
        .tea-short-des-body.is-collapsible:not(.is-expanded)::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 22px;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0), #ffffff);
            pointer-events: none;
        }
        .tea-short-des-body.is-expanded {
            max-height: none;
        }
        .tea-short-des-body p,
        .tea-short-des-body ul,
        .tea-short-des-body ol {
            margin-bottom: 4px;
        }
        .tea-short-des-body p:last-child,
        .tea-short-des-body ul:last-child,
        .tea-short-des-body ol:last-child {
            margin-bottom: 0;
        }
        .tea-short-des-toggle {
            background: none;
            border: 0;
            padding: 3px 0 0;
            font-size: 12px;
            font-weight: 700;
            color: var(--tea-green, #173f2c);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .tea-short-des-toggle:hover {
            text-decoration: underline;
        }

        /* Selector Sections */
        .tea-selector-group {
            margin-bottom: 22px;
        }
        .tea-selector-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--tea-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .tea-selector-label svg {
            color: var(--tea-gold-dark);
        }

        /* Weight / Pack Pills */
        .tea-weight-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .tea-weight-option {
            position: relative;
        }
        .tea-weight-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        .tea-weight-option label {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 18px;
            border-radius: 12px;
            background: #faf8f5;
            border: 1.5px solid rgba(216, 183, 124, 0.35);
            color: var(--tea-dark);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(10, 33, 27, 0.03);
            user-select: none;
        }
        .tea-weight-option input[type="radio"]:checked + label {
            background: var(--tea-dark);
            border-color: var(--tea-gold);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(10, 33, 27, 0.25);
            transform: translateY(-1px);
        }
        .tea-weight-option label:hover {
            border-color: var(--tea-gold);
            background: #ffffff;
        }

        /* Color / Blend Thumbnails */
        .tea-color-options {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .tea-color-option {
            position: relative;
        }
        .tea-color-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        .tea-color-option label {
            display: block;
            width: 54px;
            height: 54px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.2s ease;
            padding: 2px;
            background: #ffffff;
        }
        .tea-color-option label img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }
        .tea-color-option input[type="radio"]:checked + label {
            border-color: var(--tea-gold) !important;
            box-shadow: 0 0 0 3px rgba(216, 183, 124, 0.35);
            transform: scale(1.05);
        }

        /* Quantity & Actions */
        .tea-actions-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            margin-top: 24px;
        }

        /* Modern Quantity Stepper */
        .tea-qty-stepper {
            display: inline-flex;
            align-items: center;
            background: #faf8f5;
            border: 1.5px solid rgba(216, 183, 124, 0.4);
            border-radius: 14px;
            padding: 3px;
            box-shadow: 0 2px 8px rgba(10, 33, 27, 0.03);
            height: 52px;
        }
        .tea-qty-btn {
            width: 44px;
            height: 44px;
            border: none;
            background: #ffffff;
            color: var(--tea-dark);
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(10, 33, 27, 0.04);
            user-select: none;
        }
        .tea-qty-btn:hover {
            background: var(--tea-gold);
            color: var(--tea-dark);
        }
        .tea-qty-input {
            width: 52px;
            height: 44px;
            border: none;
            background: transparent;
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            color: var(--tea-dark);
            outline: none;
        }

        /* CTA Buttons */
        .tea-btn-buy {
            flex: 1 1 200px;
            height: 52px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #d8b77c 0%, #b89355 100%);
            color: #0a211b;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 6px 20px rgba(216, 183, 124, 0.4);
            text-decoration: none;
        }
        .tea-btn-buy:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(216, 183, 124, 0.5);
            color: #0a211b;
        }
        .tea-btn-cart {
            flex: 1 1 200px;
            height: 52px;
            border: 1px solid #165732;
            border-radius: 14px;
            background: linear-gradient(110deg, #105b34 0%, #0a211b 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 6px 20px rgba(16, 91, 52, 0.25);
            text-decoration: none;
        }
        .tea-btn-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 91, 52, 0.35);
            color: #ffffff;
        }
        .tea-btn-cart svg,
        .tea-btn-buy svg {
            width: 18px;
            height: 18px;
        }

        /* Stock Out Alert */
        .product_stock_out {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #f87171;
            padding: 10px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            margin-top: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Hotline Order Box */
        .tea-hotline-box {
            margin-top: 18px;
            background: #ffffff;
            border: 1.5px dashed var(--tea-gold);
            border-radius: 16px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            transition: all 0.2s;
        }
        .tea-hotline-box:hover {
            background: #faf8f5;
        }
        .tea-hotline-text {
            font-size: 13px;
            color: var(--tea-muted);
            font-family: var(--font-bn);
        }
        .tea-hotline-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 800;
            color: var(--tea-dark);
            text-decoration: none;
            background: rgba(216, 183, 124, 0.18);
            padding: 6px 14px;
            border-radius: 20px;
            transition: background 0.2s;
        }
        .tea-hotline-link:hover {
            background: var(--tea-gold);
            color: var(--tea-dark);
        }

        /* Guarantees Strip */
        .tea-guarantee-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid rgba(216, 183, 124, 0.2);
        }
        @media (max-width: 640px) {
            .tea-guarantee-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        .tea-guarantee-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--tea-dark);
        }
        .tea-guarantee-item svg {
            color: var(--tea-gold-dark);
            flex-shrink: 0;
            width: 18px;
            height: 18px;
        }

        /* ==========================================================================
           TABS: DESCRIPTION & REVIEWS
           ========================================================================== */
        .tea-tabs-section {
            margin-top: 40px;
        }
        .tea-tabs-nav {
            display: flex;
            gap: 12px;
            border-bottom: 2px solid rgba(216, 183, 124, 0.25);
            margin-bottom: 30px;
            padding-bottom: 2px;
        }
        .tea-tab-link {
            padding: 12px 24px;
            font-size: 15px;
            font-weight: 700;
            color: var(--tea-muted);
            border-radius: 12px 12px 0 0;
            background: transparent;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .tea-tab-link.active,
        .tea-tab-link:hover {
            color: var(--tea-dark);
        }
        .tea-tab-link.active::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--tea-gold);
            border-radius: 3px;
        }
        .tea-tab-badge {
            background: rgba(216, 183, 124, 0.25);
            color: var(--tea-dark);
            font-size: 11px;
            padding: 2px 7px;
            border-radius: 10px;
        }

        /* Tabs Switching */
        .tea-tab-pane {
            display: none;
        }
        .tea-tab-pane.active {
            display: block;
        }
        .tea-tab-content-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid rgba(23, 63, 44, 0.08);
            box-shadow: 0 4px 24px rgba(10, 33, 27, 0.03);
            padding: 36px 40px;
            transition: box-shadow 0.3s ease;
        }
        .tea-tab-content-card:hover {
            box-shadow: 0 8px 32px rgba(10, 33, 27, 0.06);
        }
        @media (max-width: 768px) {
            .tea-tab-content-card {
                padding: 22px 18px;
                border-radius: 18px;
            }
        }

        .tea-description-body {
            font-family: var(--font-bn);
            font-size: 15.5px;
            line-height: 1.9;
            color: #374151;
        }
        .tea-description-body p {
            margin-bottom: 16px;
        }
        .tea-description-body strong,
        .tea-description-body b {
            color: var(--tea-dark);
            font-weight: 700;
        }
        .tea-description-body h2,
        .tea-description-body h3,
        .tea-description-body h4 {
            font-family: var(--font-serif);
            color: var(--tea-dark);
            margin-top: 24px;
            margin-bottom: 12px;
            font-weight: 700;
        }
        .tea-description-body img {
            max-width: 100%;
            border-radius: 16px;
            margin: 16px 0;
        }

        /* Video Showcase */
        .tea-video-card {
            background: #0a211b;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--tea-border);
            padding: 20px;
            color: #ffffff;
        }
        .tea-video-card h3 {
            font-family: var(--font-serif);
            font-size: 20px;
            color: var(--tea-gold);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tea-video-wrap {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 14px;
        }
        .tea-video-wrap iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* Reviews Section */
        .tea-reviews-card {
            background: #ffffff;
            border: 1px solid rgba(23, 63, 44, 0.09);
            box-shadow: 0 6px 30px rgba(10, 33, 27, 0.04);
            border-radius: 24px;
            position: relative;
        }
        .tea-reviews-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding-bottom: 22px;
            border-bottom: 1px solid rgba(23, 63, 44, 0.08);
            margin-bottom: 24px;
        }
        .tea-reviews-header h3 {
            font-family: var(--font-serif);
            font-size: 22px;
            color: var(--tea-dark);
            margin: 0;
            font-weight: 700;
        }
        .tea-reviews-summary-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(23, 63, 44, 0.06);
            color: var(--tea-dark);
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid rgba(23, 63, 44, 0.12);
        }
        .tea-reviews-summary-badge i {
            color: #eab308;
        }
        .tea-btn-write-review {
            background: var(--tea-dark);
            color: #ffffff;
            border: 1px solid rgba(216, 183, 124, 0.35);
            padding: 10px 22px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(10, 33, 27, 0.15);
        }
        .tea-btn-write-review svg {
            color: var(--tea-gold);
        }
        .tea-btn-write-review:hover {
            background: var(--tea-green);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(23, 63, 44, 0.25);
        }

        .tea-empty-reviews {
            text-align: center;
            padding: 48px 24px;
            border-radius: 18px;
            background: linear-gradient(180deg, #fbfaf7 0%, #f4f8f2 100%);
            border: 1.5px dashed rgba(23, 63, 44, 0.18);
            margin-top: 6px;
        }
        .tea-empty-reviews-icon {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #ffffff;
            color: var(--tea-gold);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(10, 33, 27, 0.08);
            margin-bottom: 14px;
        }
        .tea-empty-reviews-icon svg {
            width: 26px;
            height: 26px;
            color: #b8963e;
        }

        /* Review Modal */
        .modal-content {
            border-radius: 20px !important;
            border: 1px solid var(--tea-border) !important;
            box-shadow: 0 20px 50px rgba(10, 33, 27, 0.2) !important;
            overflow: hidden;
        }
        .modal-header {
            background: var(--tea-dark) !important;
            color: #ffffff !important;
            border-bottom: 1px solid var(--tea-border) !important;
            padding: 18px 24px !important;
        }
        .modal-header .modal-title {
            font-family: var(--font-serif);
            color: var(--tea-gold) !important;
            font-size: 20px;
        }
        .modal-header .btn-close {
            filter: invert(1);
        }
        .modal-body {
            padding: 24px !important;
            background: #ffffff;
        }
        .rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 6px;
            font-size: 26px;
            margin-bottom: 14px;
        }
        .rating input {
            display: none;
        }
        .rating label {
            cursor: pointer;
            color: #cbd5e1;
            transition: color 0.2s;
        }
        .rating label:hover,
        .rating label:hover ~ label,
        .rating input:checked ~ label {
            color: #eab308;
        }
        .details-review-button {
            width: 100%;
            height: 48px;
            background: var(--tea-dark);
            color: var(--tea-gold);
            border: 1px solid var(--tea-border);
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .details-review-button:hover {
            background: var(--tea-green);
            color: #ffffff;
        }

        /* ==========================================================================
           RELATED PRODUCTS SECTION (LUXURY CARDS)
           ========================================================================== */
        .tea-related-section {
            margin-top: 50px;
            padding-top: 40px;
            border-top: 1px solid rgba(216, 183, 124, 0.25);
        }
        .tea-section-header {
            text-align: center;
            margin-bottom: 34px;
        }
        .tea-section-subtitle {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--tea-gold-dark);
            margin-bottom: 6px;
            display: block;
        }
        .tea-section-title {
            font-family: var(--font-serif);
            font-size: 32px;
            font-weight: 700;
            color: var(--tea-dark);
            margin: 0;
        }
        .tea-divider-leaf {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 10px;
        }
        .tea-divider-leaf::before,
        .tea-divider-leaf::after {
            content: '';
            width: 60px;
            height: 1px;
            background: var(--tea-gold);
        }
        .tea-divider-leaf svg {
            color: var(--tea-gold);
            width: 16px;
            height: 16px;
        }

        /* Luxury Product Card (Owl Slider) */
        .tea-product-card {
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid rgba(216, 183, 124, 0.25);
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(10, 33, 27, 0.03);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%;
            margin: 8px 4px;
        }
        .tea-product-card:hover {
            transform: translateY(-5px);
            border-color: var(--tea-gold);
            box-shadow: 0 12px 30px rgba(10, 33, 27, 0.08);
        }
        .tea-card-media {
            position: relative;
            aspect-ratio: 1/1;
            padding: 12px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .tea-card-media img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.4s ease;
        }
        .tea-product-card:hover .tea-card-media img {
            transform: scale(1.06);
        }
        .tea-card-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #dc2626;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            z-index: 2;
        }
        .tea-card-body {
            padding: 12px 14px 14px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            text-align: center;
            background: #ffffff;
        }
        .tea-card-title {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--tea-dark);
            line-height: 1.35;
            margin: 0 0 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-decoration: none;
            min-height: 36px;
        }
        .tea-card-title:hover {
            color: var(--tea-accent);
        }
        .tea-card-pricing {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 6px;
            margin-top: auto;
            margin-bottom: 10px;
        }
        .tea-card-price {
            font-size: 15px;
            font-weight: 700;
            color: var(--tea-dark);
        }
        .tea-card-oldprice {
            font-size: 12px;
            color: #94a3b8;
            text-decoration: line-through;
        }
        .tea-card-btn {
            width: 100%;
            padding: 8px 12px;
            background: #faf8f5;
            border: 1px solid rgba(216, 183, 124, 0.4);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            color: var(--tea-dark);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            display: block;
        }
        .tea-card-btn:hover {
            background: var(--tea-dark);
            color: var(--tea-gold);
            border-color: var(--tea-dark);
        }

        /* Carousel Navigation Controls & Shadow Clipping Fix */
        .tea-related-section {
            position: relative;
            overflow: visible;
        }
        .related_slider {
            position: relative;
            padding: 4px 0 16px;
        }
        .related_slider .owl-stage-outer {
            padding-top: 14px;
            padding-bottom: 28px;
            margin-top: -14px;
            margin-bottom: -14px;
            overflow: hidden;
        }
        .related_slider .owl-stage {
            display: flex;
        }
        .related_slider .owl-item {
            display: flex;
            height: auto;
        }
        .related_slider .tea-product-card {
            margin: 6px 4px 14px 4px;
            width: 100%;
        }
        .related_slider .owl-nav {
            display: block !important;
            margin: 0 !important;
        }
        .related_slider .owl-nav button.owl-prev,
        .related_slider .owl-nav button.owl-next {
            position: absolute !important;
            top: 45% !important;
            transform: translateY(-50%) !important;
            width: 44px !important;
            height: 44px !important;
            background: #ffffff !important;
            color: var(--tea-dark) !important;
            border: 1px solid rgba(23, 63, 44, 0.15) !important;
            border-radius: 50% !important;
            box-shadow: 0 4px 16px rgba(10, 33, 27, 0.12) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
            z-index: 10 !important;
            cursor: pointer !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .related_slider .owl-nav button.owl-prev {
            left: -22px !important;
        }
        .related_slider .owl-nav button.owl-next {
            right: -22px !important;
        }
        .related_slider .owl-nav button.owl-prev:hover,
        .related_slider .owl-nav button.owl-next:hover {
            background: var(--tea-dark) !important;
            color: var(--tea-gold) !important;
            border-color: var(--tea-dark) !important;
            transform: translateY(-50%) scale(1.08) !important;
            box-shadow: 0 8px 24px rgba(10, 33, 27, 0.22) !important;
        }
        .related_slider .owl-nav button.owl-prev svg,
        .related_slider .owl-nav button.owl-next svg {
            width: 20px;
            height: 20px;
        }
        @media (max-width: 991px) {
            .related_slider .owl-nav button.owl-prev {
                left: -10px !important;
            }
            .related_slider .owl-nav button.owl-next {
                right: -10px !important;
            }
        }
        .related_slider .owl-dots {
            text-align: center;
            margin-top: 14px;
        }
        .related_slider .owl-dot span {
            width: 8px;
            height: 8px;
            margin: 4px;
            background: rgba(23, 63, 44, 0.2) !important;
            border-radius: 50%;
            display: inline-block;
            transition: all 0.25s ease;
        }
        .related_slider .owl-dot.active span {
            background: var(--tea-dark) !important;
            width: 22px;
            border-radius: 10px;
        }
    </style>
@endpush

@section('content')
<main class="tea-product-page">
    <div class="container">
        <!-- Breadcrumbs -->
        <nav class="tea-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block; vertical-align:-2px; margin-right:4px;"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>Home
            </a>
            <span class="sep">/</span>
            @if ($details->category)
                <a href="{{ route('category', $details->category->slug) }}">{{ $details->category->name }}</a>
                <span class="sep">/</span>
            @endif
            @if ($details->subcategory)
                <a href="{{ route('subcategory', $details->subcategory->slug) }}">{{ $details->subcategory->subcategoryName }}</a>
                <span class="sep">/</span>
            @endif
            <span class="current">{{ Str::limit($details->name, 45) }}</span>
        </nav>

        <!-- Main Product Card: Gallery + Purchase Panel -->
        <div class="tea-details-card">
            <div class="row align-items-start">
                <!-- LEFT: Gallery Showcase -->
                <div class="col-lg-6 col-md-12">
                    <div class="tea-gallery-wrap">
                        @php
                            $firstSize = $productsizes->count() > 0 ? $productsizes[0] : null;
                            $initRegular = (float) ($firstSize ? $firstSize->RegularPrice : ($details->old_price ?? 0));
                            $initSale = (float) ($firstSize ? $firstSize->SalePrice : ($details->new_price ?? 0));
                            $hasDiscount = !empty($initRegular) && ($initRegular > $initSale);
                            $initSave = $hasDiscount ? ($initRegular - $initSale) : 0;
                            $initDiscount = ($firstSize && isset($firstSize->Discount) && $firstSize->Discount > 0)
                                ? (float) $firstSize->Discount
                                : $initSave;
                            $initPercent = $hasDiscount ? round((($initRegular - $initSale) * 100) / $initRegular) : 0;
                        @endphp

                        <!-- Floating Discount Badge -->
                        <div class="tea-badge-discount" id="discount_badge" style="{{ $hasDiscount ? '' : 'display: none !important;' }}">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                            <span id="discount_percent">{{ $initPercent }}% OFF</span>
                        </div>

                        <!-- Organic Trust Badge -->
                        <div class="tea-badge-organic">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path></svg>
                            100% Pure & Organic
                        </div>

                        @php
                            $postImages = [];
                            if (!empty($details->PostImage)) {
                                $decoded = is_array($details->PostImage) ? $details->PostImage : json_decode($details->PostImage, true);
                                if (is_array($decoded)) {
                                    $postImages = array_values($decoded);
                                }
                            }
                            $colorCount = $productcolors->count();
                            $imageCount = $details->images->count();
                            $totalImages = ($colorCount > 0 ? $colorCount : $imageCount) + count($postImages);
                        @endphp

                        <!-- Main Big Slider -->
                        <div class="tea-main-slider details_slider owl-carousel">
                            @if ($colorCount > 0)
                                @foreach ($productcolors as $proc)
                                    <div class="dimage_item">
                                        <img src="{{ asset($proc->Image) }}" class="block__pic" alt="{{ $details->name }}" />
                                    </div>
                                @endforeach
                            @else
                                @foreach ($details->images as $value)
                                    <div class="dimage_item">
                                        <img src="{{ asset($value->image) }}" class="block__pic" alt="{{ $details->name }}" />
                                    </div>
                                @endforeach
                            @endif

                            @if (count($postImages) > 0)
                                @foreach ($postImages as $key => $image)
                                    <div class="dimage_item">
                                        <img src="{{ asset('public/images/product/slider') }}/{{ $image }}" class="block__pic" alt="{{ $details->name }}" />
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <!-- Thumbnails Strip -->
                        <div class="tea-thumbs-strip indicator_thumb @if ($totalImages > 4) thumb_slider owl-carousel @endif">
                            @php $thumbIndex = 0; @endphp

                            @if ($colorCount > 0)
                                @foreach ($productcolors as $key => $procs)
                                    <div class="tea-thumb-item indicator-item {{ $thumbIndex == 0 ? 'active' : '' }}" id="{{ $thumbIndex + 1 }}" data-id="{{ $thumbIndex }}">
                                        <img src="{{ asset($procs->Image) }}" alt="Thumb {{ $thumbIndex }}" />
                                    </div>
                                    @php $thumbIndex++; @endphp
                                @endforeach
                            @else
                                @foreach ($details->images as $key => $image)
                                    <div class="tea-thumb-item indicator-item {{ $thumbIndex == 0 ? 'active' : '' }}" id="{{ $thumbIndex + 1 }}" data-id="{{ $thumbIndex }}">
                                        <img src="{{ asset($image->image) }}" alt="Thumb {{ $thumbIndex }}" />
                                    </div>
                                    @php $thumbIndex++; @endphp
                                @endforeach
                            @endif

                            @if (count($postImages) > 0)
                                @foreach ($postImages as $key => $image)
                                    <div class="tea-thumb-item indicator-item {{ $thumbIndex == 0 ? 'active' : '' }}" id="{{ $thumbIndex + 1 }}" data-id="{{ $thumbIndex }}">
                                        <img src="{{ asset('public/images/product/slider') }}/{{ $image }}" alt="Thumb Post {{ $key }}" />
                                    </div>
                                    @php $thumbIndex++; @endphp
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Purchase & Details Panel -->
                <div class="col-lg-6 col-md-12">
                    <div class="tea-info-panel">
                        <!-- Meta Pills: Category, SKU & Stock -->
                        <div class="tea-meta-row">
                            @if ($details->category)
                                <span class="tea-cat-pill">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                                    {{ $details->category->name }}
                                </span>
                            @endif
                            <span class="tea-sku-pill">Product Code: {{ $details->product_code ?: 'N/A' }}</span>
                            <span class="tea-stock-pill">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                In Stock
                            </span>
                            @if(!empty($details->deal_of_theday) && $details->deal_of_theday == 1)
                                <span class="badge" style="background: linear-gradient(135deg, #d97706, #b45309); color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-star"></i> Deal of the Day
                                </span>
                            @endif
                            @if(!empty($details->topsale) && $details->topsale == 1)
                                <span class="badge" style="background: linear-gradient(135deg, #dc2626, #991b1b); color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-bolt"></i> Flash Sale
                                </span>
                            @endif
                            @if(!empty($details->feature_product) && $details->feature_product == 1)
                                <span class="badge" style="background: linear-gradient(135deg, #059669, #047857); color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-fire"></i> Top Trending
                                </span>
                            @endif
                        </div>

                        <!-- Product Title -->
                        <h1 class="tea-product-title">{{ $details->name }}</h1>

                        <!-- Ratings summary -->
                        @php
                            $revCount = $reviews->count();
                            $revAvg = $revCount > 0 ? round($reviews->avg('ratting'), 1) : 5.0;
                            $fullStars = floor($revAvg);
                            $hasHalf = ($revAvg - $fullStars) >= 0.5;
                        @endphp
                        <div class="tea-rating-row">
                            <div class="tea-stars">
                                @if($revCount > 0)
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $fullStars)
                                            <i class="fa-solid fa-star"></i>
                                        @elseif($i == $fullStars + 1 && $hasHalf)
                                            <i class="fa-solid fa-star-half-stroke"></i>
                                        @else
                                            <i class="fa-regular fa-star" style="opacity: 0.35;"></i>
                                        @endif
                                    @endfor
                                    <span class="text-muted" style="font-size: 13px;">{{ number_format($revAvg, 1) }}</span>
                                    <a href="#reviews-section" class="tea-rating-count">({{ $revCount }} customer {{ Str::plural('review', $revCount) }})</a>
                                @else
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star" style="opacity: 0.35; color: #d1d5db;"></i>
                                    @endfor
                                    <span class="text-muted" style="font-size: 13px;">5.0</span>
                                    <a href="#reviews-section" class="tea-rating-count">(0 reviews • প্রথম রিভিউটি দিন)</a>
                                @endif
                            </div>
                        </div>

                        <!-- Price Showcase -->
                        <div class="tea-price-box">
                            <div class="tea-current-price">
                                <span class="currency">৳</span><span id="regp">{{ $initSale }}</span>
                            </div>

                            <div class="tea-old-price" id="old_price_wrap" style="{{ $hasDiscount ? '' : 'display: none !important;' }}">
                                <span class="currency">৳</span><span id="delp">{{ $initRegular }}</span>
                            </div>
                            <span class="tea-savings-pill" id="savings_pill" style="{{ $hasDiscount ? '' : 'display: none !important;' }}">
                                Save ৳<span id="save_amount">{{ $initSave }}</span>
                            </span>
                        </div>

                        <!-- 4-Field Key Info Summary -->
                        @php
                            $deliveryMin = $shippingcharge->count() > 0 ? $shippingcharge->min('amount') : null;
                            $deliveryMax = $shippingcharge->count() > 0 ? $shippingcharge->max('amount') : null;
                        @endphp
                        <div class="tea-product-specs-grid">
                            <div class="tea-spec-card">
                                <span class="tea-spec-label">Product Code</span>
                                <span class="tea-spec-value">{{ $details->product_code ?: 'N/A' }}</span>
                            </div>
                            <div class="tea-spec-card">
                                <span class="tea-spec-label">Discount</span>
                                <span class="tea-spec-value is-discount" id="spec_discount">৳{{ number_format($initDiscount, 0) }}</span>
                            </div>
                            <div class="tea-spec-card">
                                <span class="tea-spec-label">Discounted Sale Price</span>
                                <span class="tea-spec-value is-sale" id="spec_discounted_price">৳{{ number_format($initSale, 0) }}</span>
                            </div>
                            <div class="tea-spec-card">
                                <span class="tea-spec-label">Delivery Fee</span>
                                @if ($shippingcharge->count() === 1)
                                    <span class="tea-spec-value">৳{{ number_format($shippingcharge->first()->amount, 0) }}</span>
                                    <span class="tea-spec-sub">{{ $shippingcharge->first()->name }}</span>
                                @elseif ($shippingcharge->count() > 1)
                                    <span class="tea-spec-value">
                                        @if ($deliveryMin == $deliveryMax)
                                            ৳{{ number_format($deliveryMin, 0) }}
                                        @else
                                            ৳{{ number_format($deliveryMin, 0) }} – ৳{{ number_format($deliveryMax, 0) }}
                                        @endif
                                    </span>
                                    <span class="tea-spec-sub">{{ $shippingcharge->map(fn($c) => $c->name . ': ৳' . number_format($c->amount, 0))->implode(' • ') }}</span>
                                @else
                                    <span class="tea-spec-value">চেকআউটে নির্ধারিত</span>
                                @endif
                            </div>
                        </div>

                        <!-- Compact Short Description / Highlights -->
                        @if (isset($details->short_des) && (!empty(trim(strip_tags($details->short_des))) || str_contains($details->short_des, '<img')))
                            <div class="tea-short-des">
                                <div class="tea-short-des-body" id="shortDesBody">
                                    {!! $details->short_des !!}
                                </div>
                                <button type="button" class="tea-short-des-toggle d-none" id="shortDesToggleBtn" aria-expanded="false">
                                    আরও দেখুন ▾
                                </button>
                            </div>
                        @endif

                        <!-- PURCHASE FORM -->
                        <form action="{{ route('cart.store') }}" method="POST" id="addcart" name="formName">
                            @csrf
                            <input type="hidden" name="id" value="{{ $details->id }}" />

                            <!-- Color / Blend Selector -->
                            @if ($productcolors->count() > 0)
                                <div class="tea-selector-group">
                                    <label class="tea-selector-label">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="m4.93 4.93 4.24 4.24"></path><path d="m14.83 9.17 4.24-4.24"></path><path d="m14.83 14.83 4.24 4.24"></path><path d="m9.17 14.83-4.24 4.24"></path></svg>
                                        Choose Variant / Blend:
                                    </label>
                                    <div class="tea-color-options">
                                        @foreach ($productcolors as $key => $procolor)
                                            <div class="tea-color-option">
                                                <input type="radio"
                                                    id="fc-option{{ $procolor->id }}"
                                                    value="{{ $procolor->color }}"
                                                    name="product_color"
                                                    class="emptyalert"
                                                    {{ $key == 0 ? 'checked' : '' }}
                                                    required />
                                                <label for="fc-option{{ $procolor->id }}"
                                                    id="smimg{{ $key }}"
                                                    onclick="setimg({{ $key }})"
                                                    title="{{ $procolor->color }}">
                                                    <img src="{{ asset($procolor->Image) }}" alt="{{ $procolor->color }}" />
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Weight / Pack Size Selector -->
                            @if ($productsizes->count() > 0)
                                <div class="tea-selector-group">
                                    <label class="tea-selector-label">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="M7 21h10"></path><path d="M12 3v18"></path><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"></path></svg>
                                        Select Weight / Pack:
                                    </label>
                                    <div class="tea-weight-options">
                                        @foreach ($productsizes as $prosize)
                                            @php
                                                $sizeDisc = (isset($prosize->Discount) && $prosize->Discount > 0)
                                                    ? (float) $prosize->Discount
                                                    : max(0, (float) ($prosize->RegularPrice ?? 0) - (float) ($prosize->SalePrice ?? 0));
                                            @endphp
                                            <div class="tea-weight-option">
                                                <input type="radio"
                                                    id="f-option{{ $prosize->id }}"
                                                    value="{{ $prosize->size }}"
                                                    name="product_size"
                                                    class="select_product_size emptyalert"
                                                    data-regular="{{ $prosize->RegularPrice }}"
                                                    data-sale="{{ $prosize->SalePrice }}"
                                                    data-discount="{{ $sizeDisc }}"
                                                    {{ $loop->first ? 'checked' : '' }}
                                                    required />
                                                <label for="f-option{{ $prosize->id }}"
                                                    onclick="setprice({{ $prosize->RegularPrice }}, {{ $prosize->SalePrice }})">
                                                    {{ $prosize->size }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Hidden Unit if any -->
                            @if ($details->pro_unit)
                                <div class="mb-3 text-muted" style="font-size: 13px;">
                                    <strong>Packaging:</strong> {{ $details->pro_unit }}
                                    <input type="hidden" name="pro_unit" value="{{ $details->pro_unit }}" />
                                </div>
                            @endif

                            <!-- Quantity Stepper & Primary Actions -->
                            <div class="tea-actions-row">
                                <!-- Stepper -->
                                <div class="tea-qty-stepper">
                                    <button type="button" class="tea-qty-btn minus" aria-label="Decrease quantity">−</button>
                                    <input type="text" id="getqty" name="qty" value="1" readonly class="tea-qty-input" />
                                    <button type="button" class="tea-qty-btn plus" aria-label="Increase quantity">+</button>
                                </div>

                                <!-- Add to Cart Button -->
                                <button type="submit" id="addtocart_btn_m" name="add_cart" value="ADD TO CART"
                                    class="tea-btn-cart" onclick="return sendSuccess();">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"></circle><circle cx="19" cy="21" r="1"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path></svg>
                                    Add to Cart
                                </button>

                                <!-- Buy Now Button -->
                                <button type="submit" id="order_now_btn_m" name="order_now" value="BUY NOW"
                                    class="tea-btn-buy" onclick="return sendSuccess();">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m13 2-2 10h5L11 22l2-10H8l5-10Z"></path></svg>
                                    Buy Now (অর্ডার করুন)
                                </button>
                            </div>

                            <!-- Stock Out Notification -->
                            <div class="product_stock_out d-none">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                Currently Out of Stock for this variant.
                            </div>

                            <!-- Hotline Quick Order Box -->
                            @if (isset($contact->hotline))
                                <div class="tea-hotline-box">
                                    <div class="tea-hotline-text">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline-block; vertical-align:-2px; margin-right:4px; color:#15803d;"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                        সরাসরি ফোনে অর্ডার করতে কল করুন:
                                    </div>
                                    <a class="tea-hotline-link" href="tel:{{ $contact->hotline }}">
                                        {{ $contact->hotline }}
                                    </a>
                                </div>
                            @endif

                            <!-- Guarantees Grid -->
                            <div class="tea-guarantee-grid">
                                <div class="tea-guarantee-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path></svg>
                                    100% Organic
                                </div>
                                <div class="tea-guarantee-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                                    Fast Delivery
                                </div>
                                <div class="tea-guarantee-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                                    Cash on Delivery
                                </div>
                                <div class="tea-guarantee-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                    Quality Tested
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description & Video Section -->
        <section class="tea-description-section" id="description-section">
            <div class="tea-section-header text-start mb-4">
                <span class="tea-section-subtitle">Craft & Details</span>
                <h2 class="tea-section-title" style="font-size: 26px;">বিস্তারিত ও বৈশিষ্ট্য (Description)</h2>
                <div class="tea-divider-leaf" style="justify-content: flex-start;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path></svg>
                </div>
            </div>

            <div class="row">
                <!-- Description Body -->
                <div class="col-lg-{{ isset($details->pro_video) && !empty($details->pro_video) ? '8' : '12' }}">
                    <div class="tea-tab-content-card">
                        <div class="tea-description-body">
                            {!! $details->description !!}
                        </div>
                    </div>
                </div>

                <!-- Video Showcase Sidebar (if available) -->
                @if (isset($details->pro_video) && !empty($details->pro_video))
                    <div class="col-lg-4">
                        <div class="tea-video-card">
                            <h3>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg>
                                ভিডিও রিভিউ ও প্রস্তুতি
                            </h3>
                            <div class="tea-video-wrap">
                                <iframe src="https://www.youtube.com/embed/{{ $details->pro_video }}" title="Tea Video Showcase" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Customer Reviews Section (Directly under Description) -->
        <section class="tea-reviews-section mt-5 pt-3" id="reviews-section">
            <div class="tea-section-header text-start mb-4">
                <span class="tea-section-subtitle">Customer Voices & Feedback</span>
                <h2 class="tea-section-title" style="font-size: 26px;">গ্রাহকদের রিভিউ (Customer Reviews)</h2>
                <div class="tea-divider-leaf" style="justify-content: flex-start;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path></svg>
                </div>
            </div>

            <div class="tea-reviews-card p-4 p-md-5">
                {{-- Trust Guarantee Strip
                <div class="tea-trust-strip mb-4 p-3 rounded-3" style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border: 1px solid #bbf7d0;">
                    <div class="row text-center g-2">
                        <div class="col-6 col-md-3">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <i class="fa-solid fa-shield-halved text-success"></i>
                                <span style="font-size: 13px; font-weight: 600; color: #166534;">১০০% খাঁটি পণ্য</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <i class="fa-solid fa-truck-fast text-success"></i>
                                <span style="font-size: 13px; font-weight: 600; color: #166534;">সারা দেশে হোম ডেলিভারি</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <i class="fa-solid fa-hand-holding-dollar text-success"></i>
                                <span style="font-size: 13px; font-weight: 600; color: #166534;">ক্যাশ অন ডেলিভারি</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <i class="fa-solid fa-rotate-left text-success"></i>
                                <span style="font-size: 13px; font-weight: 600; color: #166534;">সহজ রিটার্ন সুবিধা</span>
                            </div>
                        </div>
                    </div>
                </div>
                --}}

                <div class="tea-reviews-header">
                    <div>
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <span class="tea-reviews-summary-badge">
                                <i class="fa-solid fa-star"></i>
                                {{ $reviews->count() > 0 ? number_format($reviews->avg('ratting'), 1) . ' / 5.0' : '0.0 / 5.0' }}
                            </span>
                            <span class="tea-tab-badge">{{ $reviews->count() }} Reviews</span>
                        </div>
                        <p class="text-muted m-0" style="font-size: 13px;">Real experiences from verified customers who tasted this authentic blend.</p>
                    </div>
                    <button type="button" class="tea-btn-write-review" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                        Write a Review (রিভিউ দিন)
                    </button>
                </div>

                @if ($reviews->count() > 0)
                    @include('frontEnd.layouts.partials.review_carousel', [
                        'reviews' => $reviews,
                        'carouselId' => 'product-reviews-carousel',
                        'showProductLink' => false,
                    ])
                @else
                    <div class="tea-empty-reviews">
                        <div class="tea-empty-reviews-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                        </div>
                        <h4 style="font-family: var(--font-serif); font-size: 19px; font-weight: 700; color: var(--tea-dark); margin-bottom: 6px;">এখনও কোনো রিভিউ নেই (No Reviews Yet)</h4>
                        <p style="font-size: 13.5px; color: var(--tea-muted); max-width: 480px; margin: 0 auto 18px;">এই প্রিমিয়াম চায়ের স্বাদ, ঘ্রাণ ও আপনার অভিজ্ঞতা শেয়ার করে প্রথম রিভিউটি দিন।</p>
                        <button type="button" class="tea-btn-write-review" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                            প্রথম রিভিউটি লিখুন (Be the First to Review)
                        </button>
                    </div>
                @endif
            </div>
        </section>

        <!-- RELATED PRODUCTS SECTION -->
        @if ($products->count() > 0)
            <section class="tea-related-section">
                <div class="tea-section-header">
                    <span class="tea-section-subtitle">Curated Collection</span>
                    <h2 class="tea-section-title">You May Also Savor (সম্পর্কিত পণ্য)</h2>
                    <div class="tea-divider-leaf">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path></svg>
                    </div>
                </div>

                <div class="owl-carousel related_slider">
                    @foreach ($products as $key => $value)
                        <div class="tea-product-card">
                            @if ($value->old_price && $value->old_price > $value->new_price)
                                @php
                                    $rel_discount = (($value->old_price - $value->new_price) * 100) / $value->old_price;
                                @endphp
                                <span class="tea-card-badge">{{ number_format($rel_discount, 0) }}% OFF</span>
                            @endif

                            <a href="{{ route('product', $value->slug) }}" class="tea-card-media">
                                <img src="{{ asset($value->image && !empty($value->image->image) ? $value->image->image : 'public/uploads/default/no-image.png') }}" alt="{{ $value->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('public/uploads/default/no-image.png') }}';" />
                            </a>

                            <div class="tea-card-body">
                                <a href="{{ route('product', $value->slug) }}" class="tea-card-title">
                                    {{ Str::limit($value->name, 55) }}
                                </a>

                                <div class="tea-card-pricing">
                                    @if ($value->old_price && $value->old_price > $value->new_price)
                                        <span class="tea-card-oldprice">৳ {{ $value->old_price }}</span>
                                    @endif
                                    <span class="tea-card-price">৳ {{ $value->new_price }}</span>
                                </div>

                                <a href="{{ route('product', $value->slug) }}" class="tea-card-btn">
                                    View Details & Buy
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</main>

<!-- Review Modal Dialog -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Share Your Tea Experience</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @php
                    $isCustomer = Auth::guard('customer')->check();
                    $custUser = $isCustomer ? Auth::guard('customer')->user() : null;
                @endphp
                <form action="{{ route('customer.review') }}" id="review-form" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $details->id }}">

                    <div class="mb-3">
                        <label class="form-label font-weight-bold" style="font-size: 13px;">Your Rating (রেটিং দিন) *</label>
                        <div class="rating">
                            <input required type="radio" id="star5" name="ratting" value="5" checked /><label for="star5" title="Excellent">★</label>
                            <input required type="radio" id="star4" name="ratting" value="4" /><label for="star4" title="Very Good">★</label>
                            <input required type="radio" id="star3" name="ratting" value="3" /><label for="star3" title="Good">★</label>
                            <input required type="radio" id="star2" name="ratting" value="2" /><label for="star2" title="Fair">★</label>
                            <input required type="radio" id="star1" name="ratting" value="1" /><label for="star1" title="Poor">★</label>
                        </div>
                    </div>

                    @if(!$isCustomer)
                        <div class="row g-2 mb-3">
                            <div class="col-md-6 col-12">
                                <label class="form-label font-weight-bold" style="font-size: 13px;">আপনার নাম (Your Name) *</label>
                                <input type="text" name="name" required class="form-control" placeholder="যেমন: মো: তানভীর হোসেন" style="border-radius: 10px; border: 1px solid var(--tea-border);">
                            </div>
                            <div class="col-md-6 col-12">
                                <label class="form-label font-weight-bold" style="font-size: 13px;">জেলা / মোবাইল (Location/Phone)</label>
                                <input type="text" name="email" class="form-control" placeholder="যেমন: ঢাকা বা 018..." style="border-radius: 10px; border: 1px solid var(--tea-border);">
                            </div>
                        </div>
                    @else
                        <div class="mb-3 p-2 bg-light rounded d-flex align-items-center gap-2">
                            <i class="fa-solid fa-user-check text-success"></i>
                            <span style="font-size: 13px;">Posting as <strong>{{ $custUser->name }}</strong></span>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="message-text" class="form-label font-weight-bold" style="font-size: 13px;">Your Review / Tasting Notes (আপনার অভিজ্ঞতা) *</label>
                        <textarea required class="form-control" name="review" id="message-text" rows="3" placeholder="পণ্যটির স্বাদ, ঘ্রাণ ও আপনার অভিজ্ঞতা কেমন লেগেছে?" style="border-radius: 12px; border: 1px solid var(--tea-border);"></textarea>
                        <span id="validation-message" style="color: red; font-size: 12px;"></span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6 col-12">
                            <label class="form-label font-weight-bold" style="font-size: 13px;">Reviewer Photo (আপনার ছবি)</label>
                            <input type="file" name="reviewer_image" id="customer_reviewer_image" class="form-control" accept="image/*" onchange="previewModalReviewerPhoto(this)" style="border-radius: 10px; border: 1px solid var(--tea-border); font-size: 13px;">
                            <small class="text-muted" style="font-size: 11px;">রিভিউয়ারের প্রোফাইল ছবি (ঐচ্ছিক)।</small>
                            <div id="modal_reviewer_preview_box" class="mt-2 d-none">
                                <img id="modal_reviewer_preview" src="" alt="Reviewer Preview" style="width: 48px; height: 48px; object-fit: cover; border-radius: 50%; border: 1px solid #dee2e6;">
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <label class="form-label font-weight-bold" style="font-size: 13px;">Post Images / Attachment (পণ্যের ছবি)</label>
                            <input type="file" name="image[]" id="customer_post_images" class="form-control" accept="image/*" multiple onchange="previewModalPostImages(this)" style="border-radius: 10px; border: 1px solid var(--tea-border); font-size: 13px;">
                            <small class="text-muted" style="font-size: 11px;">প্রোডাক্ট বা চায়ের কাপের ছবি যুক্ত করুন (ঐচ্ছিক)।</small>
                            <div id="modal_post_images_preview_box" class="mt-2 d-none d-flex flex-wrap gap-2"></div>
                        </div>
                    </div>

                    <button class="details-review-button" type="submit">Submit Review (রিভিউ জমা দিন)</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script src="{{ asset('public/frontEnd/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('public/frontEnd/js/zoomsl.min.js') }}"></script>

    <script>
        function previewModalReviewerPhoto(input) {
            var box = document.getElementById('modal_reviewer_preview_box');
            var img = document.getElementById('modal_reviewer_preview');
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    box.classList.remove('d-none');
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                box.classList.add('d-none');
            }
        }

        function previewModalPostImages(input) {
            var box = document.getElementById('modal_post_images_preview_box');
            box.innerHTML = '';
            if (input.files && input.files.length > 0) {
                box.classList.remove('d-none');
                Array.from(input.files).forEach(function(file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        var img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = 'Attachment Preview';
                        img.style.cssText = 'width: 54px; height: 54px; object-fit: cover; border-radius: 6px; border: 1px solid #dee2e6;';
                        box.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            } else {
                box.classList.add('d-none');
            }
        }
        function setprice(delp, regp, disc) {
            delp = parseFloat(delp) || 0;
            regp = parseFloat(regp) || 0;
            var explicitDisc = parseFloat(disc);
            var discountVal = (!isNaN(explicitDisc) && explicitDisc > 0)
                ? Math.round(explicitDisc)
                : (delp > regp ? Math.round(delp - regp) : 0);

            $('#regp').text(regp);
            $('#spec_discounted_price').text('৳' + Math.round(regp).toLocaleString('en-US'));
            $('#spec_discount').text('৳' + discountVal.toLocaleString('en-US'));

            if (delp > regp) {
                var save = Math.round(delp - regp);
                var percent = Math.round(((delp - regp) * 100) / delp);

                $('#delp').text(delp);
                $('#save_amount').text(save);
                $('#old_price_wrap').show();
                $('#savings_pill').show();

                if ($('#discount_badge').length) {
                    $('#discount_percent').text(percent + '% OFF');
                    $('#discount_badge').css('display', 'inline-flex');
                }
            } else {
                $('#old_price_wrap').hide();
                $('#savings_pill').hide();
                if ($('#discount_badge').length) {
                    $('#discount_badge').hide();
                }
            }
        }

        $(document).ready(function() {
            // Main Product Details Image Slider
            var detailsSlider = $(".details_slider").owlCarousel({
                margin: 0,
                items: 1,
                loop: false,
                dots: false,
                nav: false,
                autoplay: false,
            });

            // Thumbnail Click Handler
            $(document).on("click", ".indicator-item", function() {
                var slideIndex = parseInt($(this).attr("data-id"));
                if (!isNaN(slideIndex)) {
                    $(".indicator-item").removeClass("active");
                    $(this).addClass("active");
                    detailsSlider.trigger("to.owl.carousel", [slideIndex, 300]);
                }
            });

            // Sync active thumbnail when main slider changes
            detailsSlider.on("changed.owl.carousel", function(event) {
                if (event.item && typeof event.item.index !== "undefined") {
                    var currentIndex = event.item.index;
                    $(".indicator-item").removeClass("active");
                    var activeThumb = $(".indicator-item[data-id='" + currentIndex + "']");
                    activeThumb.addClass("active");
                    if ($(".thumb_slider").hasClass("owl-loaded")) {
                        $(".thumb_slider").trigger("to.owl.carousel", [currentIndex, 300]);
                    } else if (activeThumb.length && window.innerWidth <= 767) {
                        var strip = $(".tea-thumbs-strip")[0];
                        if (strip) {
                            strip.scrollTo({
                                top: activeThumb[0].offsetTop - strip.clientHeight / 2 + activeThumb[0].clientHeight / 2,
                                behavior: "smooth"
                            });
                        }
                    }
                }
            });

            // Thumbnails strip carousel if > 4 images (desktop/tablet only; mobile uses vertical left rail)
            function syncThumbCarousel() {
                var $thumbSlider = $(".thumb_slider");
                if (!$thumbSlider.length) return;
                if (window.innerWidth > 767) {
                    if (!$thumbSlider.hasClass("owl-loaded")) {
                        $thumbSlider.addClass("owl-carousel").owlCarousel({
                            margin: 10,
                            items: 5,
                            loop: false,
                            dots: false,
                            nav: true,
                            responsive: {
                                768: { items: 5 }
                            }
                        });
                    }
                } else {
                    if ($thumbSlider.hasClass("owl-loaded")) {
                        $thumbSlider.trigger("destroy.owl.carousel").removeClass("owl-carousel owl-loaded owl-hidden");
                    } else {
                        $thumbSlider.removeClass("owl-carousel");
                    }
                }
            }
            syncThumbCarousel();
            $(window).on("resize", syncThumbCarousel);

            // Related Products Slider (never duplicate cards if count <= visible items)
            var relatedTotal = {{ $products->count() }};
            $(".related_slider").owlCarousel({
                margin: 16,
                items: 5,
                loop: relatedTotal > 5,
                rewind: true,
                dots: true,
                nav: true,
                navText: [
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>',
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>'
                ],
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                responsive: {
                    0: { items: 2, margin: 10, loop: relatedTotal > 2 },
                    600: { items: 3, margin: 14, loop: relatedTotal > 3 },
                    1024: { items: 5, margin: 16, loop: relatedTotal > 5 }
                }
            });

            // Zoom feature
            if ($(window).width() > 768) {
                $(".block__pic").imagezoomsl({
                    zoomrange: [2.5, 2.5]
                });
            }

            // Smooth scroll to reviews section from top rating summary
            $(".tea-rating-count").on("click", function(e) {
                e.preventDefault();
                $("html, body").animate({
                    scrollTop: $("#reviews-section").offset().top - 90
                }, 400);
            });

            // Compact short description collapse/expand toggle
            var $shortDesBody = $('#shortDesBody');
            var $shortDesToggleBtn = $('#shortDesToggleBtn');
            function syncShortDesToggle() {
                if (!$shortDesBody.length || !$shortDesToggleBtn.length) return;
                if ($shortDesBody.hasClass('is-expanded')) {
                    $shortDesToggleBtn.removeClass('d-none');
                    return;
                }
                var el = $shortDesBody[0];
                if (el.scrollHeight > el.clientHeight + 4) {
                    $shortDesBody.addClass('is-collapsible');
                    $shortDesToggleBtn.removeClass('d-none');
                } else {
                    $shortDesBody.removeClass('is-collapsible');
                    $shortDesToggleBtn.addClass('d-none');
                }
            }
            syncShortDesToggle();
            $(window).on('resize', syncShortDesToggle);
            $shortDesToggleBtn.on('click', function() {
                var expanded = $shortDesBody.toggleClass('is-expanded').hasClass('is-expanded');
                $(this).attr('aria-expanded', expanded ? 'true' : 'false')
                    .text(expanded ? 'কম দেখুন ▴' : 'আরও দেখুন ▾');
            });
        });

        function setimg(indx) {
            $(".tea-color-option label").css("border-color", '#e2e8f0');
            $("#smimg" + indx).css("border-color", '#d8b77c');
            $(".details_slider").trigger("to.owl.carousel", [indx, 300]);
        }

        // Stepper & Stock AJAX
        $(document).ready(function() {
            $(".minus").click(function() {
                var $input = $('#getqty');
                var count = parseInt($input.val()) - 1;
                count = count < 1 ? 1 : count;
                $input.val(count).change();
                checkStock(count);
                return false;
            });

            $(".plus").click(function() {
                var $input = $('#getqty');
                var count = parseInt($input.val()) + 1;
                $input.val(count).change();
                checkStock(count);
                return false;
            });

            $(document).on('change', '.select_product_size', function() {
                var reg = $(this).data('regular');
                var sale = $(this).data('sale');
                var disc = $(this).data('discount');
                if (typeof reg !== 'undefined' && typeof sale !== 'undefined') {
                    setprice(reg, sale, disc);
                }
                var count = parseInt($('#getqty').val()) || 1;
                checkStock(count);
            });

            function checkStock(count) {
                var product_type = "{{ $details->type }}";
                var single_product_stock = "{{ $details->stock }}";
                var product_id = "{{ $details->id }}";
                var size = $('.select_product_size:checked').val();

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: 'POST',
                    url: "{{ url('get/quantity/cart') }}",
                    data: {
                        product_id: product_id,
                        size: size
                    },
                    success: function(data) {
                        if (product_type == 1) {
                            if (data < count) {
                                $('#addtocart_btn_m, #order_now_btn_m').prop('disabled', true).css('opacity', '0.5');
                                $('.product_stock_out').removeClass('d-none');
                            } else {
                                $('#addtocart_btn_m, #order_now_btn_m').prop('disabled', false).css('opacity', '1');
                                $('.product_stock_out').addClass('d-none');
                            }
                        } else {
                            if (single_product_stock < count) {
                                $('#addtocart_btn_m, #order_now_btn_m').prop('disabled', true).css('opacity', '0.5');
                                $('.product_stock_out').removeClass('d-none');
                            } else {
                                $('#addtocart_btn_m, #order_now_btn_m').prop('disabled', false).css('opacity', '1');
                                $('.product_stock_out').addClass('d-none');
                            }
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            }
        });

        function sendSuccess() {
            if ($('input[name="product_size"]').length > 0) {
                if (!$('input[name="product_size"]:checked').val()) {
                    toastr.warning("Please select a size / weight");
                    return false;
                }
            }
            if ($('input[name="product_color"]').length > 0) {
                if (!$('input[name="product_color"]:checked').val()) {
                    toastr.error("Please select a color / variant");
                    return false;
                }
            }
            return true;
        }
    </script>

    <!-- Google Tag Manager Data Layer -->
    <script type="text/javascript">
        window.dataLayer = window.dataLayer || [];
        dataLayer.push({ ecommerce: null });
        dataLayer.push({
            event: "view_item",
            ecommerce: {
                currency: "BDT",
                value: Number("{{ $details->new_price }}"),
                items: [{
                    item_name: "{{ $details->name }}",
                    item_id: Number("{{ $details->id }}"),
                    price: Number("{{ $details->new_price }}"),
                    item_brand: "{{ $details->brand ? $details->brand->name : '' }}",
                    item_category: "{{ $details->category ? $details->category->name : '' }}",
                    item_variant: Number("{{ $details->pro_unit }}"),
                    currency: "BDT",
                    quantity: $('#getqty').val()
                }]
            }
        });

        $(document).ready(function() {
            var addcartEl = document.getElementById('addcart');
            if (addcartEl) {
                addcartEl.addEventListener('submit', function(event) {
                    window.dataLayer = window.dataLayer || [];
                    dataLayer.push({ ecommerce: null });
                    dataLayer.push({
                        event: "add_to_cart",
                        ecommerce: {
                            currency: "BDT",
                            value: Number("{{ $details->new_price }}"),
                            items: [{
                                item_name: "{{ $details->name }}",
                                item_id: Number("{{ $details->id }}"),
                                price: Number("{{ $details->new_price }}"),
                                item_brand: "{{ $details->brand ? $details->brand->name : '' }}",
                                item_category: "{{ $details->category ? $details->category->name : '' }}",
                                item_variant: Number("{{ $details->pro_unit }}"),
                                currency: "BDT",
                                quantity: $('#getqty').val()
                            }]
                        }
                    });
                });
            }
        });
    </script>
@endpush
