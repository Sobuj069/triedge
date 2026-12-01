<?php

namespace Database\Seeders;

use App\Models\Leader;
use App\Models\Product;
use App\Models\RoadmapPhase;
use App\Models\SolarNode;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        SolarNode::query()->delete();
        Product::query()->delete();
        Leader::query()->delete();
        RoadmapPhase::query()->delete();

        // 5 Real 3D Solar PV + BESS Engineering Subsystems (inspected in the 3D Architectural Viewport)
        $subsystems = [
            [
                'slug' => 'pv-array',
                'name' => 'LONGi Bifacial PV Array',
                'celestial_name' => 'Stage 01 • Generation',
                'badge' => 'Solar PV Modules',
                'section_anchor' => '#products',
                'orbit_radius' => 1.0,
                'orbit_speed' => 1.0,
                'planet_size' => 1.0,
                'orbit_inclination' => 0.0,
                'initial_angle' => 0.0,
                'color_primary' => '#0f2942',
                'color_secondary' => '#1e3a8a',
                'emissive_color' => '#d97706',
                'planet_style' => 'pv_array',
                'has_rings' => false,
                'moons_count' => 0,
                'summary' => 'High-efficiency monocrystalline bifacial rooftop array featuring LONGi Hi-MO 7 (LR8-66HGD 620W) and 615W modules mounted on anodized aluminum rails at optimal Bangladesh solar tilt.',
                'highlights' => [
                    'LONGi Hi-MO 7 (LR8-66HGD) up to 620W with HPDC cells',
                    'Up to 22.8% module efficiency with high bifacial yield',
                    '12-year materials warranty & 30-year linear power warranty',
                    'Anodized corrosion-resistant rooftop racking & DC cabling',
                ],
                'metrics' => [
                    ['label' => 'Module Peak', 'value' => '620W Bifacial'],
                    ['label' => 'Efficiency', 'value' => '22.8% Max'],
                    ['label' => 'Warranty', 'value' => '30-Yr Power'],
                ],
                'sort_order' => 1,
            ],
            [
                'slug' => 'string-inverters',
                'name' => 'Haier Energy Three-Phase Inverters',
                'celestial_name' => 'Stage 02 • Conversion',
                'badge' => 'Power Electronics',
                'section_anchor' => '#products',
                'orbit_radius' => 2.0,
                'orbit_speed' => 1.0,
                'planet_size' => 1.0,
                'orbit_inclination' => 0.0,
                'initial_angle' => 0.0,
                'color_primary' => '#0284c7',
                'color_secondary' => '#0f172a',
                'emissive_color' => '#0284c7',
                'planet_style' => 'inverter',
                'has_rings' => false,
                'moons_count' => 0,
                'summary' => 'Industrial-grade Haier Energy HS3P Series (15kW / 20kW / 25kW) and Real Inverter units converting DC solar array output into grid-synchronized 230/400V three-phase AC power.',
                'highlights' => [
                    'Up to 98.8% maximum conversion efficiency',
                    '1100V max DC input with wide multi-MPPT tracking',
                    'IP66 outdoor ingress protection & AFCI arc-fault safety',
                    'Real-time string current detection & smart I-V curve diagnosis',
                ],
                'metrics' => [
                    ['label' => 'Efficiency', 'value' => '98.8% Max'],
                    ['label' => 'Protection', 'value' => 'IP66 / AFCI'],
                    ['label' => 'Max DC Input', 'value' => '1100V DC'],
                ],
                'sort_order' => 2,
            ],
            [
                'slug' => 'bess-storage',
                'name' => 'BESS Lithium Storage Bank',
                'celestial_name' => 'Stage 03 • Storage',
                'badge' => 'Energy Storage (BESS)',
                'section_anchor' => '#products',
                'orbit_radius' => 3.0,
                'orbit_speed' => 1.0,
                'planet_size' => 1.0,
                'orbit_inclination' => 0.0,
                'initial_angle' => 0.0,
                'color_primary' => '#059669',
                'color_secondary' => '#064e3b',
                'emissive_color' => '#059669',
                'planet_style' => 'bess',
                'has_rings' => false,
                'moons_count' => 0,
                'summary' => 'Haier Energy Vestwoods L Series (5.12–16.07 kWh LFP modules, up to 15 units in parallel) and HiTHIUM C&I BESS enclosures enabling midday solar reserve capture and peak demand shaving.',
                'highlights' => [
                    'Safe LiFePO4 (LFP) chemistry with 6,000 cycles @ 80% DOD',
                    '15+ year design life with self-developed smart BMS',
                    'Scalable up to 15 parallel units via CAN/RS485',
                    'Certified to UN38.3, IEC62619, CE-EMC & RoHS standards',
                ],
                'metrics' => [
                    ['label' => 'Cycle Life', 'value' => '6,000 Cycles'],
                    ['label' => 'Design Life', 'value' => '15+ Years'],
                    ['label' => 'Safety', 'value' => 'IEC62619'],
                ],
                'sort_order' => 3,
            ],
            [
                'slug' => 'grid-metering',
                'name' => 'Net Metering & Grid Tie Station',
                'celestial_name' => 'Stage 04 • Grid & IoT',
                'badge' => 'SREDA & BREB Compliant',
                'section_anchor' => '#platform',
                'orbit_radius' => 4.0,
                'orbit_speed' => 1.0,
                'planet_size' => 1.0,
                'orbit_inclination' => 0.0,
                'initial_angle' => 0.0,
                'color_primary' => '#d97706',
                'color_secondary' => '#78350f',
                'emissive_color' => '#d97706',
                'planet_style' => 'grid_tie',
                'has_rings' => false,
                'moons_count' => 0,
                'summary' => 'Bidirectional smart net-metering switchgear, hybrid controller, AC/DC surge protection, and IoT telemetry connecting the solar plant cleanly to utility distribution grids.',
                'highlights' => [
                    'SREDA & BREB approved rooftop solar grid interconnection',
                    'Zero-export & net-metering export control modes',
                    '24/7 IoT cloud monitoring & SCADA diagnostics',
                    'NEBOSH-aligned electrical isolation & earthing protection',
                ],
                'metrics' => [
                    ['label' => 'Approvals', 'value' => 'SREDA / BREB'],
                    ['label' => 'Telemetry', 'value' => 'Live IoT'],
                    ['label' => 'Grid Mode', 'value' => 'Net Metering'],
                ],
                'sort_order' => 4,
            ],
            [
                'slug' => 'industrial-load',
                'name' => 'C&I Facility Power Distribution',
                'celestial_name' => 'Stage 05 • End Load',
                'badge' => 'Industrial EPC Execution',
                'section_anchor' => '#platform',
                'orbit_radius' => 5.0,
                'orbit_speed' => 1.0,
                'planet_size' => 1.0,
                'orbit_inclination' => 0.0,
                'initial_angle' => 0.0,
                'color_primary' => '#475569',
                'color_secondary' => '#1e293b',
                'emissive_color' => '#334155',
                'planet_style' => 'facility',
                'has_rings' => false,
                'moons_count' => 0,
                'summary' => 'Turnkey industrial facility integration supporting textile mills, packaging plants, cold storage, and commercial buildings with VFD motor drives and uninterrupted clean daytime power.',
                'highlights' => [
                    'Full EPC: Load profile audit, structural check & design',
                    'VFD motor & industrial energy optimization',
                    'Reduces daytime grid/diesel energy costs significantly',
                    'Backed by 22+ years multinational manufacturing leadership',
                ],
                'metrics' => [
                    ['label' => 'Delivery', 'value' => 'Turnkey EPC'],
                    ['label' => 'Drives', 'value' => 'VFD Ready'],
                    ['label' => 'Uptime', 'value' => 'O&M Support'],
                ],
                'sort_order' => 5,
            ],
        ];

        foreach ($subsystems as $sub) {
            SolarNode::create($sub);
        }

        // Real Products Catalog sourced from TriEdge Ventures Ltd. Facebook Page & Website
        $products = [
            [
                'slug' => 'longi-himo7-620w',
                'name' => 'LONGi Hi-MO 7 Bifacial Module',
                'model_code' => 'LR8-66HGD 620W',
                'brand' => 'LONGi',
                'partnership_tier' => 'Strategic Partner',
                'category' => 'Solar PV Modules',
                'power_rating' => '620W Peak Output',
                'summary' => 'Next-generation HPDC bifacial monocrystalline module engineered for utility-scale, commercial, and industrial solar plants with superior low-irradiance and high-temperature yield.',
                'specs' => [
                    ['label' => 'Max Power', 'value' => '620 W'],
                    ['label' => 'Cell Tech', 'value' => 'HPDC Bifacial'],
                    ['label' => 'Product Warranty', 'value' => '12 Years'],
                    ['label' => 'Power Warranty', 'value' => '30 Years Linear'],
                ],
                'applications' => ['Utility Solar Farms', 'Industrial Rooftops', 'Commercial Complexes'],
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'longi-615w-pv',
                'name' => 'LONGi 615W High-Efficiency PV Module',
                'model_code' => 'Hi-MO Series 615W',
                'brand' => 'LONGi',
                'partnership_tier' => 'Strategic Partner',
                'category' => 'Solar PV Modules',
                'power_rating' => '615W • 22.8% Efficiency',
                'summary' => 'High-density Tier-1 solar PV module delivering 22.8% module conversion efficiency, optimized for maximum kWp capacity on constrained commercial and residential rooftops.',
                'specs' => [
                    ['label' => 'Rated Output', 'value' => '615 W'],
                    ['label' => 'Module Efficiency', 'value' => '22.8%'],
                    ['label' => 'Tier Rating', 'value' => 'Tier-1 Global'],
                    ['label' => 'Deployment', 'value' => 'C&I & Residential'],
                ],
                'applications' => ['C&I Rooftops', 'Garments & Textiles', 'Residential Estates'],
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'haier-hs3p-inverter',
                'name' => 'Haier Energy HS3P Three-Phase Inverter',
                'model_code' => 'HS3P-15KA / 20KA / 25KA',
                'brand' => 'Haier Energy',
                'partnership_tier' => 'Exclusive Distributor',
                'category' => 'Inverters',
                'power_rating' => '15kW • 20kW • 25kW',
                'summary' => 'Three-phase on-grid string inverter delivering up to 98.8% efficiency, 1100V max DC input, IP66 weatherproofing, AFCI arc protection, and intelligent I-V curve string diagnostics.',
                'specs' => [
                    ['label' => 'Models', 'value' => '15 / 20 / 25 kW'],
                    ['label' => 'Max Efficiency', 'value' => '98.8%'],
                    ['label' => 'Max DC Input', 'value' => '1100 V'],
                    ['label' => 'Protection', 'value' => 'IP66 + AFCI + SPD'],
                ],
                'applications' => ['Three-Phase Grid Tie', 'Factory Rooftops', '230/400V C&I Sites'],
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'haier-real-inverter',
                'name' => 'Haier Real Inverter Smart Energy Series',
                'model_code' => 'Real Inverter Series',
                'brand' => 'Haier Energy',
                'partnership_tier' => 'Exclusive Distributor',
                'category' => 'Inverters',
                'power_rating' => 'Smart Commercial & Farm',
                'summary' => 'Intelligent inverter platform engineered for commercial buildings, manufacturing plants, solar farms, and residential installations with cloud telemetry and comprehensive grid protection.',
                'specs' => [
                    ['label' => 'Monitoring', 'value' => 'Smart Cloud IoT'],
                    ['label' => 'Safety', 'value' => 'Multi-Layer Surge'],
                    ['label' => 'Grid Sync', 'value' => 'Auto Voltage Match'],
                    ['label' => 'Support', 'value' => 'Local EPC Service'],
                ],
                'applications' => ['Commercial Buildings', 'Solar Farms', 'Industrial & Residential'],
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'haier-vestwoods-l-battery',
                'name' => 'Haier Energy Vestwoods L Series Battery',
                'model_code' => 'VE51100L / VE51200L / VE51314L',
                'brand' => 'Haier Energy',
                'partnership_tier' => 'Exclusive Distributor',
                'category' => 'Lithium BESS',
                'power_rating' => '5.12 / 10.24 / 16.07 kWh',
                'summary' => 'Modular 51.2V LiFePO4 (LFP) lithium battery energy storage featuring 6,000 cycles @ 80% DOD, 15+ year design life, self-developed BMS, CAN/RS485 comms, and up to 15 parallel units.',
                'specs' => [
                    ['label' => 'Capacities', 'value' => '100 / 200 / 314 Ah'],
                    ['label' => 'Cycle Life', 'value' => '6,000 @ 80% DOD'],
                    ['label' => 'Scalability', 'value' => 'Up to 15 Parallel'],
                    ['label' => 'Certifications', 'value' => 'UN38.3, IEC62619, CE'],
                ],
                'applications' => ['Hybrid Backup', 'Deye / Solis / Hoymiles Compatible', 'Peak Shaving'],
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => 'hithium-ci-bess',
                'name' => 'HiTHIUM Utility & C&I BESS Storage',
                'model_code' => 'C&I Grid Constraint BESS',
                'brand' => 'HiTHIUM',
                'partnership_tier' => 'Strategic Partner',
                'category' => 'Lithium BESS',
                'power_rating' => 'Commercial & Utility Scale',
                'summary' => 'High-capacity Battery Energy Storage System for industrial grid constraint management — executing automated morning PV charging, midday reserve building, and peak demand support.',
                'specs' => [
                    ['label' => 'Architecture', 'value' => '5-Stage Smart EMS'],
                    ['label' => 'Use Case', 'value' => 'Peak Shaving & Backup'],
                    ['label' => 'Chemistry', 'value' => 'Utility-Grade LFP'],
                    ['label' => 'Integration', 'value' => 'Turnkey EPC + O&M'],
                ],
                'applications' => ['Grid Constraint Relief', 'Industrial Peak Demand', 'Solar + Storage'],
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'slug' => 'bos-vfd-cables-iot',
                'name' => 'VFD Drives, DC Cables & IoT Monitoring',
                'model_code' => 'Complete BOS Suite',
                'brand' => 'TriEdge EPC',
                'partnership_tier' => 'Turnkey Supply',
                'category' => 'Balance of System',
                'power_rating' => 'Industrial BOS Package',
                'summary' => 'Complete solar balance-of-system components including Variable Frequency Drives (VFD) for industrial motors, UV-resistant solar DC & electrical cables, hybrid controllers, and IoT telemetry.',
                'specs' => [
                    ['label' => 'Cabling', 'value' => 'TÜV Solar DC & AC'],
                    ['label' => 'Motor Drives', 'value' => 'Solar / Industrial VFD'],
                    ['label' => 'Control', 'value' => 'Hybrid Controller'],
                    ['label' => 'Telemetry', 'value' => 'IoT Cloud SCADA'],
                ],
                'applications' => ['Factory Motors & Pumps', 'Solar EPC Projects', 'Remote Asset Monitoring'],
                'is_featured' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $leaders = [
            [
                'slug' => 'shaikh-md-ruhul-amin',
                'name' => 'Shaikh Md. Ruhul Amin',
                'role' => 'Chairman',
                'designation_badge' => 'Chairman & Governance',
                'photo' => '/images/chairman.jpg',
                'email' => 'ruhul.amin@triedge-ventures.com',
                'linkedin_url' => null,
                'education' => 'B.A. & M.A. in History',
                'experience_highlight' => 'Chairman of Sandton Ltd., Director of Swift Freight International (Est. 1999), President of Dhaka Women’s College',
                'bio' => 'Mr. Shaikh Md. Ruhul Amin serves as Chairman of TriEdge Ventures Ltd., combining academic depth, institutional governance, and diversified business leadership. Beyond TriEdge, he is Chairman of Sandton Ltd., Proprietor of RSB International (customs clearance & freight forwarding), and Director of Swift Freight International — an international multimodal logistics company operating across Asia, Europe, and North America since 1999. He also serves as President of Dhaka Women’s College and is a member of Uttara Club Limited.',
                'highlights' => [
                    'Chairman, TriEdge Ventures Ltd. & Sandton Ltd.',
                    'Director, Swift Freight International (Global Multimodal Logistics since 1999)',
                    'President, Dhaka Women’s College & Member, Uttara Club Limited',
                    'Cross-border cargo & customs governance across Asia, Europe & North America',
                ],
                'sort_order' => 1,
            ],
            [
                'slug' => 'provas-chandra-das',
                'name' => 'Provas Chandra Das',
                'role' => 'Managing Director',
                'designation_badge' => 'Executive Management',
                'photo' => '/images/md.jpg',
                'email' => 'provas.das@triedge-ventures.com',
                'linkedin_url' => 'https://www.linkedin.com/in/provas-das/',
                'education' => 'B.Sc. in Electrical & Electronics Engineering • MBA (Finance)',
                'experience_highlight' => '22+ Years Multinational Leadership • Former Manufacturing Director at Coats (1,800+ employees)',
                'bio' => 'Mr. Provas Chandra Das is the Managing Director of TriEdge Ventures Ltd., bringing over 22 years of progressive leadership experience in multinational industrial and manufacturing environments, notably holding senior leadership and Manufacturing Director roles with British multinational Coats, leading multi-site operations of over 1,800 employees. He specializes in end-to-end manufacturing management, Lean Six Sigma productivity, Industry 4.0 digital transformation, and ESG integration — including an international strategic engineering advisory assignment in Thailand.',
                'highlights' => [
                    '22+ years senior multinational leadership (Former Manufacturing Director, Coats)',
                    'Managed large-scale multi-site operations with 1,800+ workforce',
                    'B.Sc. in Electrical & Electronics Engineering & MBA in Finance',
                    'Certified in Lean Six Sigma & NEBOSH International Health & Safety',
                    'International engineering restructuring advisory experience in Thailand',
                ],
                'sort_order' => 2,
            ],
            [
                'slug' => 'vojon-kumar-saha',
                'name' => 'Vojon Kumar Saha',
                'role' => 'Director',
                'designation_badge' => 'Executive Management',
                'photo' => '/images/director.jpg',
                'email' => 'saha@triedge-ventures.com',
                'linkedin_url' => null,
                'education' => 'B.S.S. & M.S.S. in Economics',
                'experience_highlight' => 'Founder & Managing Director, R.B. Packaging & Printers Ltd. • Member of BGAPMEA',
                'bio' => 'Mr. Vojon Kumar Saha serves as Director of TriEdge Ventures Ltd., bringing a strong entrepreneurial foundation in apparel accessories, packaging manufacturing, and end-to-end supply chain operations. He is the Founder and Managing Director of R.B. Packaging & Printers Ltd., holds BSS and MSS degrees in Economics, and is an active member of BGAPMEA as well as Army Golf Club (Dhaka Cantonment), Uttara Club Limited, and Dhaka Boat Club Limited.',
                'highlights' => [
                    'Founder & MD, R.B. Packaging & Printers Ltd.',
                    'BSS & MSS in Economics — strategic & financial governance',
                    'Active Member of BGAPMEA export manufacturing ecosystem',
                    'Member: Army Golf Club, Uttara Club Ltd. & Dhaka Boat Club Ltd.',
                ],
                'sort_order' => 3,
            ],
        ];

        foreach ($leaders as $leader) {
            Leader::create($leader);
        }

        $phases = [
            [
                'phase_label' => 'Phase I',
                'timeframe' => '2025 – 2027',
                'title' => 'Foundation & Partnership Development',
                'milestone_badge' => 'Foundation Milestone',
                'points' => [
                    'Strengthen corporate foundation and governance framework.',
                    'Build relationships with global energy companies and EPC leaders.',
                    'Establish strategic alliances for Renewable Energy and Solar EPC (LONGi, HiTHIUM, Haier Energy, SREDA & BREB).',
                ],
                'sort_order' => 1,
            ],
            [
                'phase_label' => 'Phase II',
                'timeframe' => '2028 – 2030',
                'title' => 'Platform Expansion',
                'milestone_badge' => 'Expansion Milestone',
                'points' => [
                    'Expand participation in energy and infrastructure initiatives across Bangladesh.',
                    'Facilitate larger strategic partnerships, C&I solar, BESS, and industrial developments.',
                    'Broaden international supplier, OEM, and institutional investor networks.',
                ],
                'sort_order' => 2,
            ],
            [
                'phase_label' => 'Phase III',
                'timeframe' => '2031 – 2035',
                'title' => 'Sustainable Growth & Regional Positioning',
                'milestone_badge' => 'Leadership Milestone',
                'points' => [
                    'Establish TriEdge Ventures as a recognized strategic partner across South Asia.',
                    'Deepen collaboration with governments, multilateral agencies, and financial institutions.',
                    'Scale cross-border renewable energy & industrial collaboration beyond Bangladesh.',
                ],
                'sort_order' => 3,
            ],
        ];

        foreach ($phases as $phase) {
            RoadmapPhase::create($phase);
        }
    }
}
