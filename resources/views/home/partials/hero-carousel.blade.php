    <!-- ========================================================
         2. HIGH-CONVERSION HERO POSTER CAROUSEL (FLASH SALES & HOT DEALS)
         Inspired by: Clean, high-impact eCommerce Hero Slider with Live Countdown
         Features: Left-to-Right Animated Transition, Dynamic Countdown Timer,
                   3D Tilt Card Floating Product Showcase, and Full Merchant-Linked Deals
         ======================================================== -->
    @php
        $heroFlashProduct = $flashDeals->first() ?? $products->first();
        $heroHotSession = $urgentGroups->first();
        $heroHotProduct = ($heroHotSession ? $heroHotSession->product : null) ?? ($todayDeals->first() ?? $products->skip(1)->first() ?? $products->first());
        $heroGroupProduct = ($spotlightGroup ? $spotlightGroup->product : null) ?? ($products->skip(2)->first() ?? $products->first());

        // 1. Functional & Logical Flash Sale Expiry:
        // Flash deals run in timed cycles (e.g. today's flash block or active session expiry).
        $flashSession = $heroFlashProduct ? $heroFlashProduct->activeGroupSessions()->where('status', 'active')->where('expires_at', '>', now())->orderBy('expires_at', 'asc')->first() : null;
        $flashExpiry = $flashSession ? $flashSession->expires_at : now()->endOfDay();
        $flashTargetMs = (int) ($flashExpiry->timestamp * 1000);
        $flashDiff = max(0, (int) ($flashExpiry->timestamp - now()->timestamp));
        $flashInitialHours = str_pad(floor($flashDiff / 3600), 2, '0', STR_PAD_LEFT);
        $flashInitialMinutes = str_pad(floor(($flashDiff % 3600) / 60), 2, '0', STR_PAD_LEFT);
        $flashInitialSeconds = str_pad($flashDiff % 60, 2, '0', STR_PAD_LEFT);

        // 2. Functional & Logical Hot Deals Expiry:
        // Directly bound to the displayed group session's real expires_at!
        $hotExpiry = $heroHotSession ? $heroHotSession->expires_at : ($heroHotProduct && $heroHotProduct->activeGroupSessions()->where('status', 'active')->where('expires_at', '>', now())->first() ? $heroHotProduct->activeGroupSessions()->where('status', 'active')->where('expires_at', '>', now())->first()->expires_at : now()->addHours(2)->addMinutes(35));
        $hotTargetMs = (int) ($hotExpiry->timestamp * 1000);
        $hotDiff = max(0, (int) ($hotExpiry->timestamp - now()->timestamp));
        $hotInitialHours = str_pad(floor($hotDiff / 3600), 2, '0', STR_PAD_LEFT);
        $hotInitialMinutes = str_pad(floor(($hotDiff % 3600) / 60), 2, '0', STR_PAD_LEFT);
        $hotInitialSeconds = str_pad($hotDiff % 60, 2, '0', STR_PAD_LEFT);
    @endphp

    <section class="relative overflow-hidden rounded-3xl border border-slate-800/40 shadow-2xl group select-none"
             x-data="{
                activeSlide: 0,
                slideCount: 3,
                timer: null,
                touchStartX: 0,
                flashTimer: {
                    targetMs: {{ $flashTargetMs }},
                    hours: '{{ $flashInitialHours }}',
                    minutes: '{{ $flashInitialMinutes }}',
                    seconds: '{{ $flashInitialSeconds }}',
                    tick() {
                        const diff = Math.max(0, Math.floor((this.targetMs - Date.now()) / 1000));
                        const h = Math.floor(diff / 3600);
                        const m = Math.floor((diff % 3600) / 60);
                        const s = diff % 60;
                        this.hours = String(h).padStart(2, '0');
                        this.minutes = String(m).padStart(2, '0');
                        this.seconds = String(s).padStart(2, '0');
                    }
                },
                hotTimer: {
                    targetMs: {{ $hotTargetMs }},
                    hours: '{{ $hotInitialHours }}',
                    minutes: '{{ $hotInitialMinutes }}',
                    seconds: '{{ $hotInitialSeconds }}',
                    tick() {
                        const diff = Math.max(0, Math.floor((this.targetMs - Date.now()) / 1000));
                        const h = Math.floor(diff / 3600);
                        const m = Math.floor((diff % 3600) / 60);
                        const s = diff % 60;
                        this.hours = String(h).padStart(2, '0');
                        this.minutes = String(m).padStart(2, '0');
                        this.seconds = String(s).padStart(2, '0');
                    }
                },
                next() {
                    this.activeSlide = (this.activeSlide + 1) % this.slideCount;
                },
                prev() {
                    this.activeSlide = (this.activeSlide - 1 + this.slideCount) % this.slideCount;
                },
                goTo(idx) {
                    this.activeSlide = idx;
                },
                startAutoPlay() {
                    this.stopAutoPlay();
                    this.timer = setInterval(() => {
                        this.next();
                    }, 6000);
                },
                stopAutoPlay() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                }
             }"
             x-init="
                flashTimer.tick();
                hotTimer.tick();
                startAutoPlay();
                setInterval(() => {
                    flashTimer.tick();
                    hotTimer.tick();
                }, 1000);
             "
             @mouseenter="stopAutoPlay()"
             @mouseleave="startAutoPlay()"
             @touchstart="touchStartX = $event.touches[0].clientX"
             @touchend="
                if (touchStartX - $event.changedTouches[0].clientX > 40) next();
                else if ($event.changedTouches[0].clientX - touchStartX > 40) prev();
             ">

        <!-- Slider Track: Smooth Left-to-Right Horizontal Slide -->
        <div class="flex transition-transform duration-500 ease-out"
             :style="'transform: translateX(-' + (activeSlide * 100) + '%)'">

            <!-- ================= SLIDE 1: FLASH SALE (Deep Ruby & Crimson Wine Gradient) ================= -->
            <div class="w-full flex-shrink-0 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-10 p-5 sm:p-8 lg:p-12 items-center min-h-[440px] sm:min-h-[460px] relative overflow-hidden text-white"
                 style="background: linear-gradient(135deg, #2b0409 0%, #680f1b 30%, #881337 70%, #450a0a 100%);">
                
                <!-- Luminous Ambient Light Rings & Glows (fills middle space with glowing depth) -->
                <div class="absolute -right-20 -top-20 w-96 h-96 rounded-full bg-rose-500/25 blur-3xl pointer-events-none"></div>
                <div class="absolute left-1/3 top-1/2 -translate-y-1/2 w-80 h-80 rounded-full bg-amber-500/15 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-20 -bottom-20 w-96 h-96 rounded-full bg-red-600/30 blur-3xl pointer-events-none"></div>
                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[580px] h-[580px] rounded-full border border-white/5 pointer-events-none"></div>
                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[420px] h-[420px] rounded-full border border-white/5 pointer-events-none"></div>

                <!-- Left Column: Headline, Discount, Subtitle, Live Timer, CTAs -->
                <div class="lg:col-span-7 space-y-3.5 sm:space-y-5 relative z-10">
                    
                    <!-- Pill Tag -->
                    <div class="inline-flex items-center space-x-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-amber-300 text-[11px] sm:text-xs font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                        <span class="w-2 h-2 rounded-full bg-amber-400 -ml-3"></span>
                        <span>⚡ LIMITED-TIME FLASH SALE</span>
                    </div>

                    <!-- Bold Classical Headline & High-Contrast Discount -->
                    <div>
                        <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-none drop-shadow-sm">
                            FLASH SALE
                        </h2>
                        <div class="text-2xl sm:text-4xl lg:text-5xl font-black text-amber-300 tracking-tight leading-tight mt-1 sm:mt-1.5 drop-shadow-sm">
                            UP TO {{ $heroFlashProduct && $heroFlashProduct->discount_percent ? $heroFlashProduct->discount_percent . '% OFF' : '45% OFF' }}
                        </div>
                    </div>

                    <!-- Subtitle -->
                    <p class="text-xs sm:text-sm text-rose-100/90 max-w-xl font-normal leading-relaxed line-clamp-2 sm:line-clamp-none">
                        Grab massive discounts on premium verified tech, fashion, and lifestyle gear. Prices drop every hour with guaranteed authenticity and express delivery.
                    </p>

                    <!-- Real-Time Chronograph Countdown -->
                    <div class="flex items-center space-x-2 sm:space-x-3 pt-1 flex-nowrap">
                        <div class="w-13 h-14 sm:w-16 sm:h-18 rounded-2xl bg-black/50 backdrop-blur-md text-white flex flex-col items-center justify-center shadow-lg border border-white/20 shrink-0">
                            <span class="text-lg sm:text-2xl font-black font-mono leading-none tracking-tight text-white" x-text="flashTimer.hours">{{ $flashInitialHours }}</span>
                            <span class="text-[8px] sm:text-[9px] font-bold text-amber-200/80 uppercase tracking-widest mt-0.5 sm:mt-1">HOURS</span>
                        </div>
                        <span class="text-lg sm:text-2xl font-black text-white/50 shrink-0">:</span>
                        <div class="w-13 h-14 sm:w-16 sm:h-18 rounded-2xl bg-black/50 backdrop-blur-md text-white flex flex-col items-center justify-center shadow-lg border border-white/20 shrink-0">
                            <span class="text-lg sm:text-2xl font-black font-mono leading-none tracking-tight text-white" x-text="flashTimer.minutes">{{ $flashInitialMinutes }}</span>
                            <span class="text-[8px] sm:text-[9px] font-bold text-amber-200/80 uppercase tracking-widest mt-0.5 sm:mt-1">MINUTES</span>
                        </div>
                        <span class="text-lg sm:text-2xl font-black text-white/50 shrink-0">:</span>
                        <div class="w-13 h-14 sm:w-16 sm:h-18 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-500 text-slate-950 flex flex-col items-center justify-center shadow-xl border border-amber-300 shrink-0">
                            <span class="text-lg sm:text-2xl font-black font-mono leading-none tracking-tight text-slate-950" x-text="flashTimer.seconds">{{ $flashInitialSeconds }}</span>
                            <span class="text-[8px] sm:text-[9px] font-black text-slate-900 uppercase tracking-widest mt-0.5 sm:mt-1">SECONDS</span>
                        </div>
                    </div>

                    <!-- Dual Action Buttons -->
                    <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 pt-2">
                        <a href="{{ route('flash-sales.index') }}" 
                           class="px-5 sm:px-7 py-3 sm:py-3.5 rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 font-black text-xs sm:text-sm shadow-xl shadow-black/25 hover:shadow-2xl hover:-translate-y-0.5 active:translate-y-0 transition-all flex items-center space-x-2">
                            <span>Shop Flash Deals</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="{{ route('categories.index') }}" 
                           class="px-4 sm:px-6 py-3 sm:py-3.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white font-bold text-xs sm:text-sm border border-white/30 hover:border-white/50 shadow-xs hover:-translate-y-0.5 transition-all">
                            View Categories
                        </a>
                    </div>

                </div>

                <!-- Right Column: Luxury Framed Merchant Showcase Card (Pops Against Gradient!) -->
                <div class="lg:col-span-5 flex justify-center lg:justify-end relative z-10 w-full">
                    @if($heroFlashProduct)
                    <a href="{{ route('products.show', $heroFlashProduct->slug) }}" 
                       class="group/card block w-full max-w-sm sm:max-w-md mx-auto rounded-3xl bg-white p-3.5 sm:p-5 border border-white/80 shadow-2xl shadow-black/35 hover:shadow-black/50 hover:-translate-y-1 transition-all duration-300 text-slate-900">
                        
                        <!-- Product Viewport Stage -->
                        <div class="relative w-full h-44 sm:h-56 rounded-2xl bg-gradient-to-b from-slate-50 to-slate-100/80 border border-slate-100 flex items-center justify-center p-3 overflow-hidden">
                            <!-- Discount Badge -->
                            <span class="absolute top-2.5 left-2.5 px-3 py-1 rounded-lg bg-red-600 text-white font-black text-xs shadow-md tracking-wide z-10">
                                -{{ $heroFlashProduct->discount_percent ? $heroFlashProduct->discount_percent . '%' : '35%' }} OFF
                            </span>
                            <!-- Verified Tag -->
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-md bg-white/95 backdrop-blur-xs text-slate-700 font-bold text-[10px] border border-slate-200 shadow-2xs z-10">
                                 Verified Deal
                            </span>

                            <img src="{{ $heroFlashProduct->image_url ?? ($heroFlashProduct->image ? asset('storage/' . $heroFlashProduct->image) : 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&q=80') }}" 
                                 alt="{{ $heroFlashProduct->title }}" 
                                 class="max-h-full max-w-full object-contain group-hover/card:scale-105 transition-transform duration-500 drop-shadow-sm">
                        </div>

                        <!-- Product Information Strip -->
                        <div class="pt-3.5 space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                    {{ $heroFlashProduct->category->name ?? 'Special Pick' }}
                                </span>
                                <div class="flex items-center text-amber-500 font-bold text-xs">
                                    <span>★</span>
                                    <span class="ml-1 text-slate-700">{{ number_format($heroFlashProduct->rating ?? 4.8, 1) }}</span>
                                </div>
                            </div>

                            <h3 class="text-sm sm:text-base font-bold text-slate-900 line-clamp-1 group-hover/card:text-red-600 transition-colors">
                                {{ $heroFlashProduct->title }}
                            </h3>

                            <div class="flex items-baseline justify-between pt-1.5 border-t border-slate-100">
                                <div>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider block">Flash Price</span>
                                    <span class="text-lg sm:text-xl font-black text-slate-900 leading-none">
                                        ৳{{ number_format($heroFlashProduct->group_price) }}
                                    </span>
                                </div>
                                @if($heroFlashProduct->price > $heroFlashProduct->group_price)
                                <div class="text-right">
                                    <span class="text-[10px] font-semibold text-slate-400 block line-through">
                                        ৳{{ number_format($heroFlashProduct->price) }}
                                    </span>
                                    <span class="text-xs font-bold text-emerald-600">
                                        Save ৳{{ number_format($heroFlashProduct->price - $heroFlashProduct->group_price) }}
                                    </span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </a>
                    @endif
                </div>

            </div>

            <!-- ================= SLIDE 2: HOT DEALS (Deep Heritage Bronze & Warm Amber Gradient) ================= -->
            <div class="w-full flex-shrink-0 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-10 p-5 sm:p-8 lg:p-12 items-center min-h-[440px] sm:min-h-[460px] relative overflow-hidden text-white"
                 style="background: linear-gradient(135deg, #1f1105 0%, #592507 30%, #78350f 70%, #351402 100%);">
                
                <!-- Luminous Ambient Light Glows -->
                <div class="absolute -right-20 -top-20 w-96 h-96 rounded-full bg-amber-500/25 blur-3xl pointer-events-none"></div>
                <div class="absolute left-1/3 top-1/2 -translate-y-1/2 w-80 h-80 rounded-full bg-orange-500/15 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-20 -bottom-20 w-96 h-96 rounded-full bg-amber-600/30 blur-3xl pointer-events-none"></div>
                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[580px] h-[580px] rounded-full border border-white/5 pointer-events-none"></div>

                <!-- Left Column: Hot Deals Proposition -->
                <div class="lg:col-span-7 space-y-3.5 sm:space-y-5 relative z-10">
                    
                    <!-- Pill Tag -->
                    <div class="inline-flex items-center space-x-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-amber-300 text-[11px] sm:text-xs font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                        <span class="w-2 h-2 rounded-full bg-amber-400 -ml-3"></span>
                        <span>🔥 RUSH HOUR HOT DEALS</span>
                    </div>

                    <!-- Bold Headline & High-Contrast Discount -->
                    <div>
                        <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-none drop-shadow-sm">
                            HOT DEALS
                        </h2>
                        <div class="text-2xl sm:text-4xl lg:text-5xl font-black text-amber-300 tracking-tight leading-tight mt-1 sm:mt-1.5 drop-shadow-sm">
                            TEAM UP & SAVE UP TO {{ $heroHotProduct && $heroHotProduct->discount_percent ? $heroHotProduct->discount_percent . '%' : '40%' }}
                        </div>
                    </div>

                    <!-- Subtitle -->
                    <p class="text-xs sm:text-sm text-amber-100/90 max-w-xl font-normal leading-relaxed line-clamp-2 sm:line-clamp-none">
                        High-demand group pools filling fast! Lock in tier-discounted wholesale prices by joining active teams before the time slots expire.
                    </p>

                    <!-- Real-Time Chronograph Countdown -->
                    <div class="flex items-center space-x-2 sm:space-x-3 pt-1 flex-nowrap">
                        <div class="w-13 h-14 sm:w-16 sm:h-18 rounded-2xl bg-black/50 backdrop-blur-md text-white flex flex-col items-center justify-center shadow-lg border border-white/20 shrink-0">
                            <span class="text-lg sm:text-2xl font-black font-mono leading-none tracking-tight text-white" x-text="hotTimer.hours">{{ $hotInitialHours }}</span>
                            <span class="text-[8px] sm:text-[9px] font-bold text-amber-200/80 uppercase tracking-widest mt-0.5 sm:mt-1">HOURS</span>
                        </div>
                        <span class="text-lg sm:text-2xl font-black text-white/50 shrink-0">:</span>
                        <div class="w-13 h-14 sm:w-16 sm:h-18 rounded-2xl bg-black/50 backdrop-blur-md text-white flex flex-col items-center justify-center shadow-lg border border-white/20 shrink-0">
                            <span class="text-lg sm:text-2xl font-black font-mono leading-none tracking-tight text-white" x-text="hotTimer.minutes">{{ $hotInitialMinutes }}</span>
                            <span class="text-[8px] sm:text-[9px] font-bold text-amber-200/80 uppercase tracking-widest mt-0.5 sm:mt-1">MINUTES</span>
                        </div>
                        <span class="text-lg sm:text-2xl font-black text-white/50 shrink-0">:</span>
                        <div class="w-13 h-14 sm:w-16 sm:h-18 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-500 text-slate-950 flex flex-col items-center justify-center shadow-xl border border-amber-300 shrink-0">
                            <span class="text-lg sm:text-2xl font-black font-mono leading-none tracking-tight text-slate-950" x-text="hotTimer.seconds">{{ $hotInitialSeconds }}</span>
                            <span class="text-[8px] sm:text-[9px] font-black text-slate-900 uppercase tracking-widest mt-0.5 sm:mt-1">SECONDS</span>
                        </div>
                    </div>

                    <!-- Dual Action Buttons -->
                    <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 pt-2">
                        <a href="{{ route('hot-deals.index') }}" 
                           class="px-5 sm:px-7 py-3 sm:py-3.5 rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 font-black text-xs sm:text-sm shadow-xl shadow-black/25 hover:shadow-2xl hover:-translate-y-0.5 active:translate-y-0 transition-all flex items-center space-x-2">
                            <span>Explore Hot Deals</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="{{ $heroHotSession ? route('products.show', ['product' => $heroHotProduct->slug, 'join' => $heroHotSession->group_code]) : '#urgent-pools' }}" 
                           class="px-4 sm:px-6 py-3 sm:py-3.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white font-bold text-xs sm:text-sm border border-white/30 hover:border-white/50 shadow-xs hover:-translate-y-0.5 transition-all">
                            Join Active Pool
                        </a>
                    </div>

                </div>

                <!-- Right Column: Luxury Framed Merchant Showcase Card -->
                <div class="lg:col-span-5 flex justify-center lg:justify-end relative z-10 w-full">
                    @if($heroHotProduct)
                    <a href="{{ route('products.show', $heroHotProduct->slug) }}" 
                       class="group/card block w-full max-w-sm sm:max-w-md mx-auto rounded-3xl bg-white p-3.5 sm:p-5 border border-white/80 shadow-2xl shadow-black/35 hover:shadow-black/50 hover:-translate-y-1 transition-all duration-300 text-slate-900">
                        
                        <!-- Product Viewport Stage -->
                        <div class="relative w-full h-44 sm:h-56 rounded-2xl bg-gradient-to-b from-slate-50 to-slate-100/80 border border-slate-100 flex items-center justify-center p-3 overflow-hidden">
                            <!-- Hot Pick Badge -->
                            <span class="absolute top-2.5 left-2.5 px-3 py-1 rounded-lg bg-amber-600 text-white font-black text-xs shadow-md tracking-wide z-10">
                                🔥 HOT PICK
                            </span>
                            <!-- Stock Alert -->
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-md bg-white/95 backdrop-blur-xs text-amber-700 font-bold text-[10px] border border-amber-200 shadow-2xs z-10">
                                Almost Full
                            </span>

                            <img src="{{ $heroHotProduct->image_url ?? ($heroHotProduct->image ? asset('storage/' . $heroHotProduct->image) : 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80') }}" 
                                 alt="{{ $heroHotProduct->title }}" 
                                 class="max-h-full max-w-full object-contain group-hover/card:scale-105 transition-transform duration-500 drop-shadow-sm">
                        </div>

                        <!-- Product Information Strip -->
                        <div class="pt-3.5 space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                    {{ $heroHotProduct->category->name ?? 'Rush Deal' }}
                                </span>
                                <div class="flex items-center text-amber-500 font-bold text-xs">
                                    <span>★</span>
                                    <span class="ml-1 text-slate-700">{{ number_format($heroHotProduct->rating ?? 4.9, 1) }}</span>
                                </div>
                            </div>

                            <h3 class="text-sm sm:text-base font-bold text-slate-900 line-clamp-1 group-hover/card:text-amber-700 transition-colors">
                                {{ $heroHotProduct->title }}
                            </h3>

                            <div class="flex items-baseline justify-between pt-1.5 border-t border-slate-100">
                                <div>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider block">Hot Deal Price</span>
                                    <span class="text-lg sm:text-xl font-black text-slate-900 leading-none">
                                        ৳{{ number_format($heroHotProduct->group_price) }}
                                    </span>
                                </div>
                                @if($heroHotProduct->price > $heroHotProduct->group_price)
                                <div class="text-right">
                                    <span class="text-[10px] font-semibold text-slate-400 block line-through">
                                        ৳{{ number_format($heroHotProduct->price) }}
                                    </span>
                                    <span class="text-xs font-bold text-emerald-600">
                                        Save ৳{{ number_format($heroHotProduct->price - $heroHotProduct->group_price) }}
                                    </span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </a>
                    @endif
                </div>

            </div>

            <!-- ================= SLIDE 3: SOCIAL COMMERCE (Deep Royal Emerald & Cartiva Green Gradient) ================= -->
            <div class="w-full flex-shrink-0 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-10 p-5 sm:p-8 lg:p-12 items-center min-h-[440px] sm:min-h-[460px] relative overflow-hidden text-white"
                 style="background: linear-gradient(135deg, #02241b 0%, #064e3b 30%, #0f5132 70%, #032b1f 100%);">
                
                <!-- Luminous Ambient Light Glows -->
                <div class="absolute -right-20 -top-20 w-96 h-96 rounded-full bg-emerald-500/25 blur-3xl pointer-events-none"></div>
                <div class="absolute left-1/3 top-1/2 -translate-y-1/2 w-80 h-80 rounded-full bg-green-500/15 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-20 -bottom-20 w-96 h-96 rounded-full bg-teal-600/30 blur-3xl pointer-events-none"></div>
                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[580px] h-[580px] rounded-full border border-white/5 pointer-events-none"></div>

                <!-- Left Column: Core Value Proposition -->
                <div class="lg:col-span-7 space-y-3.5 sm:space-y-5 relative z-10">
                    
                    <!-- Pill Tag -->
                    <div class="inline-flex items-center space-x-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-emerald-300 text-[11px] sm:text-xs font-bold uppercase tracking-wider shadow-sm">
                        <span>👥 CARTIVA SOCIAL COMMERCE</span>
                    </div>

                    <!-- Bold Headline & Slogan -->
                    <div>
                        <h2 class="text-xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                            "একা কিনলে সাধারণ দাম,
                        </h2>
                        <div class="text-2xl sm:text-4xl lg:text-5xl font-black text-emerald-300 tracking-tight leading-tight mt-1 sm:mt-1.5 drop-shadow-sm">
                            দল বাঁধলে পাইকারি দাম!"
                        </div>
                    </div>

                    <!-- Subtitle -->
                    <p class="text-xs sm:text-sm text-emerald-100/90 max-w-xl font-normal leading-relaxed line-clamp-2 sm:line-clamp-none">
                        অনলাইনে খুচরা মূল্যে অতিরিক্ত টাকা দেওয়ার দিন শেষ! বন্ধুদের সাথে বা সহ-ক্রেতাদের সাথে দল গঠন করে সরাসরি পাইকারি দামে পণ্য অর্ডার করুন। সময় শেষ হলে সফট কোটায় অটো ডেলিভারি অথবা ১০০% রিফান্ড গ্যারান্টি।
                    </p>

                    <!-- Trust Stats Row in Glass Cards -->
                    <div class="grid grid-cols-3 gap-2 sm:gap-2.5 pt-1 max-w-md">
                        <div class="p-2.5 sm:p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 shadow-sm text-center sm:text-left">
                            <span class="text-emerald-200/80 block text-[8px] sm:text-[9px] uppercase font-bold tracking-wider">মোট সাশ্রয়</span>
                            <span class="text-xs sm:text-sm font-black text-emerald-300">৳{{ number_format($stats['total_saved'] ?? 2850000) }}+</span>
                        </div>
                        <div class="p-2.5 sm:p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 shadow-sm text-center sm:text-left">
                            <span class="text-emerald-200/80 block text-[8px] sm:text-[9px] uppercase font-bold tracking-wider">সফল ডিল</span>
                            <span class="text-xs sm:text-sm font-black text-white">{{ number_format($stats['completed_groups'] ?? 1450) }}+</span>
                        </div>
                        <div class="p-2.5 sm:p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 shadow-sm text-center sm:text-left">
                            <span class="text-emerald-200/80 block text-[8px] sm:text-[9px] uppercase font-bold tracking-wider">নিরাপত্তা</span>
                            <span class="text-xs sm:text-sm font-black text-emerald-300">১০০% রিফান্ড</span>
                        </div>
                    </div>

                    <!-- Dual Action Buttons -->
                    <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 pt-2">
                        <a href="{{ route('group-pools.index') }}" 
                           class="px-5 sm:px-7 py-3 sm:py-3.5 rounded-xl bg-[#53a318] hover:bg-[#468c13] text-white font-black text-xs sm:text-sm shadow-xl shadow-green-950/30 hover:shadow-2xl hover:-translate-y-0.5 active:translate-y-0 transition-all flex items-center space-x-2">
                            <span>Join Active Pool Now</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="#active-deals" 
                           class="px-4 sm:px-6 py-3 sm:py-3.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white font-bold text-xs sm:text-sm border border-white/30 hover:border-white/50 shadow-xs hover:-translate-y-0.5 transition-all">
                            Explore Deals &rarr;
                        </a>
                    </div>

                </div>

                <!-- Right Column: Luxury Framed Merchant Showcase Card -->
                <div class="lg:col-span-5 flex justify-center lg:justify-end relative z-10 w-full">
                    @if($heroGroupProduct)
                    <a href="{{ route('products.show', $heroGroupProduct->slug) }}" 
                       class="group/card block w-full max-w-sm sm:max-w-md mx-auto rounded-3xl bg-white p-3.5 sm:p-5 border border-white/80 shadow-2xl shadow-black/35 hover:shadow-black/50 hover:-translate-y-1 transition-all duration-300 text-slate-900">
                        
                        <!-- Product Viewport Stage -->
                        <div class="relative w-full h-44 sm:h-56 rounded-2xl bg-gradient-to-b from-slate-50 to-slate-100/80 border border-slate-100 flex items-center justify-center p-3 overflow-hidden">
                            <!-- Team Buy Badge -->
                            <span class="absolute top-2.5 left-2.5 px-3 py-1 rounded-lg bg-[#53a318] text-white font-black text-xs shadow-md tracking-wide z-10">
                                👥 TEAM BUY
                            </span>
                            <!-- Save Tag -->
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-md bg-white/95 backdrop-blur-xs text-emerald-800 font-bold text-[10px] border border-emerald-200 shadow-2xs z-10">
                                Save {{ $heroGroupProduct->discount_percent ? $heroGroupProduct->discount_percent . '%' : '30%' }}
                            </span>

                            <img src="{{ $heroGroupProduct->image_url ?? ($heroGroupProduct->image ? asset('storage/' . $heroGroupProduct->image) : 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80') }}" 
                                 alt="{{ $heroGroupProduct->title }}" 
                                 class="max-h-full max-w-full object-contain group-hover/card:scale-105 transition-transform duration-500 drop-shadow-sm">
                        </div>

                        <!-- Product Information Strip -->
                        <div class="pt-3.5 space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                    {{ $heroGroupProduct->category->name ?? 'Group Buy' }}
                                </span>
                                <div class="flex items-center text-amber-500 font-bold text-xs">
                                    <span>★</span>
                                    <span class="ml-1 text-slate-700">{{ number_format($heroGroupProduct->rating ?? 4.8, 1) }}</span>
                                </div>
                            </div>

                            <h3 class="text-sm sm:text-base font-bold text-slate-900 line-clamp-1 group-hover/card:text-[#53a318] transition-colors">
                                {{ $heroGroupProduct->title }}
                            </h3>

                            <div class="flex items-baseline justify-between pt-1.5 border-t border-slate-100">
                                <div>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider block">Wholesale Pool Price</span>
                                    <span class="text-lg sm:text-xl font-black text-[#53a318] leading-none">
                                        ৳{{ number_format($heroGroupProduct->group_price) }}
                                    </span>
                                </div>
                                @if($heroGroupProduct->price > $heroGroupProduct->group_price)
                                <div class="text-right">
                                    <span class="text-[10px] font-semibold text-slate-400 block line-through">
                                        ৳{{ number_format($heroGroupProduct->price) }}
                                    </span>
                                    <span class="text-xs font-bold text-emerald-600">
                                        Save ৳{{ number_format($heroGroupProduct->price - $heroGroupProduct->group_price) }}
                                    </span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </a>
                    @endif
                </div>

            </div>

        </div>

        <!-- Left Navigation Arrow (Glassmorphism, Hidden on small mobile screens to prevent overlay clutter) -->
        <button @click="prev()" 
                aria-label="Previous Slide" 
                class="hidden sm:flex absolute left-3.5 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/40 hover:bg-black/60 backdrop-blur-md border border-white/25 text-white shadow-xl items-center justify-center transition-all z-20 hover:scale-110 active:scale-95 focus:outline-hidden opacity-0 group-hover:opacity-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
        </button>

        <!-- Right Navigation Arrow (Glassmorphism, Hidden on small mobile screens) -->
        <button @click="next()" 
                aria-label="Next Slide" 
                class="hidden sm:flex absolute right-3.5 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/40 hover:bg-black/60 backdrop-blur-md border border-white/25 text-white shadow-xl items-center justify-center transition-all z-20 hover:scale-110 active:scale-95 focus:outline-hidden opacity-0 group-hover:opacity-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
        </button>

        <!-- Bottom Dot Indicators -->
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center space-x-2 z-20">
            <button @click="goTo(0)" 
                    class="h-2 rounded-full transition-all duration-300 shadow-sm cursor-pointer"
                    :class="activeSlide === 0 ? 'w-8 bg-amber-400' : 'w-2.5 bg-white/40 hover:bg-white/70'"></button>
            <button @click="goTo(1)" 
                    class="h-2 rounded-full transition-all duration-300 shadow-sm cursor-pointer"
                    :class="activeSlide === 1 ? 'w-8 bg-amber-400' : 'w-2.5 bg-white/40 hover:bg-white/70'"></button>
            <button @click="goTo(2)" 
                    class="h-2 rounded-full transition-all duration-300 shadow-sm cursor-pointer"
                    :class="activeSlide === 2 ? 'w-8 bg-amber-400' : 'w-2.5 bg-white/40 hover:bg-white/70'"></button>
        </div>
    </section>


