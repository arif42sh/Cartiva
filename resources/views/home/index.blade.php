@extends('layouts.app')

@section('title', 'Cartiva — Group Buying Platform | Buy Together, Pay Less')

@section('content')<!-- Global Container for Group Buying Platform with Dynamic Theme -->
<div class="max-w-[1600px] w-full mx-auto px-4 sm:px-6 lg:px-8 xl:px-12 py-4 sm:py-5 space-y-10 sm:space-y-12"
     x-data="{
        shareModalOpen: false,
        shareGroupCode: '{{ $spotlightGroup ? $spotlightGroup->group_code : 'GRP-HOODIE05' }}',
        shareGroupTitle: '{{ $spotlightGroup ? addslashes($spotlightGroup->product->title) : 'Cartiva Premium Fleece Winter Hoodie' }}',
        rulesModalOpen: false,
        copiedToast: false,
        activeFilterTab: 'all',
        openFaq: null,

        copyShareLink(code) {
            const url = window.location.origin + '/group-buy/' + code;
            navigator.clipboard.writeText(url);
            this.copiedToast = true;
            setTimeout(() => { this.copiedToast = false; }, 3000);
        },
        openShare(code, title) {
            this.shareGroupCode = code;
            this.shareGroupTitle = title;
            this.shareModalOpen = true;
        }
     }">

    @include('home.partials.search-results')

    @include('home.partials.hero-carousel')

    @include('home.partials.categories-slider')

    @include('home.partials.hot-deals-carousel')

    @include('home.partials.flash-sales-carousel')

    @include('home.partials.all-products-grid')

    @include('home.partials.how-it-works')

    @include('home.partials.trust-and-seller-cta')

    @include('home.partials.modals')

</div>

@include('home.partials.scripts')
