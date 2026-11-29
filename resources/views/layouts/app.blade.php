<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#f8f9fa] text-slate-800 antialiased font-sans">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Cartiva – Deeper Discounts, Together | Group Buying Platform')</title>
    <meta name="description" content="Discover incredible group buying discounts on tech, food, fashion and lifestyle products with Cartiva.">

    <!-- Fonts: Inter (Global Modern UI) & Hind Siliguri (Bengali Typography) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:100,200,300,400,500,600,700,800,900|hind-siliguri:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Global Cart Engine (Reliable, Independent, Syncs with LocalStorage & Custom Events) -->
    <script>
    window.CartivaCart = {
        getCart() {
            try {
                const raw = localStorage.getItem('cartiva_cart');
                return raw ? JSON.parse(raw) : [];
            } catch (e) {
                console.error('Failed to parse cartiva_cart:', e);
                return [];
            }
        },
        saveCart(items) {
            try {
                localStorage.setItem('cartiva_cart', JSON.stringify(items));
                window.dispatchEvent(new CustomEvent('cart-updated', { detail: items }));
            } catch (e) {
                console.error('Failed to save cartiva_cart:', e);
            }
        },
        addItem(item, qty = 1) {
            if (!item || !item.id) return;
            let items = this.getCart();
            const quantityToAdd = Math.max(1, parseInt(qty) || 1);
            const existing = items.find(i => String(i.id) === String(item.id));
            
            if (existing) {
                existing.quantity = (parseInt(existing.quantity) || 1) + quantityToAdd;
                if (item.price) existing.price = parseFloat(item.price);
            } else {
                items.push({
                    id: item.id,
                    title: item.title || 'Cartiva Product',
                    price: parseFloat(item.price) || 0,
                    original_price: parseFloat(item.original_price) || (parseFloat(item.price) ? Math.round(parseFloat(item.price) * 1.15) : 0),
                    quantity: quantityToAdd,
                    image: item.image || '',
                    slug: item.slug || '',
                    seller: item.seller || 'Cartiva Official Store',
                    code: item.code || ''
                });
            }
            this.saveCart(items);

            // Dispatch global cart events for reactive navbar & toast
            window.dispatchEvent(new CustomEvent('cart-toast', { detail: { title: item.title || 'পণ্য' } }));
            if (typeof window.showGlobalCartToast === 'function') {
                window.showGlobalCartToast(item.title || 'পণ্য');
            }
        },
        removeItem(id) {
            let items = this.getCart();
            items = items.filter(i => String(i.id) !== String(id));
            this.saveCart(items);
            return items;
        },
        updateQuantity(id, delta) {
            let items = this.getCart();
            const item = items.find(i => String(i.id) === String(id));
            if (item) {
                const newQty = (parseInt(item.quantity) || 1) + delta;
                if (newQty <= 0) {
                    return this.removeItem(id);
                } else {
                    item.quantity = newQty;
                    this.saveCart(items);
                }
            }
            return items;
        },
        setQuantity(id, qty) {
            let items = this.getCart();
            const item = items.find(i => String(i.id) === String(id));
            if (item) {
                const newQty = Math.max(1, parseInt(qty) || 1);
                item.quantity = newQty;
                this.saveCart(items);
            }
            return items;
        },
        clear() {
            this.saveCart([]);
        }
    };

    window.addToCart = function(item, qty = 1) {
        window.CartivaCart.addItem(item, qty);
    };
    @if(session('clear_cart'))
        window.CartivaCart.saveCart([]);
    @endif
    </script>
    @stack('styles')
</head>
<body class="min-h-full flex flex-col font-sans bg-[#f8f9fa] text-slate-800 selection:bg-[#53a318] selection:text-white overflow-x-hidden" 
      x-data="{ mobileMenuOpen: false, notifOpen: false, userDropdownOpen: false }">

    <!-- Main High-Density Header (Full Width & Professional) -->
    @include('partials.user.header')

    @include('partials.user.toasts')

    <main class="flex-grow pb-16 md:pb-0">
        @yield('content')
    </main>

    <!-- ========================================================
         23. 3D ANIMATED ENTERPRISE FOOTER (COMPACT & BALANCED)
         ======================================================== -->
    @include('partials.user.footer')

    @stack('scripts')
</body>
</html>
