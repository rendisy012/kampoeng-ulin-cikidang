<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $villa->name }} - Kampoeng Ulin Cikidang</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Playfair+Display:ital,wght@0,700;0,800;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Flatpickr --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>

    <noscript><style>.reveal { opacity: 1 !important; transform: none !important; }</style></noscript>

    <style>
        :root {
            --ink: #4a1f10;
            --muted: #8a5a44;
            --bg: #fbf4e6;
            --krem: #f7ecd9;
            --gold: #c97b3d;
            --gold-dark: #8b2611;
            --bata: #8b2611;
            --green-deep: #4a1f10;
            --green-mid: #6b2a14;
            --border: #e6d3b3;
        }

        html { -webkit-text-size-adjust: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            color: var(--ink);
        }

        .font-display { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; text-transform: none; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }

        /* Kartu utama desktop */
        .card {
            background: linear-gradient(180deg, #fffdf8 0%, #fbf4e6 100%);
            border: 1px solid rgba(201, 123, 61, 0.40);
        }

        .btn-gold {
            background: var(--bata);
            color: #ffffff;
            transition: background 0.15s ease, transform 0.15s ease, box-shadow .15s ease;
            box-shadow: 0 10px 20px -8px rgba(139, 38, 17, 0.6);
        }
        .btn-gold:hover { background: #6d1c0b; transform: translateY(-2px); }
        .btn-gold:active { transform: scale(0.97); }

        .icon-chip { background: #f1e3cc; color: var(--green-deep); }

        .input-elegant {
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: box-shadow .15s ease, border-color .15s ease;
        }
        .input-elegant:focus {
            outline: none;
            border-color: var(--green-deep) !important;
            box-shadow: 0 0 0 3px rgba(201, 123, 61, 0.25);
        }

        .tabs-container { border-bottom: 1px solid var(--border); }
        .tab-btn { position: relative; }
        .tab-btn::after {
            content: ''; position: absolute; left: 0; right: 0; bottom: -1px; height: 3px; border-radius: 9999px;
            background: var(--gold); transform: scaleX(0); transform-origin: left;
            transition: transform .3s cubic-bezier(.22,1,.36,1);
        }
        .tab-active::after { transform: scaleX(1); }

        .facility-chip { transition: all .2s ease; }
        .facility-chip:hover { transform: translateY(-3px); border-color: #c97b3d; box-shadow: 0 12px 20px -10px rgba(74,31,16,.5); }

        .glass-frame {
            background: linear-gradient(180deg, #fffdf8 0%, #fbf4e6 100%);
            box-shadow: 0 35px 70px -18px rgba(74, 31, 16, 0.45);
            border: 1px solid rgba(201, 123, 61, 0.5);
        }

        /* ========== ORNAMEN ========== */
        .pola-kawung {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23f7ecd9' stroke-opacity='.13' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23f7ecd9' fill-opacity='.2'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .pola-kawung-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%234a1f10' stroke-opacity='.09' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23c97b3d' fill-opacity='.25'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .tumpal-bawah {
            height: 16px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 0h32L16 16z' fill='%234a1f10'/%3E%3C/svg%3E") repeat-x 0 0 / 32px 16px;
        }
        .tumpal-atas {
            height: 16px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 16h32L16 0z' fill='%234a1f10'/%3E%3C/svg%3E") repeat-x 0 0 / 32px 16px;
        }
        .tumpal-krem {
            height: 14px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 16h32L16 0z' fill='%23f7ecd9'/%3E%3C/svg%3E") repeat-x 0 0 / 28px 14px;
        }
        .orn-dots {
            background-image: radial-gradient(rgba(74, 31, 16, 0.55) 1.5px, transparent 1.5px);
            background-size: 16px 16px;
        }

        @keyframes spinSlow { to { transform: rotate(360deg); } }
        @keyframes bob {
            0%, 100% { transform: translateY(0) rotate(45deg); }
            50% { transform: translateY(-10px) rotate(45deg); }
        }
        @keyframes sway {
            0%, 100% { transform: rotate(-3deg); }
            50% { transform: rotate(3deg); }
        }
        @keyframes heroIn {
            0% { opacity: 0; transform: translateY(24px); }
            100% { opacity: 1; transform: none; }
        }
        @keyframes pulseRing {
            0% { box-shadow: 0 0 0 0 rgba(201,123,61,.55); }
            70% { box-shadow: 0 0 0 14px rgba(201,123,61,0); }
            100% { box-shadow: 0 0 0 0 rgba(201,123,61,0); }
        }
        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .hero-in { opacity: 0; animation: heroIn .9s cubic-bezier(.22,1,.36,1) forwards; }
        .pulse-ring { animation: pulseRing 2.4s ease-out infinite; }

        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .8s ease, transform .8s cubic-bezier(.22,1,.36,1); }
        .reveal.in { opacity: 1; transform: none; }

        .to-top { opacity: 0; transform: translateY(16px) scale(.9); pointer-events: none; transition: opacity .3s, transform .3s; }
        .to-top.show { opacity: 1; transform: none; pointer-events: auto; }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-bob, .animate-sway, .pulse-ring { animation: none !important; }
            .reveal, .hero-in { opacity: 1; transform: none; transition: none; animation: none; }
            html { scroll-behavior: auto; }
        }

        /* CARD KALENDER */
        .flatpickr-calendar {
            background: #3a170c !important;
            border-radius: 30px !important;
            box-shadow: 0 25px 50px -12px rgba(42, 15, 7, 0.7) !important;
            border: 1px solid rgba(201, 123, 61, 0.45) !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            padding: 16px 14px 20px !important;
            width: 326px !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
            position: absolute !important;
        }

        .flatpickr-calendar::after {
            content: '';
            position: absolute;
            right: -30px;
            bottom: -35px;
            width: 145px;
            height: 145px;
            border-radius: 50%;
            border: 2px dashed rgba(201, 123, 61, 0.25);
            box-shadow: 0 0 0 22px rgba(247, 236, 217, 0.03);
            pointer-events: none;
            z-index: 0;
        }

        .flatpickr-calendar::before { display: none !important; }

        .flatpickr-days,
        .flatpickr-rContainer {
            width: 100% !important;
            max-width: 100% !important;
            position: relative;
            z-index: 1;
        }

        .dayContainer {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
            display: flex !important;
            flex-wrap: wrap !important;
            justify-content: space-between !important;
            padding: 0 !important;
            box-sizing: border-box !important;
        }

        .flatpickr-weekdays {
            width: 100% !important;
            display: flex !important;
            margin-bottom: 6px !important;
            position: relative;
            z-index: 1;
        }

        .flatpickr-weekdaycontainer {
            width: 100% !important;
            display: flex !important;
            justify-content: space-between !important;
        }

        span.flatpickr-weekday {
            color: rgba(247, 236, 217, 0.65) !important;
            font-weight: 500 !important;
            font-size: 11px !important;
            letter-spacing: 0.3px;
            flex: 1 !important;
            text-align: center !important;
        }

        .flatpickr-months {
            padding-bottom: 12px !important;
            position: relative;
            z-index: 1;
        }

        .flatpickr-current-month {
            color: #f7ecd9 !important;
            font-size: 15px !important;
            font-weight: 600 !important;
            padding-top: 4px !important;
        }

        .flatpickr-current-month .cur-month {
            font-weight: 600 !important;
            color: #f7ecd9 !important;
        }

        .flatpickr-current-month .numInputWrapper span { display: none !important; }

        .flatpickr-current-month input.cur-year {
            color: rgba(247, 236, 217, 0.85) !important;
            font-weight: 500 !important;
        }

        .flatpickr-prev-month,
        .flatpickr-next-month {
            color: #f7ecd9 !important;
            fill: #f7ecd9 !important;
            top: 14px !important;
            padding: 7px !important;
            border-radius: 50% !important;
            transition: all 0.2s ease !important;
        }

        .flatpickr-prev-month:hover,
        .flatpickr-next-month:hover {
            background: rgba(247, 236, 217, 0.12) !important;
            color: #c97b3d !important;
            fill: #c97b3d !important;
        }

        .flatpickr-prev-month svg,
        .flatpickr-next-month svg {
            width: 14px !important;
            height: 14px !important;
        }

        .flatpickr-day {
            color: #f7ecd9 !important;
            font-weight: 500 !important;
            font-size: 12.5px !important;
            border-radius: 50% !important;
            height: 38px !important;
            line-height: 38px !important;
            width: 38px !important;
            max-width: 38px !important;
            margin: 2px 2px !important;
            border: 1px solid transparent !important;
            transition: all 0.15s ease !important;
            position: relative;
            z-index: 1;
        }

        .flatpickr-day:hover {
            background: rgba(247, 236, 217, 0.15) !important;
            border-color: transparent !important;
        }

        .flatpickr-day.today {
            border-color: rgba(201, 123, 61, 0.7) !important;
            color: #e9a867 !important;
        }

        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange {
            background: #c97b3d !important;
            color: #2a0f07 !important;
            border-color: #c97b3d !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 14px rgba(201, 123, 61, 0.45) !important;
        }

        .flatpickr-day.flatpickr-disabled,
        .flatpickr-day.flatpickr-disabled:hover {
            color: rgba(247, 236, 217, 0.22) !important;
            background: transparent !important;
            cursor: not-allowed !important;
            text-decoration: line-through !important;
            border-color: transparent !important;
        }
    </style>
</head>
@php
    $mainImageUrl = Str::startsWith($villa->image, 'http') ? $villa->image : asset('storage/' . $villa->image);
    $galleryUrls = [];
    if (is_array($villa->gallery)) {
        foreach ($villa->gallery as $g) {
            $galleryUrls[] = Str::startsWith($g, 'http') ? $g : asset('storage/' . $g);
        }
    }

    $allImages = array_values(array_unique(array_merge([$mainImageUrl], $galleryUrls)));

    $facilityCount = is_array($villa->facilities) ? count($villa->facilities) : 0;

    $reviews = $villa->reviews ?? collect();
    $totalReviews = $reviews->count();
    $avgRating = $totalReviews > 0 ? number_format($reviews->avg('rating'), 1) : '0.0';

    $ratingCounts = [
        5 => $reviews->where('rating', 5)->count(),
        4 => $reviews->where('rating', 4)->count(),
        3 => $reviews->where('rating', 3)->count(),
        2 => $reviews->where('rating', 2)->count(),
        1 => $reviews->where('rating', 1)->count(),
    ];

    $facilityMeta = [
        'dispenser'         => ['label' => 'Dispenser',                 'icon' => 'droplet'],
        'smart-tv'          => ['label' => 'Smart TV',                  'icon' => 'tv'],
        'water-heater'      => ['label' => 'Water Heater',              'icon' => 'thermometer'],
        'kamar-mandi-dalam' => ['label' => 'Kamar Mandi Dalam',         'icon' => 'shower'],
        'kasur'             => ['label' => 'Kasur',                     'icon' => 'bed'],
        'wifi'              => ['label' => 'Wi-Fi',                     'icon' => 'wifi'],
        'bakar-bakar'       => ['label' => 'Alat Bakar-Bakar (BBQ)',    'icon' => 'flame'],
        'api-unggun'        => ['label' => 'Area Api Unggun',           'icon' => 'campfire'],
        'pemancingan'       => ['label' => 'Area Pemancingan',          'icon' => 'fish'],
    ];

    $icons = [
        'users'         => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'chevron-left'  => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>',
        'chevron-right' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>',
        'chevron-prev'  => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>',
        'calendar'      => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'alert'         => '<svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        'upload'        => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>',
        'x'             => '<svg class="w-4 h-4 text-stone-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'arrow-right'   => '<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'lock'          => '<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
        'sparkle'       => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 3l1.6 4.9L18.5 9.5l-4.9 1.6L12 16l-1.6-4.9L5.5 9.5l4.9-1.6L12 3z"/></svg>',
        'pin'           => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-11a7 7 0 1 0-14 0c0 4.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.4"/></svg>',
        'plus'          => '<svg class="w-4 h-4 text-stone-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>',
        'minus'         => '<svg class="w-4 h-4 text-stone-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/></svg>',
        'file'          => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>',

        // FASILITAS
        'droplet'       => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>',
        'tv'            => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="13" rx="2"/><polyline points="17 2 12 7 7 2"/></svg>',
        'thermometer'   => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z"/></svg>',
        'shower'        => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v7a4 4 0 0 0 4 4h4m0 0l-2.5-2.5M12 15l-2.5 2.5M15 5h6M17 9h4M19 13h2M16 17l1 2M13 19l1 2"/></svg>',
        'bed'           => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 19V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v13M2 13h20M5 8h4a1 1 0 0 1 1 1v4H4V9a1 1 0 0 1 1-1zm10 0h4a1 1 0 0 1 1 1v4h-6V9a1 1 0 0 1 1-1z"/></svg>',
        'wifi'          => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12.55a11 11 0 0 1 14.08 0M1.42 9a16 16 0 0 1 21.16 0M8.53 16.11a6 6 0 0 1 6.95 0M12 20h.01"/></svg>',
        'flame'         => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.4-.5-2-1-3-1-2.1-.2-4 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.15.43-2.29 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>',
        'campfire'      => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c1 3 3 5 3 8a3 3 0 1 1-6 0c0-3 2-5 3-8z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 21l16-6M20 21L4 15"/></svg>',
        'fish'          => '<svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.5 12c1-3.4 4.9-6 8.5-6 3.6 0 6 2.5 7 6-1 3.4-3.4 6-7 6-3.6 0-7.5-2.5-8.5-6z"/><circle cx="17.5" cy="12" r="0.6"/></svg>',

        // IKON MEDIA REVIEW
        'play'          => '<svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg>',
    ];

    $icon = fn($name) => $icons[$name] ?? '';

    // ------------------------------------------------------------------
    // RESERVASI YANG MENGUNCI TANGGAL
    // Hanya reservasi yang sudah LUNAS / CONFIRMED yang memblokir tanggal.
    // (Harus sama dengan STATUS_TERKUNCI di VillaPublicController)
    // ------------------------------------------------------------------
    $statusTerkunci = ['confirmed', 'lunas', 'paid', 'settlement', 'approved', 'checked_in'];

    $activeReservations = \Illuminate\Support\Facades\DB::table('villa_reservations')
        ->where(function($query) use ($villa) {
            $query->where('villa_id', $villa->id);
            if (\Illuminate\Support\Facades\Schema::hasColumn('villa_reservations', 'katalog_villa_id')) {
                $query->orWhere('katalog_villa_id', $villa->id);
            }
            if (!empty($villa->name)) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('villa_reservations', 'nama_villa')) {
                    $query->orWhere('nama_villa', $villa->name);
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('villa_reservations', 'villa_name')) {
                    $query->orWhere('villa_name', $villa->name);
                }
            }
        })
        ->whereIn(\Illuminate\Support\Facades\DB::raw('LOWER(status)'), $statusTerkunci)
        ->whereNotNull('check_in')
        ->whereNotNull('check_out')
        ->select('check_in', 'check_out')
        ->get();

    // Tanggal terkunci = setiap MALAM menginap (check-in s/d sehari sebelum check-out).
    // Hari check-out tidak ikut terkunci sehingga tamu baru boleh check-in di hari itu.
    $computedBookedDates = [];
    foreach ($activeReservations as $res) {
        try {
            $cleanCheckIn = substr($res->check_in, 0, 10);
            $cleanCheckOut = substr($res->check_out, 0, 10);

            $start = \Carbon\Carbon::createFromFormat('Y-m-d', $cleanCheckIn)->startOfDay();
            $end = \Carbon\Carbon::createFromFormat('Y-m-d', $cleanCheckOut)->startOfDay();

            while ($start->lt($end)) {
                $computedBookedDates[] = $start->format('Y-m-d');
                $start->addDay();
            }
        } catch (\Exception $e) {
            continue;
        }
    }

    $finalBookedDates = array_values(array_unique($computedBookedDates));

    $todayDate = date('Y-m-d');
    $maxBookingDate = \Carbon\Carbon::now()->addMonths(2)->endOfMonth()->format('Y-m-d');
@endphp

<body class="min-h-screen relative overflow-x-hidden"
      data-images='{!! json_encode($allImages) !!}'
      data-booked='{!! json_encode($finalBookedDates) !!}'
      x-data="{ 
          images: JSON.parse($el.dataset.images || '[]'),
          bookedDates: JSON.parse($el.dataset.booked || '[]'),
          activeIndex: 0,
          openReservationModal: false,
          maxCapacity: {{ $villa->capacity }},
          guestCount: 1,
          checkInDate: '',
          checkOutDate: '',
          minDate: '{{ $todayDate }}',
          maxCheckInDate: '{{ $maxBookingDate }}',
          weekdayPrice: {{ $villa->weekday_price }},
          weekendPrice: {{ $villa->weekend_price ?? $villa->weekday_price }},
          hasBookingConflict: false,
          activeTab: 'description',

          // LIGHTBOX MODAL FOTO / VIDEO REVIEW
          previewMediaModal: false,
          activeMediaUrl: '',
          activeMediaType: 'image',

          openMedia(url, type) {
              this.activeMediaUrl = url;
              this.activeMediaType = type;
              this.previewMediaModal = true;
          },
          closeMedia() {
              this.previewMediaModal = false;
              this.activeMediaUrl = '';
          },

          get isGuestOverLimit() {
              return this.guestCount > this.maxCapacity;
          },
          incrementGuests() {
              if (this.guestCount < this.maxCapacity) this.guestCount++;
          },
          decrementGuests() {
              if (this.guestCount > 1) this.guestCount--;
          },
          get minCheckOutDate() {
              if (!this.checkInDate) return this.minDate;
              let nextDay = new Date(this.checkInDate);
              nextDay.setDate(nextDay.getDate() + 1);
              return nextDay.toISOString().split('T')[0];
          },
          get nightsCount() {
              if (!this.checkInDate || !this.checkOutDate || this.checkOutDate <= this.checkInDate) return 0;
              let diffTime = new Date(this.checkOutDate) - new Date(this.checkInDate);
              return Math.ceil(diffTime / (1000 * 60 * 60 * 24));
          },
          validateCheckIn() {
              this.hasBookingConflict = false;
              if (this.bookedDates.includes(this.checkInDate)) {
                  this.hasBookingConflict = true;
                  this.checkInDate = ''; 
              } else if (this.checkInDate && this.checkOutDate) {
                  this.validateCheckOut();
              }
          },
          validateCheckOut() {
              this.hasBookingConflict = false;
              if (this.checkInDate && this.checkOutDate) {
                  if (this.checkOutDate <= this.checkInDate) {
                      this.hasBookingConflict = true;
                      return;
                  }
                  let start = new Date(this.checkInDate);
                  let end = new Date(this.checkOutDate);
                  let curr = new Date(start);
                  while (curr < end) {
                      let dateString = curr.toISOString().split('T')[0];
                      if (this.bookedDates.includes(dateString)) {
                          this.hasBookingConflict = true;
                          this.checkOutDate = '';
                          break;
                      }
                      curr.setDate(curr.getDate() + 1);
                  }
              }
          },
          goTo(i, ref = 'slider') {
              if (i < 0) i = this.images.length - 1;
              if (i >= this.images.length) i = 0;
              this.activeIndex = i;
              const el = this.$refs[ref];
              if (el) el.scrollTo({ left: i * el.clientWidth, behavior: 'smooth' });
          },
          onSliderScroll(ref = 'slider') {
              const el = this.$refs[ref];
              if (!el) return;
              const i = Math.round(el.scrollLeft / el.clientWidth);
              if (i !== this.activeIndex) this.activeIndex = i;
          },
          get estimatedTotal() {
                if (!this.checkInDate || !this.checkOutDate || this.hasBookingConflict || this.checkOutDate <= this.checkInDate) return 0;
                let inDate = new Date(this.checkInDate);
                let outDate = new Date(this.checkOutDate);

                let diffTime = outDate - inDate;
                let nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                if (nights <= 0) return 0;
                let total = 0;
                let curr = new Date(inDate);

                for (let i = 0; i < nights; i++) {
                    let day = curr.getDay(); 
                    // Hanya Jumat (5) dan Sabtu (6) yang masuk weekend. Minggu (0) jadi weekday.
                    if (day === 5 || day === 6) {
                        total += this.weekendPrice; // Masuk harga Weekend (Jumat & Sabtu)
                    } else {
                        total += this.weekdayPrice; // Masuk harga Weekday (Minggu - Kamis)
                    }
                    curr.setDate(curr.getDate() + 1);
                }
                return total;
            }
      }">

    {{-- SPRITE ORNAMEN: ranting daun --}}
    <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
        <defs>
            <symbol id="ranting" viewBox="0 0 64 120">
                <path d="M32 118C30 80 34 40 32 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <path d="M32 100Q10 96 4 78Q26 80 32 100Z" fill="currentColor"/>
                <path d="M32 84Q54 80 60 62Q38 64 32 84Z" fill="currentColor"/>
                <path d="M32 66Q10 62 4 44Q26 46 32 66Z" fill="currentColor"/>
                <path d="M32 50Q54 46 60 28Q38 30 32 50Z" fill="currentColor"/>
                <path d="M32 34Q16 30 12 16Q28 18 32 34Z" fill="currentColor"/>
                <path d="M32 22Q44 18 48 8Q36 10 32 22Z" fill="currentColor"/>
            </symbol>
        </defs>
    </svg>

    {{-- Bar progres scroll --}}
    <div id="progress" class="fixed top-0 left-0 h-[3px] w-0 z-[70] bg-gradient-to-r from-[#c97b3d] to-[#8b2611]" aria-hidden="true"></div>

    {{-- ORNAMEN LATAR HALAMAN --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10" aria-hidden="true">
        <div class="absolute -top-28 -left-28 w-72 h-72 sm:w-[26rem] sm:h-[26rem] rounded-full border-[3px] border-[#c97b3d]/20"></div>
        <div class="absolute -top-12 -left-12 w-44 h-44 sm:w-64 sm:h-64 rounded-full border-2 border-[#c97b3d]/15"></div>
        <div class="absolute top-[40%] -right-32 w-72 h-72 sm:w-[26rem] sm:h-[26rem] rounded-full" style="background: rgba(201,123,61,0.09);"></div>
        <div class="absolute top-[44%] -right-16 w-48 h-48 sm:w-72 sm:h-72 rounded-full border-2 border-[#4a1f10]/10"></div>
        <div class="absolute -bottom-32 -left-32 w-80 h-80 sm:w-[28rem] sm:h-[28rem] rounded-full" style="background: rgba(74,31,16,0.05);"></div>
        <div class="orn-dots absolute top-24 right-2 sm:right-14 w-32 h-32 sm:w-52 sm:h-52 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at top right, #000, transparent 70%); mask-image: radial-gradient(circle at top right, #000, transparent 70%);"></div>
        <div class="orn-dots absolute bottom-24 left-2 sm:left-14 w-32 h-32 sm:w-52 sm:h-52 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at bottom left, #000, transparent 70%); mask-image: radial-gradient(circle at bottom left, #000, transparent 70%);"></div>
        <svg class="animate-sway hidden xl:block absolute left-3 bottom-12 w-14 h-28 text-[#4a1f10]/10"><use href="#ranting"/></svg>
        <svg class="animate-sway hidden xl:block absolute right-3 top-24 w-14 h-28 text-[#4a1f10]/10 -scale-x-100"><use href="#ranting"/></svg>
        <span class="animate-bob absolute top-[20%] left-[4%] w-3 h-3 bg-[#c97b3d]/50"></span>
        <span class="animate-bob absolute top-[55%] left-[3%] w-2.5 h-2.5 border-2 border-[#4a1f10]/30" style="animation-delay:1.2s;"></span>
        <span class="animate-bob absolute top-[32%] right-[4%] w-2.5 h-2.5 border-2 border-[#c97b3d]/50" style="animation-delay:.6s;"></span>
        <span class="animate-bob absolute top-[78%] right-[5%] w-3 h-3 bg-[#4a1f10]/25" style="animation-delay:2s;"></span>
    </div>

    {{-- ============================================================ --}}
    {{-- TAMPILAN MOBILE (< lg) --}}
    {{-- ============================================================ --}}
    <div class="lg:hidden relative min-h-screen pb-6">
        <div class="relative h-[58vh] min-h-[340px] w-full overflow-hidden bg-stone-900 shadow-md">
            <div x-ref="sliderMobile" @scroll.debounce.80ms="onSliderScroll('sliderMobile')"
                 class="flex h-full w-full overflow-x-auto no-scrollbar snap-x snap-mandatory">
                <template x-for="(img, i) in images" :key="'m-' + i">
                    <div class="w-full h-full shrink-0 snap-center">
                        <img :src="img" class="w-full h-full object-cover" alt="Foto villa">
                    </div>
                </template>
            </div>

            <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-black/50 to-transparent pointer-events-none"></div>
            <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/40 to-transparent pointer-events-none"></div>

            <a href="{{ route('villas.index') }}" aria-label="Kembali"
               class="absolute top-5 left-4 z-20 w-10 h-10 rounded-full bg-[#fbf4e6]/95 border border-[#c97b3d]/60 backdrop-blur flex items-center justify-center text-stone-800 shadow-md active:scale-95 transition">
                {!! $icon('x') !!}
            </a>

            <button type="button" aria-label="Bagikan"
                    class="absolute top-5 right-4 z-20 w-10 h-10 rounded-full bg-[#fbf4e6]/95 border border-[#c97b3d]/60 backdrop-blur flex items-center justify-center text-stone-800 shadow-md active:scale-95 transition">
                {!! $icon('upload') !!}
            </button>

            <div class="absolute bottom-4 inset-x-0 flex justify-center gap-1.5 z-20">
                <template x-for="(img, i) in images" :key="'md-' + i">
                    <button @click="goTo(i, 'sliderMobile')" aria-label="Foto" class="h-1.5 rounded-full transition-all"
                            :class="activeIndex === i ? 'bg-[#c97b3d] w-6' : 'bg-white/60 w-1.5'"></button>
                </template>
            </div>

            <div class="absolute bottom-4 right-4 z-20 bg-[#4a1f10]/80 backdrop-blur px-3 py-1 rounded-full text-[#f7ecd9] text-[10px] font-bold tracking-wide border border-[#c97b3d]/50">
                <span x-text="activeIndex + 1"></span> / <span x-text="images.length"></span>
            </div>
        </div>

        {{-- Tepi tumpal di bawah foto --}}
        <div class="tumpal-bawah" aria-hidden="true"></div>

        <div class="px-5 pt-7">
            <div class="hero-in" style="animation-delay:.05s">
                <div class="flex items-center gap-2.5">
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                    <span class="text-[10px] font-extrabold tracking-[0.25em] uppercase text-[#8b2611]">Kampoeng Ulin Cikidang</span>
                    <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                </div>
                <h1 class="font-display text-[2.6rem] font-black leading-[0.95] text-[#4a1f10] mt-2">{{ $villa->name }}</h1>

                <div class="flex flex-wrap items-center gap-x-2 gap-y-1.5 text-stone-600 text-xs font-semibold mt-3">
                    <span class="text-[#c97b3d] text-sm tracking-tight">★★★★★</span>
                    <span>{{ $avgRating }}</span>
                    <span class="text-stone-300">•</span>
                    <span>{{ $totalReviews }} ulasan</span>
                </div>

                <div class="mt-3 inline-flex items-center gap-1.5 bg-[#4a1f10] text-[#f7ecd9] px-3.5 py-1.5 rounded-full text-[11px] font-bold">
                    {!! $icon('users') !!} Kapasitas {{ $villa->capacity }} Orang
                </div>
            </div>

            {{-- Kartu harga --}}
            <div class="reveal mt-6 grid grid-cols-2 gap-3">
                <div class="relative overflow-hidden rounded-2xl border border-[#c97b3d]/40 bg-[#fbf4e6] p-4">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="relative block text-[9px] font-extrabold text-[#8a5a44] uppercase tracking-wider">Weekday</span>
                    <span class="relative block font-display text-2xl font-black text-[#4a1f10] mt-0.5">Rp {{ number_format($villa->weekday_price, 0, ',', '.') }}</span>
                    <span class="relative block text-[10px] font-semibold text-[#8a5a44]">Sen &ndash; Kam / malam</span>
                </div>
                <div class="relative overflow-hidden rounded-2xl bg-[#4a1f10] p-4 text-[#f7ecd9]">
                    <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="absolute -top-1.5 -right-1.5 w-3.5 h-3.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                    <span class="relative block text-[9px] font-extrabold text-[#e9a867] uppercase tracking-wider">Weekend</span>
                    <span class="relative block font-display text-2xl font-black mt-0.5">Rp {{ number_format($villa->weekend_price ?? $villa->weekday_price, 0, ',', '.') }}</span>
                    <span class="relative block text-[10px] font-semibold text-[#f7ecd9]/70">Jum &ndash; Min / malam</span>
                </div>
            </div>

            <div class="reveal border-t border-[color:var(--border)] mt-6 pt-6">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                    <p class="text-[11px] font-extrabold text-[#8b2611] uppercase tracking-[0.2em]">Tentang Villa Ini</p>
                    <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
                </div>
                <p class="text-[13.5px] text-[#6b4a3a] leading-relaxed whitespace-pre-line font-medium">{{ $villa->description }}</p>
            </div>

            <div class="reveal border-t border-[color:var(--border)] mt-6 pt-6">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                    <p class="text-[11px] font-extrabold text-[#8b2611] uppercase tracking-[0.2em]">Fasilitas</p>
                    <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if(is_array($villa->facilities) && count($villa->facilities) > 0)
                        @foreach($villa->facilities as $fac)
                            @php $meta = $facilityMeta[$fac] ?? ['label' => ucfirst(str_replace('-', ' ', $fac)), 'icon' => 'sparkle']; @endphp
                            <span class="facility-chip inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-[11px] font-semibold text-[#f7ecd9] shadow-sm border border-[#c97b3d]/40" style="background-color: #4a1f10;">
                                <span class="shrink-0">{!! $icon($meta['icon']) !!}</span>
                                <span>{{ $meta['label'] }}</span>
                            </span>
                        @endforeach
                    @else
                        <span class="text-xs text-stone-500 italic">Fasilitas standar tersedia.</span>
                    @endif
                </div>
            </div>

            @if(!empty($villa->notice_text))
            <div class="reveal border-t border-[color:var(--border)] mt-6 pt-6">
                <div class="relative bg-[#f7ecd9] border border-[#c97b3d]/50 rounded-2xl p-4 flex items-start gap-3 overflow-hidden">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="relative text-amber-600 shrink-0 mt-0.5">{!! $icon('alert') !!}</span>
                    <div class="relative">
                        <p class="text-sm font-bold text-[#4a1f10]">Informasi Penting untuk Tamu</p>
                        <p class="text-[13px] text-[#6b4a3a] leading-relaxed mt-1 font-medium">{{ $villa->notice_text }}</p>
                    </div>
                </div>
            </div>
            @endif

            <div class="reveal border-t border-[color:var(--border)] mt-6 pt-6">
                <div class="flex items-start gap-3">
                    <span class="relative w-11 h-11 shrink-0 flex items-center justify-center">
                        <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                        <span class="w-8 h-8 rounded-full bg-[#4a1f10] flex items-center justify-center">{!! $icon('pin') !!}</span>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-[#4a1f10]">Lokasi</p>
                        <p class="text-[13px] text-[#6b4a3a] leading-relaxed mt-0.5 font-medium">Kampoeng Ulin, Cikidang</p>
                    </div>
                </div>
            </div>

            {{-- ULASAN VERSI MOBILE DENGAN FOTO & VIDEO --}}
            <div class="reveal border-t border-[color:var(--border)] mt-6 pt-6 space-y-5">
                <div class="flex items-center gap-2.5">
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                    <p class="text-[11px] font-extrabold text-[#8b2611] uppercase tracking-[0.2em]">Ulasan Tamu</p>
                    <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
                </div>

                <div class="relative overflow-hidden p-5 rounded-3xl space-y-4 text-white shadow-md" style="background-color: #4a1f10; border: 1px solid rgba(201, 123, 61, 0.4);">
                    <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                    <div class="relative flex items-center gap-4 pb-3 border-b border-white/10">
                        <div class="text-5xl font-display font-black text-[#e9a867] leading-none">{{ $avgRating }}</div>
                        <div class="space-y-0.5">
                            <div class="text-[#e9a867] text-xs tracking-wider">★★★★★</div>
                            <p class="text-[11px] text-[#f7ecd9]/80 font-semibold">{{ $totalReviews }} total penilaian</p>
                        </div>
                    </div>
                    <div class="relative space-y-1.5">
                        @foreach([5, 4, 3, 2, 1] as $star)
                            @php
                                $count = $ratingCounts[$star];
                                $percent = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
                            @endphp
                            <div class="flex items-center gap-2 text-[11px]">
                                <span class="w-2 font-bold text-[#f7ecd9] text-right">{{ $star }}</span>
                                <span class="text-[#e9a867] text-[10px]">★</span>
                                <div class="flex-1 h-1.5 bg-white/15 rounded-full overflow-hidden">
                                    <div class="h-full bg-[#c97b3d] rounded-full" :style="'width: ' + {{ $percent }} + '%'"></div>
                                </div>
                                <span class="w-8 text-right font-semibold text-[#f7ecd9]/80">{{ $percent }}%</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-3">
                    @forelse($reviews as $review)
                        @php
                            $userObj = $review->user ?? null;
                            $userName = $userObj->name ?? 'Tamu';
                            $userPhoto = $userObj->poto_profile ?? null;
                            $formattedDate = $review->created_at ? $review->created_at->translatedFormat('d M Y') : '';

                            // Normalisasi Media Ulasan (Array foto/video)
                            $reviewPhotos = is_array($review->photos) ? $review->photos : (is_string($review->photos) ? json_decode($review->photos, true) ?? [$review->photos] : []);
                            $reviewVideos = is_array($review->videos) ? $review->videos : (is_string($review->videos) ? json_decode($review->videos, true) ?? ($review->video ? [$review->video] : []) : []);
                        @endphp
                        <div class="relative p-4 bg-[#fbf4e6]/80 rounded-2xl border border-[#4a1f10]/15 space-y-2.5 shadow-sm">
                            <span class="absolute -top-1.5 -right-1.5 w-3 h-3 rotate-45 bg-[#c97b3d]/70" aria-hidden="true"></span>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full border-2 border-[#c97b3d]/60 overflow-hidden bg-[#f1e3cc] flex items-center justify-center font-bold text-[#4a1f10] text-[10px] shrink-0">
                                    @if($userPhoto)
                                        <img src="{{ asset('storage/' . $userPhoto) }}" class="w-full h-full object-cover" alt="">
                                    @else
                                        {{ substr($userName, 0, 2) }}
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-[#4a1f10] text-xs">{{ $userName }}</h4>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <div class="text-[#c97b3d] text-[10px] tracking-tight">
                                            @for($i = 1; $i <= 5; $i++)
                                                {!! $i <= $review->rating ? '★' : '<span class="text-stone-300">★</span>' !!}
                                            @endfor
                                        </div>
                                        <span class="text-[9px] text-[#8a5a44] font-medium">
                                            &middot; Rating: {{ $review->rating }} dari 5, {{ $formattedDate }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <p class="text-[12px] text-[#6b4a3a] leading-relaxed font-medium">
                                "{{ $review->comment }}"
                            </p>

                            {{-- TAMPILAN FOTO & VIDEO ULASAN MOBILE --}}
                            @if(count($reviewPhotos) > 0 || count($reviewVideos) > 0)
                                <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pt-1">
                                    @foreach($reviewPhotos as $photo)
                                        @php $imgSrc = Str::startsWith($photo, 'http') ? $photo : asset('storage/' . $photo); @endphp
                                        <button type="button" @click="openMedia('{{ $imgSrc }}', 'image')" class="w-16 h-16 rounded-xl overflow-hidden shrink-0 border border-[#c97b3d]/40 relative group cursor-pointer">
                                            <img src="{{ $imgSrc }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-200" alt="">
                                        </button>
                                    @endforeach

                                    @foreach($reviewVideos as $video)
                                        @php $videoSrc = Str::startsWith($video, 'http') ? $video : asset('storage/' . $video); @endphp
                                        <button type="button" @click="openMedia('{{ $videoSrc }}', 'video')" class="w-16 h-16 rounded-xl overflow-hidden shrink-0 border border-[#c97b3d]/40 bg-stone-900 relative group cursor-pointer flex items-center justify-center">
                                            <video src="{{ $videoSrc }}" class="w-full h-full object-cover opacity-60"></video>
                                            <span class="absolute w-6 h-6 rounded-full bg-black/60 flex items-center justify-center pl-0.5">
                                                {!! $icon('play') !!}
                                            </span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-[#8a5a44] italic text-center py-4">Belum ada ulasan untuk villa ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- BAR AKSI MENGAMBANG (mobile) --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-40 p-3 bg-[#fbf4e6]/85 backdrop-blur-md border-t border-[#c97b3d]/40">
        <div class="bg-[#fbf4e6] rounded-full shadow-lg border border-[#c97b3d]/60 flex items-center justify-between p-2 pl-5 gap-3">
            <div class="min-w-0">
                <span class="block text-[9px] font-bold text-[#8a5a44] uppercase tracking-wide">Mulai dari</span>
                <span class="block text-[15px] font-black text-[#4a1f10] truncate">
                    Rp {{ number_format($villa->weekday_price, 0, ',', '.') }}<span class="text-[10px] font-medium text-[#8a5a44]">/mlm</span>
                </span>
            </div>

            @auth
                <button @click="openReservationModal = true"
                        class="btn-gold px-6 py-3 min-h-[44px] rounded-full font-bold text-xs uppercase tracking-wider active:scale-95 transition cursor-pointer shrink-0 pulse-ring">
                    Pesan Sekarang
                </button>
            @endauth

            @guest
                <a href="{{ route('login') }}" onclick="alert('Silakan login atau register terlebih dahulu untuk melakukan pemesanan villa.');"
                   class="btn-gold px-6 py-3 min-h-[44px] flex items-center rounded-full font-bold text-xs uppercase tracking-wider active:scale-95 transition shrink-0">
                    Login untuk Pesan
                </a>
            @endguest
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- TAMPILAN DESKTOP (lg ke atas) --}}
    {{-- ============================================================ --}}
    <div class="hidden lg:block min-h-screen py-10 px-8">
        <div class="max-w-6xl mx-auto">

            {{-- Bar atas: logo + kembali --}}
            <div class="flex items-center justify-between mb-8 px-2">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <span class="relative w-11 h-11 flex items-center justify-center shrink-0" aria-hidden="true">
                        <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                        <span class="w-2.5 h-2.5 rotate-45 bg-[#c97b3d]"></span>
                    </span>
                    <span class="font-display font-extrabold text-2xl leading-[0.9] tracking-tight text-[#4a1f10] group-hover:opacity-80 transition-opacity">
                        KAMPOENG<br>ULIN
                    </span>
                </a>

                <a href="{{ route('villas.index') }}" class="inline-flex items-center gap-2 pl-3 pr-5 py-2 rounded-full border border-[#4a1f10]/40 text-xs font-bold uppercase tracking-wider text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] hover:-translate-x-1 transition-all">
                    {!! $icon('chevron-left') !!} Kembali ke Daftar Villa
                </a>
            </div>

            <div class="card relative p-10 rounded-[2.75rem] shadow-xl">
                {{-- Ornamen dalam kartu --}}
                <div class="absolute inset-0 rounded-[2.75rem] overflow-hidden pointer-events-none" aria-hidden="true">
                    <div class="pola-kawung-gelap absolute inset-0"></div>
                    <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full border-[3px] border-[#c97b3d]/20"></div>
                    <div class="absolute -bottom-28 -left-28 w-80 h-80 rounded-full" style="background: rgba(201,123,61,0.08);"></div>
                </div>
                <span class="absolute top-5 left-5 w-7 h-7 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-xl pointer-events-none" aria-hidden="true"></span>
                <span class="absolute top-5 right-5 w-7 h-7 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-xl pointer-events-none" aria-hidden="true"></span>
                <span class="absolute bottom-5 left-5 w-7 h-7 border-b-2 border-l-2 border-[#c97b3d] rounded-bl-xl pointer-events-none" aria-hidden="true"></span>
                <span class="absolute bottom-5 right-5 w-7 h-7 border-b-2 border-r-2 border-[#c97b3d] rounded-br-xl pointer-events-none" aria-hidden="true"></span>

                <div class="relative grid grid-cols-1 lg:grid-cols-2 gap-14 items-start px-2 pt-2">

                    {{-- GALERI: bingkai gapura --}}
                    <div class="space-y-6">
                        <div class="relative px-3 pt-6">
                            <div class="absolute inset-x-0 top-2 bottom-0 rounded-t-[14rem] rounded-b-[2.5rem] border-2 border-dashed border-[#c97b3d]/45 pointer-events-none" aria-hidden="true"></div>
                            <span class="absolute top-0 left-1/2 -translate-x-1/2 w-3.5 h-3.5 rotate-45 bg-[#c97b3d] z-20" aria-hidden="true"></span>

                            <div class="relative p-2 rounded-t-[13rem] rounded-b-[2rem] border border-[#c97b3d]/70 bg-[#4a1f10] shadow-2xl">
                                <div class="group aspect-square rounded-t-[12.4rem] rounded-b-[1.5rem] overflow-hidden relative bg-stone-900">
                                    <img :src="images[activeIndex]" alt="Foto villa" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">

                                    <template x-if="images.length > 1">
                                        <div>
                                            <button type="button" aria-label="Foto sebelumnya"
                                                    @click="activeIndex = (activeIndex - 1 + images.length) % images.length"
                                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-[#fbf4e6]/90 border border-[#c97b3d]/60 text-[#4a1f10] flex items-center justify-center opacity-0 group-hover:opacity-100 hover:bg-[#4a1f10] hover:text-[#f7ecd9] -translate-x-2 group-hover:translate-x-0 transition-all duration-300 cursor-pointer">
                                                {!! $icon('chevron-prev') !!}
                                            </button>
                                            <button type="button" aria-label="Foto berikutnya"
                                                    @click="activeIndex = (activeIndex + 1) % images.length"
                                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-[#fbf4e6]/90 border border-[#c97b3d]/60 text-[#4a1f10] flex items-center justify-center opacity-0 group-hover:opacity-100 hover:bg-[#4a1f10] hover:text-[#f7ecd9] translate-x-2 group-hover:translate-x-0 transition-all duration-300 cursor-pointer">
                                                {!! $icon('chevron-right') !!}
                                            </button>
                                        </div>
                                    </template>

                                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-[#4a1f10]/85 backdrop-blur px-4 py-1.5 rounded-full text-[#f7ecd9] text-[11px] font-bold tracking-wide border border-[#c97b3d]/50 flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                        <span><span x-text="activeIndex + 1"></span> / <span x-text="images.length"></span></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- DERETAN THUMBNAIL FOTO --}}
                        <div class="flex items-center justify-center gap-3 overflow-x-auto no-scrollbar py-2" x-show="images.length > 1">
                            <template x-for="(img, i) in images" :key="'dt-' + i">
                                <button @click="activeIndex = i" aria-label="Pilih foto"
                                        class="w-[4.5rem] h-[4.5rem] shrink-0 bg-stone-100 rounded-full overflow-hidden border-[3px] transition-all duration-300 cursor-pointer"
                                        :class="activeIndex === i ? 'border-[#c97b3d] scale-110 shadow-lg' : 'border-[#f7ecd9] opacity-70 hover:opacity-100 hover:scale-105'">
                                    <img :src="img" class="w-full h-full object-cover" alt="">
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- INFO UTAMA --}}
                    <div class="flex flex-col gap-7">
                        <div>
                            <div class="flex items-center gap-2.5 hero-in" style="animation-delay:.05s">
                                <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                                <span class="text-xs font-extrabold tracking-[0.3em] uppercase text-[#8b2611]">Kampoeng Ulin Cikidang</span>
                                <span class="h-px w-16 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                            </div>
                            <h1 class="hero-in font-display text-6xl xl:text-7xl font-black leading-[0.92] text-[#4a1f10] mt-3" style="animation-delay:.15s">{{ $villa->name }}</h1>
                            <div class="hero-in flex items-center gap-3 mt-4" style="animation-delay:.25s">
                                <span class="text-[#c97b3d] text-lg tracking-tight">★★★★★</span>
                                <span class="text-[#8a5a44] text-xs font-bold">{{ $avgRating }} &middot; {{ $totalReviews }} ulasan</span>
                            </div>
                        </div>

                        {{-- Kartu harga --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div class="group relative overflow-hidden rounded-3xl border border-[#c97b3d]/50 bg-[#fbf4e6] p-5 hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                                <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                                <span class="relative text-[10px] font-extrabold text-[#8a5a44] uppercase tracking-wider block mb-1">Weekday &middot; Sen&ndash;Kam</span>
                                <span class="relative font-display text-3xl font-black text-[#4a1f10]">Rp {{ number_format($villa->weekday_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="group relative overflow-hidden rounded-3xl bg-[#4a1f10] p-5 text-[#f7ecd9] hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                                <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                                <span class="absolute -top-1.5 -right-1.5 w-4 h-4 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                                <span class="relative text-[10px] font-extrabold text-[#e9a867] uppercase tracking-wider block mb-1">Weekend &middot; Jum&ndash;Min</span>
                                <span class="relative font-display text-3xl font-black">Rp {{ number_format($villa->weekend_price ?? $villa->weekday_price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <p class="text-[#6b4a3a] text-[15px] leading-relaxed font-medium">{{ Str::limit($villa->description, 250) }}</p>

                        <div class="flex flex-wrap gap-3 text-xs font-bold text-[#4a1f10]">
                            <span class="inline-flex items-center gap-2 bg-[#f1e3cc] px-4 py-2.5 rounded-full border border-[#c97b3d]/40 hover:-translate-y-0.5 transition">
                                {!! $icon('users') !!} Kapasitas: {{ $villa->capacity }} Orang
                            </span>
                            <span class="inline-flex items-center gap-2 bg-[#f1e3cc] px-4 py-2.5 rounded-full border border-[#c97b3d]/40 hover:-translate-y-0.5 transition">
                                {!! $icon('sparkle') !!} {{ $facilityCount }} Fasilitas Tersedia
                            </span>
                        </div>

                        <div class="flex items-center gap-4 pt-1">
                            @auth
                                <button @click="openReservationModal = true" class="flex-1 btn-gold font-bold py-4 px-6 rounded-full uppercase tracking-wider text-sm flex items-center justify-center gap-2.5 cursor-pointer group">
                                    Pesan Sekarang <span class="transition-transform group-hover:translate-x-1">{!! $icon('arrow-right') !!}</span>
                                </button>
                            @endauth

                            @guest
                                <a href="{{ route('login') }}" onclick="alert('Silakan login atau register terlebih dahulu untuk melakukan pemesanan villa.');" class="flex-1 btn-gold font-bold py-4 px-6 rounded-full uppercase tracking-wider text-sm flex items-center justify-center gap-2.5">
                                    {!! $icon('lock') !!} Login / Register untuk Pesan
                                </a>
                            @endguest
                        </div>

                        <div class="flex items-center gap-3" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#c97b3d]/60"></span>
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                            <span class="w-2 h-2 rotate-45 border border-[#4a1f10]/50"></span>
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#c97b3d]/60"></span>
                        </div>

                        <div class="text-[11px] text-[#8a5a44] space-y-1 font-medium">
                            <p>SKU Unit &middot; VILLA-{{ $villa->id }}</p>
                            <p>Tags &middot; Villa, Liburan, Cikidang, Kampoeng Ulin</p>
                        </div>
                    </div>
                </div>

                {{-- TAB: DESKRIPSI / FASILITAS / ULASAN --}}
                <div class="relative mt-16 pt-2">
                    <div class="flex items-center gap-3 mb-2" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#c97b3d]/60"></span>
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#c97b3d]/60"></span>
                    </div>

                    <div class="flex gap-8 tabs-container mb-8 mt-6">
                        <button @click="activeTab = 'description'" :class="activeTab === 'description' ? 'tab-active text-[#4a1f10] font-extrabold' : 'text-[#8a5a44] hover:text-[#4a1f10] font-semibold'" class="tab-btn pb-3 text-sm uppercase tracking-wider transition cursor-pointer flex items-center gap-2"><span class="w-1.5 h-1.5 rotate-45 transition-colors" :class="activeTab === 'description' ? 'bg-[#c97b3d]' : 'bg-transparent'"></span>Deskripsi</button>
                        <button @click="activeTab = 'info'" :class="activeTab === 'info' ? 'tab-active text-[#4a1f10] font-extrabold' : 'text-[#8a5a44] hover:text-[#4a1f10] font-semibold'" class="tab-btn pb-3 text-sm uppercase tracking-wider transition cursor-pointer flex items-center gap-2"><span class="w-1.5 h-1.5 rotate-45 transition-colors" :class="activeTab === 'info' ? 'bg-[#c97b3d]' : 'bg-transparent'"></span>Fasilitas Unit</button>
                        <button @click="activeTab = 'review'" :class="activeTab === 'review' ? 'tab-active text-[#4a1f10] font-extrabold' : 'text-[#8a5a44] hover:text-[#4a1f10] font-semibold'" class="tab-btn pb-3 text-sm uppercase tracking-wider transition cursor-pointer flex items-center gap-2"><span class="w-1.5 h-1.5 rotate-45 transition-colors" :class="activeTab === 'review' ? 'bg-[#c97b3d]' : 'bg-transparent'"></span>Ulasan ({{ $totalReviews }})</button>
                    </div>

                    <div x-show="activeTab === 'description'" class="space-y-4 text-[#6b4a3a] text-[15px] leading-relaxed font-medium" x-cloak
                         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                        <p class="whitespace-pre-line">{{ $villa->description }}</p>

                        @if(!empty($villa->notice_text))
                        <div class="relative overflow-hidden bg-[#f7ecd9] border border-[#c97b3d]/50 rounded-3xl p-5 space-y-1.5 mt-4">
                            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                            <div class="relative flex items-center gap-1.5 text-[#8b2611] font-extrabold text-xs uppercase tracking-wide">
                                {!! $icon('alert') !!} Informasi Penting untuk Tamu
                            </div>
                            <p class="relative text-sm text-[#4a1f10] font-medium leading-relaxed">{{ $villa->notice_text }}</p>
                        </div>
                        @endif
                    </div>

                    {{-- FASILITAS UNIT --}}
                    <div x-show="activeTab === 'info'" class="space-y-4 text-[#6b4a3a] text-[15px] leading-relaxed font-medium" x-cloak
                         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                        <h3 class="font-display font-black text-2xl text-[#4a1f10] mb-3">Fasilitas Unit &amp; Rekreasi</h3>
                        <ul class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @if(is_array($villa->facilities) && count($villa->facilities) > 0)
                                @foreach($villa->facilities as $fac)
                                    @php $meta = $facilityMeta[$fac] ?? ['label' => ucfirst(str_replace('-', ' ', $fac)), 'icon' => 'sparkle']; @endphp
                                    <li class="facility-chip pola-kawung relative flex items-center gap-3 p-4 rounded-3xl text-xs font-bold text-[#f7ecd9] shadow-sm border border-[#c97b3d]/40" style="background-color: #4a1f10;">
                                        <span class="relative w-11 h-11 shrink-0 flex items-center justify-center">
                                            <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d]/70 animate-spin-slow"></span>
                                            <span class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: rgba(247,236,217,0.1);">{!! $icon($meta['icon']) !!}</span>
                                        </span>
                                        <span>{{ $meta['label'] }}</span>
                                    </li>
                                @endforeach
                            @else
                                <li class="italic text-xs text-[#8a5a44]">Fasilitas standar tersedia.</li>
                            @endif
                        </ul>
                    </div>

                    {{-- ULASAN VERSI DESKTOP --}}
                    <div x-show="activeTab === 'review'" class="space-y-6 text-[#6b4a3a] text-[15px] leading-relaxed font-medium" x-cloak
                         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="relative overflow-hidden p-7 rounded-3xl shadow-md space-y-5 text-white" style="background-color: #4a1f10; border: 1px solid rgba(201, 123, 61, 0.4);">
                            <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                            <span class="absolute top-3 right-3 w-3 h-3 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                            <div class="relative flex flex-col sm:flex-row sm:items-center gap-6 pb-5 border-b border-white/10">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-6xl font-display font-black text-[#e9a867] leading-none">{{ $avgRating }}</span>
                                    <span class="text-xs font-bold text-[#f7ecd9]/70 uppercase tracking-wider">DARI 5 BINTANG</span>
                                </div>
                                <div class="space-y-1">
                                    <div class="text-[#e9a867] text-base tracking-wider">★★★★★</div>
                                    <p class="text-xs text-[#f7ecd9]/80 font-semibold">{{ $totalReviews }} total penilaian</p>
                                </div>
                            </div>

                            <div class="relative space-y-2 max-w-md">
                                @foreach([5, 4, 3, 2, 1] as $star)
                                    @php
                                        $count = $ratingCounts[$star];
                                        $percent = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
                                    @endphp
                                    <div class="flex items-center gap-3 text-xs">
                                        <span class="w-3 font-bold text-[#f7ecd9] text-right">{{ $star }}</span>
                                        <span class="text-[#e9a867]">★</span>
                                        <div class="flex-1 h-2 bg-white/15 rounded-full overflow-hidden">
                                            <div class="h-full bg-[#c97b3d] rounded-full transition-all duration-500" :style="'width: ' + {{ $percent }} + '%'"></div>
                                        </div>
                                        <span class="w-9 text-right font-semibold text-[#f7ecd9]/80">{{ $percent }}%</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center gap-3 pt-2 px-1">
                            <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                            <h4 class="font-extrabold text-[#8b2611] text-xs uppercase tracking-[0.2em]">{{ $totalReviews }} Ulasan Pengunjung</h4>
                            <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
                        </div>

                        <div class="space-y-4">
                            @forelse($reviews as $review)
                                @php
                                    $userObj = $review->user ?? null;
                                    $userName = $userObj->name ?? 'Tamu Kampoeng Ulin';
                                    $userPhoto = $userObj->poto_profile ?? null;
                                    $formattedDate = $review->created_at ? $review->created_at->translatedFormat('d M Y') : '';

                                    $reviewPhotos = is_array($review->photos) ? $review->photos : (is_string($review->photos) ? json_decode($review->photos, true) ?? [$review->photos] : []);
                                    $reviewVideos = is_array($review->videos) ? $review->videos : (is_string($review->videos) ? json_decode($review->videos, true) ?? ($review->video ? [$review->video] : []) : []);
                                @endphp
                                <div class="relative p-5 bg-[#fbf4e6]/80 rounded-3xl border border-[#4a1f10]/15 shadow-sm space-y-3 hover:border-[#c97b3d] hover:-translate-y-0.5 transition-all duration-300">
                                    <span class="absolute -top-1.5 -right-1.5 w-3.5 h-3.5 rotate-45 bg-[#c97b3d]/70" aria-hidden="true"></span>
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-full border-2 border-[#c97b3d]/60 overflow-hidden bg-[#f1e3cc] flex items-center justify-center font-bold text-[#4a1f10] text-xs shrink-0">
                                            @if($userPhoto)
                                                <img src="{{ asset('storage/' . $userPhoto) }}" class="w-full h-full object-cover" alt="">
                                            @else
                                                {{ substr($userName, 0, 2) }}
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-[#4a1f10] text-sm">{{ $userName }}</h4>
                                            <div class="flex items-center gap-2 mt-0.5">
                                                <div class="text-[#c97b3d] text-xs tracking-tight">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        {!! $i <= $review->rating ? '★' : '<span class="text-stone-300">★</span>' !!}
                                                    @endfor
                                                </div>
                                                <span class="text-[10px] text-[#8a5a44] font-medium">
                                                    &middot; Rating: {{ $review->rating }} dari 5, {{ $formattedDate }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-[13px] text-[#6b4a3a] leading-relaxed font-medium">
                                        "{{ $review->comment }}"
                                    </p>

                                    {{-- GALLERY FOTO & VIDEO DARI TAMU --}}
                                    @if(count($reviewPhotos) > 0 || count($reviewVideos) > 0)
                                        <div class="flex items-center gap-3 pt-1">
                                            @foreach($reviewPhotos as $photo)
                                                @php $imgSrc = Str::startsWith($photo, 'http') ? $photo : asset('storage/' . $photo); @endphp
                                                <button type="button" @click="openMedia('{{ $imgSrc }}', 'image')" class="w-20 h-20 rounded-2xl overflow-hidden shrink-0 border border-[#c97b3d]/40 relative group cursor-pointer shadow-sm">
                                                    <img src="{{ $imgSrc }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300" alt="">
                                                </button>
                                            @endforeach

                                            @foreach($reviewVideos as $video)
                                                @php $videoSrc = Str::startsWith($video, 'http') ? $video : asset('storage/' . $video); @endphp
                                                <button type="button" @click="openMedia('{{ $videoSrc }}', 'video')" class="w-20 h-20 rounded-2xl overflow-hidden shrink-0 border border-[#c97b3d]/40 bg-stone-900 relative group cursor-pointer flex items-center justify-center shadow-sm">
                                                    <video src="{{ $videoSrc }}" class="w-full h-full object-cover opacity-60"></video>
                                                    <span class="absolute w-8 h-8 rounded-full bg-black/60 flex items-center justify-center pl-0.5 text-white">
                                                        {!! $icon('play') !!}
                                                    </span>
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="text-center py-10 bg-[#fbf4e6]/80 rounded-3xl border border-dashed border-[#4a1f10]/30">
                                    <p class="text-xs text-[#8a5a44] italic">Belum ada ulasan atau rating untuk unit villa ini. Jadilah yang pertama memberikan ulasan setelah menginap!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- FOOTER --}}
    {{-- ============================================================ --}}
    <div class="tumpal-atas relative z-10 mt-6 lg:mt-12" aria-hidden="true"></div>
    <footer class="relative bg-[#4a1f10] text-[#f7ecd9]/80 overflow-hidden px-5 pt-9 pb-28 lg:pb-9">
        <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <svg class="absolute bottom-0 left-0 w-full h-20 sm:h-24 pointer-events-none" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#f7ecd9" fill-opacity="0.06" d="M0,120V70C120,30 220,20 340,50C460,80 540,10 680,20C820,30 900,90 1040,70C1180,50 1300,10 1440,40V120Z"/>
            <path fill="#c97b3d" fill-opacity="0.10" d="M0,120V95C160,70 300,65 460,85C620,105 760,60 920,70C1080,80 1260,110 1440,80V120Z"/>
        </svg>
        <svg class="animate-sway hidden md:block absolute left-6 lg:left-16 bottom-3 w-10 h-20 text-[#f7ecd9]/15" aria-hidden="true"><use href="#ranting"/></svg>
        <svg class="animate-sway hidden md:block absolute right-6 lg:right-16 bottom-3 w-10 h-20 text-[#f7ecd9]/15 -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>

        <div class="relative max-w-4xl mx-auto text-center space-y-3">
            <div class="flex items-center justify-center gap-2" aria-hidden="true">
                <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-transparent to-[#c97b3d]/70"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="w-2 h-2 rotate-45 bg-[#d68a4c]"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="h-px w-10 sm:w-20 bg-gradient-to-l from-transparent to-[#c97b3d]/70"></span>
            </div>
            <h3 class="font-display text-xl sm:text-2xl font-bold text-[#f7ecd9]">Kampoeng Ulin Cikidang</h3>
            <p class="text-xs">Wisata Kuliner & Rekreasi Alam Sukabumi</p>
            <p class="text-[11px] text-[#f7ecd9]/50 pt-1">&copy; {{ date('Y') }} Kampoeng Ulin Cikidang. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    {{-- Tombol kembali ke atas --}}
    <button id="toTop" type="button" aria-label="Kembali ke atas"
            class="to-top fixed bottom-24 right-4 lg:bottom-6 lg:right-6 z-[45] w-12 h-12 rounded-full bg-[#4a1f10] text-[#f7ecd9] border border-[#c97b3d] shadow-xl flex items-center justify-center hover:bg-[#8b2611] transition-colors">
        <span class="absolute -inset-1.5 rounded-full border border-dashed border-[#c97b3d]/70 animate-spin-slow pointer-events-none" aria-hidden="true"></span>
        <span class="material-symbols-outlined">keyboard_arrow_up</span>
    </button>

    {{-- MODAL LIGHTBOX PREVIEW FOTO / VIDEO ULASAN --}}
    <div x-show="previewMediaModal" class="fixed inset-0 bg-[#2a0f07]/90 backdrop-blur-md flex items-center justify-center p-4 z-50" x-cloak
         @keydown.escape.window="closeMedia()"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="relative max-w-3xl w-full max-h-[88vh] flex items-center justify-center">
            <button @click="closeMedia()" class="absolute -top-10 right-0 text-[#f7ecd9]/80 hover:text-white text-xs font-bold flex items-center gap-1 cursor-pointer">
                Tutup <span class="[&_svg]:text-[#f7ecd9]">{!! $icon('x') !!}</span>
            </button>

            <template x-if="activeMediaType === 'image'">
                <img :src="activeMediaUrl" class="max-h-[82vh] max-w-full rounded-3xl shadow-2xl object-contain border-2 border-[#c97b3d]/50" alt="Pratinjau">
            </template>

            <template x-if="activeMediaType === 'video'">
                <video :src="activeMediaUrl" controls autoplay class="max-h-[82vh] max-w-full rounded-3xl shadow-2xl border-2 border-[#c97b3d]/50 bg-black"></video>
            </template>
        </div>
    </div>

    {{-- MODAL FORM RESERVASI DENGAN FLATPICKR DATEPICKER --}}
    <div x-show="openReservationModal" class="fixed inset-0 bg-[#2a0f07]/60 backdrop-blur-sm flex items-center justify-center p-3 z-50 overflow-y-auto" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="glass-frame relative rounded-[2rem] max-w-lg w-full p-6 sm:p-7 shadow-2xl my-auto space-y-5 max-h-[92vh] overflow-y-auto"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">

            <span class="absolute top-3 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>

            <div class="flex justify-between items-start pb-4 pt-2 border-b border-[color:var(--border)]">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        <span class="text-[10px] font-extrabold tracking-[0.25em] uppercase text-[#8b2611]">Formulir Reservasi</span>
                    </div>
                    <h2 class="font-display text-3xl font-black text-[#4a1f10] mt-1 leading-none">{{ $villa->name }}</h2>
                </div>
                <button @click="openReservationModal = false" aria-label="Tutup" class="w-10 h-10 rounded-full border border-[#4a1f10]/30 hover:bg-[#4a1f10]/10 text-stone-500 flex items-center justify-center transition cursor-pointer shrink-0">
                    {!! $icon('x') !!}
                </button>
            </div>

            <form action="{{ route('reservasi.store', $villa->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf

                <div class="relative overflow-hidden bg-[#4a1f10] text-white p-4 rounded-2xl flex justify-between items-center gap-3 shadow-sm">
                    <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <div class="relative">
                        <span class="text-[10px] font-bold text-white/60 uppercase tracking-wider block mb-1">Tarif Dasar</span>
                        <span class="text-[13px] font-bold leading-relaxed block">
                            Weekday &middot; Rp {{ number_format($villa->weekday_price, 0, ',', '.') }}
                        </span>
                        <span class="text-[13px] font-bold text-[#e9a867] leading-relaxed block">
                            Weekend &middot; Rp {{ number_format($villa->weekend_price ?? $villa->weekday_price, 0, ',', '.') }}
                        </span>
                    </div>
                    <span class="relative inline-flex items-center gap-1 text-[11px] font-extrabold text-[#4a1f10] bg-[#f7ecd9] px-3 py-1.5 rounded-full shrink-0">
                        {!! $icon('users') !!} Maks {{ $villa->capacity }}
                    </span>
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#4a1f10] uppercase tracking-wide">Jumlah Tamu yang Menginap</label>
                    <div class="flex items-center justify-between p-2 bg-white/90 border rounded-xl shadow-sm"
                         :class="isGuestOverLimit ? 'border-red-500 ring-2 ring-red-200' : 'border-[#c97b3d]/50'">
                        <button type="button" @click="decrementGuests()" aria-label="Kurangi"
                                class="w-10 h-10 rounded-lg bg-[#f1e3cc] hover:bg-[#e6d3b3] flex items-center justify-center text-stone-700 cursor-pointer">
                            {!! $icon('minus') !!}
                        </button>
                        <input type="number" name="guest_count" x-model.number="guestCount" min="1" required
                               class="input-elegant w-16 text-center bg-transparent font-extrabold text-sm border-0 focus:outline-none focus:ring-0">
                        <button type="button" @click="incrementGuests()" aria-label="Tambah"
                                class="w-10 h-10 rounded-lg bg-[#f1e3cc] hover:bg-[#e6d3b3] flex items-center justify-center text-stone-700 cursor-pointer">
                            {!! $icon('plus') !!}
                        </button>
                    </div>

                    <template x-if="isGuestOverLimit">
                        <p class="flex items-center gap-1.5 text-[11px] text-red-600 font-bold mt-1.5">
                            {!! $icon('alert') !!}
                            Jumlah tamu melebihi kapasitas maksimal villa ini (Maksimal {{ $villa->capacity }} orang).
                        </p>
                    </template>
                </div>

                {{-- KALENDER FLATPICKR DENGAN ATURAN LOGIS CHECK-IN & CHECK-OUT --}}
                <div class="grid grid-cols-2 gap-3" 
                     x-data="{
                         inPicker: null,
                         outPicker: null,
                         initPickers() {
                             const booked = bookedDates;

                             // 1. Picker Check-In
                             this.inPicker = flatpickr(this.$refs.checkInInput, {
                                 locale: 'id',
                                 dateFormat: 'Y-m-d',
                                 minDate: minDate,
                                 maxDate: maxCheckInDate,
                                 disable: booked,
                                 onChange: (selectedDates, dateStr) => {
                                     checkInDate = dateStr;
                                     validateCheckIn();

                                     if (selectedDates.length > 0 && this.outPicker) {
                                         let checkIn = new Date(selectedDates[0]);

                                         // Mengatur batas minimal check-out (sehari setelah check-in)
                                         let nextDay = new Date(checkIn);
                                         nextDay.setDate(nextDay.getDate() + 1);
                                         this.outPicker.set('minDate', nextDay);

                                        // Mencari apakah ada jadwal booking chekin lain yang sudah ada
                                         let checkInTime = checkIn.getTime();
                                         let futureBooked = booked
                                             .map(d => new Date(d).getTime())
                                             .filter(t => t >= checkInTime)
                                             .sort((a, b) => a - b);
                                             
                                        // Jika ada tanggal yang chekin di depan, batasi maxDate check-out mentok sampai tanggal itu
                                         if (futureBooked.length > 0) {
                                             let maxOut = new Date(futureBooked[0]);
                                             this.outPicker.set('maxDate', maxOut);
                                         } else {
                                             this.outPicker.set('maxDate', maxCheckInDate);
                                         }

                                         if (checkOutDate && new Date(checkOutDate) <= checkIn) {
                                             checkOutDate = '';
                                             this.outPicker.clear();
                                         }
                                     }
                                 }
                             });

                             // 2. Picker Check-Out
                             this.outPicker = flatpickr(this.$refs.checkOutInput, {
                                 locale: 'id',
                                 dateFormat: 'Y-m-d',
                                 minDate: minDate,
                                 maxDate: maxCheckInDate,
                                 onChange: (selectedDates, dateStr) => {
                                     checkOutDate = dateStr;
                                     validateCheckOut();
                                 }
                             });
                         }
                     }" 
                     x-init="initPickers()">

                    {{-- Input Check-In --}}
                    <div class="space-y-1.5">
                        <label class="block font-bold text-[#4a1f10] uppercase tracking-wide">
                            Check-In
                        </label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3 pointer-events-none text-stone-400">
                                {!! $icon('calendar') !!}
                            </span>
                            <input type="text" name="check_in" x-ref="checkInInput" x-model="checkInDate" placeholder="Pilih tanggal" required readonly
                                   class="input-elegant w-full pl-9 pr-3 py-3 bg-white/90 border rounded-xl font-semibold text-xs shadow-sm cursor-pointer"
                                   :class="(hasBookingConflict || bookedDates.includes(checkInDate)) ? 'border-red-500 ring-2 ring-red-200 bg-red-50' : 'border-[#c97b3d]/50'">
                        </div>
                    </div>

                    {{-- Input Check-Out --}}
                    <div class="space-y-1.5">
                        <label class="block font-bold text-[#4a1f10] uppercase tracking-wide">
                            Check-Out
                        </label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3 pointer-events-none text-stone-400">
                                {!! $icon('calendar') !!}
                            </span>
                            <input type="text" name="check_out" x-ref="checkOutInput" x-model="checkOutDate" placeholder="Pilih tanggal" required readonly
                                   class="input-elegant w-full pl-9 pr-3 py-3 bg-white/90 border rounded-xl font-semibold text-xs shadow-sm cursor-pointer"
                                   :class="(hasBookingConflict || (checkOutDate && checkOutDate <= checkInDate)) ? 'border-red-500 ring-2 ring-red-200 bg-red-50' : 'border-[#c97b3d]/50'">
                        </div>
                    </div>
                </div>

                <template x-if="hasBookingConflict || (checkInDate && bookedDates.includes(checkInDate)) || (checkOutDate && checkOutDate <= checkInDate)">
                    <div class="bg-red-50 border border-red-300 text-red-700 px-3.5 py-2.5 rounded-xl text-[11px] font-bold flex items-center gap-2 shadow-sm">
                        {!! $icon('alert') !!}
                        <span x-text="(checkOutDate && checkOutDate <= checkInDate) ? 'Tanggal check-out harus setelah tanggal check-in (tidak boleh di hari yang sama).' : 'Mohon maaf, pada rentang tanggal tersebut sudah ada tamu yang menginap (Penuh / Dibooking). Silakan pilih tanggal lain.'"></span>
                    </div>
                </template>

                <div x-show="estimatedTotal > 0" class="relative overflow-hidden p-4 rounded-2xl bg-[#f1e3cc] border border-[#c97b3d]/50 space-y-2 shadow-sm" x-cloak>
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <div class="relative flex items-center justify-between">
                        <span class="text-[10px] uppercase font-bold tracking-wider text-[#8b2611]">Lama Menginap</span>
                        <span class="text-xs font-extrabold text-[#4a1f10]"><span x-text="nightsCount"></span> malam</span>
                    </div>
                    <div class="relative flex items-center gap-2" aria-hidden="true">
                        <span class="h-px flex-1 bg-[#4a1f10]/20"></span>
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        <span class="h-px flex-1 bg-[#4a1f10]/20"></span>
                    </div>
                    <div class="relative flex items-center justify-between">
                        <span class="text-[10px] uppercase font-bold tracking-wider text-[#8b2611]">Estimasi Total Biaya</span>
                        <div class="text-2xl font-display font-black text-[#4a1f10]">
                            Rp <span x-text="estimatedTotal.toLocaleString('id-ID')"></span>
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5 pt-1">
                    <label class="block font-bold text-[#4a1f10] uppercase tracking-wide mb-1">
                        {!! $icon('file') !!} Upload Foto KTP (Persyaratan Tamu)
                    </label>
                    <div class="border-2 border-dashed border-[#c97b3d]/60 rounded-xl bg-white/90 hover:border-[#4a1f10] transition p-3 shadow-sm">
                        <input type="file" name="ktp_image" accept="image/*" required 
                               class="w-full text-xs font-semibold text-stone-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[color:var(--green-deep)] file:text-white hover:file:bg-[color:var(--green-mid)] cursor-pointer">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-[color:var(--border)]">
                    <button type="button" @click="openReservationModal = false" class="px-5 py-3 min-h-[44px] bg-[#f1e3cc] hover:bg-[#e6d3b3] text-[#4a1f10] rounded-full font-bold transition cursor-pointer">Batal</button>

                    <button type="submit"
                            :disabled="isGuestOverLimit || hasBookingConflict || (checkOutDate && checkOutDate <= checkInDate) || (checkInDate && bookedDates.includes(checkInDate))"
                            :class="(isGuestOverLimit || hasBookingConflict || (checkOutDate && checkOutDate <= checkInDate) || (checkInDate && bookedDates.includes(checkInDate))) ? 'bg-stone-400 cursor-not-allowed opacity-50' : 'btn-gold cursor-pointer shadow-md'"
                            class="px-5 py-3 min-h-[44px] text-white rounded-full font-bold transition flex items-center gap-2">
                        Kirim Pesanan Reservasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Muncul halus saat di-scroll
            var els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window) || reduce) {
                els.forEach(function (e) { e.classList.add('in'); });
            } else {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (x) {
                        if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
                els.forEach(function (e) { io.observe(e); });
            }

            // Bar progres + tombol ke atas
            var bar = document.getElementById('progress');
            var topBtn = document.getElementById('toTop');
            var ticking = false;
            function onScroll() {
                var y = window.scrollY || document.documentElement.scrollTop;
                var h = document.documentElement.scrollHeight - window.innerHeight;
                if (bar) bar.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
                if (topBtn) topBtn.classList.toggle('show', y > 500);
                ticking = false;
            }
            window.addEventListener('scroll', function () {
                if (!ticking) { requestAnimationFrame(onScroll); ticking = true; }
            }, { passive: true });
            onScroll();
            if (topBtn) {
                topBtn.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
                });
            }
        })();
    </script>
</body>
</html>