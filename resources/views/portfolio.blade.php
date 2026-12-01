<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $company['name'] }} | 3D Solar System Portfolio</title>
    <meta name="description" content="{{ $company['hero_subtitle'] }} — {{ $company['tagline'] }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="bg-[#040712] text-slate-100 antialiased selection:bg-amber-400/30 selection:text-amber-200 cosmic-grid-bg"
    x-data="solarPortfolio({
        nodes: {{ Js::from($solarNodes) }},
        leaders: {{ Js::from($leaders) }},
        roadmap: {{ Js::from($roadmap) }},
        defaultInterest: {{ Js::from($company['enquiry_interests'][0]) }}
    })"
>
    {{-- Top Navigation --}}
    <header class="sticky top-0 z-50 border-b border-slate-800/70 bg-[#040712]/80 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="#universe" class="flex items-center gap-3 group">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-400/10 ring-1 ring-amber-400/30 p-1.5 transition group-hover:ring-amber-400/70">
                    <img src="{{ asset('images/logo.png') }}" alt="TriEdge Ventures Logo" class="h-full w-full object-contain">
                </div>
                <div>
                    <div class="font-display text-base font-bold tracking-tight text-white">
                        TriEdge <span class="text-amber-400">Ventures Ltd.</span>
                    </div>
                    <p class="text-[11px] font-medium tracking-wide text-slate-400">{{ $company['tagline'] }}</p>
                </div>
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-300 lg:flex">
                <a href="#universe" class="transition hover:text-amber-300">3D Solar System</a>
                <a href="#about" class="transition hover:text-amber-300">About</a>
                <a href="#leadership" class="transition hover:text-amber-300">Leadership</a>
                <a href="#platform" class="transition hover:text-amber-300">Platform</a>
                <a href="#bangladesh" class="transition hover:text-amber-300">Why Bangladesh</a>
                <a href="#roadmap" class="transition hover:text-amber-300">2035 Roadmap</a>
                <a href="#contact" class="rounded-full bg-amber-400/15 px-4 py-1.5 text-amber-300 ring-1 ring-amber-400/40 transition hover:bg-amber-400 hover:text-slate-950">
                    Get in Touch
                </a>
            </nav>

            <button
                type="button"
                class="inline-flex items-center justify-center rounded-lg border border-slate-700/70 bg-slate-900/80 p-2 text-slate-300 lg:hidden"
                x-on:click="mobileNavOpen = !mobileNavOpen"
                aria-label="Toggle Menu"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        {{-- Mobile Nav --}}
        <div x-show="mobileNavOpen" x-transition x-cloak class="border-t border-slate-800 bg-[#070b19] px-4 py-4 lg:hidden">
            <div class="flex flex-col gap-3 text-sm font-medium text-slate-300">
                <a href="#universe" x-on:click="mobileNavOpen = false" class="hover:text-amber-300">3D Solar System</a>
                <a href="#about" x-on:click="mobileNavOpen = false" class="hover:text-amber-300">About Us</a>
                <a href="#leadership" x-on:click="mobileNavOpen = false" class="hover:text-amber-300">Leadership Team</a>
                <a href="#platform" x-on:click="mobileNavOpen = false" class="hover:text-amber-300">Strategic Platform</a>
                <a href="#bangladesh" x-on:click="mobileNavOpen = false" class="hover:text-amber-300">Why Bangladesh</a>
                <a href="#roadmap" x-on:click="mobileNavOpen = false" class="hover:text-amber-300">2035 Roadmap</a>
                <a href="#contact" x-on:click="mobileNavOpen = false" class="text-amber-300">Get in Touch</a>
            </div>
        </div>
    </header>

    {{-- 3D Interactive Solar System Hero Section --}}
    <section id="universe" class="relative h-[88vh] min-h-[680px] w-full overflow-hidden border-b border-slate-800/80 bg-[#030611]">
        {{-- Three.js Canvas Mount --}}
        <div x-ref="solarCanvas" class="absolute inset-0 h-full w-full"></div>

        {{-- Floating 2D Projected Planet Labels --}}
        <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden" x-show="showLabels">
            <template x-for="lbl in labels" :key="lbl.slug">
                <button
                    type="button"
                    x-show="lbl.visible"
                    x-on:click="selectPlanet(lbl.slug)"
                    :style="`transform: translate(-50%, -100%) translate(${lbl.x}px, ${lbl.y}px);`"
                    :class="selectedNode && selectedNode.slug === lbl.slug
                        ? 'border-amber-400 bg-slate-950/90 text-amber-200 shadow-lg shadow-amber-500/20 scale-105'
                        : 'border-slate-700/70 bg-slate-950/75 text-slate-200 hover:border-amber-400/60 hover:text-amber-200'"
                    class="pointer-events-auto absolute left-0 top-0 flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-medium backdrop-blur-md transition-colors whitespace-nowrap"
                >
                    <span class="h-2 w-2 rounded-full" :style="`background-color: ${lbl.color};`"></span>
                    <span x-text="lbl.name"></span>
                </button>
            </template>
        </div>

        {{-- Top-Left Compact Hero Overlay --}}
        <div class="pointer-events-none relative z-10 mx-auto flex h-full max-w-7xl flex-col justify-between px-4 py-5 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div
                    :class="selectedNode ? 'hidden lg:block' : 'block'"
                    class="pointer-events-auto max-w-lg rounded-2xl glass-panel p-5 sm:p-6 shadow-2xl"
                >
                    <div class="inline-flex items-center gap-2 rounded-full border border-amber-400/30 bg-amber-400/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-amber-300">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-amber-400"></span>
                        Interactive 3D Solar Universe
                    </div>
                    <h1 class="mt-3 font-display text-2xl font-bold leading-tight text-white sm:text-4xl">
                        Powering Partnerships.<br>
                        <span class="solar-gradient-text">Enabling Sustainable Scale.</span>
                    </h1>
                    <p class="mt-2.5 text-xs leading-relaxed text-slate-300 sm:text-sm">
                        {{ $company['hero_description'] }}
                    </p>
                    <div class="mt-3 flex flex-wrap gap-2 text-[11px] text-slate-300">
                        <span class="rounded-md bg-slate-800/80 px-2.5 py-1 ring-1 ring-slate-700">SREDA &amp; BREB Approved Solar</span>
                        <span class="rounded-md bg-slate-800/80 px-2.5 py-1 ring-1 ring-slate-700">LONGi &amp; Haier Energy Partner</span>
                    </div>
                    <div class="mt-4 flex flex-wrap items-center gap-2.5">
                        <a href="#platform" class="rounded-xl bg-amber-400 px-4 py-2 text-xs font-bold text-slate-950 transition hover:bg-amber-300 sm:text-sm">
                            Explore Platform
                        </a>
                        <a href="#contact" class="rounded-xl border border-slate-600/80 bg-slate-900/70 px-4 py-2 text-xs font-semibold text-white transition hover:border-amber-400/60 hover:text-amber-300 sm:text-sm">
                            Partner With Us
                        </a>
                    </div>
                </div>

                {{-- Hover Telemetry Pill --}}
                <div
                    x-show="hoveredNode"
                    x-transition
                    x-cloak
                    class="pointer-events-none hidden rounded-xl glass-panel px-4 py-2.5 text-right sm:block"
                >
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-amber-400" x-text="hoveredNode?.badge"></p>
                    <p class="font-display text-sm font-bold text-white" x-text="hoveredNode?.name"></p>
                    <p class="text-[11px] text-slate-400">Click planet to inspect details</p>
                </div>
            </div>

            {{-- Bottom Interactive Planet Dock & 3D Controls --}}
            <div class="pointer-events-auto flex flex-col gap-2.5">
                {{-- Planet Selector Strip --}}
                <div class="no-scrollbar flex items-center gap-1.5 overflow-x-auto pb-0.5 lg:flex-wrap">
                    <button
                        type="button"
                        x-on:click="resetSolarView()"
                        :class="!selectedNode ? 'border-amber-400 bg-amber-400/20 text-amber-200' : 'border-slate-700/80 bg-slate-900/80 text-slate-300 hover:border-slate-500'"
                        class="shrink-0 rounded-full border px-2.5 py-1 text-[11px] font-semibold backdrop-blur-md transition"
                    >
                        ☀ Sun Overview
                    </button>
                    <template x-for="node in nodes" :key="node.slug">
                        <button
                            type="button"
                            x-on:click="selectPlanet(node.slug)"
                            :class="selectedNode && selectedNode.slug === node.slug
                                ? 'border-amber-400 bg-amber-400/20 text-amber-200'
                                : 'border-slate-700/80 bg-slate-900/80 text-slate-300 hover:border-amber-400/50'"
                            class="flex shrink-0 items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-medium backdrop-blur-md transition"
                        >
                            <span class="h-2 w-2 rounded-full" :style="`background-color: ${node.color_primary};`"></span>
                            <span x-text="node.name"></span>
                        </button>
                    </template>
                </div>

                {{-- Simulation Controls Bar --}}
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl glass-panel px-4 py-2.5 text-xs">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <button
                            type="button"
                            x-on:click="togglePlay()"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-slate-800 px-3 py-1.5 font-semibold text-white ring-1 ring-slate-700 transition hover:ring-amber-400/60"
                        >
                            <span x-text="isPlaying ? '⏸ Pause Orbit' : '▶ Resume Orbit'"></span>
                        </button>

                        <label class="flex items-center gap-2 text-slate-300">
                            <span class="hidden sm:inline">Speed</span>
                            <input
                                type="range"
                                min="0.2"
                                max="3"
                                step="0.2"
                                x-model="speed"
                                x-on:input="updateSpeed()"
                                class="h-1.5 w-20 accent-amber-400 cursor-pointer"
                            >
                            <span class="w-8 font-mono text-amber-300" x-text="`${Number(speed).toFixed(1)}x`"></span>
                        </label>

                        <button
                            type="button"
                            x-on:click="toggleOrbits()"
                            :class="showOrbits ? 'bg-amber-400/15 text-amber-300 ring-amber-400/40' : 'bg-slate-800 text-slate-400 ring-slate-700'"
                            class="rounded-lg px-2.5 py-1.5 font-medium ring-1 transition"
                        >
                            Orbits
                        </button>

                        <button
                            type="button"
                            x-on:click="toggleLabels()"
                            :class="showLabels ? 'bg-amber-400/15 text-amber-300 ring-amber-400/40' : 'bg-slate-800 text-slate-400 ring-slate-700'"
                            class="rounded-lg px-2.5 py-1.5 font-medium ring-1 transition"
                        >
                            Labels
                        </button>

                        <button
                            type="button"
                            x-on:click="toggleWheelZoom()"
                            :class="wheelZoom ? 'bg-sky-400/15 text-sky-300 ring-sky-400/40' : 'bg-slate-800 text-slate-400 ring-slate-700'"
                            class="hidden rounded-lg px-2.5 py-1.5 font-medium ring-1 transition md:inline-block"
                            title="Toggle mouse-wheel 3D zoom"
                        >
                            Wheel Zoom: <span x-text="wheelZoom ? 'On' : 'Off'"></span>
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="hidden text-slate-400 lg:inline">Drag to orbit • Click any planet</span>
                        <button type="button" x-on:click="zoomIn()" class="rounded-lg bg-slate-800 px-2.5 py-1.5 font-bold text-slate-200 ring-1 ring-slate-700 hover:ring-amber-400/60" title="Zoom In">+</button>
                        <button type="button" x-on:click="zoomOut()" class="rounded-lg bg-slate-800 px-2.5 py-1.5 font-bold text-slate-200 ring-1 ring-slate-700 hover:ring-amber-400/60" title="Zoom Out">−</button>
                        <button type="button" x-on:click="resetSolarView()" class="rounded-lg bg-slate-800 px-3 py-1.5 font-medium text-slate-200 ring-1 ring-slate-700 hover:ring-amber-400/60">Reset</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Slide-Over Planet Inspector Drawer --}}
        <aside
            x-show="selectedNode"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-x-full opacity-0"
            x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="translate-x-0 opacity-100"
            x-transition:leave-end="translate-x-full opacity-0"
            x-cloak
            class="absolute right-4 top-4 bottom-32 z-20 w-[calc(100%-2rem)] max-w-md overflow-y-auto rounded-2xl border border-slate-700/80 bg-[#070b19]/95 p-5 shadow-2xl backdrop-blur-xl sm:p-6 lg:bottom-36"
        >
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full" :style="`background-color: ${selectedNode?.color_primary || '#fbbf24'};`"></span>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-amber-400" x-text="`${selectedNode?.celestial_name || ''} • ${selectedNode?.badge || ''}`"></span>
                    </div>
                    <h2 class="mt-1.5 font-display text-2xl font-bold text-white" x-text="selectedNode?.name"></h2>
                </div>
                <button
                    type="button"
                    x-on:click="resetSolarView()"
                    class="rounded-lg border border-slate-700 bg-slate-900/80 p-1.5 text-slate-400 transition hover:text-white"
                    aria-label="Close Inspector"
                >
                    ✕
                </button>
            </div>

            <p class="mt-4 text-sm leading-relaxed text-slate-300" x-text="selectedNode?.summary"></p>

            {{-- Metrics Grid --}}
            <div class="mt-5 grid grid-cols-3 gap-2.5">
                <template x-for="(metric, idx) in (selectedNode?.metrics || [])" :key="idx">
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-2.5">
                        <div class="text-[10px] uppercase tracking-wider text-slate-400" x-text="metric.label"></div>
                        <div class="mt-0.5 text-xs font-bold text-amber-300" x-text="metric.value"></div>
                    </div>
                </template>
            </div>

            {{-- Highlights --}}
            <div class="mt-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Key Capabilities</h3>
                <ul class="mt-2.5 space-y-2">
                    <template x-for="(item, idx) in (selectedNode?.highlights || [])" :key="idx">
                        <li class="flex items-start gap-2 text-xs text-slate-200">
                            <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-400"></span>
                            <span x-text="item"></span>
                        </li>
                    </template>
                </ul>
            </div>

            <div class="mt-6 flex flex-wrap gap-2.5">
                <button
                    type="button"
                    x-on:click="enquireAboutNode(selectedNode)"
                    class="flex-1 rounded-xl bg-amber-400 px-4 py-2.5 text-center text-xs font-bold text-slate-950 transition hover:bg-amber-300"
                >
                    Enquire About This Pillar
                </button>
                <a
                    :href="selectedNode?.section_anchor || '#platform'"
                    class="rounded-xl border border-slate-700 bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:border-amber-400/60"
                >
                    View Section ↓
                </a>
            </div>
        </aside>
    </section>

    {{-- Core Guiding Principles & About Section --}}
    <section id="about" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        {{-- 3P Principles --}}
        <div class="grid gap-5 md:grid-cols-3">
            @foreach($company['principles'] as $principle)
                <div class="glass-card rounded-2xl p-6">
                    <div class="flex items-center gap-3.5">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-400/15 font-display text-xl font-bold text-amber-300 ring-1 ring-amber-400/30">
                            {{ $principle['letter'] }}
                        </div>
                        <h3 class="font-display text-lg font-bold text-white">{{ $principle['title'] }}</h3>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $principle['description'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Who We Are + Chairman's Message --}}
        <div class="mt-14 grid gap-8 lg:grid-cols-12">
            <div class="glass-card rounded-3xl p-8 lg:col-span-6">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Who We Are</span>
                <h2 class="mt-2 font-display text-3xl font-bold text-white">
                    A Trusted Bridge Between Global Expertise and Local Opportunity
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-300">
                    TriEdge Ventures Ltd. is an Integrated Energy, Infrastructure &amp; Industrial Development Platform dedicated to advancing Bangladesh's economic transformation through strategic partnerships, responsible investment, and disciplined execution.
                </p>
                <p class="mt-3 text-sm leading-relaxed text-slate-300">
                    Rather than operating within a single industry, TriEdge integrates complementary capabilities across energy, renewable solar EPC, infrastructure, engineering, international procurement, and industrial development to deliver practical, scalable, and commercially sustainable solutions.
                </p>

                <div class="mt-6 rounded-2xl border border-amber-400/20 bg-amber-400/5 p-5">
                    <div class="text-xs font-bold uppercase tracking-wider text-amber-300">
                        Our Core Philosophy: {{ $company['philosophy'] }}
                    </div>
                    <p class="mt-1.5 text-sm text-slate-300">{{ $company['philosophy_desc'] }}</p>
                    <div class="mt-4 grid grid-cols-2 gap-3 text-xs">
                        <div class="rounded-xl bg-slate-900/70 p-3 ring-1 ring-slate-800">
                            <div class="font-bold text-white">Collaboration</div>
                            <div class="mt-1 text-slate-400">Winning together through trusted alliances and shared goals.</div>
                        </div>
                        <div class="rounded-xl bg-slate-900/70 p-3 ring-1 ring-slate-800">
                            <div class="font-bold text-white">Integrity</div>
                            <div class="mt-1 text-slate-400">Doing what's right with absolute transparency and ethics.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-card rounded-3xl p-8 lg:col-span-6 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-sky-400">Chairman's Message</span>
                    <blockquote class="mt-3 font-display text-xl font-semibold italic leading-snug text-amber-200">
                        {{ $company['chairman_message']['quote'] }}
                    </blockquote>
                    <div class="mt-4 space-y-3 text-sm leading-relaxed text-slate-300">
                        @foreach($company['chairman_message']['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-4 border-t border-slate-800 pt-5">
                    <img
                        src="{{ asset('images/chairman.jpg') }}"
                        alt="{{ $company['chairman_message']['author'] }}"
                        class="h-14 w-14 rounded-2xl object-cover ring-2 ring-amber-400/40"
                    >
                    <div>
                        <div class="font-display text-base font-bold text-white">{{ $company['chairman_message']['author'] }}</div>
                        <div class="text-xs font-medium text-amber-400">{{ $company['chairman_message']['title'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Leadership Team Section --}}
    <section id="leadership" class="border-y border-slate-800/70 bg-slate-950/40 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Leadership Team</span>
                <h2 class="mt-2 font-display text-3xl font-bold text-white sm:text-4xl">
                    Leadership with Vision. Partnership with Purpose.
                </h2>
                <p class="mt-3 text-sm text-slate-300">
                    Combining multinational manufacturing leadership, international logistics governance, and entrepreneurial excellence.
                </p>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                @foreach($leaders as $leader)
                    <article class="glass-card flex flex-col justify-between rounded-3xl p-6">
                        <div>
                            <div class="flex items-center gap-4">
                                <img
                                    src="{{ asset(ltrim($leader->photo, '/')) }}"
                                    alt="{{ $leader->name }}"
                                    class="h-20 w-20 rounded-2xl object-cover object-top ring-2 ring-amber-400/35"
                                >
                                <div>
                                    <span class="inline-block rounded-full bg-amber-400/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-amber-300 ring-1 ring-amber-400/30">
                                        {{ $leader->designation_badge }}
                                    </span>
                                    <h3 class="mt-1.5 font-display text-xl font-bold text-white">{{ $leader->name }}</h3>
                                    <p class="text-sm font-semibold text-sky-300">{{ $leader->role }}</p>
                                </div>
                            </div>

                            @if($leader->education)
                                <div class="mt-4 rounded-xl bg-slate-900/80 px-3.5 py-2 text-xs text-slate-300 ring-1 ring-slate-800">
                                    <span class="font-semibold text-amber-300">Credentials:</span> {{ $leader->education }}
                                </div>
                            @endif

                            <p class="mt-4 text-sm leading-relaxed text-slate-300 line-clamp-5">
                                {{ $leader->bio }}
                            </p>

                            <ul class="mt-4 space-y-1.5">
                                @foreach(array_slice($leader->highlights, 0, 3) as $item)
                                    <li class="flex items-start gap-2 text-xs text-slate-300">
                                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-sky-400"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center justify-between gap-2 border-t border-slate-800 pt-4">
                            <div class="flex items-center gap-2">
                                <a href="mailto:{{ $leader->email }}" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-medium text-slate-200 ring-1 ring-slate-700 transition hover:ring-amber-400/60">
                                    Email
                                </a>
                                @if($leader->linkedin_url)
                                    <a href="{{ $leader->linkedin_url }}" target="_blank" rel="noopener" class="rounded-lg bg-sky-500/15 px-3 py-1.5 text-xs font-semibold text-sky-300 ring-1 ring-sky-400/40 transition hover:bg-sky-500 hover:text-slate-950">
                                        LinkedIn ↗
                                    </a>
                                @endif
                            </div>
                            <button
                                type="button"
                                x-on:click="openLeader({{ Js::from($leader) }})"
                                class="text-xs font-semibold text-amber-300 hover:text-amber-200"
                            >
                                Full Profile →
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Strategic Business Platform (6 Core Pillars + Solar Nodes) --}}
    <section id="platform" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Our Strategic Platform</span>
                <h2 class="mt-2 font-display text-3xl font-bold text-white sm:text-4xl">
                    An Integrated Platform Designed for Sustainable Growth
                </h2>
                <p class="mt-3 text-sm text-slate-300">
                    Every business pillar strengthens the others — creating an integrated powerhouse of energy transition, solar EPC, infrastructure, and global trade.
                </p>
            </div>
            <a href="#universe" class="rounded-xl border border-amber-400/40 bg-amber-400/10 px-4 py-2 text-xs font-semibold text-amber-300 transition hover:bg-amber-400 hover:text-slate-950">
                ↑ Explore All in 3D Solar System
            </a>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($solarNodes->slice(0, 6) as $index => $pillar)
                <div class="glass-card flex flex-col justify-between rounded-3xl p-6">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-2 rounded-full border border-slate-700 bg-slate-900/90 px-3 py-1 text-[11px] font-semibold text-slate-200">
                                <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $pillar->color_primary }};"></span>
                                0{{ $index + 1 }} • {{ $pillar->badge }}
                            </span>
                            <span class="font-mono text-[11px] text-slate-500">{{ $pillar->celestial_name }}</span>
                        </div>

                        <h3 class="mt-4 font-display text-xl font-bold text-white">{{ $pillar->name }}</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-300">{{ $pillar->summary }}</p>

                        <ul class="mt-4 space-y-1.5">
                            @foreach($pillar->highlights as $hl)
                                <li class="flex items-start gap-2 text-xs text-slate-300">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full" style="background-color: {{ $pillar->color_primary }};"></span>
                                    <span>{{ $hl }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-slate-800 pt-4">
                        <a
                            href="#universe"
                            x-on:click="selectPlanet('{{ $pillar->slug }}')"
                            class="text-xs font-semibold text-amber-300 transition hover:text-amber-200"
                        >
                            Focus in 3D Orbit ↗
                        </a>
                        <button
                            type="button"
                            x-on:click="enquireAboutNode({{ Js::from($pillar) }})"
                            class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-slate-200 ring-1 ring-slate-700 transition hover:ring-amber-400/60"
                        >
                            Partner →
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Why Bangladesh Section --}}
    <section id="bangladesh" class="border-y border-slate-800/70 bg-slate-950/50 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-sky-400">Why Bangladesh</span>
                <h2 class="mt-2 font-display text-3xl font-bold text-white sm:text-4xl">
                    One of Asia's Most Promising Frontiers for Growth
                </h2>
                <p class="mt-3 text-sm text-slate-300">
                    Combining resilience, strategic Indo-Pacific positioning, industrial ambition, and extraordinary clean energy potential.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($company['bangladesh_stats'] as $stat)
                    <div class="glass-card rounded-2xl p-6">
                        <div class="font-display text-4xl font-bold solar-gradient-text">{{ $stat['value'] }}</div>
                        <div class="mt-2 text-sm font-semibold text-white">{{ $stat['label'] }}</div>
                        <div class="mt-1 text-xs text-slate-400">{{ $stat['source'] }}</div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach($company['bangladesh_pillars'] as $bp)
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="font-display text-lg font-bold text-white">{{ $bp['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ $bp['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 2035 Growth Roadmap --}}
    <section id="roadmap" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400">2035 Growth Roadmap</span>
                <h2 class="mt-2 font-display text-3xl font-bold text-white sm:text-4xl">
                    Building the Future Milestone by Milestone
                </h2>
            </div>

            {{-- Alpine Phase Switcher --}}
            <div class="flex flex-wrap gap-2">
                @foreach($roadmap as $idx => $phase)
                    <button
                        type="button"
                        x-on:click="activePhase = {{ $idx }}"
                        :class="activePhase === {{ $idx }} ? 'bg-amber-400 text-slate-950' : 'bg-slate-900 text-slate-300 ring-1 ring-slate-700 hover:ring-amber-400/50'"
                        class="rounded-full px-3.5 py-1.5 text-xs font-bold transition"
                    >
                        {{ $phase->phase_label }} ({{ $phase->timeframe }})
                    </button>
                @endforeach
            </div>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            @foreach($roadmap as $idx => $phase)
                <div
                    x-on:click="activePhase = {{ $idx }}"
                    :class="activePhase === {{ $idx }} ? 'border-amber-400/70 ring-1 ring-amber-400/30' : 'border-slate-800'"
                    class="glass-card cursor-pointer rounded-3xl p-7"
                >
                    <div class="flex items-center justify-between">
                        <span class="rounded-full bg-amber-400/15 px-3 py-1 text-xs font-bold text-amber-300">
                            {{ $phase->phase_label }} • {{ $phase->timeframe }}
                        </span>
                        <span class="text-[11px] font-medium text-slate-400">{{ $phase->milestone_badge }}</span>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-bold text-white">{{ $phase->title }}</h3>
                    <ul class="mt-4 space-y-2.5">
                        @foreach($phase->points as $pt)
                            <li class="flex items-start gap-2.5 text-sm text-slate-300">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-400"></span>
                                <span>{{ $pt }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Contact, Location & Business Enquiry Form --}}
    <section id="contact" class="border-t border-slate-800/70 bg-slate-950/60 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12">
                {{-- Left: Corporate Info & Socials --}}
                <div class="space-y-6 lg:col-span-5">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Get In Touch</span>
                        <h2 class="mt-2 font-display text-3xl font-bold text-white">
                            Let's Build the Future Together
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">
                            Whether you are a government institution, multinational corporation, investor, solar technology provider, or engineering firm, we welcome collaborative opportunities.
                        </p>
                    </div>

                    <div class="glass-card space-y-4 rounded-3xl p-6 text-sm">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Corporate Office</div>
                            <p class="mt-1 text-slate-200">{{ $company['address'] }}</p>
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Mobile Enquiries</div>
                                <a href="tel:{{ str_replace(' ', '', $company['phone']) }}" class="mt-1 inline-block font-semibold text-amber-300 hover:underline">
                                    {{ $company['phone'] }}
                                </a>
                            </div>
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Email</div>
                                <a href="mailto:{{ $company['email'] }}" class="mt-1 block text-sky-300 hover:underline">{{ $company['email'] }}</a>
                                <a href="mailto:{{ $company['md_email'] }}" class="block text-xs text-slate-300 hover:underline">{{ $company['md_email'] }}</a>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 pt-2">
                            <a href="{{ $company['google_maps_query'] }}" target="_blank" rel="noopener" class="rounded-xl bg-emerald-500/15 px-3.5 py-2 text-xs font-semibold text-emerald-300 ring-1 ring-emerald-500/35 transition hover:bg-emerald-500 hover:text-slate-950">
                                📍 Google Maps (5.0★ Uttara)
                            </a>
                            <a href="{{ $company['linkedin_md'] }}" target="_blank" rel="noopener" class="rounded-xl bg-sky-500/15 px-3.5 py-2 text-xs font-semibold text-sky-300 ring-1 ring-sky-500/35 transition hover:bg-sky-500 hover:text-slate-950">
                                LinkedIn (Provas Das)
                            </a>
                            <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" class="rounded-xl bg-indigo-500/15 px-3.5 py-2 text-xs font-semibold text-indigo-300 ring-1 ring-indigo-500/35 transition hover:bg-indigo-500 hover:text-white">
                                Facebook Page
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Right: Alpine.js + Laravel Enquiry Form --}}
                <div class="glass-card rounded-3xl p-8 lg:col-span-7">
                    <h3 class="font-display text-xl font-bold text-white">Send Us a Business Enquiry</h3>
                    <p class="mt-1 text-xs text-slate-400">Stored securely in our Laravel database with instant confirmation.</p>

                    <div
                        x-show="submitSuccess"
                        x-transition
                        x-cloak
                        class="mt-4 rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-200"
                        x-text="submitSuccess"
                    ></div>

                    <div
                        x-show="submitErrors.general"
                        x-transition
                        x-cloak
                        class="mt-4 rounded-xl border border-rose-500/40 bg-rose-500/15 px-4 py-3 text-sm text-rose-200"
                        x-text="submitErrors.general?.[0]"
                    ></div>

                    <form x-on:submit.prevent="submitEnquiry()" class="mt-6 space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300">Your Name *</label>
                                <input
                                    type="text"
                                    x-model="enquiry.name"
                                    required
                                    placeholder="e.g., Karim Rahman"
                                    class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-900/90 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-400 focus:outline-none"
                                >
                                <p x-show="submitErrors.name" class="mt-1 text-xs text-rose-400" x-text="submitErrors.name?.[0]"></p>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300">Email Address *</label>
                                <input
                                    type="email"
                                    x-model="enquiry.email"
                                    required
                                    placeholder="you@company.com"
                                    class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-900/90 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-400 focus:outline-none"
                                >
                                <p x-show="submitErrors.email" class="mt-1 text-xs text-rose-400" x-text="submitErrors.email?.[0]"></p>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300">Organization / Company</label>
                                <input
                                    type="text"
                                    x-model="enquiry.company"
                                    placeholder="Optional"
                                    class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-900/90 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-400 focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300">Phone Number</label>
                                <input
                                    type="text"
                                    x-model="enquiry.phone"
                                    placeholder="+880..."
                                    class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-900/90 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-400 focus:outline-none"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300">Area of Interest *</label>
                            <select
                                x-model="enquiry.interest"
                                class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-900/90 px-4 py-2.5 text-sm text-white focus:border-amber-400 focus:outline-none"
                            >
                                @foreach($company['enquiry_interests'] as $interest)
                                    <option value="{{ $interest }}">{{ $interest }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300">Message *</label>
                            <textarea
                                rows="4"
                                x-model="enquiry.message"
                                required
                                placeholder="Tell us about your project, partnership proposal, or solar EPC requirements..."
                                class="mt-1.5 w-full rounded-xl border border-slate-700 bg-slate-900/90 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-amber-400 focus:outline-none"
                            ></textarea>
                            <p x-show="submitErrors.message" class="mt-1 text-xs text-rose-400" x-text="submitErrors.message?.[0]"></p>
                        </div>

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-amber-400 px-6 py-3 text-sm font-bold text-slate-950 transition hover:bg-amber-300 disabled:opacity-60"
                        >
                            <span x-show="!submitting">Submit Business Enquiry</span>
                            <span x-show="submitting" x-cloak>Submitting...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Executive Profile Modal (Alpine.js) --}}
    <div
        x-show="activeLeaderModal"
        x-transition.opacity
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-md"
        x-on:keydown.escape.window="closeLeader()"
    >
        <div
            x-on:click.outside="closeLeader()"
            class="glass-panel relative max-h-[88vh] w-full max-w-2xl overflow-y-auto rounded-3xl p-6 sm:p-8 shadow-2xl"
        >
            <button
                type="button"
                x-on:click="closeLeader()"
                class="absolute right-5 top-5 rounded-lg border border-slate-700 bg-slate-900 px-2.5 py-1 text-sm text-slate-300 hover:text-white"
            >
                ✕
            </button>

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <img
                    :src="activeLeaderModal?.photo || '/images/logo.png'"
                    :alt="activeLeaderModal?.name || 'Leader Portrait'"
                    class="h-24 w-24 rounded-2xl object-cover object-top ring-2 ring-amber-400/50"
                >
                <div>
                    <span class="rounded-full bg-amber-400/15 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-amber-300" x-text="activeLeaderModal?.designation_badge"></span>
                    <h3 class="mt-2 font-display text-2xl font-bold text-white" x-text="activeLeaderModal?.name"></h3>
                    <p class="text-sm font-semibold text-sky-300" x-text="activeLeaderModal?.role"></p>
                    <p class="mt-1 text-xs text-slate-400" x-text="activeLeaderModal?.education"></p>
                </div>
            </div>

            <p class="mt-5 text-sm leading-relaxed text-slate-200" x-text="activeLeaderModal?.bio"></p>

            <div class="mt-5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-amber-300">Key Leadership Milestones</h4>
                <ul class="mt-2.5 space-y-2">
                    <template x-for="(hl, i) in (activeLeaderModal?.highlights || [])" :key="i">
                        <li class="flex items-start gap-2 text-sm text-slate-300">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-400"></span>
                            <span x-text="hl"></span>
                        </li>
                    </template>
                </ul>
            </div>

            <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-800 pt-4">
                <a :href="`mailto:${activeLeaderModal?.email}`" class="rounded-xl bg-amber-400 px-4 py-2 text-xs font-bold text-slate-950 hover:bg-amber-300">
                    Contact via Email
                </a>
                <a
                    x-show="activeLeaderModal?.linkedin_url"
                    :href="activeLeaderModal?.linkedin_url"
                    target="_blank"
                    rel="noopener"
                    class="rounded-xl bg-sky-500/20 px-4 py-2 text-xs font-bold text-sky-300 ring-1 ring-sky-400/40 hover:bg-sky-500 hover:text-slate-950"
                >
                    View LinkedIn Profile ↗
                </a>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="border-t border-slate-800/80 bg-[#03050e] py-10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-xs text-slate-400 sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="TriEdge Logo" class="h-7 w-7 object-contain">
                <div>
                    <span class="font-display font-bold text-white">{{ $company['name'] }}</span>
                    <span class="mx-2 text-slate-600">•</span>
                    <span>{{ $company['tagline'] }}</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-5">
                <a href="#about" class="hover:text-amber-300">About</a>
                <a href="#leadership" class="hover:text-amber-300">Leadership</a>
                <a href="#platform" class="hover:text-amber-300">Platform</a>
                <a href="{{ $company['website'] }}" target="_blank" rel="noopener" class="hover:text-amber-300">Official Site</a>
                <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" class="hover:text-amber-300">Facebook</a>
                <a href="{{ $company['linkedin_md'] }}" target="_blank" rel="noopener" class="hover:text-amber-300">LinkedIn</a>
            </div>

            <div>&copy; {{ date('Y') }} {{ $company['name'] }} All rights reserved.</div>
        </div>
    </footer>
</body>
</html>
