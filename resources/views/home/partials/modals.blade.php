    <!-- ========================================================
         POPUP MODALS: SHARE MODAL & RULES MODAL
         ======================================================== -->
    
    <!-- ========================================================
         SHARE / VIRAL MODAL (PROFESSIONAL CIRCULAR BRANDED)
         ======================================================== -->
    @include('partials.share-modal')


    <!-- Rules & Refund Policy Modal -->
    <div x-show="rulesModalOpen" x-cloak 
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs p-4">
        <div @click.outside="rulesModalOpen = false" 
             class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-4 max-h-[85vh] overflow-y-auto">
            
            <div class="flex items-center justify-between border-b pb-3">
                <div class="flex items-center space-x-2">
                    <span class="text-2xl">📜</span>
                    <h3 class="text-base font-black text-slate-900">Cartiva Group Buying Rules & Guarantee</h3>
                </div>
                <button @click="rulesModalOpen = false" class="text-slate-400 hover:text-slate-600 font-bold text-2xl leading-none">&times;</button>
            </div>

            <div class="space-y-3.5 text-xs text-slate-600 leading-relaxed">
                <div class="p-3.5 rounded-2xl bg-green-50 border border-green-200 text-green-950">
                    <strong class="block font-black text-sm text-[#53a318]">১. ফ্ল্যাট টায়ার সেটেলমেন্ট (Flat Tier Pricing):</strong>
                    গ্রুপে নির্ধারিত বা সর্বোচ্চ আনলক হওয়া টায়ার অনুযায়ী সকল অংশগ্রহণকারী একক কম মূল্যে পণ্য পাবেন। অতিরিক্ত প্রদত্ত টাকা তাৎক্ষণিক ওয়ালেটে বা মূল পেমেন্ট মেথডে ফেরত আসবে।
                </div>

                <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-950">
                    <strong class="block font-black text-sm text-amber-800">২. ব্যর্থ গ্রুপের ১০০% রিফান্ড (Failed Groups Policy):</strong>
                    কাউন্টডাউন শেষ হওয়ার আগে ন্যূনতম সদস্য টার্গেট পূরণ না হলে অর্ডার স্ট্যাটাস স্বয়ংক্রিয়ভাবে বাতিল হবে এবং সম্পূর্ণ প্রিপেইড পেমেন্ট তাৎক্ষণিক রিফান্ড হবে।
                </div>

                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800">
                    <strong class="block font-black text-sm">৩. লজিস্টিকস ও ঠিকানা লক (Shipping Address Lockdown):</strong>
                    গ্রুপ সফলভাবে সম্পন্ন হওয়ার সাথে সাথে স্বয়ংক্রিয় কুরিয়ার রাউটিং শুরু হয়, তাই সফল গ্রুপের পর ডেলিভারি অ্যাড্রেস পরিবর্তন গ্রহণযোগ্য নয়।
                </div>

                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800">
                    <strong class="block font-black text-sm">৪. ডিফেক্ট হ্যান্ডলিং (Defect Replacement):</strong>
                    পণ্য কোনো কারণে ভাঙা বা ত্রুটিযুক্ত পেলে ৪৮ ঘণ্টার মধ্যে আনবক্সিং প্রমাণ জমা দিলে সরাসরি রিপ্লেসমেন্ট প্রদান করা হবে।
                </div>
            </div>

            <button type="button" @click="rulesModalOpen = false" class="w-full py-3 bg-[#53a318] hover:bg-[#468c13] text-white font-bold rounded-xl text-xs transition-colors">
                I Understand & Agree
            </button>
        </div>
    </div>


    <!-- Floating Copy Toast Notification -->
    <div x-show="copiedToast" x-cloak 
         class="fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3 rounded-2xl shadow-2xl border border-white/10 flex items-center space-x-2 text-xs font-bold animate-in slide-in-from-bottom duration-300">
        <svg class="w-4 h-4 text-[#84cc16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
        <span>গ্রুপ লিংক কপি করা হয়েছে! বন্ধুদের সাথে শেয়ার করুন।</span>
    </div>

