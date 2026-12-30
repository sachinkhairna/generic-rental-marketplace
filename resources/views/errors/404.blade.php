@extends('layouts.customer')

@section('title', 'Page Not Found (404) - RentalPro')
@section('related_products_rendered', '1')

@section('content')
    <section class="bg-white py-12 sm:py-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <div class="max-w-5xl mx-auto">
            <div class="relative mx-auto max-w-4xl py-16 sm:py-24 px-6 sm:px-14 flex flex-col items-center justify-center text-center">

                {{-- Organic Curved Backdrop & Dotted Road Illustration (Inspired by Turo 404, 100% pure inline SVG) --}}
                <svg class="absolute inset-0 w-full h-full pointer-events-none select-none" viewBox="0 0 900 520" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet">
                    {{-- Soft Warm Blob Shape --}}
                    <path d="M170 250C155 155 245 78 365 72C485 66 565 110 660 112C760 114 845 170 835 275C825 385 715 445 570 432C440 420 355 462 248 430C165 405 182 325 170 250Z"
                        fill="#F9F7F2"/>

                    {{-- Top-Left Purple Striped Decorative Circle --}}
                    <defs>
                        <pattern id="purpleStripes404" width="8" height="8" patternTransform="rotate(-38 0 0)" patternUnits="userSpaceOnUse">
                            <line x1="0" y1="0" x2="0" y2="8" stroke="#6D4AFF" stroke-width="2.5" stroke-opacity="0.55" />
                        </pattern>
                        <pattern id="dotsRoad404" width="14" height="14" patternUnits="userSpaceOnUse">
                            <circle cx="3" cy="3" r="1.4" fill="#311F54" fill-opacity="0.35" />
                            <circle cx="10" cy="9" r="1.2" fill="#311F54" fill-opacity="0.28" />
                        </pattern>
                    </defs>
                    <circle cx="132" cy="112" r="56" fill="#C7B8FF" fill-opacity="0.65" />
                    <circle cx="118" cy="134" r="52" fill="url(#purpleStripes404)" />

                    {{-- Bottom-Left Wavy Peach Accent --}}
                    <circle cx="176" cy="458" r="46" fill="#FDE2D8" fill-opacity="0.85" />
                    <path d="M108 424 Q 124 410, 140 424 T 172 424 T 204 424" stroke="#311F54" stroke-width="1.8" stroke-opacity="0.5" fill="none" />
                    <path d="M108 436 Q 124 422, 140 436 T 172 436 T 204 436" stroke="#311F54" stroke-width="1.8" stroke-opacity="0.5" fill="none" />
                    <path d="M108 448 Q 124 434, 140 448 T 172 448 T 204 448" stroke="#311F54" stroke-width="1.8" stroke-opacity="0.5" fill="none" />

                    {{-- Dotted Curve Road Path --}}
                    <path d="M148 188 C 82 290, 165 445, 360 448 C 520 450, 680 398, 745 318"
                        stroke="url(#dotsRoad404)" stroke-width="26" stroke-linecap="round" fill="none" />

                    {{-- Bottom-Right Soft Lavender Blob --}}
                    <ellipse cx="758" cy="422" rx="46" ry="30" transform="rotate(-18 758 422)" fill="#D8CEFF" fill-opacity="0.65" />

                    {{-- Subtle Tire Tracks Leading to Vehicle --}}
                    <path d="M685 330 L768 186" stroke="#E2DFD7" stroke-width="2" stroke-dasharray="6 4" />
                    <path d="M712 346 L795 202" stroke="#E2DFD7" stroke-width="2" stroke-dasharray="6 4" />
                </svg>

                {{-- Center Typography & Action --}}
                <div class="relative z-10 max-w-lg mx-auto">
                    <span class="inline-block px-3 py-1 rounded-full bg-[#F3F0FA] text-[#311F54] text-xs font-extrabold tracking-widest uppercase mb-4">
                        404 • Page Not Found
                    </span>

                    <h1 class="font-display text-4xl sm:text-5xl md:text-[54px] font-black text-[#1C1C28] leading-[1.08] tracking-tight mb-4">
                        There’s nothing down this road
                    </h1>

                    <p class="text-base sm:text-lg text-gray-600 mb-7">
                        We can’t find what you’re looking for.
                    </p>

                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('customer.search', ['mode' => 'rent']) }}"
                            class="inline-flex items-center justify-center px-7 py-3.5 rounded-lg bg-[#593CFB] hover:bg-[#452BD6] text-white font-bold text-sm sm:text-base shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition">
                            Browse rentals
                        </a>
                        <a href="{{ route('customer.home') }}"
                            class="inline-flex items-center justify-center px-6 py-3.5 rounded-lg bg-white border border-gray-300 hover:border-[#00898F] text-[#1C1C28] hover:text-[#00898F] font-semibold text-sm sm:text-base transition">
                            Back to Home
                        </a>
                    </div>
                </div>

                {{-- Interactive Top-Down Stylized Vehicle ("Click to drive") --}}
                <button type="button" onclick="driveLostCar404(this)"
                    class="hidden sm:flex flex-col items-center gap-1.5 absolute bottom-6 right-10 z-20 group focus:outline-none"
                    title="Click to drive">
                    <svg id="lostCar404Svg" class="w-16 h-24 transform rotate-[28deg] transition-transform duration-700 ease-in-out drop-shadow-md group-hover:scale-105"
                        viewBox="0 0 64 110" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="10" y="6" width="44" height="98" rx="18" fill="#E5E7EB" stroke="#4B5563" stroke-width="2"/>
                        <rect x="15" y="18" width="34" height="70" rx="12" fill="#F9FAFB" stroke="#9CA3AF" stroke-width="1.5"/>
                        <path d="M18 34 C 24 26, 40 26, 46 34 L 44 48 L 20 48 Z" fill="#1F2937"/>
                        <path d="M20 72 L 44 72 L 42 84 C 38 88, 26 88, 22 84 Z" fill="#1F2937"/>
                        <rect x="19" y="49" width="26" height="22" rx="6" fill="#00898F" fill-opacity="0.9"/>
                        <rect x="14" y="8" width="9" height="4" rx="2" fill="#FDE047"/>
                        <rect x="41" y="8" width="9" height="4" rx="2" fill="#FDE047"/>
                    </svg>
                    <span id="lostCarLabel404" class="text-[11px] font-medium text-gray-500 group-hover:text-[#311F54] transition">
                        Click to drive
                    </span>
                </button>
            </div>
        </div>
    </section>

    <script>
        function driveLostCar404(btn) {
            const car = document.getElementById('lostCar404Svg');
            const label = document.getElementById('lostCarLabel404');
            if (!car) return;

            car.style.transform = 'translate(48px, -84px) rotate(28deg) scale(0.92)';
            if (label) label.textContent = 'Heading home...';

            setTimeout(() => {
                window.location.href = "{{ route('customer.search', ['mode' => 'rent']) }}";
            }, 550);
        }
    </script>
@endsection
