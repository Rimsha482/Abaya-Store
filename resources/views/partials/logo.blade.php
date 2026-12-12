@props(['light' => false, 'compact' => false])

<div class="d-inline-flex align-items-center gap-2 {{ $attributes->get('class') }}">
    <!-- Custom Alrimsh Abaya Store SVG Emblem -->
    <svg width="{{ $compact ? '36' : '44' }}" height="{{ $compact ? '36' : '44' }}" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="flex-shrink: 0;">
        <defs>
            <linearGradient id="alrimshGold" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#E5C57F"/>
                <stop offset="50%" stop-color="#C5A059"/>
                <stop offset="100%" stop-color="#9A7634"/>
            </linearGradient>
        </defs>
        <!-- Outer Octagonal/Diamond Luxury Frame -->
        <rect x="4" y="4" width="56" height="56" rx="14" fill="{{ $light ? '#181614' : 'currentColor' }}" fill-opacity="{{ $light ? '0.6' : '0.06' }}" stroke="url(#alrimshGold)" stroke-width="2.2"/>
        <!-- Crescent Moon Accent -->
        <path d="M44 17C38.5 17 34 21.5 34 27C34 32.5 38.5 37 44 37C41 39 37 39.5 33.5 37.5C28.8 34.8 27 28.8 29.5 24C31.8 19.6 37 17.5 41.8 18.7" stroke="url(#alrimshGold)" stroke-width="1.8" stroke-linecap="round" opacity="0.55"/>
        <!-- Stylized 'A' Monogram for Alrimsh -->
        <path d="M21 46L32 18L43 46" stroke="url(#alrimshGold)" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M25.5 36.5H38.5" stroke="url(#alrimshGold)" stroke-width="2.6" stroke-linecap="round"/>
        <!-- Crown Diamond Dot -->
        <path d="M32 10L34.5 13L32 16L29.5 13L32 10Z" fill="url(#alrimshGold)"/>
    </svg>

    <div class="d-flex flex-column text-start lh-1">
        <span class="font-cinzel fw-bold {{ $light ? 'text-white' : 'brand-title-text' }}" style="font-size: {{ $compact ? '1.1rem' : '1.32rem' }}; letter-spacing: 2.2px;">
            ALRIMSH
        </span>
        <span style="font-size: 0.62rem; letter-spacing: 2.8px; color: #c5a059; font-weight: 700; text-transform: uppercase; margin-top: 3px;">
            ABAYA STORE
        </span>
    </div>
</div>
