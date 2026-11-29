    <!-- ========================================================
         2.5 TOP CATEGORIES STRIP (ORIGINAL SOCIAL COMMERCE NAVIGATION)
         ======================================================== -->
    @php
        $currentCat = request('category');
        $topNavCategories = [
            [
                'name' => 'Laptops & PC',
                'slug' => 'computers-accessories',
                'bg' => 'bg-emerald-50 group-hover:bg-emerald-100',
                'border' => 'border-emerald-200/70',
                'svg' => '<svg class="w-7 h-7 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2" fill="#10b981" fill-opacity="0.15"/><path d="M2 20h20"/><path d="M10 16h4"/></svg>'
            ],
            [
                'name' => 'Audio & Sound',
                'slug' => 'smart-tech-audio',
                'bg' => 'bg-cyan-50 group-hover:bg-cyan-100',
                'border' => 'border-cyan-200/70',
                'svg' => '<svg class="w-7 h-7 text-cyan-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3" fill="#06b6d4" fill-opacity="0.15"/></svg>'
            ],
            [
                'name' => 'Mobiles & Tabs',
                'slug' => 'mobile-accessories',
                'bg' => 'bg-blue-50 group-hover:bg-blue-100',
                'border' => 'border-blue-200/70',
                'svg' => '<svg class="w-7 h-7 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="3" fill="#3b82f6" fill-opacity="0.15"/><path d="M12 18h.01"/><path d="M10 5h4"/></svg>'
            ],
            [
                'name' => 'Smartwatches',
                'slug' => 'wearables-watches',
                'bg' => 'bg-purple-50 group-hover:bg-purple-100',
                'border' => 'border-purple-200/70',
                'svg' => '<svg class="w-7 h-7 text-purple-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="6" width="14" height="12" rx="3" fill="#a855f7" fill-opacity="0.15"/><path d="M9 2h6l-.8 4H9.8L9 2z"/><path d="M9 22h6l-.8-4H9.8L9 22z"/><circle cx="12" cy="12" r="2"/></svg>'
            ],
            [
                'name' => 'Gaming Gear',
                'slug' => 'computing-gaming',
                'bg' => 'bg-rose-50 group-hover:bg-rose-100',
                'border' => 'border-rose-200/70',
                'svg' => '<svg class="w-7 h-7 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="4" fill="#f43f5e" fill-opacity="0.15"/><path d="M6 12h4m-2-2v4"/><circle cx="15" cy="11" r="1" fill="currentColor"/><circle cx="17" cy="13" r="1" fill="currentColor"/></svg>'
            ],
            [
                'name' => 'Winter Apparel',
                'slug' => 'winter-specials',
                'bg' => 'bg-amber-50 group-hover:bg-amber-100',
                'border' => 'border-amber-200/70',
                'svg' => '<svg class="w-7 h-7 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.5a2 2 0 0 0 1.98 1.67H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10.86h1.16a2 2 0 0 0 1.98-1.67l.58-3.5a2 2 0 0 0-1.34-2.23z" fill="#f59e0b" fill-opacity="0.15"/><path d="M12 6v6"/></svg>'
            ],
            [
                'name' => 'Kitchen Gear',
                'slug' => 'kitchen-appliances',
                'bg' => 'bg-orange-50 group-hover:bg-orange-100',
                'border' => 'border-orange-200/70',
                'svg' => '<svg class="w-7 h-7 text-orange-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2v6a4 4 0 0 0 8 0V2"/><path d="M10 12v10"/><path d="M18 2v20" fill="#f97316" fill-opacity="0.15"/></svg>'
            ],
            [
                'name' => 'Home & Living',
                'slug' => 'home-living',
                'bg' => 'bg-indigo-50 group-hover:bg-indigo-100',
                'border' => 'border-indigo-200/70',
                'svg' => '<svg class="w-7 h-7 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" fill="#6366f1" fill-opacity="0.15"/><path d="M9 22V12h6v10"/></svg>'
            ],
            [
                'name' => 'Grocery & Food',
                'slug' => 'dry-food-fmcg',
                'bg' => 'bg-green-50 group-hover:bg-green-100',
                'border' => 'border-green-200/70',
                'svg' => '<svg class="w-7 h-7 text-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" fill="#22c55e" fill-opacity="0.15"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>'
            ],
            [
                'name' => 'Bags & Travel',
                'slug' => 'fashion-bags',
                'bg' => 'bg-teal-50 group-hover:bg-teal-100',
                'border' => 'border-teal-200/70',
                'svg' => '<svg class="w-7 h-7 text-teal-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="6" width="16" height="15" rx="3" fill="#14b8a6" fill-opacity="0.15"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M4 11h16"/></svg>'
            ],
        ];
    @endphp
    <section class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-4 sm:p-5 space-y-4" x-data="categoriesSlider()" x-init="init()">
        
        <!-- Header Row -->
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div class="flex items-center space-x-2.5">
                <span class="w-2.5 h-5 rounded-full bg-[#53a318]"></span>
                <h2 class="text-sm sm:text-base font-black text-slate-900 tracking-tight flex items-center gap-1.5">
                    <span>Top Categories</span>
                </h2>
                @if($currentCat)
                    <div class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-[#53a318] text-[11px] font-bold">
                        <span>Active: {{ ucwords(str_replace('-', ' ', $currentCat)) }}</span>
                        <a href="{{ route('home') }}" class="hover:text-emerald-950 font-black ml-0.5" title="Clear category filter">&times;</a>
                    </div>
                @endif
            </div>
            
            <div class="flex items-center space-x-2 shrink-0">
                @if($currentCat)
                    <a href="{{ route('home') }}" class="font-bold text-slate-500 hover:text-rose-600 transition-colors text-xs mr-1">
                        ✕ Clear Filter
                    </a>
                @endif
                <!-- See all categories -> goes to categories page -->
                <a href="{{ route('categories.index') }}" class="inline-flex items-center space-x-1.5 text-xs font-bold text-[#53a318] hover:text-[#418212] px-3.5 py-2 rounded-xl border border-slate-200 hover:border-[#53a318] bg-white transition-all shadow-2xs group">
                    <span>See all</span>
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>

                <!-- Left / Right Manual Navigation Arrows -->
                <div class="flex items-center space-x-1">
                    <button type="button" @click="scrollPrev()" aria-label="Previous Category" 
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 hover:text-[#53a318] hover:border-[#53a318] flex items-center justify-center shadow-2xs transition-all active:scale-90 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button type="button" @click="scrollNext()" aria-label="Next Category" 
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 hover:text-[#53a318] hover:border-[#53a318] flex items-center justify-center shadow-2xs transition-all active:scale-90 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Horizontal Animated Transition Track -->
        <div x-ref="catSlider" 
             @mouseenter="isHovered = true" 
             @mouseleave="isHovered = false"
             class="flex items-stretch gap-3 overflow-x-auto no-scrollbar scroll-smooth pb-2 pt-1 -mx-4 px-4 sm:mx-0 sm:px-0 select-none">
            @foreach($topNavCategories as $item)
                @php
                    $isItemActive = ($currentCat === $item['slug']) 
                        || ($item['slug'] === 'smart-tech-audio' && $currentCat === 'tech-accessories')
                        || ($item['slug'] === 'home-living' && $currentCat === 'home-lifestyle');
                @endphp
                <a href="{{ route('category.show', $item['slug']) }}" 
                   class="category-slider-card flex-none flex flex-col items-center justify-center p-3 rounded-2xl {{ $isItemActive ? 'bg-emerald-50/70 border-2 border-[#53a318] ring-2 ring-[#53a318]/20 shadow-sm' : 'bg-white hover:bg-slate-50/80 border border-slate-200/80 hover:border-[#53a318]' }} shadow-2xs hover:shadow-md hover:-translate-y-1 transition-all duration-200 group text-center cursor-pointer relative"
                   style="width: 140px; min-width: 140px; max-width: 140px;">
                    
                    @if($isItemActive)
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-[#53a318]"></span>
                    @endif

                    <!-- Big Icon Box -->
                    <div class="w-13 h-13 sm:w-14 sm:h-14 rounded-2xl {{ $item['bg'] }} border {{ $item['border'] }} flex items-center justify-center transition-all group-hover:scale-110 shadow-2xs">
                        {!! $item['svg'] !!}
                    </div>
                    
                    <!-- English Title -->
                    <span class="text-[11px] sm:text-xs font-bold {{ $isItemActive ? 'text-[#53a318]' : 'text-slate-800' }} group-hover:text-[#53a318] transition-colors mt-2 text-center leading-tight truncate w-full px-1">
                        {{ $item['name'] }}
                    </span>
                </a>
            @endforeach
        </div>

    </section>


