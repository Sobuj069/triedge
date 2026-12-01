<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $company['name'] }} | Solar EPC, BESS &amp; Industrial Energy</title>
    <meta name="description" content="{{ $company['hero_subtitle'] }} — {{ $company['tagline'] }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="bg-white text-slate-900 antialiased selection:bg-slate-900 selection:text-white"
    x-data="solarPortfolio({
        products: {{ Js::from($products) }},
        leaders: {{ Js::from($leaders) }},
        defaultInterest: {{ Js::from($company['enquiry_interests'][0]) }}
    })"
>
    {{-- Minimal Logo-Only TriEdge Preloader --}}
    <div
        x-show="pageLoading"
        x-transition:leave="transition ease-out duration-500"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-105"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-white"
        aria-label="Loading"
    >
        <div class="relative flex h-28 w-28 items-center justify-center">
            <svg class="loader-ring absolute inset-0 h-full w-full" viewBox="0 0 100 100" fill="none">
                <circle cx="50" cy="50" r="45" stroke="#e2e8f0" stroke-width="2.5" />
                <path d="M50 5 A45 45 0 0 1 95 50" stroke="#0f2942" stroke-width="3" stroke-linecap="round" />
                <path d="M95 50 A45 45 0 0 1 65 92.5" stroke="#d97706" stroke-width="3" stroke-linecap="round" />
            </svg>
            <img
                src="{{ asset('images/logo.png') }}"
                alt="TriEdge Ventures Logo"
                class="loader-logo-pulse h-14 w-auto object-contain"
            >
        </div>
    </div>

    {{-- Motion Scroll Progress Hairline --}}
    <div data-motion-progress class="fixed left-0 top-0 z-50 h-[2.5px] w-full origin-left scale-x-0 bg-amber-600"></div>

    {{-- Crisp White Header with Clear TriEdge Logo --}}
    <header class="sticky top-0 z-40 border-b border-slate-100 bg-white/95 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2.5 sm:px-6 sm:py-3 lg:px-8">
            <a href="#hero" class="flex items-center gap-2.5 sm:gap-3">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="TriEdge Ventures Logo"
                    class="h-9 w-auto object-contain sm:h-11"
                >
                <div class="leading-tight">
                    <span class="font-display text-sm font-bold text-slate-950 sm:text-base">TriEdge Ventures Ltd.</span>
                    <span class="block text-[10px] font-medium text-slate-500 sm:text-[11px]">Built to Perform. Built to Scale.</span>
                </div>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 lg:flex">
                <a href="#products" class="transition hover:text-slate-950">Products</a>
                <a href="#solutions" class="transition hover:text-slate-950">Solutions</a>
                <a href="#solar-twin" class="transition hover:text-slate-950">3D Model</a>
                <a href="#leadership" class="transition hover:text-slate-950">Leadership</a>
                <a href="#contact" class="transition hover:text-slate-950">Contact</a>
                <a href="#contact" class="rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">
                    Get Quote
                </a>
            </nav>

            <button
                type="button"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-700 lg:hidden"
                x-on:click="mobileNavOpen = !mobileNavOpen"
                aria-label="Toggle Menu"
            >
                <svg x-show="!mobileNavOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg x-show="mobileNavOpen" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div x-show="mobileNavOpen" x-transition x-cloak class="border-t border-slate-100 bg-white px-4 py-4 shadow-lg lg:hidden">
            <div class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                <a href="#products" x-on:click="mobileNavOpen = false" class="rounded-xl px-3 py-2.5 hover:bg-slate-50">Products</a>
                <a href="#solutions" x-on:click="mobileNavOpen = false" class="rounded-xl px-3 py-2.5 hover:bg-slate-50">Solutions</a>
                <a href="#solar-twin" x-on:click="mobileNavOpen = false" class="rounded-xl px-3 py-2.5 hover:bg-slate-50">3D Model</a>
                <a href="#leadership" x-on:click="mobileNavOpen = false" class="rounded-xl px-3 py-2.5 hover:bg-slate-50">Leadership</a>
                <a href="#contact" x-on:click="mobileNavOpen = false" class="mt-2 rounded-full bg-slate-950 px-5 py-2.5 text-center text-xs font-semibold text-white">Get Quote</a>
            </div>
        </div>
    </header>

    {{-- Full-Bleed Vivid 3D Architectural Solar Banner Hero (Clean, unobstructed bottom!) --}}
    <section id="hero" class="relative w-full overflow-hidden bg-slate-100 sm:h-[82vh] sm:min-h-[560px]">
        <img
            data-hero-parallax
            src="{{ asset('images/solar/hero-solar-plant.jpg') }}"
            alt="TriEdge Ventures 3D Industrial Solar Plant and BESS"
            class="absolute inset-0 h-full w-full object-cover object-[62%_78%] contrast-[1.06] saturate-[1.1] sm:object-center"
        >

        <div class="relative z-10 mx-auto flex max-w-7xl flex-col justify-center px-4 py-10 sm:h-full sm:px-6 lg:px-8">
            <div class="transparent-banner-panel w-full max-w-lg rounded-[24px] p-5 sm:rounded-[28px] sm:p-8">
                <p data-hero-stagger class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-700 sm:text-[11px]">
                    SREDA &amp; BREB Approved • Dhaka
                </p>
                <h1 data-hero-stagger class="mt-2 font-display text-[2rem] font-bold leading-[1.1] text-slate-950 drop-shadow-[0_1px_12px_rgba(255,255,255,0.95)] sm:text-5xl">
                    Solar Power.<br>
                    <span class="inline-flex min-h-[1.18em] items-baseline">
                        <span x-text="typedText">Built to Scale.</span><span class="typing-cursor" aria-hidden="true"></span>
                    </span>
                </h1>
                <p data-hero-stagger class="mt-2.5 text-xs font-medium text-slate-800 drop-shadow-[0_1px_8px_rgba(255,255,255,0.95)] sm:mt-3 sm:text-sm">
                    C&amp;I Solar EPC, LONGi PV &amp; Haier Energy BESS.
                </p>
                <div data-hero-stagger class="mt-5 flex flex-wrap gap-2.5 sm:mt-6">
                    <a href="#products" class="rounded-full bg-slate-950 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-amber-600 sm:px-6 sm:text-sm">
                        Explore Products
                    </a>
                    <a href="#solar-twin" class="rounded-full border border-slate-900/20 bg-white/55 px-5 py-2.5 text-xs font-semibold text-slate-950 backdrop-blur-md transition hover:bg-white sm:px-6 sm:text-sm">
                        View 3D Model
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Infinite Scrolling Partner Logo Marquee Strip --}}
    <section aria-label="Strategic Partners and Approvals" class="border-y border-slate-100 bg-white py-5 sm:py-6">
        <div class="marquee-wrapper mx-auto max-w-7xl overflow-hidden">
            <div class="marquee-track items-center gap-10 sm:gap-16">
                @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                    <div class="flex shrink-0 items-center gap-10 pr-10 sm:gap-16 sm:pr-16">
                        {{-- LONGi --}}
                        <div class="flex items-center gap-2.5 opacity-80 transition hover:opacity-100">
                            <svg class="h-6 w-6 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <circle cx="12" cy="12" r="5" />
                                <path d="M12 2v3M12 19v3M4.93 4.93l2.12 2.12M16.95 16.95l2.12 2.12M2 12h3M19 12h3M4.93 19.07l2.12-2.12M16.95 7.05l2.12-2.12" stroke-linecap="round" />
                            </svg>
                            <span class="font-display text-xl font-bold tracking-tight text-slate-900">LONG<span class="text-red-600">i</span></span>
                        </div>

                        {{-- Haier Energy --}}
                        <div class="flex items-center gap-2 opacity-80 transition hover:opacity-100">
                            <span class="font-display text-xl font-extrabold tracking-tight text-[#005aaa]">Haier</span>
                            <span class="rounded bg-[#005aaa]/10 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#005aaa]">Energy</span>
                        </div>

                        {{-- HiTHIUM --}}
                        <div class="flex items-center gap-2 opacity-80 transition hover:opacity-100">
                            <svg class="h-5 w-5 text-emerald-600" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z"/>
                            </svg>
                            <span class="font-display text-lg font-extrabold tracking-wider text-slate-900">HiTHIUM</span>
                        </div>

                        {{-- Vestwoods --}}
                        <div class="flex items-center gap-2 opacity-80 transition hover:opacity-100">
                            <span class="h-2.5 w-2.5 rounded-sm bg-emerald-600"></span>
                            <span class="font-display text-lg font-bold tracking-wide text-slate-800">VESTWOODS</span>
                        </div>

                        {{-- SREDA --}}
                        <div class="flex items-center gap-2 opacity-80 transition hover:opacity-100">
                            <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M12 22c4-4 8-7.5 8-12a8 8 0 10-16 0c0 4.5 4 8 8 12z" />
                                <circle cx="12" cy="10" r="2.5" fill="currentColor" />
                            </svg>
                            <span class="font-display text-lg font-bold tracking-wider text-slate-900">SREDA</span>
                        </div>

                        {{-- BREB --}}
                        <div class="flex items-center gap-2 opacity-80 transition hover:opacity-100">
                            <svg class="h-5 w-5 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M12 2L4 6v6c0 5.5 3.4 9.8 8 11 4.6-1.2 8-5.5 8-11V6l-8-4z" />
                            </svg>
                            <span class="font-display text-lg font-bold tracking-wider text-slate-900">BREB</span>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- Visual-First 3D Studio Products Gallery --}}
    <section id="products" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-700">Products</p>
                    <h2 data-text-animate class="mt-1 font-display text-2xl font-bold text-slate-950 sm:text-4xl">Solar Hardware</h2>
                </div>

                <div class="no-scrollbar flex flex-nowrap gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible sm:pb-0">
                    <template x-for="cat in productCategories" :key="cat">
                        <button
                            type="button"
                            x-on:click="activeCategory = cat"
                            :class="activeCategory === cat
                                ? 'bg-slate-950 text-white border-slate-950'
                                : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400'"
                            class="shrink-0 rounded-full border px-4 py-1.5 text-xs font-semibold transition"
                            x-text="cat"
                        ></button>
                    </template>
                </div>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="(product, idx) in filteredProducts" :key="`${activeCategory}-${product.slug}`">
                    <article
                        x-init="observeProductCard($el, idx)"
                        data-tilt-card
                        class="studio-card flex flex-col overflow-hidden rounded-[22px]"
                    >
                        <div class="studio-media-frame relative aspect-[4/3] w-full">
                            <img :src="product.image" :alt="product.name" loading="lazy" class="h-full w-full object-cover contrast-[1.03]">
                            <span class="absolute left-3.5 top-3.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-slate-900 shadow-sm" x-text="product.brand"></span>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <div class="font-mono text-[11px] font-semibold text-amber-700" x-text="product.power_rating"></div>
                                <h3 class="mt-1 font-display text-lg font-bold text-slate-950" x-text="product.name"></h3>
                            </div>

                            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3.5">
                                <button type="button" x-on:click="openProductModal(product)" class="text-xs font-semibold text-slate-600 hover:text-slate-950">Specs →</button>
                                <button type="button" x-on:click="requestProductQuote(product)" class="rounded-full bg-slate-950 px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-amber-600">Quote</button>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>

    {{-- Full-Width Vivid Panoramic Banners --}}
    <section id="solutions" class="space-y-6 bg-[#fafafa] py-14 sm:space-y-8 sm:py-20">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:space-y-8 sm:px-6 lg:px-8">

            {{-- Banner 1: Rooftop Solar EPC --}}
            <div data-reveal class="group relative h-[320px] overflow-hidden rounded-[22px] border border-slate-200 shadow-sm sm:h-[460px] sm:rounded-[28px]">
                <img src="{{ asset('images/solar/showcase-rooftop.jpg') }}" alt="Commercial Rooftop Solar EPC" class="h-full w-full object-cover contrast-[1.05] saturate-[1.08] transition duration-700 group-hover:scale-[1.03]">
                <div class="transparent-banner-panel absolute inset-x-4 bottom-4 rounded-2xl p-4 sm:inset-x-auto sm:bottom-8 sm:left-8 sm:max-w-sm sm:p-6">
                    <span class="inline-block rounded-full bg-white/75 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.16em] text-amber-800 sm:text-[11px]">Turnkey EPC</span>
                    <h2 data-text-animate class="mt-1.5 font-display text-xl font-bold text-slate-950 drop-shadow-[0_1px_10px_rgba(255,255,255,0.95)] sm:text-3xl">Rooftop Solar EPC</h2>
                    <a href="#contact" class="mt-3 inline-block rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white transition hover:bg-amber-600 sm:mt-4">Book Site Audit</a>
                </div>
            </div>

            {{-- Banner 2: C&I Energy Storage --}}
            <div data-reveal class="group relative h-[320px] overflow-hidden rounded-[22px] border border-slate-200 shadow-sm sm:h-[460px] sm:rounded-[28px]">
                <img src="{{ asset('images/solar/product-bess.jpg') }}" alt="C&I Battery Energy Storage System" class="h-full w-full object-cover contrast-[1.05] saturate-[1.08] transition duration-700 group-hover:scale-[1.03]">
                <div class="transparent-banner-panel absolute inset-x-4 bottom-4 rounded-2xl p-4 sm:inset-x-auto sm:bottom-8 sm:right-8 sm:max-w-sm sm:p-6">
                    <span class="inline-block rounded-full bg-white/75 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-800 sm:text-[11px]">Haier Energy &amp; HiTHIUM</span>
                    <h2 data-text-animate class="mt-1.5 font-display text-xl font-bold text-slate-950 drop-shadow-[0_1px_10px_rgba(255,255,255,0.95)] sm:text-3xl">C&amp;I Energy Storage</h2>
                    <a href="#products" class="mt-3 inline-block rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700 sm:mt-4">View BESS Models</a>
                </div>
            </div>

            {{-- Banner 3: Editorial Full-Scale Solar Photo + Clean White Swiss Architectural Index --}}
            <div data-reveal class="overflow-hidden rounded-[22px] border border-slate-200 bg-white shadow-sm sm:rounded-[28px]">
                {{-- Pure Uncluttered Solar Farm Photograph --}}
                <div class="group relative h-[280px] w-full overflow-hidden sm:h-[420px]">
                    <img
                        src="{{ asset('images/solar/banner-solar-farm.jpg') }}"
                        alt="Utility-Scale Solar Power Array"
                        class="h-full w-full object-cover object-center contrast-[1.04] saturate-[1.06] transition duration-700 group-hover:scale-[1.03]"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-950/15 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 sm:p-10">
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-300">Integrated Platform</span>
                        <h2 data-text-animate class="mt-1 font-display text-2xl font-bold text-white sm:text-4xl">Six Industrial Pillars</h2>
                    </div>
                </div>

                {{-- Crisp Pure-White Editorial Hairline Grid (No floating AI glass boxes) --}}
                <div class="grid divide-y divide-slate-200 bg-white sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-3">
                    @php
                        $shortNotes = [
                            '01' => 'Crude, refined petroleum & LNG/LPG',
                            '02' => 'Utility solar, C&I rooftops & BESS',
                            '03' => 'Industrial zones & logistics hubs',
                            '04' => 'Turnkey engineering, grid tie & O&M',
                            '05' => 'Global OEM sourcing & freight',
                            '06' => 'Joint ventures & strategic alliances',
                        ];
                    @endphp
                    @foreach($businessPillars as $idx => $pillar)
                        <a
                            href="#contact"
                            class="group/item flex items-start justify-between gap-4 border-slate-200 p-6 transition-colors hover:bg-slate-50/90 sm:border-b sm:border-r sm:p-7"
                        >
                            <div>
                                <div class="font-mono text-xs font-semibold text-slate-400 transition-colors group-hover/item:text-amber-700">
                                    {{ $pillar['number'] }}
                                </div>
                                <h3 class="mt-2 font-display text-base font-bold text-slate-950">
                                    {{ $pillar['title'] }}
                                </h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $shortNotes[$pillar['number']] ?? $pillar['tag'] }}
                                </p>
                            </div>
                            <span class="mt-1 text-sm text-slate-300 transition-all group-hover/item:translate-x-1 group-hover/item:text-slate-900">→</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Pure, Clean, Animated Real 3D Solar Plant & Centrifugal Irrigation Model --}}
    <section id="solar-twin" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-wrap items-end justify-between gap-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-700">Interactive 3D Model</p>
                    <h2 data-text-animate class="mt-1 font-display text-2xl font-bold text-slate-950 sm:text-4xl">Solar Plant &amp; Centrifugal Irrigation</h2>
                </div>
                <span class="text-xs font-medium text-slate-400">Drag to rotate 360°</span>
            </div>

            <div data-reveal class="mt-2 h-[360px] w-full cursor-grab active:cursor-grabbing sm:mt-4 sm:h-[580px]">
                <div x-ref="solarCanvas" class="h-full w-full"></div>
            </div>
        </div>
    </section>

    {{-- Leadership Portrait Gallery & Animated Number Counters --}}
    <section id="leadership" class="border-t border-slate-100 bg-[#fafafa] py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-700">Leadership</p>
                    <h2 data-text-animate class="mt-1 font-display text-2xl font-bold text-slate-950 sm:text-4xl">Executive Team</h2>
                </div>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 sm:gap-6">
                    @foreach($company['bangladesh_stats'] as $stat)
                        <div class="rounded-2xl border border-slate-200/70 bg-white px-4 py-3 lg:border-0 lg:bg-transparent lg:p-0 lg:text-right">
                            <div data-count-up="{{ $stat['value'] }}" class="font-display text-2xl font-bold text-slate-950 sm:text-3xl">{{ $stat['value'] }}</div>
                            <div class="text-[11px] font-medium text-slate-500">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div data-reveal-group class="mt-8 grid gap-6 sm:mt-10 md:grid-cols-3 md:gap-7">
                @php
                    $leaderCrop = [
                        'shaikh-md-ruhul-amin' => 'object-[52%_64%]',
                        'provas-chandra-das' => 'object-[50%_15%]',
                        'vojon-kumar-saha' => 'object-[60%_46%]',
                    ];
                @endphp
                @foreach($leaders as $leader)
                    <article data-reveal-item data-tilt-card class="studio-card overflow-hidden rounded-[22px] sm:rounded-[24px]">
                        <div class="studio-media-frame h-72 w-full sm:h-80">
                            <img
                                src="{{ asset(ltrim($leader->photo, '/')) }}"
                                alt="{{ $leader->name }}"
                                class="h-full w-full object-cover {{ $leaderCrop[$leader->slug] ?? 'object-center' }}"
                            >
                        </div>
                        <div class="p-5">
                            <div class="text-xs font-semibold text-amber-700">{{ $leader->role }}</div>
                            <h3 class="mt-0.5 font-display text-lg font-bold text-slate-950">{{ $leader->name }}</h3>

                            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs font-semibold">
                                <div class="flex items-center gap-3">
                                    <a href="mailto:{{ $leader->email }}" class="text-slate-500 hover:text-slate-950">Email</a>
                                    @if($leader->linkedin_url)
                                        <a href="{{ $leader->linkedin_url }}" target="_blank" rel="noopener" class="text-sky-700 hover:underline">LinkedIn ↗</a>
                                    @endif
                                </div>
                                <button type="button" x-on:click="openLeader({{ Js::from($leader) }})" class="text-slate-950 hover:text-amber-700">Bio →</button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Clean Light Architectural Contact, Embedded Google Map & Project Quote Studio --}}
    <section id="contact" class="bg-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-[0_24px_60px_-30px_rgba(15,23,42,0.12)] sm:rounded-[32px]">
                <div class="grid lg:grid-cols-12">
                    {{-- Left Panel: Clean Simple Light Surface + Live Google Map --}}
                    <div class="flex flex-col justify-between border-b border-slate-200 bg-[#f8f9fb] p-6 sm:p-10 lg:col-span-5 lg:border-b-0 lg:border-r">
                        <div>
                            <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold text-slate-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Uttara HQ • Dhaka-1230
                            </span>

                            <h2 data-text-animate class="mt-4 font-display text-3xl font-bold leading-tight text-slate-950 sm:text-4xl">
                                Get a Solar Quote.
                            </h2>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                                Share your facility capacity or equipment needs — our Dhaka engineering desk responds promptly.
                            </p>

                            {{-- Simple Clean Contact Rows --}}
                            <div class="mt-6 space-y-2.5">
                                <a href="tel:{{ str_replace(' ', '', $company['phone']) }}" class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white p-3.5 transition hover:border-slate-300">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Corporate &amp; Solar Sales</div>
                                        <div class="text-xs font-semibold text-slate-900 sm:text-sm">{{ $company['phone'] }} • {{ $company['sales_phone'] }}</div>
                                    </div>
                                </a>

                                <a href="mailto:{{ $company['email'] }}" class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white p-3.5 transition hover:border-slate-300">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Email</div>
                                        <div class="truncate text-xs font-semibold text-slate-900 sm:text-sm">{{ $company['email'] }}</div>
                                    </div>
                                </a>
                            </div>

                            {{-- Embedded Interactive Google Map for TriEdge Ventures Uttara HQ --}}
                            <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                                <iframe
                                    title="TriEdge Ventures Ltd. Location Map - Uttara, Dhaka"
                                    src="https://maps.google.com/maps?q=TriEdge%20Ventures%20House%205%20Road%20No%2020%20Sector%203%20Uttara%20Dhaka%201230&t=&z=16&ie=UTF8&iwloc=&output=embed"
                                    class="h-48 w-full border-0 sm:h-52"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen
                                ></iframe>
                                <div class="flex items-center justify-between gap-2 border-t border-slate-100 px-3.5 py-2.5 text-xs">
                                    <span class="truncate font-medium text-slate-600">House # 5, Road # 20, Sector # 03, Uttara</span>
                                    <a href="{{ $company['google_maps_query'] }}" target="_blank" rel="noopener" class="shrink-0 font-semibold text-amber-700 hover:underline">
                                        Directions ↗
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center gap-2.5 pt-2">
                            <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 transition hover:border-[#1877F2] hover:bg-[#1877F2] hover:text-white">
                                <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M22 12.07C22 6.48 17.52 2 12 2S2 6.48 2 12.07c0 5.02 3.66 9.18 8.44 9.93v-7.03H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.44 2.9h-2.34V22c4.78-.75 8.43-4.91 8.43-9.93z"/></svg>
                            </a>
                            <a href="{{ $company['linkedin_md'] }}" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 transition hover:border-[#0A66C2] hover:bg-[#0A66C2] hover:text-white">
                                <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                            </a>
                            <a href="https://wa.me/8801755521596" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 transition hover:border-[#25D366] hover:bg-[#25D366] hover:text-white">
                                <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m5.81 13.98c-.24.68-1.42 1.31-1.96 1.39-.5.08-1.14.11-1.84-.11-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.29-5.06-4.49-.15-.2-1.21-1.61-1.21-3.07 0-1.46.77-2.18 1.04-2.48.27-.3.6-.37.8-.37.2 0 .4 0 .57.01.18.01.43-.07.67.51.25.6.84 2.06.92 2.21.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.39-.45.52-.15.15-.3.31-.13.61.17.3.77 1.27 1.65 2.05 1.13 1.01 2.09 1.32 2.39 1.47.3.15.47.12.65-.07.17-.2.74-.87.94-1.17.2-.3.4-.25.67-.15.27.1 1.74.82 2.04.97.3.15.5.22.57.35.07.12.07.72-.17 1.4z"/></svg>
                            </a>
                            <a href="{{ $company['website'] }}" target="_blank" rel="noopener" aria-label="Official Website" title="Official Website" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 transition hover:border-slate-950 hover:bg-slate-950 hover:text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            </a>
                        </div>
                    </div>

                    {{-- Right Interactive Form Panel --}}
                    <div class="bg-white p-6 sm:p-10 lg:col-span-7">
                        <div x-show="submitSuccess" x-transition x-cloak class="mb-5 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm font-medium text-emerald-900">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs text-white">✓</span>
                            <span x-text="submitSuccess"></span>
                        </div>
                        <div x-show="submitErrors.general" x-transition x-cloak class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" x-text="submitErrors.general?.[0]"></div>

                        <form x-on:submit.prevent="submitEnquiry()" class="space-y-6">
                            {{-- Interactive Interest Chips --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">1. Select Solution</label>
                                <div class="mt-2.5 flex flex-wrap gap-2">
                                    <template x-for="chip in interestChips" :key="chip.value">
                                        <button
                                            type="button"
                                            x-on:click="enquiry.interest = chip.value"
                                            :class="enquiry.interest === chip.value
                                                ? 'border-slate-950 bg-slate-950 text-white shadow-sm'
                                                : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-400 hover:bg-white'"
                                            class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition"
                                            x-text="chip.label"
                                        ></button>
                                    </template>
                                </div>
                            </div>

                            {{-- Project Scale Selector --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">2. Estimated Capacity</label>
                                <div class="mt-2.5 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                    <template x-for="scale in scaleOptions" :key="scale">
                                        <button
                                            type="button"
                                            x-on:click="selectedScale = scale"
                                            :class="selectedScale === scale
                                                ? 'border-amber-600 bg-amber-50 text-amber-900'
                                                : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300'"
                                            class="rounded-xl border px-3 py-2 text-center text-xs font-semibold transition"
                                            x-text="scale"
                                        ></button>
                                    </template>
                                </div>
                            </div>

                            {{-- Clean Modern Inputs --}}
                            <div class="space-y-3.5">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">3. Your Details</label>
                                <div class="grid gap-3.5 sm:grid-cols-2">
                                    <div>
                                        <input type="text" x-model="enquiry.name" required placeholder="Full Name *" class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-slate-950 focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-950/5">
                                        <p x-show="submitErrors.name" class="mt-1 text-xs text-rose-600" x-text="submitErrors.name?.[0]"></p>
                                    </div>
                                    <div>
                                        <input type="email" x-model="enquiry.email" required placeholder="Work Email *" class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-slate-950 focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-950/5">
                                        <p x-show="submitErrors.email" class="mt-1 text-xs text-rose-600" x-text="submitErrors.email?.[0]"></p>
                                    </div>
                                </div>
                                <div class="grid gap-3.5 sm:grid-cols-2">
                                    <input type="text" x-model="enquiry.company" placeholder="Company / Factory Name" class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-slate-950 focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-950/5">
                                    <input type="text" x-model="enquiry.phone" placeholder="Phone / WhatsApp (+880...)" class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-slate-950 focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-950/5">
                                </div>
                                <div>
                                    <textarea rows="3" x-model="enquiry.message" required placeholder="Brief project location, roof size, or specific LONGi / Haier model *" class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-slate-950 focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-950/5"></textarea>
                                    <p x-show="submitErrors.message" class="mt-1 text-xs text-rose-600" x-text="submitErrors.message?.[0]"></p>
                                </div>
                            </div>

                            <button
                                type="submit"
                                :disabled="submitting"
                                class="group inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-slate-950 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-600 disabled:opacity-60"
                            >
                                <span x-show="!submitting">Send Project Brief</span>
                                <span x-show="!submitting" class="transition-transform group-hover:translate-x-1">→</span>
                                <span x-show="submitting" x-cloak>Submitting...</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Product Datasheet Modal --}}
    <div x-show="activeProductModal" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 p-4 backdrop-blur-sm" x-on:keydown.escape.window="closeProductModal()">
        <div x-on:click.outside="closeProductModal()" class="relative max-h-[88vh] w-full max-w-xl overflow-y-auto rounded-[26px] border border-slate-200 bg-white p-6 shadow-2xl sm:p-7">
            <button type="button" x-on:click="closeProductModal()" class="absolute right-5 top-5 rounded-full border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50">✕</button>
            <div class="aspect-[16/10] overflow-hidden rounded-2xl bg-[#f5f6f8]">
                <img :src="activeProductModal?.image || '/images/solar/hero-solar-plant.jpg'" :alt="activeProductModal?.name || 'Product'" class="h-full w-full object-cover">
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs font-semibold text-amber-700">
                <span x-text="activeProductModal?.brand"></span>
                <span>•</span>
                <span x-text="activeProductModal?.partnership_tier"></span>
            </div>
            <h3 class="mt-1 font-display text-2xl font-bold text-slate-950" x-text="activeProductModal?.name"></h3>
            <p class="mt-1 font-mono text-xs text-slate-500" x-text="`${activeProductModal?.model_code} • ${activeProductModal?.power_rating}`"></p>
            <p class="mt-3 text-sm leading-relaxed text-slate-600" x-text="activeProductModal?.summary"></p>
            <div class="mt-5 grid grid-cols-2 gap-2.5">
                <template x-for="(spec, i) in (activeProductModal?.specs || [])" :key="i">
                    <div class="rounded-xl border border-slate-100 bg-[#fafafa] p-3">
                        <div class="text-[11px] text-slate-500" x-text="spec.label"></div>
                        <div class="text-sm font-bold text-slate-950" x-text="spec.value"></div>
                    </div>
                </template>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" x-on:click="closeProductModal()" class="rounded-full border border-slate-200 px-5 py-2 text-xs font-semibold text-slate-700">Close</button>
                <button type="button" x-on:click="requestProductQuote(activeProductModal)" class="rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white hover:bg-amber-600">Request Quote</button>
            </div>
        </div>
    </div>

    {{-- Executive Bio Modal --}}
    <div x-show="activeLeaderModal" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 p-4 backdrop-blur-sm" x-on:keydown.escape.window="closeLeader()">
        <div x-on:click.outside="closeLeader()" class="relative max-h-[88vh] w-full max-w-xl overflow-y-auto rounded-[26px] border border-slate-200 bg-white p-6 shadow-2xl sm:p-8">
            <button type="button" x-on:click="closeLeader()" class="absolute right-5 top-5 rounded-full border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600">✕</button>
            <div class="flex items-center gap-4">
                <img :src="activeLeaderModal?.photo || '/images/logo.png'" :alt="activeLeaderModal?.name || 'Leader'" class="h-20 w-20 rounded-2xl object-cover object-center">
                <div>
                    <div class="text-xs font-semibold text-amber-700" x-text="activeLeaderModal?.role"></div>
                    <h3 class="font-display text-2xl font-bold text-slate-950" x-text="activeLeaderModal?.name"></h3>
                    <p class="text-xs text-slate-500" x-text="activeLeaderModal?.education"></p>
                </div>
            </div>
            <p class="mt-5 text-sm leading-relaxed text-slate-600" x-text="activeLeaderModal?.bio"></p>
            <ul class="mt-4 space-y-1.5">
                <template x-for="(hl, i) in (activeLeaderModal?.highlights || [])" :key="i">
                    <li class="flex items-start gap-2 text-xs text-slate-700">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-slate-900"></span>
                        <span x-text="hl"></span>
                    </li>
                </template>
            </ul>
            <div class="mt-6 flex gap-2 border-t border-slate-100 pt-4">
                <a :href="`mailto:${activeLeaderModal?.email}`" class="rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white">Email</a>
                <a x-show="activeLeaderModal?.linkedin_url" :href="activeLeaderModal?.linkedin_url" target="_blank" rel="noopener" class="rounded-full border border-slate-200 px-5 py-2 text-xs font-semibold text-slate-700">LinkedIn ↗</a>
            </div>
        </div>
    </div>

    {{-- Full Executive Corporate Footer --}}
    <footer class="border-t border-slate-200 bg-[#f8f9fb] pt-16 pb-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-12">
                {{-- Brand & Mission Column --}}
                <div class="lg:col-span-4">
                    <a href="#hero" class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" alt="TriEdge Logo" class="h-11 w-auto object-contain">
                        <div class="leading-tight">
                            <div class="font-display text-base font-bold text-slate-950">{{ $company['name'] }}</div>
                            <div class="text-[11px] font-medium text-slate-500">{{ $company['tagline'] }}</div>
                        </div>
                    </a>

                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-600">
                        Integrated Energy, Solar EPC, BESS &amp; Industrial Development Platform connecting global OEM technology with Bangladesh's clean energy transition.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold text-slate-700">SREDA Approved</span>
                        <span class="rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold text-slate-700">BREB Partner</span>
                        <span class="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-semibold text-amber-800">5.0★ Uttara HQ</span>
                    </div>

                    <div class="mt-6 flex items-center gap-2.5">
                        <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-2xs transition hover:-translate-y-0.5 hover:border-[#1877F2] hover:bg-[#1877F2] hover:text-white">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M22 12.07C22 6.48 17.52 2 12 2S2 6.48 2 12.07c0 5.02 3.66 9.18 8.44 9.93v-7.03H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.44 2.9h-2.34V22c4.78-.75 8.43-4.91 8.43-9.93z"/></svg>
                        </a>
                        <a href="{{ $company['linkedin_md'] }}" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-2xs transition hover:-translate-y-0.5 hover:border-[#0A66C2] hover:bg-[#0A66C2] hover:text-white">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                        </a>
                        <a href="https://wa.me/8801755521596" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-2xs transition hover:-translate-y-0.5 hover:border-[#25D366] hover:bg-[#25D366] hover:text-white">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m5.81 13.98c-.24.68-1.42 1.31-1.96 1.39-.5.08-1.14.11-1.84-.11-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.29-5.06-4.49-.15-.2-1.21-1.61-1.21-3.07 0-1.46.77-2.18 1.04-2.48.27-.3.6-.37.8-.37.2 0 .4 0 .57.01.18.01.43-.07.67.51.25.6.84 2.06.92 2.21.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.39-.45.52-.15.15-.3.31-.13.61.17.3.77 1.27 1.65 2.05 1.13 1.01 2.09 1.32 2.39 1.47.3.15.47.12.65-.07.17-.2.74-.87.94-1.17.2-.3.4-.25.67-.15.27.1 1.74.82 2.04.97.3.15.5.22.57.35.07.12.07.72-.17 1.4z"/></svg>
                        </a>
                        <a href="{{ $company['website'] }}" target="_blank" rel="noopener" aria-label="Official Website" title="Official Website" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-2xs transition hover:-translate-y-0.5 hover:border-slate-950 hover:bg-slate-950 hover:text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        </a>
                        <a href="mailto:{{ $company['email'] }}" aria-label="Email" title="Email" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-2xs transition hover:-translate-y-0.5 hover:border-amber-600 hover:bg-amber-600 hover:text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 0 0 2.22 0L21 8M5 19h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2z"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Solar Products Column --}}
                <div class="lg:col-span-3">
                    <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-slate-900">Solar Hardware</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                        <li><a href="#products" class="transition hover:text-slate-950">LONGi Hi-MO 7 (620W Bifacial)</a></li>
                        <li><a href="#products" class="transition hover:text-slate-950">LONGi 615W PV Module</a></li>
                        <li><a href="#products" class="transition hover:text-slate-950">Haier Energy HS3P Inverters</a></li>
                        <li><a href="#products" class="transition hover:text-slate-950">Haier Vestwoods L Series BESS</a></li>
                        <li><a href="#products" class="transition hover:text-slate-950">HiTHIUM C&amp;I Energy Storage</a></li>
                        <li><a href="#products" class="transition hover:text-slate-950">VFD, DC Cables &amp; IoT SCADA</a></li>
                    </ul>
                </div>

                {{-- Business Platform Column --}}
                <div class="lg:col-span-2">
                    <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-slate-900">Platform</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                        <li><a href="#solutions" class="transition hover:text-slate-950">Rooftop Solar EPC</a></li>
                        <li><a href="#solutions" class="transition hover:text-slate-950">C&amp;I Energy Storage</a></li>
                        <li><a href="#solar-twin" class="transition hover:text-slate-950">3D Solar Plant Model</a></li>
                        <li><a href="#leadership" class="transition hover:text-slate-950">Executive Leadership</a></li>
                        <li><a href="#contact" class="transition hover:text-slate-950">Request Project Quote</a></li>
                    </ul>
                </div>

                {{-- Corporate Office Column --}}
                <div class="lg:col-span-3">
                    <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-slate-900">Corporate Office</h3>
                    <div class="mt-4 space-y-3 text-sm text-slate-600">
                        <p class="leading-relaxed">{{ $company['address'] }}</p>
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Phone</div>
                            <a href="tel:{{ str_replace(' ', '', $company['phone']) }}" class="block font-semibold text-slate-900 hover:text-amber-700">{{ $company['phone'] }}</a>
                            <a href="tel:{{ str_replace([' ', '-'], '', $company['sales_phone']) }}" class="block text-xs text-slate-600 hover:text-amber-700">Solar Sales: {{ $company['sales_phone'] }}</a>
                        </div>
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Email</div>
                            <a href="mailto:{{ $company['email'] }}" class="block hover:text-slate-950">{{ $company['email'] }}</a>
                            <a href="mailto:{{ $company['md_email'] }}" class="block text-xs text-slate-500 hover:text-slate-950">{{ $company['md_email'] }}</a>
                        </div>
                        <div class="text-xs text-slate-500">Sun – Thu • 9:30 AM – 6:00 PM (BST)</div>
                    </div>
                </div>
            </div>

            {{-- Bottom Copyright Bar --}}
            <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-200 pt-6 text-xs text-slate-500 sm:flex-row">
                <div>&copy; {{ date('Y') }} {{ $company['name'] }} All rights reserved.</div>
                <div class="flex items-center gap-6">
                    <span>Partnership Before Projects • 2035 Vision</span>
                    <a href="#hero" class="font-semibold text-slate-800 transition hover:text-amber-700">Back to top ↑</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
