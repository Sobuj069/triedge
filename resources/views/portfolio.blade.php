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
    {{-- Motion Scroll Progress Hairline --}}
    <div data-motion-progress class="fixed left-0 top-0 z-50 h-[2.5px] w-full origin-left scale-x-0 bg-amber-600"></div>

    {{-- Crisp White Header with Clear TriEdge Logo (No dark box hiding navy triangle!) --}}
    <header class="sticky top-0 z-40 border-b border-slate-100 bg-white/95 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="#hero" class="flex items-center gap-3">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="TriEdge Ventures Logo"
                    class="h-11 w-auto object-contain"
                >
                <div class="leading-tight">
                    <span class="font-display text-base font-bold text-slate-950">TriEdge Ventures Ltd.</span>
                    <span class="block text-[11px] font-medium text-slate-500">Built to Perform. Built to Scale.</span>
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
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>

        <div x-show="mobileNavOpen" x-transition x-cloak class="border-t border-slate-100 bg-white px-4 py-4 lg:hidden">
            <div class="flex flex-col gap-3 text-sm font-medium text-slate-700">
                <a href="#products" x-on:click="mobileNavOpen = false">Products</a>
                <a href="#solutions" x-on:click="mobileNavOpen = false">Solutions</a>
                <a href="#solar-twin" x-on:click="mobileNavOpen = false">3D Model</a>
                <a href="#leadership" x-on:click="mobileNavOpen = false">Leadership</a>
                <a href="#contact" x-on:click="mobileNavOpen = false" class="font-semibold text-slate-950">Get Quote</a>
            </div>
        </div>
    </header>

    {{-- Full-Bleed Vivid 3D Architectural Solar Banner Hero (No foggy washout!) --}}
    <section id="hero" class="relative h-[86vh] min-h-[600px] w-full overflow-hidden bg-slate-100">
        <img
            data-hero-parallax
            src="{{ asset('images/solar/hero-solar-plant.jpg') }}"
            alt="TriEdge Ventures 3D Industrial Solar Plant and BESS"
            class="absolute inset-0 h-full w-full object-cover object-center contrast-[1.06] saturate-[1.1]"
        >

        <div class="relative z-10 mx-auto flex h-full max-w-7xl flex-col justify-between px-4 py-10 sm:px-6 lg:px-8">
            <div class="transparent-banner-panel my-auto max-w-lg rounded-[28px] p-7 sm:p-8">
                <p data-hero-stagger class="text-[11px] font-bold uppercase tracking-[0.22em] text-amber-700">
                    SREDA &amp; BREB Approved • Dhaka
                </p>
                <h1 data-hero-stagger class="mt-2.5 font-display text-4xl font-bold leading-[1.08] text-slate-950 drop-shadow-[0_1px_12px_rgba(255,255,255,0.9)] sm:text-5xl">
                    Solar Power.<br>
                    <span class="inline-flex items-baseline min-h-[1.15em]">
                        <span x-text="typedText">Built to Scale.</span><span class="typing-cursor" aria-hidden="true"></span>
                    </span>
                </h1>
                <p data-hero-stagger class="mt-3 text-sm font-medium text-slate-800 drop-shadow-[0_1px_8px_rgba(255,255,255,0.95)]">
                    C&amp;I Solar EPC, LONGi PV &amp; Haier Energy BESS.
                </p>
                <div data-hero-stagger class="mt-6 flex flex-wrap gap-2.5">
                    <a href="#products" class="rounded-full bg-slate-950 px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-amber-600 sm:text-sm">
                        Explore Products
                    </a>
                    <a href="#solar-twin" class="rounded-full border border-slate-900/20 bg-white/50 px-6 py-2.5 text-xs font-semibold text-slate-950 backdrop-blur-md transition hover:bg-white sm:text-sm">
                        View 3D Model
                    </a>
                </div>
            </div>

            {{-- Sheer Transparent Hover Partner Bar --}}
            <div data-hero-stagger class="transparent-banner-panel grid grid-cols-2 gap-4 rounded-2xl px-5 py-3.5 md:grid-cols-4">
                @foreach($company['partners'] as $partner)
                    <div>
                        <div class="font-display text-sm font-bold text-slate-950">{{ $partner['name'] }}</div>
                        <div class="text-[11px] font-medium text-slate-700">{{ $partner['role'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Visual-First 3D Studio Products Gallery --}}
    <section id="products" class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-700">Products</p>
                    <h2 data-text-animate class="mt-1 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Solar Hardware</h2>
                </div>

                <div class="flex flex-wrap gap-2">
                    <template x-for="cat in productCategories" :key="cat">
                        <button
                            type="button"
                            x-on:click="activeCategory = cat"
                            :class="activeCategory === cat
                                ? 'bg-slate-950 text-white border-slate-950'
                                : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400'"
                            class="rounded-full border px-4 py-1.5 text-xs font-semibold transition"
                            x-text="cat"
                        ></button>
                    </template>
                </div>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="product in filteredProducts" :key="product.slug">
                    <article data-tilt-card class="studio-card flex flex-col overflow-hidden rounded-[22px]">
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

    {{-- Full-Width Vivid Panoramic Banners (Zero foggy whitewash over images!) --}}
    <section id="solutions" class="space-y-8 bg-[#fafafa] py-16 sm:py-20">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- Banner 1: Rooftop Solar EPC --}}
            <div data-reveal class="group relative h-[380px] overflow-hidden rounded-[28px] border border-slate-200 shadow-sm sm:h-[460px]">
                <img src="{{ asset('images/solar/showcase-rooftop.jpg') }}" alt="Commercial Rooftop Solar EPC" class="h-full w-full object-cover contrast-[1.05] saturate-[1.08] transition duration-700 group-hover:scale-[1.03]">
                <div class="transparent-banner-panel absolute bottom-6 left-6 max-w-sm rounded-2xl p-6 sm:bottom-8 sm:left-8">
                    <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-amber-700">Turnkey EPC</span>
                    <h2 data-text-animate class="mt-1 font-display text-2xl font-bold text-slate-950 drop-shadow-[0_1px_10px_rgba(255,255,255,0.9)] sm:text-3xl">Rooftop Solar EPC</h2>
                    <a href="#contact" class="mt-4 inline-block rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">Book Site Audit</a>
                </div>
            </div>

            {{-- Banner 2: C&I Energy Storage --}}
            <div data-reveal class="group relative h-[380px] overflow-hidden rounded-[28px] border border-slate-200 shadow-sm sm:h-[460px]">
                <img src="{{ asset('images/solar/product-bess.jpg') }}" alt="C&I Battery Energy Storage System" class="h-full w-full object-cover contrast-[1.05] saturate-[1.08] transition duration-700 group-hover:scale-[1.03]">
                <div class="transparent-banner-panel absolute bottom-6 right-6 max-w-sm rounded-2xl p-6 sm:bottom-8 sm:right-8">
                    <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-700">Haier Energy &amp; HiTHIUM</span>
                    <h2 data-text-animate class="mt-1 font-display text-2xl font-bold text-slate-950 drop-shadow-[0_1px_10px_rgba(255,255,255,0.9)] sm:text-3xl">C&amp;I Energy Storage</h2>
                    <a href="#products" class="mt-4 inline-block rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">View BESS Models</a>
                </div>
            </div>

            {{-- Banner 3: Bifacial Silicon & 6 Sectors --}}
            <div data-reveal class="group relative h-[340px] overflow-hidden rounded-[28px] border border-slate-200 shadow-sm sm:h-[400px]">
                <img src="{{ asset('images/solar/banner-solar-cells.jpg') }}" alt="Bifacial Solar Silicon Engineering" class="h-full w-full object-cover contrast-[1.06] transition duration-700 group-hover:scale-[1.03]">
                <div class="transparent-banner-panel absolute bottom-6 left-6 max-w-xl rounded-2xl p-6 sm:bottom-8 sm:left-8">
                    <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-amber-700">Integrated Platform</span>
                    <h2 data-text-animate class="mt-1 font-display text-2xl font-bold text-slate-950 drop-shadow-[0_1px_10px_rgba(255,255,255,0.9)]">Six Industrial Pillars</h2>
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach($businessPillars as $pillar)
                            <span class="rounded-full border border-white/70 bg-white/60 px-3 py-1 text-[11px] font-semibold text-slate-900 backdrop-blur-sm">{{ $pillar['title'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Pure, Clean, Animated Real 3D Solar Plant Model (Zero clutter, zero fake AI telemetry!) --}}
    <section id="solar-twin" class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-700">Interactive 3D Model</p>
                    <h2 data-text-animate class="mt-1 font-display text-3xl font-bold text-slate-950 sm:text-4xl">3D Solar Plant</h2>
                </div>
                <span class="text-xs font-medium text-slate-400">Drag to rotate 360°</span>
            </div>

            <div data-reveal class="mt-4 h-[460px] w-full cursor-grab active:cursor-grabbing sm:h-[580px]">
                <div x-ref="solarCanvas" class="h-full w-full"></div>
            </div>
        </div>
    </section>

    {{-- Leadership Portrait Gallery --}}
    <section id="leadership" class="border-t border-slate-100 bg-[#fafafa] py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-700">Leadership</p>
                    <h2 data-text-animate class="mt-1 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Executive Team</h2>
                </div>
                <div class="grid grid-cols-2 gap-6 sm:grid-cols-4">
                    @foreach($company['bangladesh_stats'] as $stat)
                        <div class="text-left sm:text-right">
                            <div class="font-display text-xl font-bold text-slate-950">{{ $stat['value'] }}</div>
                            <div class="text-[11px] text-slate-500">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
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

    {{-- Minimal Contact & Quote Studio --}}
    <section id="contact" class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12">
                <div data-reveal class="lg:col-span-5">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-700">Contact</p>
                    <h2 data-text-animate class="mt-2 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Get a Solar Quote.</h2>
                    <p class="mt-3 text-sm text-slate-500">{{ $company['address'] }}</p>

                    <div class="mt-5 space-y-1.5 text-sm">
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
                        <a href="{{ $company['google_maps_query'] }}" target="_blank" rel="noopener" class="rounded-full border border-slate-200 px-4 py-1.5 text-xs font-semibold text-slate-700 hover:border-slate-900">Google Maps (5.0★)</a>
                        <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" class="rounded-full border border-slate-200 px-4 py-1.5 text-xs font-semibold text-slate-700 hover:border-slate-900">Facebook</a>
                        <a href="{{ $company['linkedin_md'] }}" target="_blank" rel="noopener" class="rounded-full border border-slate-200 px-4 py-1.5 text-xs font-semibold text-slate-700 hover:border-slate-900">LinkedIn</a>
                    </div>
                </div>

                <div data-reveal class="rounded-[26px] border border-slate-200 bg-[#fafafa] p-7 sm:p-8 lg:col-span-7">
                    <div x-show="submitSuccess" x-transition x-cloak class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" x-text="submitSuccess"></div>
                    <div x-show="submitErrors.general" x-transition x-cloak class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" x-text="submitErrors.general?.[0]"></div>

                    <form x-on:submit.prevent="submitEnquiry()" class="space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <input type="text" x-model="enquiry.name" required placeholder="Your Name *" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none">
                            <input type="email" x-model="enquiry.email" required placeholder="Email Address *" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none">
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <input type="text" x-model="enquiry.company" placeholder="Company" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none">
                            <input type="text" x-model="enquiry.phone" placeholder="Phone (+880...)" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none">
                        </div>
                        <select x-model="enquiry.interest" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none">
                            @foreach($company['enquiry_interests'] as $interest)
                                <option value="{{ $interest }}">{{ $interest }}</option>
                            @endforeach
                        </select>
                        <textarea rows="3" x-model="enquiry.message" required placeholder="Project capacity (kW/MW), location, or product model *" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-950 focus:outline-none"></textarea>
                        <button type="submit" :disabled="submitting" class="w-full rounded-full bg-slate-950 px-6 py-3 text-sm font-semibold text-white transition hover:bg-amber-600 disabled:opacity-60">
                            <span x-show="!submitting">Send Enquiry</span>
                            <span x-show="submitting" x-cloak>Sending...</span>
                        </button>
                    </form>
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

    {{-- Minimal Footer --}}
    <footer class="border-t border-slate-100 bg-white py-10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.png') }}" alt="TriEdge Logo" class="h-7 w-auto object-contain">
                <span class="font-display font-bold text-slate-950">{{ $company['name'] }}</span>
            </div>
            <div class="flex flex-wrap items-center gap-6">
                <a href="#products" class="hover:text-slate-950">Products</a>
                <a href="#solutions" class="hover:text-slate-950">Solutions</a>
                <a href="#solar-twin" class="hover:text-slate-950">3D Model</a>
                <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" class="hover:text-slate-950">Facebook</a>
                <a href="{{ $company['linkedin_md'] }}" target="_blank" rel="noopener" class="hover:text-slate-950">LinkedIn</a>
            </div>
            <div>&copy; {{ date('Y') }} {{ $company['name'] }}</div>
        </div>
    </footer>
</body>
</html>
