    <div id="toast-container" class="fixed bottom-6 right-6 z-[9999] pointer-events-none flex flex-col space-y-2.5 max-w-sm w-full px-4 sm:px-0">
        @if(session('success'))
            <div x-data="{ show: true }" 
                 x-show="show" 
                 x-cloak
                 x-init="setTimeout(() => show = false, 3500)"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-3 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                 class="pointer-events-auto flex items-center justify-between space-x-3 px-4 py-3 rounded-2xl bg-slate-900/95 backdrop-blur-md text-white shadow-2xl border border-slate-800/80">
                <div class="flex items-center space-x-2.5 min-w-0">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 flex-shrink-0 animate-pulse"></span>
                    <span class="text-xs sm:text-sm font-medium tracking-tight truncate">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-slate-400 hover:text-white transition-colors ml-2 text-base leading-none font-bold flex-shrink-0">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" 
                 x-show="show" 
                 x-cloak
                 x-init="setTimeout(() => show = false, 4000)"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-3 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                 class="pointer-events-auto flex items-center justify-between space-x-3 px-4 py-3 rounded-2xl bg-rose-950/95 backdrop-blur-md text-rose-50 shadow-2xl border border-rose-900/80">
                <div class="flex items-center space-x-2.5 min-w-0">
                    <span class="w-2 h-2 rounded-full bg-rose-400 flex-shrink-0"></span>
                    <span class="text-xs sm:text-sm font-medium tracking-tight truncate">{{ session('error') }}</span>
                </div>
                <button @click="show = false" class="text-rose-300 hover:text-white transition-colors ml-2 text-base leading-none font-bold flex-shrink-0">&times;</button>
            </div>
        @endif
    </div>

