    <!-- ========================================================
         2.6 FLASH SALES (RIGHT-TO-LEFT ANIMATED TRANSITION CAROUSEL)
         Matching Hot Deals Box Size & Smooth Auto-Slide
         ======================================================== -->
    @if(isset($flashDeals) && $flashDeals->count() > 0)
    <section id="flash-sales" class="space-y-4" x-data="flashSalesSlider()" x-init="init()">
        
        <!-- Header Row -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/80 pb-3">
            <div class="flex items-center space-x-3">
                <span class="relative flex items-center justify-center w-10 h-10 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white shadow-md shadow-amber-500/25">
                    <span class="text-xl">⚡</span>
                    <span class="absolute -top-1 -right-1 w-3 h-3 rounded-full bg-amber-400 border-2 border-white animate-ping"></span>
                </span>
                <div>
                    <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight flex items-center gap-1.5">
                        <span>Flash Sales - ধামাকা ফ্ল্যাশ ডিলস</span>
                    </h2>
                </div>
            </div>

            <!-- Controls: See All Link & Left/Right Navigation Arrows -->
            <div class="flex items-center space-x-2 shrink-0">
                <!-- See All Flash Sales Link (Goes to Flash Sales Page) -->
                <a href="{{ route('flash-sales.index') }}" 
                   class="inline-flex items-center space-x-1.5 text-xs font-bold text-[#53a318] hover:text-[#418212] px-3.5 py-2 rounded-xl border border-slate-200 hover:border-[#53a318] bg-white transition-all shadow-2xs group">
                    <span>See all</span>
                    <svg class="w-3.5 h-3.5 text-[#53a318] group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>

                <!-- Left / Right Manual Navigation Arrows -->
                <div class="flex items-center space-x-1">
                    <button type="button" @click="scrollPrev()" aria-label="Previous Flash Deal" 
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 hover:text-[#53a318] hover:border-[#53a318] flex items-center justify-center shadow-2xs transition-all active:scale-90 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button type="button" @click="scrollNext()" aria-label="Next Flash Deal" 
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 hover:text-[#53a318] hover:border-[#53a318] flex items-center justify-center shadow-2xs transition-all active:scale-90 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Horizontal Animated Transition Track (Matching Hot Deals Exact Box Size) -->
        <div x-ref="flashSlider" 
             @mouseenter="isHovered = true" 
             @mouseleave="isHovered = false"
             class="flex items-stretch gap-4 sm:gap-5 overflow-x-auto no-scrollbar scroll-smooth pb-3 pt-1 -mx-4 px-4 sm:mx-0 sm:px-0 select-none">
            @foreach($flashDeals as $product)
                @php
                    $discountPct = round((($product->single_price - $product->group_price) / max(1, $product->single_price)) * 100);
                    $saveAmount = $product->single_price - $product->group_price;
                    $rawCat = $product->category->name ?? 'General';
                    $cleanCat = preg_match('/\((.*?)\)/', $rawCat, $m) ? $m[1] : $rawCat;
                    $activeSession = $product->activeGroupSessions->first();
                @endphp
                <div class="flash-deal-card flex-none bg-white rounded-2xl border border-slate-200/90 shadow-2xs hover:shadow-lg hover:border-[#53a318] hover:-translate-y-1 transition-all duration-300 p-3.5 flex flex-col justify-between relative group overflow-hidden"
                     style="width: 265px; min-width: 265px; max-width: 265px;">
                    
                    <div class="space-y-2.5 relative z-10">
                        <!-- Top Pill & Stock Indicator -->
                        <div class="flex items-center justify-between gap-1.5">
                            <span class="px-2 py-0.5 rounded-lg bg-amber-500 text-white text-[10px] font-black flex items-center space-x-1 shadow-2xs">
                                <span>⚡ Flash Deal</span>
                            </span>

                            <span class="inline-flex items-center space-x-1 font-mono text-[10px] font-black text-amber-700 bg-amber-50 px-2 py-0.5 rounded-lg border border-amber-200/80">
                                <span>{{ $product->stock ?? 12 }} pcs left</span>
                            </span>
                        </div>

                        <!-- Product Thumbnail with Fixed Compact Height -->
                        <a href="{{ route('products.show', $product->slug) }}" class="block relative w-full h-36 rounded-xl overflow-hidden bg-slate-100 group/img shadow-inner">
                            <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="w-full h-full object-cover group-hover/img:scale-105 transition-transform duration-300">
                            
                            <!-- Discount Badge -->
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded-lg text-[9px] font-black bg-rose-600 text-white shadow-2xs tracking-tight">
                                -{{ $discountPct }}%
                            </span>

                            @if($activeSession)
                                <!-- Room Code Pill -->
                                <span class="absolute bottom-2 right-2 px-1.5 py-0.5 rounded text-[8px] font-mono font-bold bg-slate-950/80 text-emerald-300 backdrop-blur-xs">
                                    {{ $activeSession->group_code }}
                                </span>
                            @endif
                        </a>

                        <!-- Product Title & Category -->
                        <div class="space-y-0.5">
                            <span class="text-[9px] font-bold uppercase tracking-wider text-[#53a318] block truncate">
                                {{ $cleanCat }}
                            </span>

                            <h3 class="text-xs font-bold text-slate-900 line-clamp-2 leading-snug group-hover:text-[#53a318] transition-colors min-h-[2rem]">
                                <a href="{{ route('products.show', $product->slug) }}">
                                    {{ $product->title }}
                                </a>
                            </h3>
                            
                            <!-- Pricing & Savings Comparison -->
                            <div class="pt-1 flex items-baseline justify-between flex-wrap gap-1">
                                <div class="flex items-baseline space-x-1.5">
                                    <span class="text-base font-black text-[#53a318]">৳{{ number_format($product->group_price) }}</span>
                                    <span class="text-[11px] text-slate-400 line-through">৳{{ number_format($product->single_price) }}</span>
                                </div>
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-black bg-emerald-50 text-[#53a318] border border-emerald-200/80">
                                    সাশ্রয় ৳{{ number_format($saveAmount) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center gap-2">
                        <a href="{{ route('products.show', $product->slug) }}" 
                           class="flex-1 py-2 px-3 rounded-xl bg-[#53a318] hover:bg-[#468c13] text-white font-bold text-xs text-center transition-all shadow-xs flex items-center justify-center space-x-1 active:scale-95">
                            <span>Join Deal</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <button type="button" 
                                @click="window.addToCart({ id: {{ $product->id }}, title: '{{ addslashes($product->title) }}', price: {{ $product->group_price }}, image: '{{ $product->image_url }}', slug: '{{ $product->slug }}' })" 
                                title="কার্টে যোগ করুন (Add to Cart)"
                                class="w-9 h-9 shrink-0 rounded-xl bg-slate-100 hover:bg-[#53a318] text-slate-700 hover:text-white transition-colors flex items-center justify-center cursor-pointer border border-slate-200/80">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </button>
                    </div>

                </div>
            @endforeach
        </div>
    </section>
    @endif



