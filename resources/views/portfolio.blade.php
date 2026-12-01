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
        nodes: {{ Js::from($solarNodes) }},
        products: {{ Js::from($products) }},
        leaders: {{ Js::from($leaders) }},
        roadmap: {{ Js::from($roadmap) }},
        defaultInterest: {{ Js::from($company['enquiry_interests'][0]) }}
    })"
>
    {{-- Motion Scroll Progress Hairline --}}
    <div data-motion-progress class="fixed left-0 top-0 z-50 h-[2px] w-full origin-left scale-x-0 bg-slate-900"></div>

    {{-- Minimal Architectural Header --}}
    <header class="sticky top-0 z-40 border-b border-slate-100 bg-white/90 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="#hero" class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-950 p-1.5">
                    <img src="{{ asset('images/logo.png') }}" alt="TriEdge Ventures Logo" class="h-full w-full object-contain">
                </div>
                <div class="leading-tight">
                    <span class="font-display text-base font-bold text-slate-950">TriEdge Ventures Ltd.</span>
                    <span class="block text-[11px] text-slate-500">Built to Perform. Built to Scale.</span>
                </div>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 lg:flex">
                <a href="#products" class="transition hover:text-slate-950">Products</a>
                <a href="#solutions" class="transition hover:text-slate-950">Solutions</a>
                <a href="#solar-twin" class="transition hover:text-slate-950">3D Studio</a>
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
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>

        <div x-show="mobileNavOpen" x-transition x-cloak class="border-t border-slate-100 bg-white px-4 py-4 lg:hidden">
            <div class="flex flex-col gap-3 text-sm font-medium text-slate-700">
                <a href="#products" x-on:click="mobileNavOpen = false">Products</a>
                <a href="#solutions" x-on:click="mobileNavOpen = false">Solutions</a>
                <a href="#solar-twin" x-on:click="mobileNavOpen = false">3D Studio</a>
                <a href="#leadership" x-on:click="mobileNavOpen = false">Leadership</a>
                <a href="#contact" x-on:click="mobileNavOpen = false" class="font-semibold text-slate-950">Get Quote</a>
            </div>
        </div>
    </header>

    {{-- Editorial Visual Hero with 3D Architectural Solar Render --}}
    <section id="hero" class="bg-white pt-12 pb-16 sm:pt-16 sm:pb-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p data-hero-stagger class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-700">
                    SREDA &amp; BREB Approved • Dhaka, Bangladesh
                </p>
                <h1 data-hero-stagger class="mt-4 font-display text-4xl font-bold tracking-tight text-slate-950 sm:text-6xl">
                    Solar Infrastructure.<br>Engineered for Scale.
                </h1>
                <p data-hero-stagger class="mt-4 text-base text-slate-500 sm:text-lg">
                    Turnkey C&amp;I Solar EPC, LONGi bifacial modules, and Haier Energy &amp; HiTHIUM storage.
                </p>
                <div data-hero-stagger class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    <a href="#products" class="rounded-full bg-slate-950 px-7 py-3 text-sm font-semibold text-white transition hover:bg-amber-600">
                        Explore 3D Products
                    </a>
                    <a href="#solar-twin" class="rounded-full border border-slate-300 bg-white px-7 py-3 text-sm font-semibold text-slate-800 transition hover:border-slate-900">
                        Launch Interactive 3D Plant
                    </a>
                </div>
            </div>

            {{-- Centerpiece 3D Architectural Solar Plant Visual --}}
            <div data-hero-stagger class="mt-12 overflow-hidden rounded-[28px] border border-slate-200/80 bg-[#f6f7f9] shadow-[0_32px_70px_-32px_rgba(15,23,42,0.18)]">
                <div class="relative aspect-[16/9] w-full overflow-hidden">
                    <img
                        data-hero-parallax
                        src="{{ asset('images/solar/hero-solar-plant.jpg') }}"
                        alt="TriEdge Ventures 3D Architectural Industrial Solar PV and BESS Facility"
                        class="h-full w-full object-cover"
                    >
                </div>

                {{-- Minimal Brand & Partner Caption Bar --}}
                <div class="grid grid-cols-2 gap-4 border-t border-slate-200/70 bg-white px-6 py-4 sm:px-8 md:grid-cols-4">
                    @foreach($company['partners'] as $partner)
                        <div>
                            <div class="font-display text-sm font-bold text-slate-950">{{ $partner['name'] }}</div>
                            <div class="text-xs text-slate-500">{{ $partner['role'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Visual-First 3D Studio Products Gallery --}}
    <section id="products" class="border-t border-slate-100 bg-[#fafafa] py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">Hardware Catalog</p>
                    <h2 class="mt-2 font-display text-3xl font-bold text-slate-950 sm:text-4xl">
                        Solar Products &amp; Storage
                    </h2>
                </div>

                {{-- Minimal Category Filter Pills --}}
                <div class="flex flex-wrap gap-2">
                    <template x-for="cat in productCategories" :key="cat">
                        <button
                            type="button"
                            x-on:click="activeCategory = cat"
                            :class="activeCategory === cat
                                ? 'bg-slate-950 text-white border-slate-950'
                                : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400 hover:text-slate-950'"
                            class="rounded-full border px-4 py-1.5 text-xs font-semibold transition"
                            x-text="cat"
                        ></button>
                    </template>
                </div>
            </div>

            {{-- Image-Dominant 3D Studio Cards --}}
            <div class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="product in filteredProducts" :key="product.slug">
                    <article data-tilt-card class="studio-card flex flex-col overflow-hidden rounded-[24px]">
                        {{-- Large Studio 3D Image --}}
                        <div class="studio-media-frame relative aspect-[4/3] w-full">
                            <img
                                :src="product.image"
                                :alt="product.name"
                                loading="lazy"
                                class="h-full w-full object-cover"
                            >
                            <span
                                class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-slate-900 shadow-sm backdrop-blur-sm"
                                x-text="product.brand"
                            ></span>
                        </div>

                        {{-- Clean Minimal Caption --}}
                        <div class="flex flex-1 flex-col justify-between p-6">
                            <div>
                                <div class="flex items-center justify-between text-[11px] font-medium text-slate-500">
                                    <span x-text="product.category"></span>
                                    <span class="font-mono text-amber-700" x-text="product.power_rating"></span>
                                </div>
                                <h3 class="mt-2 font-display text-lg font-bold text-slate-950" x-text="product.name"></h3>
                                <p class="mt-1 text-xs text-slate-500" x-text="product.model_code"></p>
                            </div>

                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                <button
                                    type="button"
                                    x-on:click="openProductModal(product)"
                                    class="text-xs font-semibold text-slate-600 transition hover:text-slate-950"
                                >
                                    Specs →
                                </button>
                                <button
                                    type="button"
                                    x-on:click="requestProductQuote(product)"
                                    class="rounded-full bg-slate-950 px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-amber-600"
                                >
                                    Quote
                                </button>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>

    {{-- Visual Architectural Showcase: Rooftop EPC & BESS --}}
    <section id="solutions" class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="max-w-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">Turnkey Execution</p>
                <h2 class="mt-2 font-display text-3xl font-bold text-slate-950 sm:text-4xl">
                    Built for Industry.
                </h2>
            </div>

            {{-- 2 Large Visual Editorial Feature Cards --}}
            <div data-reveal-group class="mt-10 grid gap-8 lg:grid-cols-2">
                <div data-reveal-item data-tilt-card class="studio-card overflow-hidden rounded-[26px]">
                    <div class="studio-media-frame aspect-[16/10] w-full">
                        <img src="{{ asset('images/solar/showcase-rooftop.jpg') }}" alt="Commercial Rooftop Solar EPC" class="h-full w-full object-cover">
                    </div>
                    <div class="p-7">
                        <span class="text-xs font-semibold uppercase tracking-wider text-amber-700">Rooftop Solar EPC</span>
                        <h3 class="mt-1.5 font-display text-2xl font-bold text-slate-950">Design to Net Metering.</h3>
                        <p class="mt-2 text-sm text-slate-500">
                            Load audit, structural modeling, Tier-1 procurement, NEBOSH safety, and SREDA/BREB grid sync.
                        </p>
                    </div>
                </div>

                <div data-reveal-item data-tilt-card class="studio-card overflow-hidden rounded-[26px]">
                    <div class="studio-media-frame aspect-[16/10] w-full">
                        <img src="{{ asset('images/solar/product-bess.jpg') }}" alt="C&I Battery Energy Storage System" class="h-full w-full object-cover">
                    </div>
                    <div class="p-7">
                        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">C&amp;I BESS &amp; Grid</span>
                        <h3 class="mt-1.5 font-display text-2xl font-bold text-slate-950">Uninterrupted Clean Power.</h3>
                        <p class="mt-2 text-sm text-slate-500">
                            Morning PV charging, midday reserve capture, and automated evening peak-demand support.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Clean Minimal 6-Sector Index (Zero text clutter) --}}
            <div data-reveal class="mt-12 grid gap-4 border-t border-slate-100 pt-10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($businessPillars as $pillar)
                    <div class="rounded-2xl border border-slate-100 bg-[#fafafa] px-5 py-4 transition hover:border-slate-300">
                        <div class="flex items-center justify-between text-[11px] font-semibold text-slate-400">
                            <span class="font-mono text-amber-700">{{ $pillar['number'] }}</span>
                            <span>{{ $pillar['tag'] }}</span>
                        </div>
                        <h3 class="mt-1.5 font-display text-base font-bold text-slate-950">{{ $pillar['title'] }}</h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Interactive Live 3D Solar Plant Studio --}}
    <section id="solar-twin" class="border-y border-slate-100 bg-[#f6f7f9] py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">Interactive 3D Studio</p>
                    <h2 class="mt-2 font-display text-3xl font-bold text-slate-950 sm:text-4xl">
                        Explore the Live 3D Solar Plant
                    </h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    <template x-for="node in nodes" :key="node.slug">
                        <button
                            type="button"
                            x-on:click="selectSubsystem(node.slug)"
                            :class="selectedNode && selectedNode.slug === node.slug
                                ? 'bg-slate-950 text-white border-slate-950'
                                : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400'"
                            class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition"
                            x-text="node.name"
                        ></button>
                    </template>
                </div>
            </div>

            <div class="mt-8 overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm">
                {{-- Compact Controls Bar --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-3 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="font-semibold text-slate-700">Sun Time:</span>
                        <input
                            type="range"
                            min="6.5"
                            max="17.5"
                            step="0.5"
                            x-model="solarHour"
                            x-on:input="updateSunHour()"
                            class="h-1.5 w-28 cursor-pointer accent-slate-900 sm:w-40"
                        >
                        <span class="font-mono font-bold text-slate-900" x-text="formattedSolarTime"></span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" x-on:click="togglePlay()" class="rounded-full border border-slate-200 px-3 py-1 font-medium text-slate-700 hover:bg-slate-50" x-text="isPlaying ? 'Pause' : 'Play'"></button>
                        <button type="button" x-on:click="toggleFlow()" :class="showFlow ? 'border-amber-300 bg-amber-50 text-amber-800' : 'border-slate-200 text-slate-500'" class="rounded-full border px-3 py-1 font-medium">Flow</button>
                        <button type="button" x-on:click="toggleLabels()" :class="showLabels ? 'border-slate-300 bg-slate-100 text-slate-900' : 'border-slate-200 text-slate-500'" class="rounded-full border px-3 py-1 font-medium">Labels</button>
                        <button type="button" x-on:click="zoomIn()" class="rounded-full border border-slate-200 px-2.5 py-1 font-bold text-slate-700">+</button>
                        <button type="button" x-on:click="zoomOut()" class="rounded-full border border-slate-200 px-2.5 py-1 font-bold text-slate-700">−</button>
                        <button type="button" x-on:click="resetSolarView()" class="rounded-full border border-slate-200 px-3 py-1 font-medium text-slate-700">Reset</button>
                    </div>
                </div>

                {{-- Three.js Viewport --}}
                <div class="relative h-[430px] w-full bg-[#f4f7fb] sm:h-[500px]">
                    <div x-ref="solarCanvas" class="h-full w-full"></div>

                    <div class="pointer-events-none absolute inset-0 overflow-hidden" x-show="showLabels">
                        <template x-for="lbl in labels" :key="lbl.slug">
                            <button
                                type="button"
                                x-show="lbl.visible"
                                x-on:click="selectSubsystem(lbl.slug)"
                                :style="`transform: translate(-50%, -100%) translate(${lbl.x}px, ${lbl.y}px);`"
                                :class="selectedNode && selectedNode.slug === lbl.slug
                                    ? 'border-slate-950 bg-slate-950 text-white'
                                    : 'border-slate-200 bg-white/95 text-slate-800 hover:border-slate-900'"
                                class="pointer-events-auto absolute left-0 top-0 flex items-center gap-1.5 rounded-full border px-3 py-1 text-[11px] font-semibold shadow-sm backdrop-blur-sm transition whitespace-nowrap"
                            >
                                <span class="h-2 w-2 rounded-full" :style="`background-color: ${lbl.color};`"></span>
                                <span x-text="lbl.name"></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Minimal Telemetry Strip --}}
                <div class="grid grid-cols-2 gap-4 border-t border-slate-100 bg-white px-6 py-4 sm:grid-cols-4">
                    <div>
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Solar Output</div>
                        <div class="font-display text-xl font-bold text-slate-950" x-text="`${solarTelemetry.pvKw} kW`"></div>
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">BESS Reserve</div>
                        <div class="font-display text-xl font-bold text-emerald-700" x-text="`${solarTelemetry.soc}%`"></div>
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Facility Load</div>
                        <div class="font-display text-xl font-bold text-slate-950" x-text="`${solarTelemetry.facilityLoadKw} kW`"></div>
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Active Mode</div>
                        <div class="font-display text-sm font-bold text-amber-700 mt-1" x-text="solarTelemetry.bessMode"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Leadership Portrait Gallery (Image-Forward, Minimal Text) --}}
    <section id="leadership" class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">Executive Leadership</p>
                    <h2 class="mt-2 font-display text-3xl font-bold text-slate-950 sm:text-4xl">
                        Partnership Before Projects.
                    </h2>
                </div>
                <p class="max-w-md text-sm text-slate-500">
                    22+ years of multinational manufacturing, engineering, and global logistics leadership.
                </p>
            </div>

            <div data-reveal-group class="mt-10 grid gap-7 md:grid-cols-3">
                @php
                    $leaderCrop = [
                        'shaikh-md-ruhul-amin' => 'object-[52%_64%]',
                        'provas-chandra-das' => 'object-[50%_15%]',
                        'vojon-kumar-saha' => 'object-[60%_46%]',
                    ];
                @endphp
                @foreach($leaders as $leader)
                    <article data-reveal-item data-tilt-card class="studio-card overflow-hidden rounded-[24px]">
                        <div class="studio-media-frame h-80 w-full">
                            <img
                                src="{{ asset(ltrim($leader->photo, '/')) }}"
                                alt="{{ $leader->name }}"
                                class="h-full w-full object-cover {{ $leaderCrop[$leader->slug] ?? 'object-center' }}"
                            >
                        </div>
                        <div class="p-6">
                            <div class="text-xs font-semibold text-amber-700">{{ $leader->role }}</div>
                            <h3 class="mt-1 font-display text-xl font-bold text-slate-950">{{ $leader->name }}</h3>
                            <p class="mt-1 text-xs text-slate-500">{{ $leader->education }}</p>

                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                <div class="flex items-center gap-3 text-xs font-medium">
                                    <a href="mailto:{{ $leader->email }}" class="text-slate-600 hover:text-slate-950">Email</a>
                                    @if($leader->linkedin_url)
                                        <a href="{{ $leader->linkedin_url }}" target="_blank" rel="noopener" class="text-sky-700 hover:underline">LinkedIn ↗</a>
                                    @endif
                                </div>
                                <button
                                    type="button"
                                    x-on:click="openLeader({{ Js::from($leader) }})"
                                    class="text-xs font-semibold text-slate-950 hover:text-amber-700"
                                >
                                    Bio →
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Minimalist Bangladesh Metrics & 2035 Roadmap --}}
    <section id="roadmap" class="border-y border-slate-100 bg-[#fafafa] py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="grid grid-cols-2 gap-6 border-b border-slate-200 pb-12 lg:grid-cols-4">
                @foreach($company['bangladesh_stats'] as $stat)
                    <div>
                        <div class="font-display text-4xl font-bold text-slate-950 sm:text-5xl">{{ $stat['value'] }}</div>
                        <div class="mt-1 text-sm font-medium text-slate-600">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>

            <div data-reveal-group class="mt-12 grid gap-6 lg:grid-cols-3">
                @foreach($roadmap as $phase)
                    <div data-reveal-item class="rounded-2xl border border-slate-200/80 bg-white p-6">
                        <span class="font-mono text-xs font-bold text-amber-700">{{ $phase->phase_label }} • {{ $phase->timeframe }}</span>
                        <h3 class="mt-2 font-display text-lg font-bold text-slate-950">{{ $phase->title }}</h3>
                        <p class="mt-2 text-sm text-slate-500">{{ $phase->points[0] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Clean Contact & Quote Studio --}}
    <section id="contact" class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12">
                <div data-reveal class="lg:col-span-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">Contact</p>
                    <h2 class="mt-2 font-display text-3xl font-bold text-slate-950 sm:text-4xl">
                        Start Your Solar Project.
                    </h2>
                    <p class="mt-3 text-sm text-slate-500">
                        {{ $company['address'] }}
                    </p>

                    <div class="mt-6 space-y-2 text-sm">
                        <div>
                            <a href="tel:{{ str_replace(' ', '', $company['phone']) }}" class="font-semibold text-slate-950 hover:text-amber-700">{{ $company['phone'] }}</a>
                            <span class="mx-2 text-slate-300">•</span>
                            <a href="tel:{{ str_replace([' ', '-'], '', $company['sales_phone']) }}" class="font-semibold text-slate-950 hover:text-amber-700">{{ $company['sales_phone'] }}</a>
                        </div>
                        <div>
                            <a href="mailto:{{ $company['email'] }}" class="text-slate-600 hover:text-slate-950">{{ $company['email'] }}</a>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <a href="{{ $company['google_maps_query'] }}" target="_blank" rel="noopener" class="rounded-full border border-slate-200 px-4 py-1.5 text-xs font-semibold text-slate-700 hover:border-slate-900">
                            Google Maps (5.0★)
                        </a>
                        <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" class="rounded-full border border-slate-200 px-4 py-1.5 text-xs font-semibold text-slate-700 hover:border-slate-900">
                            Facebook
                        </a>
                        <a href="{{ $company['linkedin_md'] }}" target="_blank" rel="noopener" class="rounded-full border border-slate-200 px-4 py-1.5 text-xs font-semibold text-slate-700 hover:border-slate-900">
                            LinkedIn
                        </a>
                    </div>
                </div>

                <div data-reveal class="rounded-[26px] border border-slate-200 bg-[#fafafa] p-7 sm:p-8 lg:col-span-7">
                    <div
                        x-show="submitSuccess"
                        x-transition
                        x-cloak
                        class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
                        x-text="submitSuccess"
                    ></div>

                    <div
                        x-show="submitErrors.general"
                        x-transition
                        x-cloak
                        class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"
                        x-text="submitErrors.general?.[0]"
                    ></div>

                    <form x-on:submit.prevent="submitEnquiry()" class="space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Name *</label>
                                <input type="text" x-model="enquiry.name" required placeholder="Your full name" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Email *</label>
                                <input type="email" x-model="enquiry.email" required placeholder="you@company.com" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Company</label>
                                <input type="text" x-model="enquiry.company" placeholder="Optional" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Phone</label>
                                <input type="text" x-model="enquiry.phone" placeholder="+880..." class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Interest *</label>
                            <select x-model="enquiry.interest" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none">
                                @foreach($company['enquiry_interests'] as $interest)
                                    <option value="{{ $interest }}">{{ $interest }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Project Details *</label>
                            <textarea rows="3" x-model="enquiry.message" required placeholder="Capacity (kW/MW), location, or product model..." class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none"></textarea>
                        </div>

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="w-full rounded-full bg-slate-950 px-6 py-3 text-sm font-semibold text-white transition hover:bg-amber-600 disabled:opacity-60"
                        >
                            <span x-show="!submitting">Send Enquiry</span>
                            <span x-show="submitting" x-cloak>Sending...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Product Technical Datasheet Modal --}}
    <div
        x-show="activeProductModal"
        x-transition.opacity
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 p-4 backdrop-blur-sm"
        x-on:keydown.escape.window="closeProductModal()"
    >
        <div
            x-on:click.outside="closeProductModal()"
            class="relative max-h-[88vh] w-full max-w-xl overflow-y-auto rounded-[26px] border border-slate-200 bg-white p-6 shadow-2xl sm:p-7"
        >
            <button type="button" x-on:click="closeProductModal()" class="absolute right-5 top-5 rounded-full border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50">✕</button>

            <div class="overflow-hidden rounded-2xl bg-[#f5f6f8] aspect-[16/10]">
                <img :src="activeProductModal?.image || '/images/solar/hero-solar-plant.jpg'" :alt="activeProductModal?.name || 'Product'" class="h-full w-full object-cover">
            </div>

            <div class="mt-5 flex items-center gap-2 text-xs font-semibold text-amber-700">
                <span x-text="activeProductModal?.brand"></span>
                <span>•</span>
                <span x-text="activeProductModal?.partnership_tier"></span>
            </div>

            <h3 class="mt-1 font-display text-2xl font-bold text-slate-950" x-text="activeProductModal?.name"></h3>
            <p class="mt-1 font-mono text-xs text-slate-500" x-text="`${activeProductModal?.model_code} • ${activeProductModal?.power_rating}`"></p>
            <p class="mt-3 text-sm leading-relaxed text-slate-600" x-text="activeProductModal?.summary"></p>

            <div class="mt-5 grid grid-cols-2 gap-2.5">
                <template x-for="(spec, i) in (activeProductModal?.specs || [])" :key="i">
                    <div class="rounded-xl bg-[#fafafa] p-3 border border-slate-100">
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
    <div
        x-show="activeLeaderModal"
        x-transition.opacity
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 p-4 backdrop-blur-sm"
        x-on:keydown.escape.window="closeLeader()"
    >
        <div
            x-on:click.outside="closeLeader()"
            class="relative max-h-[88vh] w-full max-w-xl overflow-y-auto rounded-[26px] border border-slate-200 bg-white p-6 shadow-2xl sm:p-8"
        >
            <button type="button" x-on:click="closeLeader()" class="absolute right-5 top-5 rounded-full border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600">✕</button>

            <div class="flex items-center gap-4">
                <img :src="activeLeaderModal?.photo || '/images/logo.png'" :alt="activeLeaderModal?.name || 'Leader'" class="h-20 w-20 rounded-2xl object-cover object-top">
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

    {{-- Minimal Footer --}}
    <footer class="border-t border-slate-100 bg-white py-10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
            <div class="font-display font-bold text-slate-950">{{ $company['name'] }}</div>
            <div class="flex flex-wrap items-center gap-6">
                <a href="#products" class="hover:text-slate-950">Products</a>
                <a href="#solar-twin" class="hover:text-slate-950">3D Studio</a>
                <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" class="hover:text-slate-950">Facebook</a>
                <a href="{{ $company['linkedin_md'] }}" target="_blank" rel="noopener" class="hover:text-slate-950">LinkedIn</a>
            </div>
            <div>&copy; {{ date('Y') }} {{ $company['name'] }}</div>
        </div>
    </footer>
</body>
</html>
