<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $villa->name }} - Kampoeng Ulin Cikidang</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #faf9f5;
            color: #1f2a22;
        }

        .font-display { font-family: 'Playfair Display', serif; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }

        .card {
            background: #ffffff;
            border: 1px solid #ece7dc;
        }

        .btn-gold {
            background: #c9974c;
            color: #ffffff;
            transition: background 0.15s ease, transform 0.1s ease;
        }
        .btn-gold:hover { background: #a97c3c; }
        .btn-gold:active { transform: scale(0.97); }

        .icon-chip {
            background: #f1ece0;
            color: #a97c3c;
        }

        .input-elegant {
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: box-shadow .15s ease, border-color .15s ease;
        }
        .input-elegant:focus {
            outline: none;
            border-color: #1f3328 !important;
            box-shadow: 0 0 0 3px rgba(31, 51, 40, 0.12);
        }

        .tabs-container { border-bottom: 1px solid #ece7dc; }
        .tab-btn { position: relative; }
        .tab-btn::after {
            content: ''; position: absolute; left: 0; right: 0; bottom: -1px; height: 2px;
            background: #1f3328; transform: scaleX(0); transform-origin: left;
            transition: transform .25s ease;
        }
        .tab-active::after { transform: scaleX(1); }

        .facility-chip { transition: all .18s ease; }
        .facility-chip:hover { border-color: #1f3328; background: rgba(31,51,40,0.04); }

        .glass-frame {
            background: rgba(250, 249, 245, 0.98);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            box-shadow: 0 35px 70px -18px rgba(31, 42, 34, 0.32);
            border: 1px solid #ece7dc;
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
    $allImages = array_values(array_merge([$mainImageUrl], $galleryUrls));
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
        'users'         => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'image'         => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>',
        'chevron-left'  => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>',
        'calendar'      => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'alert'         => '<svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        'upload'        => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>',
        'x'             => '<svg class="w-4 h-4 text-stone-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'arrow-right'   => '<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'lock'          => '<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
        'sparkle'       => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 3l1.6 4.9L18.5 9.5l-4.9 1.6L12 16l-1.6-4.9L5.5 9.5l4.9-1.6L12 3z"/></svg>',
        'pin'           => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-11a7 7 0 1 0-14 0c0 4.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.4"/></svg>',
        'plus'          => '<svg class="w-4 h-4 text-stone-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>',
        'minus'         => '<svg class="w-4 h-4 text-stone-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/></svg>',
        'file'          => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>',
        'droplet'       => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>',
        'tv'            => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="13" rx="2"/><polyline points="17 2 12 7 7 2"/></svg>',
        'thermometer'   => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z"/></svg>',
        'shower'        => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 0 0 4.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 0 1-15.357-2m15.357 2H15"/></svg>',
        'bed'           => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 4v16M2 8h18a2 2 0 0 1 2 2v10M2 17h20M6 8v3a2 2 0 0 1-2 2H4"/></svg>',
        'wifi'          => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12.55a11 11 0 0 1 14.08 0M1.42 9a16 16 0 0 1 21.16 0M8.53 16.11a6 6 0 0 1 6.95 0M12 20h.01"/></svg>',
        'flame'         => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.4-.5-2-1-3-1-2.1-.2-4 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.15.43-2.29 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>',
        'campfire'      => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2v20M17 5l-10 14M7 5l10 14"/></svg>',
        'fish'          => '<svg class="w-4 h-4 text-[#a97c3c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6.5 12c1-3.4 4.9-6 8.5-6 3.6 0 6 2.5 7 6-1 3.4-3.4 6-7 6-3.6 0-7.5-2.5-8.5-6z"/><circle cx="17.5" cy="12" r="0.6"/></svg>',
    ];

    $icon = fn($name) => $icons[$name] ?? '';
@endphp

<body class="min-h-screen relative overflow-x-hidden"
      data-images='{!! json_encode($allImages) !!}'
      data-booked='{!! json_encode($bookedDates ?? []) !!}'
      x-data="{ 
          images: JSON.parse($el.dataset.images || '[]'),
          bookedDates: JSON.parse($el.dataset.booked || '[]'),
          activeIndex: 0,
          openReservationModal: false,
          maxCapacity: {{ $villa->capacity }},
          guestCount: 1,
          checkInDate: '',
          checkOutDate: '',
          minDate: '{{ date('Y-m-d') }}',
          maxCheckInDate: '{{ date('Y-m-d', strtotime('+1 month')) }}',
          weekdayPrice: {{ $villa->weekday_price }},
          weekendPrice: {{ $villa->weekend_price ?? $villa->weekday_price }},
          hasBookingConflict: false,
          activeTab: 'description',
          selectedAddons: [],

          addonPrices: {
              @foreach($addons ?? [] as $addon)
                  '{{ $addon->slug }}': {{ $addon->price }},
              @endforeach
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
                  if (this.checkOutDate <= this.checkInDate) {
                      this.checkOutDate = this.minCheckOutDate;
                  }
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
                  if (day === 5 || day === 6 || day === 0) {
                      total += this.weekendPrice; 
                  } else {
                      total += this.weekdayPrice; 
                  }
                  curr.setDate(curr.getDate() + 1);
              }

              this.selectedAddons.forEach(addon => {
                  if (this.addonPrices[addon]) {
                      total += this.addonPrices[addon];
                  }
              });

              return total;
          }
      }">

    {{-- TAMPILAN MOBILE (< lg) --}}
    <div class="lg:hidden relative bg-white min-h-screen pb-32">
        <div class="relative h-[60vh] w-full overflow-hidden rounded-b-[36px] bg-stone-900 shadow-md">
            <div x-ref="sliderMobile" @scroll.debounce.80ms="onSliderScroll('sliderMobile')"
                 class="flex h-full w-full overflow-x-auto no-scrollbar snap-x snap-mandatory">
                <template x-for="(img, i) in images" :key="'m-' + i">
                    <div class="w-full h-full shrink-0 snap-center">
                        <img :src="img" class="w-full h-full object-cover">
                    </div>
                </template>
            </div>

            <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-black/50 to-transparent pointer-events-none"></div>
            <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/35 to-transparent pointer-events-none"></div>

            <a href="{{ route('villas.index') }}"
               class="absolute top-5 left-4 z-20 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-stone-800 shadow-md active:scale-95 transition">
                {!! $icon('x') !!}
            </a>

            <button type="button"
                    class="absolute top-5 right-4 z-20 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-stone-800 shadow-md active:scale-95 transition">
                {!! $icon('upload') !!}
            </button>

            <div class="absolute bottom-4 inset-x-0 flex justify-center gap-1.5 z-20">
                <template x-for="(img, i) in images" :key="'md-' + i">
                    <button @click="goTo(i, 'sliderMobile')" class="h-1.5 rounded-full transition-all"
                            :class="activeIndex === i ? 'bg-white w-5' : 'bg-white/50 w-1.5'"></button>
                </template>
            </div>

            <div class="absolute bottom-4 right-4 z-20 bg-black/55 backdrop-blur px-2.5 py-1 rounded-full text-white text-[10px] font-bold tracking-wide">
                <span x-text="activeIndex + 1"></span> / <span x-text="images.length"></span>
            </div>
        </div>

        <div class="px-5 pt-6">
            <span class="text-[10px] sm:text-xs font-bold tracking-widest uppercase text-[#c9974c]">Kampoeng Ulin Cikidang</span>
            <h1 class="font-display text-3xl font-bold text-[#1f2a22] mt-1">{{ $villa->name }}</h1>

            <div class="flex items-center gap-2 text-stone-500 text-xs font-semibold mt-2.5">
                <span class="text-yellow-500 text-sm tracking-tight">★★★★★</span>
                <span>{{ $avgRating }}</span>
                <span class="text-stone-300">•</span>
                <span>{{ $totalReviews }} ulasan</span>
                <span class="text-stone-300">•</span>
                <span class="flex items-center gap-1 text-[#a97c3c]">{!! $icon('users') !!} Kapasitas {{ $villa->capacity }} Orang</span>
            </div>

            <div class="border-t border-[#ece7dc] mt-5 pt-5">
                <p class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-2">Tentang Villa Ini</p>
                <p class="text-[13px] text-stone-700 leading-relaxed whitespace-pre-line">{{ $villa->description }}</p>
            </div>

            <div class="border-t border-[#ece7dc] mt-5 pt-5">
                <p class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-3">Fasilitas</p>
                <div class="flex flex-wrap gap-2">
                    @if(is_array($villa->facilities) && count($villa->facilities) > 0)
                        @foreach($villa->facilities as $fac)
                            @php $meta = $facilityMeta[$fac] ?? ['label' => ucfirst(str_replace('-', ' ', $fac)), 'icon' => 'sparkle']; @endphp
                            <span class="facility-chip inline-flex items-center gap-1.5 px-3 py-1.5 border border-stone-300 rounded-full text-[11px] font-semibold text-stone-700 bg-white">
                                <span class="text-[#a97c3c] shrink-0">{!! $icon($meta['icon']) !!}</span>
                                {{ $meta['label'] }}
                            </span>
                        @endforeach
                    @else
                        <span class="text-xs text-stone-500 italic">Fasilitas standar tersedia.</span>
                    @endif
                </div>
            </div>

            @if(!empty($villa->notice_text))
            <div class="border-t border-[#ece7dc] mt-5 pt-5">
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-start gap-3">
                    <span class="text-amber-600 shrink-0 mt-0.5">{!! $icon('alert') !!}</span>
                    <div>
                        <p class="text-sm font-bold text-stone-900">Informasi Penting untuk Tamu</p>
                        <p class="text-[13px] text-stone-700 leading-relaxed mt-1">{{ $villa->notice_text }}</p>
                    </div>
                </div>
            </div>
            @endif

            <div class="border-t border-[#ece7dc] mt-5 pt-5">
                <div class="flex items-start gap-3">
                    <span class="text-[#a97c3c] shrink-0 mt-0.5">{!! $icon('pin') !!}</span>
                    <div>
                        <p class="text-sm font-bold text-stone-900">Lokasi</p>
                        <p class="text-[13px] text-stone-600 leading-relaxed mt-0.5">Kampoeng Ulin, Cikidang</p>
                    </div>
                </div>
            </div>

            {{-- ULASAN VERSI MOBILE DENGAN DESAIN BARU --}}
            <div class="border-t border-[#ece7dc] mt-6 pt-6 space-y-5">
                <p class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-2">Ulasan Tamu</p>
                
                <div class="p-5 bg-stone-50 rounded-2xl border border-[#ece7dc] space-y-4">
                    <div class="flex items-center gap-4 pb-3 border-b border-stone-200">
                        <div class="text-4xl font-display font-black text-stone-900">{{ $avgRating }}</div>
                        <div class="space-y-0.5">
                            <div class="text-yellow-400 text-xs tracking-wider">★★★★★</div>
                            <p class="text-[11px] text-stone-500 font-semibold">{{ $totalReviews }} ratings</p>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        @foreach([5, 4, 3, 2, 1] as $star)
                            @php
                                $count = $ratingCounts[$star];
                                $percent = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
                            @endphp
                            <div class="flex items-center gap-2 text-[11px]">
                                <span class="w-2 font-bold text-stone-700 text-right">{{ $star }}</span>
                                <span class="text-yellow-400 text-[10px]">★</span>
                                <div class="flex-1 h-1.5 bg-stone-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-stone-900 rounded-full" style="width: {{ $percent }}%;"></div>
                                </div>
                                <span class="w-8 text-right font-semibold text-stone-500">{{ $percent }}%</span>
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
                            $formattedDate = $review->created_at ? $review->created_at->format('M d, Y') : '';
                        @endphp
                        <div class="p-4 bg-white rounded-xl border border-[#ece7dc] space-y-2 shadow-2xs">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full border border-stone-200 overflow-hidden bg-stone-100 flex items-center justify-center font-bold text-stone-700 text-[10px] shrink-0">
                                    @if($userPhoto)
                                        <img src="{{ asset('storage/' . $userPhoto) }}" class="w-full h-full object-cover">
                                    @else
                                        {{ substr($userName, 0, 2) }}
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-stone-900 text-xs">{{ $userName }}</h4>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <div class="text-yellow-400 text-[10px] tracking-tight">
                                            @for($i = 1; $i <= 5; $i++)
                                                {!! $i <= $review->rating ? '★' : '<span class="text-stone-300">★</span>' !!}
                                            @endfor
                                        </div>
                                        <span class="text-[9px] text-stone-400 font-medium">
                                            &middot; {{ $review->rating }} OUT OF 5, {{ $formattedDate }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-[11px] text-stone-700 leading-relaxed pl-11">
                                "{{ $review->comment }}"
                            </p>
                        </div>
                    @empty
                        <p class="text-xs text-stone-400 italic text-center py-4">Belum ada ulasan untuk villa ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- BAR AKSI MENGAMBANG (mobile) --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-40 p-4 bg-white/85 backdrop-blur-md border-t border-[#ece7dc]">
        <div class="bg-white rounded-full shadow-lg border border-[#ece7dc] flex items-center justify-between p-2 pl-5">
            <div>
                <span class="block text-[9px] font-bold text-stone-400 uppercase tracking-wide">Mulai dari</span>
                <span class="block text-[15px] font-extrabold text-[#1f3328]">
                    Rp {{ number_format($villa->weekday_price, 0, ',', '.') }}<span class="text-[10px] font-medium text-stone-500">/mlm</span>
                </span>
            </div>

            @auth
                <button @click="openReservationModal = true"
                        class="btn-gold px-6 py-3 rounded-full font-bold text-xs shadow-md active:scale-95 transition cursor-pointer">
                    Pesan Sekarang
                </button>
            @endauth

            @guest
                <a href="{{ route('login') }}" onclick="alert('Silakan login atau register terlebih dahulu untuk melakukan pemesanan villa.');"
                   class="btn-gold px-6 py-3 rounded-full font-bold text-xs shadow-md active:scale-95 transition">
                    Login untuk Pesan
                </a>
            @endguest
        </div>
    </div>

    {{-- TAMPILAN DESKTOP (lg ke atas) --}}
    <div class="hidden lg:block min-h-screen py-14 px-8">
        <div class="max-w-6xl mx-auto card p-10 rounded-[36px] shadow-sm">
            <div class="mb-10">
                <a href="{{ route('villas.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-stone-500 hover:text-[#1f3328] transition">
                    {!! $icon('chevron-left') !!} Kembali ke Daftar Villa
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-start">
                <div class="space-y-4">
                    <div class="aspect-square bg-stone-100 rounded-[28px] overflow-hidden shadow-sm relative">
                        <img :src="images[activeIndex]" class="w-full h-full object-cover">
                        <div class="absolute top-4 right-4 bg-black/55 backdrop-blur px-2.5 py-1 rounded-full text-white text-[10px] font-bold tracking-wide">
                            <span x-text="activeIndex + 1"></span> / <span x-text="images.length"></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-4" x-show="images.length > 1">
                        <template x-for="(img, i) in images" :key="'dt-' + i">
                            <button @click="activeIndex = i" 
                                    class="aspect-square bg-stone-100 rounded-xl overflow-hidden border-2 transition cursor-pointer"
                                    :class="activeIndex === i ? 'border-[#1f3328] ring-2 ring-[#1f3328]/20' : 'border-transparent opacity-70 hover:opacity-100'">
                                <img :src="img" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>
                </div>

                <div class="flex flex-col gap-7">
                    <div>
                        <span class="text-xs font-bold tracking-widest uppercase text-[#c9974c]">Kampoeng Ulin Cikidang</span>
                        <h1 class="font-display text-4xl font-bold text-[#1f2a22] mt-2">{{ $villa->name }}</h1>
                        <div class="flex items-center gap-2 mt-3">
                            <span class="text-yellow-500 text-base tracking-tight">★★★★★</span>
                            <span class="text-stone-500 text-xs font-semibold">{{ $avgRating }} &middot; {{ $totalReviews }} ulasan</span>
                        </div>
                    </div>

                    <div class="flex items-stretch bg-stone-50 rounded-2xl border border-[#ece7dc] overflow-hidden">
                        <div class="flex-1 p-4">
                            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block mb-1">Weekday &middot; Sen&ndash;Kam</span>
                            <span class="text-2xl font-extrabold text-[#1f3328]">Rp {{ number_format($villa->weekday_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-px bg-[#ece7dc]"></div>
                        <div class="flex-1 p-4">
                            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block mb-1">Weekend &middot; Jum&ndash;Min</span>
                            <span class="text-2xl font-extrabold text-[#c9974c]">Rp {{ number_format($villa->weekend_price ?? $villa->weekday_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <p class="text-stone-700 text-[15px] leading-relaxed">{{ Str::limit($villa->description, 250) }}</p>

                    <div class="flex flex-wrap gap-3 text-xs font-semibold text-stone-700">
                        <span class="inline-flex items-center gap-1.5 bg-stone-100 px-3.5 py-2 rounded-xl">
                            {!! $icon('users') !!} Kapasitas: {{ $villa->capacity }} Orang
                        </span>
                        <span class="inline-flex items-center gap-1.5 bg-stone-100 px-3.5 py-2 rounded-xl">
                            {!! $icon('sparkle') !!} {{ $facilityCount }} Fasilitas Tersedia
                        </span>
                    </div>

                    <div class="flex items-center gap-4 pt-1">
                        @auth
                            <button @click="openReservationModal = true" class="flex-1 btn-gold font-bold py-3.5 px-6 rounded-xl shadow-lg transition flex items-center justify-center gap-2 cursor-pointer">
                                Pesan Sekarang {!! $icon('arrow-right') !!}
                            </button>
                        @endauth

                        @guest
                            <a href="{{ route('login') }}" onclick="alert('Silakan login atau register terlebih dahulu untuk melakukan pemesanan villa.');" class="flex-1 btn-gold font-bold py-3.5 px-6 rounded-xl shadow-lg transition flex items-center justify-center gap-2">
                                {!! $icon('lock') !!} Login / Register untuk Pesan
                            </a>
                        @endguest
                    </div>

                    <div class="text-[11px] text-stone-400 border-t border-[#ece7dc] pt-4 space-y-1 font-medium">
                        <p>SKU Unit &middot; VILLA-{{ $villa->id }}</p>
                        <p>Tags &middot; Villa, Liburan, Cikidang, Kampoeng Ulin</p>
                    </div>
                </div>
            </div>

            <div class="mt-16 pt-2 border-t border-[#ece7dc]">
                <div class="flex gap-8 tabs-container mb-7 mt-8">
                    <button @click="activeTab = 'description'" :class="activeTab === 'description' ? 'tab-active text-[#1f3328]' : 'text-stone-500 hover:text-stone-900'" class="tab-btn pb-3 font-bold text-sm transition cursor-pointer">Deskripsi</button>
                    <button @click="activeTab = 'info'" :class="activeTab === 'info' ? 'tab-active text-[#1f3328]' : 'text-stone-500 hover:text-stone-900'" class="tab-btn pb-3 font-bold text-sm transition cursor-pointer">Informasi Tambahan</button>
                    <button @click="activeTab = 'review'" :class="activeTab === 'review' ? 'tab-active text-[#1f3328]' : 'text-stone-500 hover:text-stone-900'" class="tab-btn pb-3 font-bold text-sm transition cursor-pointer">Ulasan ({{ $totalReviews }})</button>
                </div>

                <div x-show="activeTab === 'description'" class="space-y-4 text-stone-700 text-[15px] leading-relaxed" x-cloak>
                    <p class="whitespace-pre-line">{{ $villa->description }}</p>
                    
                    @if(!empty($villa->notice_text))
                    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 space-y-1.5 mt-4">
                        <div class="flex items-center gap-1.5 text-amber-800 font-extrabold text-xs uppercase tracking-wide">
                            {!! $icon('alert') !!} Informasi Penting untuk Tamu
                        </div>
                        <p class="text-sm text-stone-800 font-medium leading-relaxed">{{ $villa->notice_text }}</p>
                    </div>
                    @endif
                </div>

                <div x-show="activeTab === 'info'" class="space-y-4 text-stone-700 text-[15px] leading-relaxed" x-cloak>
                    <h3 class="font-bold text-stone-900 mb-3">Fasilitas Unit &amp; Rekreasi</h3>
                    <ul class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @if(is_array($villa->facilities) && count($villa->facilities) > 0)
                            @foreach($villa->facilities as $fac)
                                @php $meta = $facilityMeta[$fac] ?? ['label' => ucfirst(str_replace('-', ' ', $fac)), 'icon' => 'sparkle']; @endphp
                                <li class="facility-chip flex items-center gap-2.5 p-3.5 bg-stone-50 border border-stone-200 rounded-xl text-xs font-semibold text-stone-800">
                                    <span class="w-8 h-8 rounded-full bg-white border border-stone-200 flex items-center justify-center shrink-0">{!! $icon($meta['icon']) !!}</span>
                                    {{ $meta['label'] }}
                                </li>
                            @endforeach
                        @else
                            <li class="italic text-xs text-stone-500">Fasilitas standar tersedia.</li>
                        @endif
                    </ul>
                </div>

                <div x-show="activeTab === 'review'" class="space-y-6 text-stone-700 text-[15px] leading-relaxed" x-cloak>
                    <div class="p-6 bg-white rounded-3xl border border-[#ece7dc] shadow-2xs space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-6 pb-5 border-b border-stone-100">
                            <div class="flex items-baseline gap-2">
                                <span class="text-5xl font-display font-black text-stone-900">{{ $avgRating }}</span>
                                <span class="text-xs font-bold text-stone-400 uppercase tracking-wider">OUT OF 5</span>
                            </div>
                            <div class="space-y-1">
                                <div class="text-yellow-400 text-base tracking-wider">★★★★★</div>
                                <p class="text-xs text-stone-500 font-semibold">{{ $totalReviews }} ratings</p>
                            </div>
                        </div>

                        <div class="space-y-2 max-w-md">
                            @foreach([5, 4, 3, 2, 1] as $star)
                                @php
                                    $count = $ratingCounts[$star];
                                    $percent = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
                                @endphp
                                <div class="flex items-center gap-3 text-xs">
                                    <span class="w-3 font-bold text-stone-700 text-right">{{ $star }}</span>
                                    <span class="text-yellow-400">★</span>
                                    <div class="flex-1 h-2 bg-stone-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-stone-900 rounded-full transition-all duration-500" style="width: {{ $percent }}%;"></div>
                                    </div>
                                    <span class="w-9 text-right font-semibold text-stone-500">{{ $percent }}%</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2 px-1">
                        <h4 class="font-bold text-stone-900 text-xs uppercase tracking-wider">{{ $totalReviews }} Reviews</h4>
                        <span class="text-xs font-bold text-[#a97c3c] flex items-center gap-1">
                            WRITE A REVIEW ✍
                        </span>
                    </div>

                    <div class="space-y-4">
                        @forelse($reviews as $review)
                            @php
                                $userObj = $review->user ?? null;
                                $userName = $userObj->name ?? 'Tamu Kampoeng Ulin';
                                $userPhoto = $userObj->poto_profile ?? null;
                                $formattedDate = $review->created_at ? $review->created_at->format('M d, Y') : '';
                            @endphp
                            <div class="p-5 bg-white rounded-2xl border border-[#ece7dc] shadow-2xs space-y-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full border border-stone-200 overflow-hidden bg-stone-100 flex items-center justify-center font-bold text-stone-700 text-xs shrink-0">
                                        @if($userPhoto)
                                            <img src="{{ asset('storage/' . $userPhoto) }}" class="w-full h-full object-cover">
                                        @else
                                            {{ substr($userName, 0, 2) }}
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-stone-900 text-xs">{{ $userName }}</h4>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <div class="text-yellow-400 text-xs tracking-tight">
                                                @for($i = 1; $i <= 5; $i++)
                                                    {!! $i <= $review->rating ? '★' : '<span class="text-stone-300">★</span>' !!}
                                                @endfor
                                            </div>
                                            <span class="text-[10px] text-stone-400 font-medium">
                                                &middot; {{ $review->rating }} OUT OF 5, {{ $formattedDate }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-xs text-stone-700 leading-relaxed pl-13">
                                    "{{ $review->comment }}"
                                </p>
                            </div>
                        @empty
                            <div class="text-center py-10 bg-white rounded-2xl border border-dashed border-stone-300">
                                <p class="text-xs text-stone-400 italic">Belum ada ulasan atau rating untuk unit villa ini. Jadilah yang pertama memberikan ulasan setelah menginap!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL FORM RESERVASI --}}
    <div x-show="openReservationModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-3 z-50 overflow-y-auto" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="glass-frame rounded-[28px] max-w-lg w-full p-7 shadow-2xl my-auto space-y-5 max-h-[92vh] overflow-y-auto"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">

            <div class="flex justify-between items-start pb-4 border-b border-[#ece7dc]">
                <div>
                    <span class="text-[10px] font-bold tracking-widest uppercase text-[#c9974c]">Formulir Reservasi</span>
                    <h2 class="font-display text-2xl font-bold text-stone-900 mt-0.5">{{ $villa->name }}</h2>
                </div>
                <button @click="openReservationModal = false" class="w-9 h-9 rounded-full hover:bg-black/5 text-stone-500 flex items-center justify-center transition cursor-pointer shrink-0">
                    {!! $icon('x') !!}
                </button>
            </div>

            <form action="{{ route('reservasi.store', $villa->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf

                <div class="bg-[#1f3328] text-white p-4 rounded-2xl flex justify-between items-center gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-white/60 uppercase tracking-wider block mb-1">Tarif Dasar</span>
                        <span class="text-[13px] font-bold leading-relaxed block">
                            Weekday &middot; Rp {{ number_format($villa->weekday_price, 0, ',', '.') }}
                        </span>
                        <span class="text-[13px] font-bold text-[#c9974c] leading-relaxed block">
                            Weekend &middot; Rp {{ number_format($villa->weekend_price ?? $villa->weekday_price, 0, ',', '.') }}
                        </span>
                    </div>
                    <span class="inline-flex items-center gap-1 text-[11px] font-extrabold text-[#1f3328] bg-white px-3 py-1.5 rounded-full shrink-0">
                        {!! $icon('users') !!} Maks {{ $villa->capacity }}
                    </span>
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-stone-700 uppercase tracking-wide">Jumlah Tamu yang Menginap</label>
                    <div class="flex items-center justify-between p-2 bg-white/80 border rounded-xl"
                         :class="isGuestOverLimit ? 'border-red-500 ring-2 ring-red-200' : 'border-stone-300'">
                        <button type="button" @click="decrementGuests()"
                                class="w-9 h-9 rounded-lg bg-stone-100 hover:bg-stone-200 flex items-center justify-center text-stone-700 cursor-pointer">
                            {!! $icon('minus') !!}
                        </button>
                        <input type="number" name="guest_count" x-model.number="guestCount" min="1" required
                               class="input-elegant w-16 text-center bg-transparent font-extrabold text-sm border-0 focus:outline-none focus:ring-0">
                        <button type="button" @click="incrementGuests()"
                                class="w-9 h-9 rounded-lg bg-stone-100 hover:bg-stone-200 flex items-center justify-center text-stone-700 cursor-pointer">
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

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="flex items-center gap-1.5 font-bold text-stone-700 uppercase tracking-wide">
                            {!! $icon('calendar') !!} Check-In
                        </label>
                        <input type="date" name="check_in" x-model="checkInDate" :min="minDate" :max="maxCheckInDate" 
                               @change="validateCheckIn()" required
                               class="input-elegant w-full p-2.5 bg-white/80 border rounded-xl font-semibold text-xs"
                               :class="(hasBookingConflict || bookedDates.includes(checkInDate)) ? 'border-red-500 ring-2 ring-red-200 bg-red-50' : 'border-stone-300'">
                    </div>
                    <div class="space-y-1.5">
                        <label class="flex items-center gap-1.5 font-bold text-stone-700 uppercase tracking-wide">
                            {!! $icon('calendar') !!} Check-Out
                        </label>
                        <input type="date" name="check_out" x-model="checkOutDate" :min="minCheckOutDate" :max="maxCheckInDate"
                               @change="validateCheckOut()" required
                               class="input-elegant w-full p-2.5 bg-white/80 border rounded-xl font-semibold text-xs"
                               :class="(hasBookingConflict || (checkOutDate && checkOutDate <= checkInDate)) ? 'border-red-500 ring-2 ring-red-200 bg-red-50' : 'border-stone-300'">
                    </div>
                </div>

                <div class="space-y-2 pt-2 border-t border-[#ece7dc]">
                    <label class="block font-bold text-stone-700 uppercase tracking-wide">Pilih Paket Tambahan / Add-on (Opsional)</label>
                    
                    <div class="grid grid-cols-1 gap-2 bg-white/80 p-3.5 rounded-2xl border border-stone-300 max-h-48 overflow-y-auto">
                        @forelse($addons ?? [] as $addon)
                            @if(in_array($addon->slug, ['orgen_tunggal', 'memancing', 'api_unggun', 'off_road', 'paintball', 'fun_game', 'joging_track']))
                                <label class="flex items-center justify-between cursor-pointer text-xs font-semibold text-stone-800 hover:bg-stone-50 p-1.5 rounded-lg">
                                    <span class="flex items-center gap-2">
                                        <input type="checkbox" name="addons[]" value="{{ $addon->slug }}" x-model="selectedAddons" class="w-4 h-4 rounded text-[#1f3328] focus:ring-0">
                                        {{ $addon->name }}
                                    </span>
                                    <span class="text-stone-500 font-bold">Rp {{ number_format($addon->price, 0, ',', '.') }} {{ $addon->unit }}</span>
                                </label>
                            @endif
                        @empty
                            <p class="text-stone-400 italic text-[11px] text-center py-2">Tidak ada paket tambahan tersedia.</p>
                        @endforelse
                    </div>
                </div>

                <template x-if="hasBookingConflict || (checkInDate && bookedDates.includes(checkInDate)) || (checkOutDate && checkOutDate <= checkInDate)">
                    <div class="bg-red-50 border border-red-300 text-red-700 px-3.5 py-2.5 rounded-xl text-[11px] font-bold flex items-center gap-2 shadow-sm">
                        {!! $icon('alert') !!}
                        <span x-text="(checkOutDate && checkOutDate <= checkInDate) ? 'Tanggal check-out harus setelah tanggal check-in (tidak boleh di hari yang sama).' : 'Mohon maaf, pada rentang tanggal tersebut sudah ada tamu yang menginap (Penuh / Dibooking). Silakan pilih tanggal lain.'"></span>
                    </div>
                </template>

                <div x-show="estimatedTotal > 0" class="p-4 rounded-2xl bg-[#f1ece0] border border-[#ece7dc] space-y-2" x-cloak>
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] uppercase font-bold tracking-wider text-[#a97c3c]">Lama Menginap</span>
                        <span class="text-xs font-extrabold text-stone-800"><span x-text="nightsCount"></span> malam</span>
                    </div>
                    <div class="h-px bg-stone-200"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] uppercase font-bold tracking-wider text-[#a97c3c]">Estimasi Total Biaya (Termasuk Add-on)</span>
                        <div class="text-lg font-display font-bold text-[#1f3328]">
                            Rp <span x-text="estimatedTotal.toLocaleString('id-ID')"></span>
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5 pt-1">
                    <label class="block font-bold text-stone-700 uppercase tracking-wide mb-1">
                        {!! $icon('file') !!} Upload Foto KTP (Persyaratan Tamu)
                    </label>
                    <div class="border-2 border-dashed border-stone-300 rounded-xl bg-white/70 hover:border-[#1f3328] transition p-3">
                        <input type="file" name="ktp_image" accept="image/*" required 
                               class="w-full text-xs font-semibold text-stone-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#1f3328] file:text-white hover:file:bg-[#2c4536] cursor-pointer">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-[#ece7dc]">
                    <button type="button" @click="openReservationModal = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-800 rounded-xl font-bold transition cursor-pointer">Batal</button>

                    <button type="submit"
                            :disabled="isGuestOverLimit || hasBookingConflict || (checkOutDate && checkOutDate <= checkInDate) || (checkInDate && bookedDates.includes(checkInDate))"
                            :class="(isGuestOverLimit || hasBookingConflict || (checkOutDate && checkOutDate <= checkInDate) || (checkInDate && bookedDates.includes(checkInDate))) ? 'bg-stone-400 cursor-not-allowed opacity-50' : 'btn-gold cursor-pointer shadow-md'"
                            class="px-5 py-2.5 text-white rounded-xl font-bold transition flex items-center gap-2">
                        Kirim Pesanan Reservasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>