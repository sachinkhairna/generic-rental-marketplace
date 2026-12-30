@php
    $locales = config('locales.supported', [
        'en' => ['name' => 'English', 'native' => 'English', 'short' => 'EN', 'flag' => '🇬🇧'],
        'hi' => ['name' => 'Hindi', 'native' => 'हिन्दी', 'short' => 'HI', 'flag' => '🇮🇳'],
        'mr' => ['name' => 'Marathi', 'native' => 'मराठी', 'short' => 'MR', 'flag' => '🇮🇳'],
        'gu' => ['name' => 'Gujarati', 'native' => 'ગુજરાતી', 'short' => 'GU', 'flag' => '🇮🇳'],
    ]);
    $currentLocale = app()->getLocale();
    $currentInfo = $locales[$currentLocale] ?? $locales['en'];
    $variant = $variant ?? 'light';
@endphp

@if ($variant === 'pills')
    <div class="flex flex-wrap items-center gap-1.5">
        @foreach ($locales as $code => $lang)
            <a href="{{ route('locale.switch', $code) }}"
                class="px-2.5 py-1 rounded-full text-xs font-semibold transition {{ $currentLocale === $code ? 'bg-blue-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                {{ $lang['native'] }}
            </a>
        @endforeach
    </div>
@else
    @once
        <style>
            .lang-switcher-wrap {
                position: relative;
                display: inline-block;
                text-align: left;
                z-index: 200;
            }
            .lang-switcher-menu {
                display: none;
                position: absolute;
                right: 0;
                top: 100%;
                padding-top: 6px;
                width: 176px;
                z-index: 9999;
            }
            .lang-switcher-wrap:hover .lang-switcher-menu,
            .lang-switcher-wrap.is-open .lang-switcher-menu {
                display: block;
            }
        </style>
        <script>
            function toggleLangMenu(btn, event) {
                event.stopPropagation();
                const wrapper = btn.closest('[data-lang-switcher]');
                if (!wrapper) return;

                const wasOpen = wrapper.classList.contains('is-open');
                document.querySelectorAll('[data-lang-switcher]').forEach(function (el) {
                    el.classList.remove('is-open');
                    const b = el.querySelector('button');
                    if (b) b.setAttribute('aria-expanded', 'false');
                });

                if (!wasOpen) {
                    wrapper.classList.add('is-open');
                    btn.setAttribute('aria-expanded', 'true');
                }
            }

            document.addEventListener('click', function (e) {
                if (!e.target.closest('[data-lang-switcher]')) {
                    document.querySelectorAll('[data-lang-switcher]').forEach(function (el) {
                        el.classList.remove('is-open');
                        const b = el.querySelector('button');
                        if (b) b.setAttribute('aria-expanded', 'false');
                    });
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('[data-lang-switcher]').forEach(function (el) {
                        el.classList.remove('is-open');
                        const b = el.querySelector('button');
                        if (b) b.setAttribute('aria-expanded', 'false');
                    });
                }
            });
        </script>
    @endonce

    <div class="lang-switcher-wrap" data-lang-switcher>
        <button type="button"
            onclick="toggleLangMenu(this, event)"
            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold transition {{ $variant === 'dark' ? 'bg-blue-800 text-white hover:bg-blue-700 border border-blue-700' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-200' }}"
            aria-expanded="false"
            aria-label="{{ __('Language') }}">
            <svg class="w-4 h-4 {{ $variant === 'dark' ? 'text-blue-200' : 'text-blue-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
            </svg>
            <span>{{ $currentInfo['native'] }}</span>
            <svg class="w-3.5 h-3.5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <div class="lang-switcher-menu" data-lang-menu>
            <div class="bg-white rounded-xl shadow-xl border border-gray-200 py-1 overflow-hidden">
                @foreach ($locales as $code => $lang)
                    <a href="{{ route('locale.switch', $code) }}"
                        class="flex items-center justify-between px-3 py-2 text-xs font-medium transition {{ $currentLocale === $code ? 'bg-blue-50 text-blue-700 font-bold' : 'text-gray-700 hover:bg-gray-50 hover:text-blue-600' }}">
                        <span>{{ $lang['native'] }}</span>
                        <span class="text-xs uppercase text-gray-400">{{ $lang['short'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endif
