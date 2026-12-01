<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $company['name'] }} | Complete Solar EPC, Energy &amp; Industrial Solutions</title>
    <meta name="description" content="{{ $company['hero_subtitle'] }} — {{ $company['tagline'] }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="bg-white text-slate-900 antialiased selection:bg-amber-100 selection:text-amber-900"
    x-data="solarPortfolio({
        nodes: {{ Js::from($solarNodes) }},
        products: {{ Js::from($products) }},
        leaders: {{ Js::from($leaders) }},
        roadmap: {{ Js::from($roadmap) }},
        defaultInterest: {{ Js::from($company['enquiry_interests'][0]) }}
    })"
>
    {{-- Top Corporate Utility Bar --}}
    <div class="border-b border-slate-200 bg-slate-50 text-xs text-slate-600">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-4">
                <span>Uttara, Dhaka-1230, Bangladesh</span>
                <span class="hidden text-slate-300 sm:inline">|</span>
                <a href="mailto:{{ $company['email'] }}" class="font-medium text-slate-700 hover:text-amber-700">{{ $company['email'] }}</a>
                <span class="hidden text-slate-300 sm:inline">|</span>
                <a href="tel:{{ str_replace(' ', '', $company['phone']) }}" class="font-medium text-slate-700 hover:text-amber-700">{{ $company['phone'] }}</a>
                <span class="hidden text-slate-300 md:inline">|</span>
                <a href="tel:{{ str_replace([' ', '-'], '', $company['sales_phone']) }}" class="hidden font-medium text-slate-700 hover:text-amber-700 md:inline">Sales: {{ $company['sales_phone'] }}</a>
            </div>
            <div class="flex items-center gap-4 font-medium">
                <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" class="text-slate-600 hover:text-blue-700">Facebook</a>
                <a href="{{ $company['linkedin_md'] }}" target="_blank" rel="noopener" class="text-slate-600 hover:text-sky-700">LinkedIn</a>
                <a href="{{ $company['google_maps_query'] }}" target="_blank" rel="noopener" class="text-emerald-700 hover:underline">Google Maps (5.0★)</a>
            </div>
        </div>
    </div>

    {{-- Main Navigation --}}
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="#solar-twin" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-slate-900 p-1.5">
                    <img src="{{ asset('images/logo.png') }}" alt="TriEdge Ventures Logo" class="h-full w-full object-contain">
                </div>
                <div>
                    <div class="font-display text-base font-bold tracking-tight text-slate-900">
                        TriEdge <span class="text-amber-600">Ventures Ltd.</span>
                    </div>
                    <p class="text-[11px] font-medium text-slate-500">{{ $company['tagline'] }}</p>
                </div>
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-700 lg:flex">
                <a href="#solar-twin" class="transition hover:text-amber-700">3D Solar System</a>
                <a href="#products" class="transition hover:text-amber-700">Products</a>
                <a href="#about" class="transition hover:text-amber-700">About</a>
                <a href="#leadership" class="transition hover:text-amber-700">Leadership</a>
                <a href="#platform" class="transition hover:text-amber-700">Platform</a>
                <a href="#roadmap" class="transition hover:text-amber-700">2035 Roadmap</a>
                <a href="#contact" class="rounded-lg bg-[#0f2942] px-4 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">
                    Request Quote
                </a>
            </nav>

            <button
                type="button"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white p-2 text-slate-700 lg:hidden"
                x-on:click="mobileNavOpen = !mobileNavOpen"
                aria-label="Toggle Menu"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div x-show="mobileNavOpen" x-transition x-cloak class="border-t border-slate-200 bg-slate-50 px-4 py-4 lg:hidden">
            <div class="flex flex-col gap-3 text-sm font-medium text-slate-700">
                <a href="#solar-twin" x-on:click="mobileNavOpen = false">3D Solar System</a>
                <a href="#products" x-on:click="mobileNavOpen = false">Solar Products</a>
                <a href="#about" x-on:click="mobileNavOpen = false">About Us</a>
                <a href="#leadership" x-on:click="mobileNavOpen = false">Leadership</a>
                <a href="#platform" x-on:click="mobileNavOpen = false">Business Platform</a>
                <a href="#roadmap" x-on:click="mobileNavOpen = false">2035 Roadmap</a>
                <a href="#contact" x-on:click="mobileNavOpen = false" class="font-semibold text-amber-700">Request Quote</a>
            </div>
        </div>
    </header>

    {{-- Hero & Interactive 3D Architectural Solar PV + BESS System --}}
    <section id="solar-twin" class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 pt-8 pb-12 sm:px-6 lg:px-8">
            {{-- Editorial Hero Header --}}
            <div class="grid items-end gap-6 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <div class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">
                        <span class="h-2 w-2 rounded-full bg-amber-600"></span>
                        {{ $company['hero_subtitle'] }}
                    </div>
                    <h1 class="mt-3 font-display text-3xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                        Smart Solar, BESS &amp; Industrial Energy Architecture.
                    </h1>
                    <p class="mt-3 max-w-3xl text-sm leading-relaxed text-slate-600 sm:text-base">
                        {{ $company['hero_description'] }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3 lg:col-span-4 lg:justify-end">
                    <a href="#products" class="rounded-lg bg-[#0f2942] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                        Explore Solar Products
                    </a>
                    <a href="#contact" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-800 transition hover:border-amber-600 hover:text-amber-700">
                        Partner With Us
                    </a>
                </div>
            </div>

            {{-- Partner & Approval Trust Strip --}}
            <div class="mt-6 grid grid-cols-2 gap-3 border-y border-slate-200 py-4 md:grid-cols-4">
                @foreach($company['partners'] as $partner)
                    <div class="flex flex-col">
                        <span class="font-display text-sm font-bold text-[#0f2942]">{{ $partner['name'] }}</span>
                        <span class="text-xs text-slate-500">{{ $partner['role'] }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Interactive 3D Engineering Workspace (White Architectural Studio + Inspector) --}}
            <div class="mt-8 grid gap-6 lg:grid-cols-12">
                {{-- Left/Main: 3D Architectural Canvas --}}
                <div class="lg:col-span-8 flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-[#f4f7fb] shadow-sm">
                    {{-- Viewport Header Bar --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-2.5 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="inline-block h-2 w-2 rounded-full bg-emerald-600"></span>
                            <span class="font-semibold text-slate-800">Interactive 3D C&amp;I Solar + BESS Plant Model</span>
                            <span class="hidden text-slate-400 sm:inline">• Drag to orbit, click any unit to inspect</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" x-on:click="togglePlay()" class="rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 font-medium text-slate-700 hover:bg-slate-100">
                                <span x-text="isPlaying ? 'Pause' : 'Play'"></span>
                            </button>
                            <button type="button" x-on:click="toggleFlow()" :class="showFlow ? 'border-amber-300 bg-amber-50 text-amber-800' : 'border-slate-200 bg-white text-slate-500'" class="rounded-md border px-2.5 py-1 font-medium">
                                Power Flow
                            </button>
                            <button type="button" x-on:click="toggleLabels()" :class="showLabels ? 'border-slate-300 bg-slate-100 text-slate-800' : 'border-slate-200 bg-white text-slate-500'" class="rounded-md border px-2.5 py-1 font-medium">
                                Callouts
                            </button>
                            <button type="button" x-on:click="toggleWheelZoom()" :class="wheelZoom ? 'border-sky-300 bg-sky-50 text-sky-800' : 'border-slate-200 bg-white text-slate-500'" class="hidden rounded-md border px-2.5 py-1 font-medium sm:inline-block">
                                Scroll Zoom: <span x-text="wheelZoom ? 'On' : 'Off'"></span>
                            </button>
                            <button type="button" x-on:click="zoomIn()" class="rounded-md border border-slate-200 bg-white px-2 py-1 font-bold text-slate-700 hover:bg-slate-50" title="Zoom In">+</button>
                            <button type="button" x-on:click="zoomOut()" class="rounded-md border border-slate-200 bg-white px-2 py-1 font-bold text-slate-700 hover:bg-slate-50" title="Zoom Out">−</button>
                            <button type="button" x-on:click="resetSolarView()" class="rounded-md border border-slate-200 bg-white px-2.5 py-1 font-medium text-slate-700 hover:bg-slate-50">Reset</button>
                        </div>
                    </div>

                    {{-- 3D Canvas Container --}}
                    <div class="relative h-[440px] w-full sm:h-[520px]">
                        <div x-ref="solarCanvas" class="h-full w-full"></div>

                        {{-- Crisp CAD-style Floating Callouts --}}
                        <div class="pointer-events-none absolute inset-0 overflow-hidden" x-show="showLabels">
                            <template x-for="lbl in labels" :key="lbl.slug">
                                <button
                                    type="button"
                                    x-show="lbl.visible"
                                    x-on:click="selectSubsystem(lbl.slug)"
                                    :style="`transform: translate(-50%, -100%) translate(${lbl.x}px, ${lbl.y}px);`"
                                    :class="selectedNode && selectedNode.slug === lbl.slug
                                        ? 'border-[#0f2942] bg-[#0f2942] text-white shadow-md'
                                        : 'border-slate-300 bg-white/95 text-slate-800 hover:border-amber-600'"
                                    class="pointer-events-auto absolute left-0 top-0 flex items-center gap-1.5 rounded-md border px-2.5 py-1 text-[11px] font-semibold shadow-sm backdrop-blur-sm transition-colors whitespace-nowrap"
                                >
                                    <span class="h-2 w-2 rounded-full" :style="`background-color: ${lbl.color};`"></span>
                                    <span x-text="lbl.name"></span>
                                </button>
                            </template>
                        </div>

                        {{-- Hover Tooltip --}}
                        <div
                            x-show="hoveredNode"
                            x-transition
                            x-cloak
                            class="pointer-events-none absolute left-4 top-4 rounded-lg border border-slate-200 bg-white/95 px-3 py-2 shadow-sm"
                        >
                            <div class="text-[10px] font-bold uppercase tracking-wider text-amber-700" x-text="hoveredNode?.badge"></div>
                            <div class="text-xs font-bold text-slate-900" x-text="hoveredNode?.name"></div>
                        </div>
                    </div>

                    {{-- Sun Angle & Live C&I Solar + BESS Simulation Strip --}}
                    <div class="border-t border-slate-200 bg-white px-4 py-3.5">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <label class="text-xs font-semibold text-slate-700">Sun Position &amp; Daily Cycle:</label>
                                <input
                                    type="range"
                                    min="6.5"
                                    max="17.5"
                                    step="0.5"
                                    x-model="solarHour"
                                    x-on:input="updateSunHour()"
                                    class="h-1.5 w-32 cursor-pointer accent-amber-600 sm:w-44"
                                >
                                <span class="rounded bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-800" x-text="formattedSolarTime"></span>
                            </div>
                            <div class="text-xs font-medium text-emerald-700">
                                BESS Cycle: <span class="font-bold" x-text="solarTelemetry.bessMode"></span>
                            </div>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                            <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Solar PV Output</div>
                                <div class="font-display text-base font-bold text-amber-700" x-text="`${solarTelemetry.pvKw} kW`"></div>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">BESS State of Charge</div>
                                <div class="font-display text-base font-bold text-emerald-700" x-text="`${solarTelemetry.soc}% (${solarTelemetry.bessKw >= 0 ? '+' : ''}${solarTelemetry.bessKw} kW)`"></div>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Facility Load</div>
                                <div class="font-display text-base font-bold text-slate-900" x-text="`${solarTelemetry.facilityLoadKw} kW`"></div>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Grid Net Export</div>
                                <div class="font-display text-base font-bold text-sky-700" x-text="`${solarTelemetry.gridExportKw} kW`"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Subsystem Navigation & Technical Inspector --}}
                <div class="lg:col-span-4 flex flex-col gap-4">
                    {{-- Subsystem Selector List --}}
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                        <div class="px-2 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            Inspect 3D Plant Subsystems
                        </div>
                        <div class="space-y-1.5">
                            <template x-for="node in nodes" :key="node.slug">
                                <button
                                    type="button"
                                    x-on:click="selectSubsystem(node.slug)"
                                    :class="selectedNode && selectedNode.slug === node.slug
                                        ? 'border-[#0f2942] bg-white text-slate-900 shadow-sm'
                                        : 'border-transparent bg-transparent text-slate-600 hover:bg-white hover:text-slate-900'"
                                    class="flex w-full items-center justify-between rounded-xl border px-3 py-2 text-left text-xs font-semibold transition"
                                >
                                    <span class="flex items-center gap-2.5">
                                        <span class="h-2.5 w-2.5 rounded-full" :style="`background-color: ${node.color_primary};`"></span>
                                        <span x-text="node.name"></span>
                                    </span>
                                    <span class="text-[10px] font-medium text-slate-400" x-text="node.celestial_name"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Active Subsystem Details --}}
                    <div class="flex-1 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" x-show="selectedNode">
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 border border-amber-200" x-text="selectedNode?.badge"></span>
                            <span class="font-mono text-[11px] text-slate-400" x-text="selectedNode?.celestial_name"></span>
                        </div>

                        <h2 class="mt-2.5 font-display text-xl font-bold text-slate-900" x-text="selectedNode?.name"></h2>
                        <p class="mt-2 text-xs leading-relaxed text-slate-600 sm:text-sm" x-text="selectedNode?.summary"></p>

                        <div class="mt-4 grid grid-cols-3 gap-2">
                            <template x-for="(metric, idx) in (selectedNode?.metrics || [])" :key="idx">
                                <div class="rounded-lg border border-slate-200 bg-slate-50 p-2">
                                    <div class="text-[10px] font-medium text-slate-500" x-text="metric.label"></div>
                                    <div class="mt-0.5 text-xs font-bold text-slate-900" x-text="metric.value"></div>
                                </div>
                            </template>
                        </div>

                        <ul class="mt-4 space-y-1.5">
                            <template x-for="(item, idx) in (selectedNode?.highlights || [])" :key="idx">
                                <li class="flex items-start gap-2 text-xs text-slate-700">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-600"></span>
                                    <span x-text="item"></span>
                                </li>
                            </template>
                        </ul>

                        <div class="mt-5 flex gap-2">
                            <button
                                type="button"
                                x-on:click="enquireAboutSubsystem(selectedNode)"
                                class="flex-1 rounded-lg bg-[#0f2942] px-4 py-2 text-xs font-semibold text-white transition hover:bg-amber-600"
                            >
                                Request Engineering Proposal
                            </button>
                            <a href="#products" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Products
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Solar Products & Equipment Catalog (Sourced from FB Page & Official Brand Partnerships) --}}
    <section id="products" class="border-b border-slate-200 bg-slate-50 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Our Solar Products</span>
                    <h2 class="mt-2 font-display text-3xl font-bold text-slate-900 sm:text-4xl">
                        Premium Solar Brands. One Complete Solution.
                    </h2>
                    <p class="mt-2.5 text-sm text-slate-600">
                        Strategic Partner for <strong>LONGi</strong> &amp; <strong>HiTHIUM</strong>, and Exclusive Distributor for <strong>Haier Energy</strong> in Bangladesh — supplying Tier-1 PV modules, three-phase inverters, LFP batteries, VFDs, and IoT monitoring.
                    </p>
                </div>

                {{-- Alpine.js Category Filter Tabs --}}
                <div class="flex flex-wrap gap-2">
                    <template x-for="cat in productCategories" :key="cat">
                        <button
                            type="button"
                            x-on:click="activeCategory = cat"
                            :class="activeCategory === cat
                                ? 'bg-[#0f2942] text-white border-[#0f2942]'
                                : 'bg-white text-slate-700 border-slate-300 hover:border-slate-400'"
                            class="rounded-lg border px-3.5 py-1.5 text-xs font-semibold transition"
                            x-text="cat"
                        ></button>
                    </template>
                </div>
            </div>

            {{-- Product Cards Grid --}}
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <template x-for="product in filteredProducts" :key="product.slug">
                    <article class="corporate-card flex flex-col justify-between rounded-2xl p-6">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-md bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-[#0f2942]" x-text="product.brand"></span>
                                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-semibold text-amber-800 border border-amber-200" x-text="product.partnership_tier"></span>
                            </div>

                            <h3 class="mt-4 font-display text-lg font-bold text-slate-900" x-text="product.name"></h3>
                            <div class="mt-0.5 font-mono text-xs font-semibold text-amber-700" x-text="`${product.model_code} • ${product.power_rating}`"></div>

                            <p class="mt-3 text-sm leading-relaxed text-slate-600" x-text="product.summary"></p>

                            {{-- Specs Table --}}
                            <div class="mt-4 grid grid-cols-2 gap-2 border-t border-slate-100 pt-4">
                                <template x-for="(spec, idx) in product.specs" :key="idx">
                                    <div class="rounded-lg bg-slate-50 px-2.5 py-2">
                                        <div class="text-[10px] font-medium text-slate-500" x-text="spec.label"></div>
                                        <div class="text-xs font-bold text-slate-900" x-text="spec.value"></div>
                                    </div>
                                </template>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-1.5">
                                <template x-for="(app, i) in product.applications" :key="i">
                                    <span class="rounded-md border border-slate-200 bg-white px-2 py-0.5 text-[11px] text-slate-600" x-text="app"></span>
                                </template>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                            <button
                                type="button"
                                x-on:click="openProductModal(product)"
                                class="text-xs font-semibold text-slate-700 hover:text-[#0f2942]"
                            >
                                View Specs →
                            </button>
                            <button
                                type="button"
                                x-on:click="requestProductQuote(product)"
                                class="rounded-lg bg-[#0f2942] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-amber-600"
                            >
                                Request Quote
                            </button>
                        </div>
                    </article>
                </template>
            </div>

            {{-- Rooftop Solar EPC 5-Step Engineering Checklist (from FB Post) --}}
            <div class="mt-14 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Rooftop Solar EPC Standard</span>
                        <h3 class="mt-1 font-display text-2xl font-bold text-slate-900">5 Key Engineering Checks Before Every Installation</h3>
                    </div>
                    <a href="#contact" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-800 hover:border-amber-600 hover:text-amber-700">
                        Book Site Assessment
                    </a>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach($company['epc_checklist'] as $chk)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="font-mono text-xs font-bold text-amber-700">STEP {{ $chk['step'] }}</div>
                            <div class="mt-1 font-display text-sm font-bold text-slate-900">{{ $chk['title'] }}</div>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $chk['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- About Us, 3P Principles & Chairman's Message --}}
    <section id="about" class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-5 md:grid-cols-3">
                @foreach($company['principles'] as $principle)
                    <div class="corporate-card rounded-2xl p-6">
                        <div class="flex items-center gap-3.5">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#0f2942] font-display text-lg font-bold text-white">
                                {{ $principle['letter'] }}
                            </div>
                            <h3 class="font-display text-lg font-bold text-slate-900">{{ $principle['title'] }}</h3>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $principle['description'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 grid gap-8 lg:grid-cols-12">
                <div class="corporate-card rounded-2xl p-8 lg:col-span-6">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Who We Are</span>
                    <h2 class="mt-2 font-display text-3xl font-bold text-slate-900">
                        A Trusted Bridge Between Global Expertise and Local Opportunity
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-600">
                        TriEdge Ventures Ltd. is an Integrated Energy, Infrastructure &amp; Industrial Development Platform dedicated to advancing Bangladesh's economic transformation through strategic partnerships, responsible investment, and disciplined execution.
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        Rather than operating within a single industry, TriEdge integrates complementary capabilities across energy, renewable solar EPC, infrastructure, engineering, international procurement, and industrial development to deliver practical, scalable, and commercially sustainable solutions.
                    </p>

                    <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50/70 p-5">
                        <div class="text-xs font-bold uppercase tracking-wider text-amber-900">
                            Core Philosophy: {{ $company['philosophy'] }}
                        </div>
                        <p class="mt-1 text-sm text-slate-700">{{ $company['philosophy_desc'] }}</p>
                        <div class="mt-4 grid grid-cols-2 gap-3 text-xs">
                            <div class="rounded-lg border border-slate-200 bg-white p-3">
                                <div class="font-bold text-slate-900">Collaboration</div>
                                <div class="mt-1 text-slate-600">Winning together through trusted alliances and shared goals.</div>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-white p-3">
                                <div class="font-bold text-slate-900">Integrity</div>
                                <div class="mt-1 text-slate-600">Doing what's right with absolute transparency and ethics.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="corporate-card flex flex-col justify-between rounded-2xl p-8 lg:col-span-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-[#0f2942]">Chairman's Message</span>
                        <blockquote class="mt-3 font-display text-xl font-semibold italic leading-snug text-slate-900">
                            {{ $company['chairman_message']['quote'] }}
                        </blockquote>
                        <div class="mt-4 space-y-3 text-sm leading-relaxed text-slate-600">
                            @foreach($company['chairman_message']['paragraphs'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6 flex items-center gap-4 border-t border-slate-200 pt-5">
                        <img
                            src="{{ asset('images/chairman.jpg') }}"
                            alt="{{ $company['chairman_message']['author'] }}"
                            class="h-14 w-14 rounded-xl object-cover object-top ring-1 ring-slate-300"
                        >
                        <div>
                            <div class="font-display text-base font-bold text-slate-900">{{ $company['chairman_message']['author'] }}</div>
                            <div class="text-xs font-medium text-amber-700">{{ $company['chairman_message']['title'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Leadership Team --}}
    <section id="leadership" class="border-y border-slate-200 bg-slate-50 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Leadership Team</span>
                <h2 class="mt-2 font-display text-3xl font-bold text-slate-900 sm:text-4xl">
                    Leadership with Vision. Partnership with Purpose.
                </h2>
                <p class="mt-2.5 text-sm text-slate-600">
                    Combining 22+ years of multinational manufacturing leadership, international logistics governance, and entrepreneurial excellence.
                </p>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                @foreach($leaders as $leader)
                    <article class="corporate-card flex flex-col justify-between rounded-2xl p-6">
                        <div>
                            <div class="flex items-center gap-4">
                                <img
                                    src="{{ asset(ltrim($leader->photo, '/')) }}"
                                    alt="{{ $leader->name }}"
                                    class="h-20 w-20 rounded-xl object-cover object-top ring-1 ring-slate-300"
                                >
                                <div>
                                    <span class="inline-block rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-700">
                                        {{ $leader->designation_badge }}
                                    </span>
                                    <h3 class="mt-1 font-display text-lg font-bold text-slate-900">{{ $leader->name }}</h3>
                                    <p class="text-sm font-semibold text-amber-700">{{ $leader->role }}</p>
                                </div>
                            </div>

                            @if($leader->education)
                                <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700">
                                    <span class="font-semibold text-slate-900">Credentials:</span> {{ $leader->education }}
                                </div>
                            @endif

                            <p class="mt-4 text-sm leading-relaxed text-slate-600 line-clamp-5">{{ $leader->bio }}</p>

                            <ul class="mt-4 space-y-1.5">
                                @foreach(array_slice($leader->highlights, 0, 3) as $item)
                                    <li class="flex items-start gap-2 text-xs text-slate-700">
                                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0f2942]"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-4">
                            <div class="flex items-center gap-2">
                                <a href="mailto:{{ $leader->email }}" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                    Email
                                </a>
                                @if($leader->linkedin_url)
                                    <a href="{{ $leader->linkedin_url }}" target="_blank" rel="noopener" class="rounded-lg bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-800 border border-sky-200 hover:bg-sky-100">
                                        LinkedIn ↗
                                    </a>
                                @endif
                            </div>
                            <button
                                type="button"
                                x-on:click="openLeader({{ Js::from($leader) }})"
                                class="text-xs font-semibold text-[#0f2942] hover:text-amber-700"
                            >
                                Full Profile →
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Strategic Business Platform (6 Pillars) --}}
    <section id="platform" class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Our Strategic Platform</span>
                <h2 class="mt-2 font-display text-3xl font-bold text-slate-900 sm:text-4xl">
                    An Integrated Platform for Energy &amp; Industrial Execution
                </h2>
                <p class="mt-2.5 text-sm text-slate-600">
                    Every business pillar strengthens the others — uniting conventional energy, renewable solar EPC, infrastructure, and global trade.
                </p>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($businessPillars as $pillar)
                    <div class="corporate-card flex flex-col justify-between rounded-2xl p-6">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-xs font-bold text-amber-700">PILLAR {{ $pillar['number'] }}</span>
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-700">{{ $pillar['tag'] }}</span>
                            </div>
                            <h3 class="mt-3 font-display text-xl font-bold text-slate-900">{{ $pillar['title'] }}</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">{{ $pillar['description'] }}</p>
                        </div>
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <a href="#contact" class="text-xs font-semibold text-[#0f2942] hover:text-amber-700">
                                Discuss Partnership →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why Bangladesh & 2035 Growth Roadmap --}}
    <section id="roadmap" class="border-y border-slate-200 bg-slate-50 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-[#0f2942]">Why Bangladesh</span>
                <h2 class="mt-2 font-display text-3xl font-bold text-slate-900 sm:text-4xl">
                    Macro Growth &amp; 2035 Strategic Roadmap
                </h2>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($company['bangladesh_stats'] as $stat)
                    <div class="corporate-card rounded-2xl p-6">
                        <div class="font-display text-3xl font-bold text-[#0f2942]">{{ $stat['value'] }}</div>
                        <div class="mt-1.5 text-sm font-semibold text-slate-900">{{ $stat['label'] }}</div>
                        <div class="mt-1 text-xs text-slate-500">{{ $stat['source'] }}</div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 grid gap-5 md:grid-cols-3">
                @foreach($company['bangladesh_pillars'] as $bp)
                    <div class="corporate-card rounded-2xl p-6">
                        <h3 class="font-display text-lg font-bold text-slate-900">{{ $bp['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $bp['description'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-14 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-700">2035 Growth Roadmap</span>
                    <h3 class="mt-1 font-display text-2xl font-bold text-slate-900">Building the Future Milestone by Milestone</h3>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($roadmap as $idx => $phase)
                        <button
                            type="button"
                            x-on:click="activePhase = {{ $idx }}"
                            :class="activePhase === {{ $idx }} ? 'bg-[#0f2942] text-white' : 'bg-white text-slate-700 border border-slate-300'"
                            class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition"
                        >
                            {{ $phase->phase_label }} ({{ $phase->timeframe }})
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-3">
                @foreach($roadmap as $idx => $phase)
                    <div
                        x-on:click="activePhase = {{ $idx }}"
                        :class="activePhase === {{ $idx }} ? 'border-[#0f2942] ring-1 ring-[#0f2942]/20' : 'border-slate-200'"
                        class="corporate-card cursor-pointer rounded-2xl p-6"
                    >
                        <div class="flex items-center justify-between">
                            <span class="rounded-md bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-800 border border-amber-200">
                                {{ $phase->phase_label }} • {{ $phase->timeframe }}
                            </span>
                            <span class="text-[11px] font-medium text-slate-500">{{ $phase->milestone_badge }}</span>
                        </div>
                        <h4 class="mt-4 font-display text-lg font-bold text-slate-900">{{ $phase->title }}</h4>
                        <ul class="mt-3 space-y-2">
                            @foreach($phase->points as $pt)
                                <li class="flex items-start gap-2 text-sm text-slate-600">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-600"></span>
                                    <span>{{ $pt }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Corporate Office & Business Enquiry Form --}}
    <section id="contact" class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12">
                <div class="space-y-6 lg:col-span-5">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Get In Touch</span>
                        <h2 class="mt-2 font-display text-3xl font-bold text-slate-900">
                            Let's Build the Future Together
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Whether you require C&amp;I rooftop solar EPC, LONGi PV modules, Haier Energy inverters &amp; Vestwoods LFP batteries, or strategic industrial partnerships, contact our Dhaka corporate team.
                        </p>
                    </div>

                    <div class="corporate-card space-y-4 rounded-2xl p-6 text-sm">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Corporate Office</div>
                            <p class="mt-1 font-medium text-slate-800">{{ $company['address'] }}</p>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Phone Enquiries</div>
                                <a href="tel:{{ str_replace(' ', '', $company['phone']) }}" class="mt-1 block font-semibold text-[#0f2942] hover:underline">
                                    {{ $company['phone'] }}
                                </a>
                                <a href="tel:{{ str_replace([' ', '-'], '', $company['sales_phone']) }}" class="block text-xs font-medium text-slate-600 hover:underline">
                                    Solar Sales: {{ $company['sales_phone'] }}
                                </a>
                            </div>
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Email</div>
                                <a href="mailto:{{ $company['email'] }}" class="mt-1 block font-medium text-amber-700 hover:underline">{{ $company['email'] }}</a>
                                <a href="mailto:{{ $company['md_email'] }}" class="block text-xs text-slate-600 hover:underline">{{ $company['md_email'] }}</a>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 pt-2">
                            <a href="{{ $company['google_maps_query'] }}" target="_blank" rel="noopener" class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-100">
                                Google Maps (5.0★ Uttara)
                            </a>
                            <a href="{{ $company['linkedin_md'] }}" target="_blank" rel="noopener" class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-800 hover:bg-sky-100">
                                LinkedIn (Provas Das)
                            </a>
                            <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-800 hover:bg-blue-100">
                                Facebook Page
                            </a>
                        </div>
                    </div>
                </div>

                <div class="corporate-card rounded-2xl p-8 lg:col-span-7">
                    <h3 class="font-display text-xl font-bold text-slate-900">Send Us a Business Enquiry</h3>
                    <p class="mt-1 text-xs text-slate-500">Your enquiry is saved directly to our Laravel backend for rapid engineering follow-up.</p>

                    <div
                        x-show="submitSuccess"
                        x-transition
                        x-cloak
                        class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
                        x-text="submitSuccess"
                    ></div>

                    <div
                        x-show="submitErrors.general"
                        x-transition
                        x-cloak
                        class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"
                        x-text="submitErrors.general?.[0]"
                    ></div>

                    <form x-on:submit.prevent="submitEnquiry()" class="mt-6 space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Your Name *</label>
                                <input
                                    type="text"
                                    x-model="enquiry.name"
                                    required
                                    placeholder="e.g., Karim Rahman"
                                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0f2942] focus:outline-none"
                                >
                                <p x-show="submitErrors.name" class="mt-1 text-xs text-rose-600" x-text="submitErrors.name?.[0]"></p>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Email Address *</label>
                                <input
                                    type="email"
                                    x-model="enquiry.email"
                                    required
                                    placeholder="you@company.com"
                                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0f2942] focus:outline-none"
                                >
                                <p x-show="submitErrors.email" class="mt-1 text-xs text-rose-600" x-text="submitErrors.email?.[0]"></p>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Organization / Company</label>
                                <input
                                    type="text"
                                    x-model="enquiry.company"
                                    placeholder="Optional"
                                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0f2942] focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Phone Number</label>
                                <input
                                    type="text"
                                    x-model="enquiry.phone"
                                    placeholder="+880..."
                                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0f2942] focus:outline-none"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Product / Area of Interest *</label>
                            <select
                                x-model="enquiry.interest"
                                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#0f2942] focus:outline-none"
                            >
                                @foreach($company['enquiry_interests'] as $interest)
                                    <option value="{{ $interest }}">{{ $interest }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Message *</label>
                            <textarea
                                rows="4"
                                x-model="enquiry.message"
                                required
                                placeholder="Share your kW capacity, rooftop area, product quote, or partnership inquiry..."
                                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0f2942] focus:outline-none"
                            ></textarea>
                            <p x-show="submitErrors.message" class="mt-1 text-xs text-rose-600" x-text="submitErrors.message?.[0]"></p>
                        </div>

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="inline-flex w-full items-center justify-center rounded-lg bg-[#0f2942] px-6 py-3 text-sm font-semibold text-white transition hover:bg-amber-600 disabled:opacity-60"
                        >
                            <span x-show="!submitting">Submit Business Enquiry</span>
                            <span x-show="submitting" x-cloak>Submitting...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Product Technical Datasheet Modal (Alpine.js) --}}
    <div
        x-show="activeProductModal"
        x-transition.opacity
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
        x-on:keydown.escape.window="closeProductModal()"
    >
        <div
            x-on:click.outside="closeProductModal()"
            class="relative max-h-[88vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl sm:p-8"
        >
            <button type="button" x-on:click="closeProductModal()" class="absolute right-5 top-5 rounded-lg border border-slate-200 px-2.5 py-1 text-sm text-slate-600 hover:bg-slate-50">✕</button>

            <div class="flex items-center gap-2">
                <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-bold text-[#0f2942]" x-text="activeProductModal?.brand"></span>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-800 border border-amber-200" x-text="activeProductModal?.partnership_tier"></span>
            </div>

            <h3 class="mt-3 font-display text-2xl font-bold text-slate-900" x-text="activeProductModal?.name"></h3>
            <p class="mt-1 font-mono text-xs font-semibold text-amber-700" x-text="`${activeProductModal?.model_code} • ${activeProductModal?.power_rating}`"></p>
            <p class="mt-4 text-sm leading-relaxed text-slate-600" x-text="activeProductModal?.summary"></p>

            <div class="mt-5 grid grid-cols-2 gap-3">
                <template x-for="(spec, i) in (activeProductModal?.specs || [])" :key="i">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <div class="text-[11px] font-medium text-slate-500" x-text="spec.label"></div>
                        <div class="mt-0.5 text-sm font-bold text-slate-900" x-text="spec.value"></div>
                    </div>
                </template>
            </div>

            <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-4">
                <button type="button" x-on:click="closeProductModal()" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Close</button>
                <button type="button" x-on:click="requestProductQuote(activeProductModal)" class="rounded-lg bg-[#0f2942] px-5 py-2 text-xs font-semibold text-white hover:bg-amber-600">
                    Request Quote for This Model
                </button>
            </div>
        </div>
    </div>

    {{-- Executive Profile Modal (Alpine.js) --}}
    <div
        x-show="activeLeaderModal"
        x-transition.opacity
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
        x-on:keydown.escape.window="closeLeader()"
    >
        <div
            x-on:click.outside="closeLeader()"
            class="relative max-h-[88vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl sm:p-8"
        >
            <button type="button" x-on:click="closeLeader()" class="absolute right-5 top-5 rounded-lg border border-slate-200 px-2.5 py-1 text-sm text-slate-600 hover:bg-slate-50">✕</button>

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <img
                    :src="activeLeaderModal?.photo || '/images/logo.png'"
                    :alt="activeLeaderModal?.name || 'Leader Portrait'"
                    class="h-24 w-24 rounded-xl object-cover object-top ring-1 ring-slate-300"
                >
                <div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-slate-700" x-text="activeLeaderModal?.designation_badge"></span>
                    <h3 class="mt-2 font-display text-2xl font-bold text-slate-900" x-text="activeLeaderModal?.name"></h3>
                    <p class="text-sm font-semibold text-amber-700" x-text="activeLeaderModal?.role"></p>
                    <p class="mt-1 text-xs text-slate-500" x-text="activeLeaderModal?.education"></p>
                </div>
            </div>

            <p class="mt-5 text-sm leading-relaxed text-slate-600" x-text="activeLeaderModal?.bio"></p>

            <div class="mt-5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Key Leadership Milestones</h4>
                <ul class="mt-2.5 space-y-2">
                    <template x-for="(hl, i) in (activeLeaderModal?.highlights || [])" :key="i">
                        <li class="flex items-start gap-2 text-sm text-slate-700">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0f2942]"></span>
                            <span x-text="hl"></span>
                        </li>
                    </template>
                </ul>
            </div>

            <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-100 pt-4">
                <a :href="`mailto:${activeLeaderModal?.email}`" class="rounded-lg bg-[#0f2942] px-4 py-2 text-xs font-semibold text-white hover:bg-amber-600">
                    Contact via Email
                </a>
                <a
                    x-show="activeLeaderModal?.linkedin_url"
                    :href="activeLeaderModal?.linkedin_url"
                    target="_blank"
                    rel="noopener"
                    class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-2 text-xs font-semibold text-sky-800 hover:bg-sky-100"
                >
                    View LinkedIn Profile ↗
                </a>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 bg-slate-50 py-10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-xs text-slate-600 sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-md bg-slate-900 p-1">
                    <img src="{{ asset('images/logo.png') }}" alt="TriEdge Logo" class="h-full w-full object-contain">
                </div>
                <div>
                    <span class="font-display font-bold text-slate-900">{{ $company['name'] }}</span>
                    <span class="mx-2 text-slate-300">•</span>
                    <span>{{ $company['tagline'] }}</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-5 font-medium">
                <a href="#solar-twin" class="hover:text-amber-700">3D Solar Twin</a>
                <a href="#products" class="hover:text-amber-700">Products</a>
                <a href="#leadership" class="hover:text-amber-700">Leadership</a>
                <a href="{{ $company['website'] }}" target="_blank" rel="noopener" class="hover:text-amber-700">Official Site</a>
                <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" class="hover:text-amber-700">Facebook</a>
                <a href="{{ $company['linkedin_md'] }}" target="_blank" rel="noopener" class="hover:text-amber-700">LinkedIn</a>
            </div>

            <div>&copy; {{ date('Y') }} {{ $company['name'] }} All rights reserved.</div>
        </div>
    </footer>
</body>
</html>
