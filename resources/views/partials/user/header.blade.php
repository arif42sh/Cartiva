    <header class="sticky top-0 z-40 bg-white border-b border-gray-200/90 shadow-xs"
            @cart-toast.window="
                toastMessage = '🛍️ ' + ($event.detail?.title || 'পণ্য') + ' কার্টে যোগ করা হয়েছে!';
                showCartToast = true;
                if (toastTimer) clearTimeout(toastTimer);
                toastTimer = setTimeout(() => showCartToast = false, 3500);
            "
            x-data="{ 
                searchOpen: false, 
                searchQuery: '{{ request('q') }}',
                categoriesDropdownOpen: false,
                notifCount: 2,
                wishlistItems: JSON.parse(localStorage.getItem('cartiva_wishlist') || JSON.stringify([
                    { id: 1, title: 'Premium Fleece Winter Hoodie', group_price: 750, original_price: 1000, code: 'GRP-HOODIE05' },
                    { id: 2, title: 'SoundCore ANC Headphones', group_price: 3150, original_price: 4500, code: 'GRP-SOUND99' }
                ])),
                get wishlistCount() {
                    return this.wishlistItems.length;
                },
                removeFromWishlist(id) {
                    this.wishlistItems = this.wishlistItems.filter(i => i.id != id);
                    localStorage.setItem('cartiva_wishlist', JSON.stringify(this.wishlistItems));
                },
                cartItems: window.CartivaCart ? window.CartivaCart.getCart() : JSON.parse(localStorage.getItem('cartiva_cart') || '[]'),
                get cartCount() {
                    return this.cartItems.reduce((acc, i) => acc + (parseInt(i.quantity) || 1), 0);
                },
                get cartTotal() {
                    return this.cartItems.reduce((acc, i) => acc + ((parseFloat(i.price) || 0) * (parseInt(i.quantity) || 1)), 0);
                },
                cartModalOpen: false,
                wishlistModalOpen: false,
                toastMessage: '',
                showCartToast: false,
                toastTimer: null,
                init() {
                    window.showGlobalCartToast = (title) => {
                        this.toastMessage = '🛍️ ' + title + ' কার্টে যোগ করা হয়েছে!';
                        this.showCartToast = true;
                        if (this.toastTimer) clearTimeout(this.toastTimer);
                        this.toastTimer = setTimeout(() => this.showCartToast = false, 3500);
                    };

                    window.addEventListener('storage', (e) => {
                        if (e.key === 'cartiva_cart') {
                            this.cartItems = window.CartivaCart.getCart();
                        }
                    });
                    window.addEventListener('cart-updated', (e) => {
                        this.cartItems = e.detail || (window.CartivaCart ? window.CartivaCart.getCart() : []);
                    });

                    window.addToWishlist = (item) => {
                        const exists = this.wishlistItems.find(i => i.id == item.id || (item.code && i.code == item.code));
                        if (!exists) {
                            this.wishlistItems.push({
                                id: item.id || Date.now(),
                                title: item.title,
                                group_price: item.group_price || item.price,
                                original_price: item.original_price || null,
                                code: item.code || ''
                            });
                            localStorage.setItem('cartiva_wishlist', JSON.stringify(this.wishlistItems));
                        }
                        this.toastMessage = '❤️ ' + item.title + ' উইশলিস্টে যোগ করা হয়েছে!';
                        this.showCartToast = true;
                        if (this.toastTimer) clearTimeout(this.toastTimer);
                        this.toastTimer = setTimeout(() => this.showCartToast = false, 3500);
                    };
                },
                removeFromCart(id) {
                    if (window.CartivaCart) {
                        this.cartItems = window.CartivaCart.removeItem(id);
                    }
                },
                updateQty(id, delta) {
                    if (window.CartivaCart) {
                        this.cartItems = window.CartivaCart.updateQuantity(id, delta);
                    }
                }
            }">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 xl:px-12">
            <div class="flex items-center justify-between h-16 sm:h-[72px] gap-2 sm:gap-4 relative">
                
                <!-- Brand Logo & Tagline (Left balanced flex) -->
                <div class="flex items-center justify-start flex-1 min-w-0">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2.5 sm:space-x-3.5 group shrink-0">
                        <img src="{{ asset('images/cartiva-logo.png') }}" 
                             alt="Cartiva" 
                             class="h-8 sm:h-9 md:h-10 lg:h-11 w-auto max-w-[150px] sm:max-w-[190px] md:max-w-[230px] object-contain transition-transform group-hover:scale-105 shrink-0">
                        <div class="hidden sm:flex flex-col justify-center border-l-2 border-slate-200/90 pl-3 leading-tight shrink-0">
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black bg-blue-50 text-blue-800 uppercase tracking-wider block w-max">
                                GROUP BUY
                            </span>
                            <span class="block text-[9px] font-black text-slate-400 tracking-wider uppercase mt-0.5">
                                Buy Together, Pay Less
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Smart Search Bar (Compact Width & Guaranteed Middle Position) -->
                <div class="hidden lg:flex items-center justify-center shrink-0 w-full max-w-[480px] xl:max-w-[520px] mx-auto relative px-2">
                    <form id="desktop-search-form" action="{{ route('home') }}" method="GET" class="w-full flex items-center bg-white border-2 border-[#53a318] rounded-full overflow-hidden shadow-xs hover:border-[#468c13] focus-within:ring-4 focus-within:ring-[#53a318]/20 transition-all">
                        
                        <!-- Left Field: What / Keyword / Group Code -->
                        <div class="flex-1 flex items-center pl-4 pr-2 py-2 relative min-w-0">
                            <svg class="w-4 h-4 text-slate-400 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <input type="text" name="q" x-model="searchQuery" 
                                   @focus="searchOpen = true"
                                   @click.outside="searchOpen = false"
                                   placeholder="Search products or Group Code (e.g. GRP-HOODIE05)..." 
                                   class="w-full text-xs text-slate-800 placeholder:text-slate-400 bg-transparent focus:outline-none font-semibold truncate">
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="bg-[#53a318] hover:bg-[#468c13] text-white px-4 xl:px-5 py-2.5 text-xs font-black transition-colors flex items-center space-x-1.5 shrink-0 rounded-r-full">
                            <span>Search Deals</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </form>

                    <!-- Search Suggestions / Autocomplete Dropdown -->
                    <div x-show="searchOpen" x-cloak 
                         class="absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-slate-100 p-4 z-50 divide-y divide-slate-100">
                        <div>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block mb-2">Trending Search Keywords</span>
                            <div class="flex flex-wrap gap-1.5">
                                <button type="button" @click="searchQuery = 'Winter Fleece Hoodie'; $nextTick(() => document.getElementById('desktop-search-form').submit())" 
                                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-green-50 hover:text-[#53a318] text-xs font-semibold text-slate-700 transition-colors">
                                    🧥 Winter Fleece Hoodie
                                </button>
                                <button type="button" @click="searchQuery = 'SoundCore Ultra ANC'; $nextTick(() => document.getElementById('desktop-search-form').submit())" 
                                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-green-50 hover:text-[#53a318] text-xs font-semibold text-slate-700 transition-colors">
                                    🎧 SoundCore ANC Headphones
                                </button>
                                <button type="button" @click="searchQuery = 'Mechanical Keyboard'; $nextTick(() => document.getElementById('desktop-search-form').submit())" 
                                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-green-50 hover:text-[#53a318] text-xs font-semibold text-slate-700 transition-colors">
                                    ⌨️ Mechanical Keyboard
                                </button>
                                <button type="button" @click="searchQuery = 'Digital Air Fryer'; $nextTick(() => document.getElementById('desktop-search-form').submit())" 
                                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-green-50 hover:text-[#53a318] text-xs font-semibold text-slate-700 transition-colors">
                                    🍳 Digital Air Fryer
                                </button>
                                <button type="button" @click="searchQuery = '65W GaN Charger'; $nextTick(() => document.getElementById('desktop-search-form').submit())" 
                                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-green-50 hover:text-[#53a318] text-xs font-semibold text-slate-700 transition-colors">
                                    ⚡ 65W GaN Charger
                                </button>
                            </div>
                        </div>

                        <div class="pt-3 mt-3">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block mb-2">⚡ Direct Active Group Codes</span>
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <a href="{{ route('group-buy.show', 'GRP-HOODIE05') }}" class="p-2 rounded-xl bg-amber-50 border border-amber-200/60 hover:bg-amber-100 transition-all flex items-center justify-between">
                                    <div>
                                        <span class="font-mono font-black text-amber-900 block">GRP-HOODIE05</span>
                                        <span class="text-[10px] text-amber-700">Fleece Hoodie (4/5 joined)</span>
                                    </div>
                                    <span class="text-[10px] font-black bg-amber-200 text-amber-900 px-1.5 py-0.5 rounded">1 Left</span>
                                </a>
                                <a href="{{ route('group-buy.show', 'GRP-SOUND99') }}" class="p-2 rounded-xl bg-emerald-50 border border-emerald-200/60 hover:bg-emerald-100 transition-all flex items-center justify-between">
                                    <div>
                                        <span class="font-mono font-black text-emerald-900 block">GRP-SOUND99</span>
                                        <span class="text-[10px] text-emerald-700">SoundCore ANC (1/2 joined)</span>
                                    </div>
                                    <span class="text-[10px] font-black bg-emerald-200 text-emerald-900 px-1.5 py-0.5 rounded">1 Left</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Controls & Dropdowns (Right balanced flex) -->
                <div class="flex items-center justify-end flex-1 space-x-1 sm:space-x-2 shrink-0 min-w-0">
                    
                    @auth
                        <!-- My Groups (Active Buying Circles) Dropdown - Only for authenticated users -->
                        @php
                            $userActiveGroupsCount = auth()->user()->orders()->where('order_type', 'group_buy')->where('order_status', 'pending_group')->count();
                            $activeGroupOrders = auth()->user()->orders()
                                ->with(['groupSession.product', 'items.product'])
                                ->where('order_type', 'group_buy')
                                ->whereIn('order_status', ['pending_group', 'processing'])
                                ->latest()
                                ->take(4)
                                ->get();
                        @endphp
                        <div class="relative" x-data="{ groupsOpen: false }">
                            @php
                                $activeCount = $userActiveGroupsCount > 0 ? $userActiveGroupsCount : $activeGroupOrders->count();
                            @endphp
                            <button type="button" 
                                    @click="groupsOpen = !groupsOpen; cartModalOpen = false; wishlistModalOpen = false" 
                                    class="p-2.5 text-slate-600 hover:text-[#53a318] rounded-xl hover:bg-slate-100 transition-colors relative cursor-pointer"
                                    :class="groupsOpen ? 'text-[#53a318] bg-emerald-50 ring-2 ring-emerald-200' : ''"
                                    title="My Active Team Pools">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                @if($activeCount > 0)
                                    <span class="absolute top-1.5 right-1.5 min-w-[16px] h-4 px-1 rounded-full bg-[#53a318] text-white text-[9px] font-black flex items-center justify-center ring-2 ring-white">
                                        {{ $activeCount }}
                                    </span>
                                @endif
                            </button>

                            <!-- My Groups Floating Popover Card (Compact & Anchored) -->
                            <div x-show="groupsOpen" 
                                 x-cloak 
                                 @click.outside="groupsOpen = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                                 class="fixed inset-x-3 top-[68px] sm:absolute sm:top-full sm:mt-2.5 sm:left-auto sm:right-0 w-auto sm:w-80 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-2xl border border-slate-200/90 z-50 overflow-hidden transform origin-top-right divide-y divide-slate-100"
                                 style="left: auto; right: 0;">
                                
                                <!-- Little Caret Arrow on Top -->
                                <div class="hidden sm:block absolute -top-1.5 right-3.5 w-3 h-3 bg-white border-t border-l border-slate-200/90 rotate-45 z-10"></div>

                                <!-- Header -->
                                <div class="px-3.5 py-2.5 bg-slate-50/90 flex items-center justify-between relative z-20">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm">👥</span>
                                        <h3 class="text-xs font-black text-slate-800 tracking-tight">Active Team Pools</h3>
                                        <span class="text-[10px] font-extrabold bg-emerald-100 text-emerald-800 px-1.5 py-0.2 rounded-full">
                                            {{ $activeCount }} Active
                                        </span>
                                    </div>
                                    <button type="button" @click="groupsOpen = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg leading-none cursor-pointer">&times;</button>
                                </div>

                                <!-- Body: Active Groups List -->
                                <div class="space-y-2 p-3 text-xs max-h-72 overflow-y-auto" style="scrollbar-width: thin;">
                                    @forelse($activeGroupOrders as $grpOrder)
                                        @php
                                            $session = $grpOrder->groupSession;
                                            $firstItem = $grpOrder->items->first();
                                            $product = $session ? $session->product : ($firstItem ? $firstItem->product : null);
                                        @endphp
                                        <div class="p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100/70 border border-slate-200/70 space-y-2 transition-colors">
                                            <div class="flex items-center justify-between gap-2">
                                                <div class="flex items-center space-x-2 min-w-0 flex-1">
                                                    @if($product)
                                                        <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="w-8 h-8 rounded-lg object-cover bg-white border border-slate-200 shrink-0">
                                                    @else
                                                        <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0">👥</span>
                                                    @endif
                                                    <div class="min-w-0 flex-1">
                                                        <h4 class="font-bold text-slate-800 truncate text-xs" title="{{ $product ? $product->title : 'Team Pool' }}">{{ $product ? $product->title : 'Team Pool' }}</h4>
                                                        <span class="font-mono text-[10px] text-emerald-700 font-bold">{{ $session ? $session->group_code : $grpOrder->order_number }}</span>
                                                    </div>
                                                </div>
                                                @if($session)
                                                    <a href="{{ route('group-buy.show', $session->group_code) }}" 
                                                       class="px-2.5 py-1 bg-[#53a318] hover:bg-[#468c13] text-white font-extrabold rounded-lg text-[10px] transition-colors shrink-0 shadow-2xs">
                                                        Team Room
                                                    </a>
                                                @endif
                                            </div>

                                            @if($session)
                                                <div>
                                                    <div class="flex items-center justify-between text-[10px] text-slate-500 font-bold mb-1">
                                                        <span class="text-amber-700 font-semibold">Quota: {{ $session->current_members }}/{{ $session->required_members }} joined</span>
                                                        <span class="text-slate-400 font-mono">{{ $session->remainingSlots() }} slots left</span>
                                                    </div>
                                                    <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden">
                                                        <div class="h-full bg-[#53a318] rounded-full transition-all" style="width: {{ $session->progress_percent }}%;"></div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="py-6 text-center text-slate-400 space-y-1.5">
                                            <span class="text-2xl block">👥</span>
                                            <p class="text-xs font-bold text-slate-600">কোনো চলমান গ্রুপ পুল নেই</p>
                                            <p class="text-[10px] text-slate-400">নতুন গ্রুপ শুরু করে বন্ধুদের সাথে পাইকারি দামে কিনুন।</p>
                                        </div>
                                    @endforelse
                                </div>

                                <!-- Footer -->
                                <div class="p-2.5 bg-slate-50/70 flex items-center justify-between text-xs">
                                    <a href="{{ route('orders.index', ['tab' => 'groups']) }}" 
                                       class="text-[11px] font-bold text-[#53a318] hover:underline px-1">
                                        View All Group Orders &rarr;
                                    </a>
                                    <button type="button" @click="groupsOpen = false" class="px-2.5 py-1 bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 font-bold rounded-lg text-xs cursor-pointer">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Notification Bell Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.outside="open = false" 
                                    class="p-2.5 text-slate-600 hover:text-[#53a318] rounded-xl hover:bg-slate-100 transition-colors relative cursor-pointer"
                                    title="Live Deal Notifications">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                <span class="absolute top-1.5 right-1.5 min-w-[16px] h-4 px-1 rounded-full bg-rose-500 text-white text-[9px] font-black flex items-center justify-center ring-2 ring-white" 
                                      x-text="notifCount">2</span>
                            </button>

                            <div x-show="open" x-cloak class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-100 py-3 z-50">
                                <div class="px-4 py-2 border-b border-slate-100 flex items-center justify-between">
                                    <span class="text-xs font-black text-slate-800 uppercase tracking-wider">Live Deal Alerts</span>
                                    <span class="text-[10px] font-black text-[#53a318] bg-green-50 px-2 py-0.5 rounded-full">2 High Urgency</span>
                                </div>
                                <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                                    <a href="{{ route('group-buy.show', 'GRP-HOODIE05') }}" class="p-3.5 flex items-start space-x-3 hover:bg-slate-50 transition-colors block">
                                        <span class="text-lg flex-shrink-0">⚡</span>
                                        <div>
                                            <p class="text-xs font-bold text-slate-800">Winter Hoodie Deal: Only 1 buyer left!</p>
                                            <p class="text-[11px] text-slate-500 mt-0.5">Tier 3 (৳750) unlocks once 1 more buyer joins.</p>
                                            <span class="text-[10px] text-[#53a318] font-mono font-bold mt-1 block">GRP-HOODIE05 • 5 hours left</span>
                                        </div>
                                    </a>
                                    <a href="{{ route('group-buy.show', 'GRP-SOUND99') }}" class="p-3.5 flex items-start space-x-3 hover:bg-slate-50 transition-colors block">
                                        <span class="text-lg flex-shrink-0">⏱</span>
                                        <div>
                                            <p class="text-xs font-bold text-slate-800">SoundCore ANC Headphones Deal ending soon!</p>
                                            <p class="text-[11px] text-slate-500 mt-0.5">Only 3 hours remaining to lock in 30% discount.</p>
                                            <span class="text-[10px] text-rose-600 font-mono font-bold mt-1 block">GRP-SOUND99 • 1 slot left</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endauth

                    <!-- Wishlist Dropdown with Count -->
                    <div class="relative">
                        <button type="button" 
                                @click="wishlistModalOpen = !wishlistModalOpen; cartModalOpen = false; if(typeof groupsOpen !== 'undefined') groupsOpen = false" 
                                class="p-2.5 text-slate-600 hover:text-rose-600 rounded-xl hover:bg-slate-100 transition-colors relative cursor-pointer"
                                :class="wishlistModalOpen ? 'text-rose-600 bg-rose-50 ring-2 ring-rose-200' : ''"
                                title="My Wishlist">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            <span class="absolute top-1.5 right-1.5 min-w-[16px] h-4 px-1 rounded-full bg-rose-500 text-white text-[9px] font-black flex items-center justify-center ring-2 ring-white" 
                                  x-text="wishlistCount">2</span>
                        </button>

                        <!-- Wishlist Popover Dropdown Card (Anchored to Right, Compact) -->
                        <div x-show="wishlistModalOpen" 
                             x-cloak 
                             @click.outside="wishlistModalOpen = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                             class="fixed inset-x-3 top-[68px] sm:absolute sm:top-full sm:mt-2.5 sm:left-auto sm:right-0 w-auto sm:w-80 md:w-84 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-2xl border border-slate-200/90 z-50 overflow-hidden transform origin-top-right divide-y divide-slate-100"
                             style="left: auto; right: 0;">
                            
                            <!-- Little Caret Arrow on Top -->
                            <div class="hidden sm:block absolute -top-1.5 right-3.5 w-3 h-3 bg-white border-t border-l border-slate-200/90 rotate-45 z-10"></div>

                            <!-- Header -->
                            <div class="px-3.5 py-2.5 bg-slate-50/90 flex items-center justify-between relative z-20">
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm">❤️</span>
                                    <h3 class="text-xs font-black text-slate-800 tracking-tight">Saved Wishlist</h3>
                                    <span class="text-[10px] font-extrabold bg-rose-100 text-rose-600 px-1.5 py-0.2 rounded-full" x-text="wishlistCount"></span>
                                </div>
                                <button type="button" @click="wishlistModalOpen = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg leading-none cursor-pointer">&times;</button>
                            </div>

                            <!-- Items List with Delete Option -->
                            <div class="space-y-2 p-3 text-xs max-h-72 overflow-y-auto" style="scrollbar-width: thin;">
                                <template x-for="item in wishlistItems" :key="item.id">
                                    <div class="p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100/70 border border-slate-200/70 flex items-center justify-between gap-2.5 transition-colors">
                                        <div class="min-w-0 flex-1">
                                            <p class="font-bold text-slate-800 truncate text-xs" :title="item.title" x-text="item.title"></p>
                                            <p class="text-emerald-700 font-extrabold text-[11px] mt-0.5">
                                                Group Price: ৳<span x-text="Number(item.group_price || item.price || 0).toLocaleString()"></span> 
                                                <template x-if="item.original_price">
                                                    <span class="text-slate-400 font-normal line-through ml-1">৳<span x-text="Number(item.original_price).toLocaleString()"></span></span>
                                                </template>
                                            </p>
                                        </div>
                                        <div class="flex items-center space-x-1.5 shrink-0">
                                            <a :href="'/group-buy/' + (item.code || 'GRP-HOODIE05')" class="px-2.5 py-1.5 bg-[#53a318] hover:bg-[#468c13] text-white font-extrabold rounded-lg text-[10px] transition-colors shadow-2xs">
                                                Join
                                            </a>
                                            <!-- Delete from Wishlist button -->
                                            <button type="button" @click="removeFromWishlist(item.id)" title="Delete from Wishlist" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                </template>

                                <div x-show="wishlistItems.length === 0" class="py-6 text-center text-slate-400 space-y-1.5">
                                    <span class="text-2xl block">❤️</span>
                                    <p class="text-xs font-bold text-slate-600">Your Wishlist is Empty</p>
                                    <p class="text-[10px] text-slate-400">Save items by clicking heart on deal cards</p>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="p-2.5 bg-slate-50/70 flex items-center justify-between text-xs">
                                <a href="{{ route('hot-deals.index') }}" class="text-[11px] font-bold text-[#53a318] hover:underline px-1">Explore More Deals &rarr;</a>
                                <button type="button" @click="wishlistModalOpen = false" class="px-2.5 py-1 bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 font-bold rounded-lg text-xs cursor-pointer">Close</button>
                            </div>
                        </div>
                    </div>

                    <!-- Dedicated Cart Link with Dynamic Count -->
                    <div class="relative">
                        <a href="{{ route('cart.index') }}" 
                           class="p-2.5 text-slate-600 hover:text-[#53a318] rounded-xl hover:bg-slate-100 transition-colors relative cursor-pointer inline-block {{ request()->routeIs('cart.index') ? 'text-[#53a318] bg-emerald-50 ring-2 ring-emerald-200' : '' }}"
                           title="My Shopping Cart">
                            <svg class="w-5 h-5 group-hover:scale-105 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            <span class="absolute top-1.5 right-1.5 min-w-[16px] h-4 px-1 rounded-full bg-[#53a318] text-white text-[9px] font-black flex items-center justify-center ring-2 ring-white" 
                                  x-text="cartCount">0</span>
                        </a>
                    </div>

                    <!-- User Account Dropdown / Sign In -->
                    @auth
                        <div class="relative" x-data="{ userMenuOpen: false }">
                            <!-- Trigger Button -->
                            <button @click="userMenuOpen = !userMenuOpen" @click.outside="userMenuOpen = false" 
                                    class="flex items-center space-x-2 py-1.5 px-2.5 sm:px-3 rounded-2xl border border-slate-200/90 hover:border-emerald-300 text-xs font-bold text-slate-800 bg-white hover:bg-slate-50/80 transition-all shadow-2xs group cursor-pointer"
                                    title="Account & Profile">
                                <div class="relative">
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl overflow-hidden bg-gradient-to-tr from-[#53a318] to-emerald-400 text-white flex items-center justify-center text-xs font-black shadow-xs ring-2 ring-emerald-500/20 group-hover:scale-105 transition-transform flex-shrink-0">
                                        @if(auth()->user()->avatar)
                                            <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        @endif
                                    </div>
                                    <span class="absolute -bottom-0.5 -right-0.5 w-2 h-2 bg-emerald-500 rounded-full ring-2 ring-white"></span>
                                </div>
                                <div class="hidden md:flex flex-col text-left leading-tight">
                                    <span class="font-extrabold text-slate-900 group-hover:text-[#53a318] transition-colors truncate max-w-[110px]">
                                        {{ auth()->user()->name }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-semibold capitalize">
                                        {{ auth()->user()->role === 'admin' ? 'Admin' : (auth()->user()->role === 'seller' ? 'Merchant' : 'Customer') }}
                                    </span>
                                </div>
                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-slate-600 transition-transform duration-200" 
                                     :class="userMenuOpen ? 'rotate-180 text-[#53a318]' : ''" 
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Classic & Professional Compact Dropdown Card -->
                            <div x-show="userMenuOpen" 
                                 x-cloak 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                                 class="absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-xl border border-slate-200/90 py-0 z-50 overflow-hidden transform origin-top-right divide-y divide-slate-100">
                                
                                <!-- 1. Compact User Header Card -->
                                <div class="bg-slate-900 px-3.5 py-3 text-white relative">
                                    <div class="flex items-center space-x-2.5">
                                        <div class="w-9 h-9 rounded-full overflow-hidden bg-slate-800 text-white flex items-center justify-center text-xs font-bold ring-1.5 ring-white/10 shadow-xs flex-shrink-0">
                                            @if(auth()->user()->avatar)
                                                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-emerald-400 font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-1.5">
                                                <h4 class="text-xs font-bold text-white truncate tracking-tight">{{ auth()->user()->name }}</h4>
                                                @if(auth()->user()->isAdmin())
                                                    <span class="px-1 py-0.2 rounded text-[8px] font-bold bg-purple-500/20 text-purple-300 border border-purple-500/30 uppercase">Admin</span>
                                                @elseif(auth()->user()->isSeller())
                                                    <span class="px-1 py-0.2 rounded text-[8px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 uppercase">Merchant</span>
                                                @endif
                                            </div>
                                            <p class="text-[11px] text-slate-400 truncate font-normal leading-tight mt-0.5">{{ auth()->user()->email }}</p>
                                        </div>
                                    </div>

                                    <!-- Compact Savings & Balance Strip -->
                                    <div class="mt-2.5 grid grid-cols-2 gap-1.5 bg-white/5 rounded-lg py-1.5 px-2 border border-white/10 text-center">
                                        <div class="border-r border-white/10 pr-1.5">
                                            <span class="text-[8px] uppercase tracking-wider text-slate-400 font-semibold block leading-none">Group Savings</span>
                                            <span class="text-[11px] font-bold text-emerald-400 block mt-0.5 leading-tight">৳{{ number_format(auth()->user()->total_savings) }} Saved</span>
                                        </div>
                                        <div class="pl-1.5">
                                            <span class="text-[8px] uppercase tracking-wider text-slate-400 font-semibold block leading-none">Wallet Balance</span>
                                            <span class="text-[11px] font-bold text-slate-200 block mt-0.5 leading-tight">৳0.00 Credits</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Core Shopping & Pools -->
                                <div class="p-1.5 space-y-0.5">
                                    <div class="px-2.5 pt-1.5 pb-0.5 text-[9px] font-bold tracking-wider text-slate-400 uppercase">
                                        Account & Orders
                                    </div>

                                    <a href="{{ route('profile.index') }}" 
                                       class="flex items-center justify-between px-2.5 py-1.5 rounded-lg hover:bg-slate-50 group transition-colors">
                                        <div class="flex items-center space-x-2.5">
                                            <div class="w-6 h-6 rounded-md bg-slate-100 text-slate-500 group-hover:bg-emerald-50 group-hover:text-[#53a318] flex items-center justify-center transition-colors flex-shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            </div>
                                            <span class="text-xs font-semibold text-slate-800 group-hover:text-[#53a318] transition-colors">My Profile & Address</span>
                                        </div>
                                        <svg class="w-3.5 h-3.5 text-slate-300 group-hover:text-[#53a318] transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>

                                    <a href="{{ route('orders.index') }}" 
                                       class="flex items-center justify-between px-2.5 py-1.5 rounded-lg hover:bg-slate-50 group transition-colors">
                                        <div class="flex items-center space-x-2.5">
                                            <div class="w-6 h-6 rounded-md bg-slate-100 text-slate-500 group-hover:bg-emerald-50 group-hover:text-[#53a318] flex items-center justify-center transition-colors flex-shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                            </div>
                                            <span class="text-xs font-semibold text-slate-800 group-hover:text-[#53a318] transition-colors">My Orders</span>
                                        </div>
                                        <span class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-slate-100 text-slate-600 group-hover:bg-emerald-100 group-hover:text-emerald-800 transition-colors">
                                            {{ auth()->user()->orders()->count() }}
                                        </span>
                                    </a>

                                    <a href="{{ route('orders.index', ['tab' => 'groups']) }}" 
                                       class="flex items-center justify-between px-2.5 py-1.5 rounded-lg hover:bg-slate-50 group transition-colors">
                                        <div class="flex items-center space-x-2.5">
                                            <div class="w-6 h-6 rounded-md bg-slate-100 text-slate-500 group-hover:bg-teal-50 group-hover:text-teal-600 flex items-center justify-center transition-colors flex-shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            </div>
                                            <span class="text-xs font-semibold text-slate-800 group-hover:text-teal-600 transition-colors">Active Team Pools</span>
                                        </div>
                                        <span class="text-[9px] font-bold px-1.5 py-0.2 rounded-full bg-teal-50 text-teal-700 border border-teal-200">
                                            {{ auth()->user()->orders()->where('order_type', 'group_buy')->count() }}
                                        </span>
                                    </a>

                                    <a href="{{ route('orders.track') }}" 
                                       class="flex items-center justify-between px-2.5 py-1.5 rounded-lg hover:bg-slate-50 group transition-colors">
                                        <div class="flex items-center space-x-2.5">
                                            <div class="w-6 h-6 rounded-md bg-slate-100 text-slate-500 group-hover:bg-blue-50 group-hover:text-blue-600 flex items-center justify-center transition-colors flex-shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                            </div>
                                            <span class="text-xs font-semibold text-slate-800 group-hover:text-blue-600 transition-colors">Track Live Orders</span>
                                        </div>
                                        <span class="text-[9px] font-bold px-1.5 py-0.2 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                            Live
                                        </span>
                                    </a>
                                </div>

                                <!-- 3. Portals, Referrals & Privileges -->
                                <div class="p-1.5 space-y-0.5">
                                    <div class="px-2.5 pt-1.5 pb-0.5 text-[9px] font-bold tracking-wider text-slate-400 uppercase">
                                        Privileges
                                    </div>

                                    <!-- Refer & Earn Link -->
                                    <div class="flex items-center justify-between px-2.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200/80">
                                        <div class="flex items-center space-x-2.5">
                                            <div class="w-6 h-6 rounded-md bg-emerald-50 text-[#53a318] flex items-center justify-center flex-shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 01-2-2V7a2 2 0 012-2h14a2 2 0 012 2v3a2 2 0 01-2 2M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                                            </div>
                                            <span class="text-xs font-semibold text-slate-800">Refer & Earn ৳100</span>
                                        </div>
                                        <button type="button" 
                                                @click="navigator.clipboard.writeText('{{ url('/') }}'); alert('Referral link copied! Share with friends to get discount.')" 
                                                class="px-2 py-0.5 rounded-md bg-slate-800 hover:bg-slate-900 text-white text-[9px] font-bold transition-colors cursor-pointer shadow-2xs">
                                            Copy
                                        </button>
                                    </div>

                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" 
                                           class="flex items-center justify-between px-2.5 py-1.5 rounded-lg hover:bg-purple-50 group transition-colors">
                                            <div class="flex items-center space-x-2.5">
                                                <div class="w-6 h-6 rounded-md bg-purple-100 text-purple-700 flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                                </div>
                                                <span class="text-xs font-semibold text-purple-900">Admin Control Panel</span>
                                            </div>
                                            <span class="text-[9px] font-bold px-1.5 py-0.2 rounded bg-purple-200 text-purple-900">Admin</span>
                                        </a>
                                    @endif

                                    @if(auth()->user()->isSeller())
                                        <a href="{{ route('seller.dashboard') }}" 
                                           class="flex items-center justify-between px-2.5 py-1.5 rounded-lg hover:bg-teal-50 group transition-colors">
                                            <div class="flex items-center space-x-2.5">
                                                <div class="w-6 h-6 rounded-md bg-teal-100 text-teal-700 flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                                </div>
                                                <span class="text-xs font-semibold text-teal-900">Merchant Dashboard</span>
                                            </div>
                                            <span class="text-[9px] font-bold px-1.5 py-0.2 rounded bg-teal-200 text-teal-900">Seller</span>
                                        </a>
                                    @else
                                        <a href="{{ route('switch-user', 'seller') }}" 
                                           class="flex items-center justify-between px-2.5 py-1.5 rounded-lg hover:bg-emerald-50 group transition-colors">
                                            <div class="flex items-center space-x-2.5">
                                                <div class="w-6 h-6 rounded-md bg-emerald-100 text-[#53a318] flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                                </div>
                                                <span class="text-xs font-bold text-slate-800">Switch to Seller Hub</span>
                                            </div>
                                            <span class="text-[9px] font-bold px-1.5 py-0.2 rounded bg-emerald-100 text-[#53a318]">Apex Tech</span>
                                        </a>
                                    @endif
                                </div>

                                <!-- 4. Sign Out Footer -->
                                <div class="p-1.5 bg-slate-50/70 border-t border-slate-100">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full flex items-center space-x-2 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 hover:text-rose-700 transition-colors cursor-pointer group">
                                            <svg class="w-3.5 h-3.5 text-rose-500 group-hover:text-rose-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                            <span>Sign Out</span>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('login') }}" class="px-3.5 py-2 text-xs font-bold text-slate-700 hover:text-[#53a318] transition-colors">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}" class="px-4 py-2 text-xs font-bold rounded-xl bg-[#53a318] hover:bg-[#468c13] text-white shadow-xs transition-all">
                                Sign Up
                            </a>
                        </div>
                    @endauth

                    <!-- Mobile Menu Hamburger -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 text-slate-600 rounded-lg hover:bg-slate-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>

                </div>

            </div>

            <!-- Mobile Search Bar (Immediately available on Android & iOS) -->
            <div class="lg:hidden pb-3 pt-0.5">
                <form action="{{ route('home') }}" method="GET" class="relative flex items-center">
                    <div class="relative w-full flex items-center bg-slate-100 hover:bg-slate-200/70 focus-within:bg-white border border-slate-200/90 focus-within:border-[#53a318] focus-within:ring-3 focus-within:ring-[#53a318]/20 rounded-xl transition-all overflow-hidden shadow-2xs">
                        <svg class="w-4 h-4 text-slate-400 ml-3 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="text" name="q" value="{{ request('q') }}" 
                               placeholder="Search products or Group Code (e.g. GRP-HOODIE05)..." 
                               class="w-full py-2.5 pr-20 text-xs text-slate-800 placeholder:text-slate-400 bg-transparent focus:outline-none font-semibold">
                        <button type="submit" class="absolute right-1 top-1 bottom-1 px-3.5 bg-[#53a318] hover:bg-[#468c13] text-white text-[11px] font-bold rounded-lg transition-colors flex items-center justify-center">
                            Search
                        </button>
                    </div>
                </form>
            </div>

            <!-- 3. Category & Core Navigation Bar -->
            @if(!request()->routeIs('login', 'register'))
            <div class="hidden md:flex items-center justify-center relative border-t border-slate-200/80 py-2.5 text-sm font-semibold text-slate-700 min-h-[46px]">
                
                <!-- Center: Clean Primary Navigation Links -->
                <nav class="flex items-center justify-center space-x-1 lg:space-x-2 text-xs sm:text-sm font-semibold">
                    <!-- Home -->
                    <a href="{{ route('home') }}" 
                       class="px-3 py-1.5 rounded-xl transition-all {{ request()->routeIs('home') && !request()->has('filter') && !request()->has('category') ? 'text-[#53a318] bg-emerald-50/80 font-black' : 'text-slate-700 hover:text-[#53a318] hover:bg-slate-50' }}">
                        Home
                    </a>

                    <span class="text-slate-300 font-light select-none">•</span>

                    <!-- Categories (Direct link to /categories) -->
                    <a href="{{ route('categories.index') }}" 
                       class="px-3 py-1.5 rounded-xl transition-all {{ request()->routeIs('categories.*') || request()->routeIs('category.show') ? 'text-[#53a318] bg-emerald-50/80 font-black' : 'text-slate-700 hover:text-[#53a318] hover:bg-slate-50' }}">
                        Categories
                    </a>

                    <span class="text-slate-300 font-light select-none">•</span>

                    <!-- Hot Deals -->
                    <a href="{{ route('hot-deals.index') }}" 
                       class="px-3 py-1.5 rounded-xl transition-all flex items-center space-x-1 {{ request()->routeIs('hot-deals.index') ? 'text-rose-600 bg-rose-50 font-black' : 'text-slate-700 hover:text-rose-600 hover:bg-rose-50/50' }}">
                        <span>Hot Deals</span>
                    </a>

                    <span class="text-slate-300 font-light select-none">•</span>

                    <!-- Flash Sales -->
                    <a href="{{ route('flash-sales.index') }}" 
                       class="px-3 py-1.5 rounded-xl transition-all flex items-center space-x-1 {{ request()->routeIs('flash-sales.*') ? 'text-amber-600 bg-amber-50 font-bold shadow-xs' : 'text-slate-700 hover:text-amber-600 hover:bg-amber-50/50' }}">
                        <span class="text-amber-500">⚡</span>
                        <span>Flash Sales</span>
                    </a>

                    <span class="text-slate-300 font-light select-none">•</span>

                    <!-- How It Works -->
                    <a href="{{ route('home') }}#how-it-works" 
                       class="px-3 py-1.5 rounded-xl transition-all text-slate-700 hover:text-[#53a318] hover:bg-slate-50">
                        How It Works
                    </a>

                    <span class="text-slate-300 font-light select-none">•</span>

                    <!-- Track Order -->
                    <a href="{{ route('orders.track') }}" 
                       class="px-3 py-1.5 rounded-xl transition-all {{ request()->routeIs('orders.track') ? 'text-[#53a318] bg-emerald-50/80 font-black' : 'text-slate-700 hover:text-[#53a318] hover:bg-slate-50' }}">
                        Track Order
                    </a>
                </nav>

                <!-- Right: Become a Seller & Trust Assurance -->
                <div class="absolute right-0 flex items-center space-x-3 shrink-0">
                    <div class="h-4 w-px bg-slate-200"></div>

                    @if(auth()->check() && auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}" 
                           class="inline-flex items-center space-x-1.5 text-xs sm:text-sm font-extrabold text-white px-3.5 py-1.5 rounded-xl transition-all shadow-sm hover:brightness-110 active:scale-95"
                           style="background-color: #53a318; box-shadow: 0 2px 8px rgba(83, 163, 24, 0.35);">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            <span>Seller Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('register', ['role' => 'seller']) }}" 
                           class="inline-flex items-center space-x-1.5 text-xs sm:text-sm font-bold text-slate-700 hover:text-[#53a318] hover:border-[#53a318] bg-slate-50 hover:bg-white border border-slate-200 px-3.5 py-1.5 rounded-xl transition-all shadow-2xs group">
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#53a318] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>Become a seller</span>
                        </a>
                    @endif
                </div>

            </div>
            @endif

            <!-- Mobile Drawer Menu (Native touch-friendly list) -->
            <div x-show="mobileMenuOpen" x-cloak class="lg:hidden pb-4 pt-2 border-t border-slate-100">
                <div class="flex flex-col space-y-1 text-sm font-semibold text-slate-700">
                    <a href="{{ route('home') }}" class="px-3.5 py-2.5 rounded-xl hover:bg-slate-100 flex items-center justify-between">
                        <span>Home</span>
                        <span class="text-xs text-slate-400">&rarr;</span>
                    </a>
                    <a href="{{ route('categories.index') }}" class="px-3.5 py-2.5 rounded-xl hover:bg-slate-100 {{ request()->routeIs('categories.*') ? 'text-[#53a318] font-bold bg-emerald-50' : '' }} flex items-center justify-between">
                        <span>Categories</span>
                        <span class="text-xs text-slate-400">&rarr;</span>
                    </a>
                    <a href="{{ route('hot-deals.index') }}" class="px-3.5 py-2.5 rounded-xl hover:bg-slate-100 text-rose-600 font-bold flex items-center justify-between">
                        <span class="flex items-center gap-1.5">🔥 Hot Deals</span>
                        <span class="text-[10px] font-black bg-rose-100 text-rose-700 px-2 py-0.5 rounded-full">Save 40%</span>
                    </a>
                    <a href="{{ route('flash-sales.index') }}" class="px-3.5 py-2.5 rounded-xl hover:bg-slate-100 {{ request()->routeIs('flash-sales.*') ? 'text-amber-600 font-bold bg-amber-50' : '' }} flex items-center justify-between">
                        <span class="flex items-center gap-1.5">⚡ Flash Sales</span>
                        <span class="text-[10px] font-black bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full">Limited</span>
                    </a>
                    <a href="{{ route('home') }}#how-it-works" class="px-3.5 py-2.5 rounded-xl hover:bg-slate-100 flex items-center justify-between">
                        <span>How It Works</span>
                        <span class="text-xs text-slate-400">&rarr;</span>
                    </a>
                    <a href="{{ route('orders.track') }}" class="px-3.5 py-2.5 rounded-xl hover:bg-slate-100 {{ request()->routeIs('orders.track') ? 'text-[#53a318] font-bold bg-emerald-50' : '' }} flex items-center justify-between">
                        <span>Track Order</span>
                        <span class="text-xs text-slate-400">&rarr;</span>
                    </a>
                    @if(auth()->check() && auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}" class="px-3.5 py-2.5 rounded-xl bg-teal-50 text-teal-800 font-bold flex items-center justify-between">
                            <span>Seller Dashboard</span>
                            <span class="text-xs text-teal-600">&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('register', ['role' => 'seller']) }}" class="px-3.5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-800 font-bold flex items-center justify-between">
                            <span>Become a seller</span>
                            <span class="text-xs text-slate-400">&rarr;</span>
                        </a>
                    @endif
                    @auth
                        <a href="{{ route('orders.index') }}" class="px-3.5 py-2.5 rounded-xl hover:bg-slate-100 text-[#53a318] font-bold flex items-center justify-between">
                            <span>My Orders & Groups</span>
                            <span class="text-xs text-[#53a318]">&rarr;</span>
                        </a>
                    @endauth
                </div>
            </div>

        </div>

        <!-- Mobile App Sticky Bottom Bar (Android & iOS Native Experience) -->
        <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200/90 shadow-[0_-4px_16px_rgba(0,0,0,0.06)] px-2 py-1"
             style="padding-bottom: max(env(safe-area-inset-bottom, 0px), 6px);">
            <div class="grid grid-cols-5 gap-1 items-center text-center">
                
                <!-- 1. Home -->
                <a href="{{ route('home') }}" 
                   class="flex flex-col items-center justify-center py-1 rounded-xl transition-all {{ request()->routeIs('home') && !request()->has('filter') ? 'text-[#53a318] font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="text-[10px] mt-0.5">Home</span>
                </a>

                <!-- 2. Categories -->
                <a href="{{ route('categories.index') }}" 
                   class="flex flex-col items-center justify-center py-1 rounded-xl transition-all {{ request()->routeIs('categories.*') ? 'text-[#53a318] font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="text-[10px] mt-0.5">Categories</span>
                </a>

                <!-- 3. Hot Deals -->
                <a href="{{ route('hot-deals.index') }}" 
                   class="flex flex-col items-center justify-center py-1 rounded-xl transition-all {{ request()->routeIs('hot-deals.*') ? 'text-rose-600 font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                    <div class="relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"></path></svg>
                        <span class="absolute -top-1 -right-1.5 w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    </div>
                    <span class="text-[10px] mt-0.5">Hot Deals</span>
                </a>

                <!-- 4. Cart -->
                <a href="{{ route('cart.index') }}" 
                   class="flex flex-col items-center justify-center py-1 rounded-xl transition-all relative cursor-pointer {{ request()->routeIs('cart.index') ? 'text-[#53a318] font-bold' : 'text-slate-500 hover:text-[#53a318]' }}">
                    <div class="relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span class="absolute -top-1.5 -right-2 min-w-[15px] h-3.5 px-1 rounded-full bg-[#53a318] text-white text-[8px] font-black flex items-center justify-center ring-1 ring-white" x-text="cartCount"></span>
                    </div>
                    <span class="text-[10px] mt-0.5">Cart</span>
                </a>

                <!-- 5. Account / Profile -->
                @auth
                    <a href="{{ route('profile.index') }}" 
                       class="flex flex-col items-center justify-center py-1 rounded-xl transition-all {{ request()->routeIs('profile.*') ? 'text-[#53a318] font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                        <div class="w-5 h-5 rounded-full overflow-hidden bg-gradient-to-tr from-[#53a318] to-emerald-400 text-white flex items-center justify-center text-[9px] font-black">
                            @if(auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </div>
                        <span class="text-[10px] mt-0.5 truncate max-w-[50px]">{{ auth()->user()->name }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="flex flex-col items-center justify-center py-1 rounded-xl transition-all text-slate-500 hover:text-[#53a318]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="text-[10px] mt-0.5">Login</span>
                    </a>
                @endauth

            </div>
        </nav>

        </div>

        <!-- Live Cart Toast Notification (Teleported to Body) -->
        <template x-teleport="body">
            <div x-show="showCartToast" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-3 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                 class="fixed bottom-6 right-6 z-[9999] pointer-events-auto flex items-center justify-between space-x-3 px-4 py-3 rounded-2xl bg-slate-900/95 backdrop-blur-md text-white shadow-2xl border border-slate-800/80 max-w-sm w-full mx-4 sm:mx-0">
                <div class="flex items-center space-x-2.5 min-w-0">
                    <span class="w-2 h-2 rounded-full bg-[#53a318] flex-shrink-0 animate-ping"></span>
                    <span class="text-xs sm:text-sm font-semibold tracking-tight truncate" x-text="toastMessage"></span>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('cart.index') }}" @click="showCartToast = false" class="text-xs font-bold text-emerald-400 hover:underline cursor-pointer">কার্ট দেখুন</a>
                    <button type="button" @click="showCartToast = false" class="text-slate-400 hover:text-white transition-colors ml-1 text-base leading-none font-bold flex-shrink-0 cursor-pointer">&times;</button>
                </div>
            </div>
        </template>

    </header>
