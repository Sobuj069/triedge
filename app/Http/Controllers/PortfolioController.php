<?php

namespace App\Http\Controllers;

use App\Models\Leader;
use App\Models\Product;
use App\Models\RoadmapPhase;
use App\Models\SolarNode;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('portfolio', $this->buildPortfolioPayload());
    }

    public function apiIndex(): JsonResponse
    {
        return response()->json($this->buildPortfolioPayload());
    }

    private function buildPortfolioPayload(): array
    {
        $nodes = SolarNode::query()->orderBy('sort_order')->get();
        $imageMap = [
            'longi-himo7-620w' => '/images/solar/product-panel.jpg',
            'longi-615w-pv' => '/images/solar/banner-solar-cells.jpg',
            'haier-hs3p-inverter' => '/images/solar/product-hs3p-inverter.jpg',
            'haier-real-inverter' => '/images/solar/product-inverter.jpg',
            'haier-vestwoods-l-battery' => '/images/solar/product-bess.jpg',
            'hithium-ci-bess' => '/images/solar/banner-bess-park.jpg',
            'bos-vfd-cables-iot' => '/images/solar/product-bos.jpg',
        ];
        $products = Product::query()->orderBy('sort_order')->get()->map(function ($product) use ($imageMap) {
            $product->image = $imageMap[$product->slug] ?? '/images/solar/hero-solar-plant.jpg';
            return $product;
        });
        $leaders = Leader::query()->orderBy('sort_order')->get();
        $roadmap = RoadmapPhase::query()->orderBy('sort_order')->get();

        $businessPillars = [
            [
                'number' => '01',
                'tag' => 'Conventional & Strategic Energy',
                'title' => 'Energy & Oil & Gas',
                'description' => 'Strengthening national energy security via strategic sourcing, crude oil, refined petroleum products, LNG & LPG opportunities, and NOC/IOC partnerships.',
            ],
            [
                'number' => '02',
                'tag' => 'Clean Energy Transition',
                'title' => 'Renewable Energy & BESS',
                'description' => 'Utility-scale solar, C&I rooftop solar, and Battery Energy Storage Systems (BESS) — backed by Strategic Partners LONGi & HiTHIUM and Exclusive Distributor Haier Energy.',
            ],
            [
                'number' => '03',
                'tag' => 'National Development',
                'title' => 'Infrastructure & Industry',
                'description' => 'Building foundations for economic transformation through industrial facility planning, logistics hubs, economic zones, and sustainable engineering.',
            ],
            [
                'number' => '04',
                'tag' => 'Execution & Engineering',
                'title' => 'Solar EPC Solutions',
                'description' => 'Complete Engineering, Procurement, Construction (EPC), grid connection, net-metering, and 24/7 O&M support — SREDA & BREB approved.',
            ],
            [
                'number' => '05',
                'tag' => 'Global Supply Networks',
                'title' => 'International Trade & Procurement',
                'description' => 'Connecting global OEM supply chains with local industrial opportunities through vendor development, multimodal logistics, and customs facilitation.',
            ],
            [
                'number' => '06',
                'tag' => 'Collaborative Growth',
                'title' => 'Strategic Partnerships & Investment',
                'description' => 'Joint ventures, strategic alliances, institutional collaboration, and investment facilitation built on Partnership Before Projects.',
            ],
        ];

        $company = [
            'name' => 'TriEdge Ventures Ltd.',
            'tagline' => 'Built to Perform. Built to Scale.',
            'hero_subtitle' => 'Integrated Energy, Solar EPC & Industrial Development Platform',
            'hero_description' => 'TriEdge handles complete Solar Engineering, Procurement, and Construction (EPC) — from initial load-profile design and Tier-1 equipment sourcing (LONGi, Haier Energy, HiTHIUM) to installation, grid connection, and O&M.',
            'philosophy' => 'Partnership Before Projects',
            'philosophy_desc' => 'We believe that enduring relationships create stronger projects, resilient industries, and sustainable economic value.',
            'address' => 'House # 5 (6th & 7th Floor), Road # 20, Sector # 03, Uttara, Dhaka-1230, Bangladesh',
            'phone' => '+880 1755 521596',
            'sales_phone' => '+880 1891-748859',
            'email' => 'info@triedge-ventures.com',
            'md_email' => 'provas.das@triedge-ventures.com',
            'website' => 'https://triedge-ventures.com/',
            'linkedin_md' => 'https://www.linkedin.com/in/provas-das/',
            'facebook' => 'https://www.facebook.com/triedgeventuresltd',
            'google_maps_query' => 'https://www.google.com/maps/search/?api=1&query=TriEdge+Ventures+House+5+Road+No+20+Uttara+Dhaka+1230',
            'partners' => [
                ['name' => 'LONGi', 'role' => 'Strategic Partner • Solar PV'],
                ['name' => 'Haier Energy', 'role' => 'Exclusive Distributor • Inverters & LFP BESS'],
                ['name' => 'HiTHIUM', 'role' => 'Strategic Partner • Utility & C&I Storage'],
                ['name' => 'SREDA & BREB', 'role' => 'Approved Rooftop Solar Provider'],
            ],
            'principles' => [
                ['letter' => 'P', 'title' => 'Purpose', 'description' => 'Contributing meaningfully to economic transformation through strategic partnerships.'],
                ['letter' => 'P', 'title' => 'Partnership', 'description' => 'Cultivating trusted relationships creating shared value for all stakeholders.'],
                ['letter' => 'P', 'title' => 'Performance', 'description' => 'Executing every commitment with professional accountability and excellence.'],
            ],
            'chairman_message' => [
                'quote' => '"Leadership is not defined by the opportunities we pursue, but by the future we help create."',
                'paragraphs' => [
                    'Dear Valued Partners, Stakeholders and Friends, Bangladesh stands at the threshold of an extraordinary period of economic and industrial transformation. Sustained growth, increasing energy demand, and an expanding private sector present remarkable opportunities.',
                    "TriEdge Ventures Ltd. was founded with a clear purpose — to become a trusted platform connecting global expertise, strategic partnerships, and innovative solutions with Bangladesh's development aspirations.",
                    'As we expand into energy, infrastructure, renewable energy, and industrial development, we remain committed to responsible growth, sound corporate governance, and the highest standards of business ethics.',
                ],
                'author' => 'Shaikh Md. Ruhul Amin',
                'title' => 'Chairman, TriEdge Ventures Ltd.',
            ],
            'bangladesh_stats' => [
                ['value' => '175.7M', 'label' => 'Population (2025)', 'source' => 'UN World Population Prospects'],
                ['value' => '$50B+', 'label' => 'Merchandise Exports', 'source' => 'Export Promotion Bureau'],
                ['value' => '~41%', 'label' => 'Urban Population', 'source' => 'World Bank'],
                ['value' => '20%', 'label' => 'Clean Energy Target', 'source' => 'Power Division, GoB (by 2030)'],
            ],
            'bangladesh_pillars' => [
                [
                    'title' => 'Strategic Position',
                    'description' => 'Gateway connecting South Asia with Southeast Asia and the wider Indo-Pacific region, offering access to consumer markets over 3 billion people.',
                ],
                [
                    'title' => 'Industrial Expansion',
                    'description' => 'Rapid growth across textiles, pharmaceuticals, shipbuilding, logistics, light engineering, and food processing sectors.',
                ],
                [
                    'title' => 'Energy Transition',
                    'description' => 'Increasing national investment in energy diversification, renewable energy, grid modernization, and absolute energy security.',
                ],
            ],
            'epc_checklist' => [
                ['step' => '01', 'title' => 'Load Profile Audit', 'desc' => 'Analyze daytime factory demand & peak tariffs'],
                ['step' => '02', 'title' => 'Roof & Structure', 'desc' => 'Structural wind-load & shading assessment'],
                ['step' => '03', 'title' => 'Solar & BESS Design', 'desc' => 'PV sizing, string layout & storage modeling'],
                ['step' => '04', 'title' => 'Electrical & Safety', 'desc' => 'DC/AC protection, AFCI, earthing & NEBOSH HSE'],
                ['step' => '05', 'title' => 'Grid & Net Metering', 'desc' => 'SREDA / BREB compliance & IoT commissioning'],
            ],
            'enquiry_interests' => [
                'Renewable Energy & Solar EPC',
                'LONGi Solar PV Modules (615W / 620W)',
                'Haier Energy HS3P Inverters / Vestwoods BESS',
                'HiTHIUM C&I BESS Storage',
                'Strategic Partnerships & Investment',
                'Oil & Gas / Energy Projects',
                'Infrastructure & Industrial Development',
                'International Trade & Procurement',
            ],
        ];

        return [
            'solarNodes' => $nodes,
            'products' => $products,
            'businessPillars' => $businessPillars,
            'leaders' => $leaders,
            'roadmap' => $roadmap,
            'company' => $company,
        ];
    }
}
