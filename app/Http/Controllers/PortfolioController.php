<?php

namespace App\Http\Controllers;

use App\Models\Leader;
use App\Models\RoadmapPhase;
use App\Models\SolarNode;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $payload = $this->buildPortfolioPayload();

        return view('portfolio', $payload);
    }

    public function apiIndex(): JsonResponse
    {
        return response()->json($this->buildPortfolioPayload());
    }

    private function buildPortfolioPayload(): array
    {
        $nodes = SolarNode::query()->orderBy('sort_order')->get();
        $leaders = Leader::query()->orderBy('sort_order')->get();
        $roadmap = RoadmapPhase::query()->orderBy('sort_order')->get();

        $company = [
            'name' => 'TriEdge Ventures Ltd.',
            'tagline' => 'Built to Perform. Built to Scale.',
            'hero_subtitle' => 'Integrated Energy, Infrastructure & Industrial Development Platform',
            'hero_headline' => 'Powering Partnerships • Enabling Progress • Creating Sustainable Value',
            'hero_description' => "Connecting global expertise with Bangladesh's unprecedented growth opportunities — bridging international solar, energy, and engineering capabilities with disciplined local execution.",
            'philosophy' => 'Partnership Before Projects',
            'philosophy_desc' => 'We believe that enduring relationships create stronger projects, resilient industries, and sustainable economic value.',
            'address' => 'House # 5 (6th & 7th Floor), Road # 20, Sector # 03, Uttara, Dhaka-1230, Bangladesh',
            'map_short_address' => 'House 5 Road No 20, Dhaka 1230',
            'phone' => '+880 1755 521596',
            'email' => 'info@triedge-ventures.com',
            'md_email' => 'provas.das@triedge-ventures.com',
            'website' => 'https://triedge-ventures.com/',
            'linkedin_md' => 'https://www.linkedin.com/in/provas-das/',
            'facebook' => 'https://www.facebook.com/triedgeventuresltd',
            'google_maps_query' => 'https://www.google.com/maps/search/?api=1&query=TriEdge+Ventures+House+5+Road+No+20+Uttara+Dhaka+1230',
            'credentials' => [
                'SREDA Approved Rooftop Solar Provider',
                'BREB Approved Solar Partner',
                'LONGi & Haier Energy Strategic Partner',
                '5.0★ Rated on Google Maps (Uttara, Dhaka)',
            ],
            'principles' => [
                [
                    'letter' => 'P',
                    'title' => 'Purpose',
                    'description' => 'Contributing meaningfully to economic transformation through strategic partnerships.',
                ],
                [
                    'letter' => 'P',
                    'title' => 'Partnership',
                    'description' => 'Cultivating trusted relationships creating shared value for all stakeholders.',
                ],
                [
                    'letter' => 'P',
                    'title' => 'Performance',
                    'description' => 'Executing every commitment with professional accountability and excellence.',
                ],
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
            'enquiry_interests' => [
                'Renewable Energy & Solar EPC',
                'Strategic Partnerships & Investment',
                'Oil & Gas / Energy Projects',
                'Infrastructure & Industrial Development',
                'International Trade & Procurement',
            ],
        ];

        return [
            'solarNodes' => $nodes,
            'leaders' => $leaders,
            'roadmap' => $roadmap,
            'company' => $company,
        ];
    }
}
