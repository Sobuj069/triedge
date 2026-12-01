# triedge

TriEdge Ventures Ltd. — Interactive 3D Solar System Portfolio built with **PHP Laravel**, **Alpine.js**, **Three.js**, and **Tailwind CSS**.

## Features
- **Interactive 3D Solar System Explorer**: Central Sun (*TriEdge Ventures Core*) with 8 orbiting planetary nodes representing Energy & Oil & Gas, Renewable Energy & BESS (LONGi & Haier Energy, SREDA/BREB), Solar EPC Solutions, Infrastructure & Industry, International Trade & Procurement, Strategic Partnerships & Investment, Executive Leadership, and Why Bangladesh & 2035 Roadmap.
- **Alpine.js Controls**: Play/pause orbit, speed slider (`0.2x`–`3.0x`), orbit rings & floating label toggles, smooth camera fly-to, slide-over Planet Inspector Drawer, executive modal profiles, roadmap switcher, and AJAX business enquiry form (`POST /api/enquiries`).
- **Laravel Backend & MySQL**: Eloquent models (`SolarNode`, `Product`, `Leader`, `RoadmapPhase`, `Enquiry`), migrations, and `PortfolioSeeder`.

## Setup
```bash
composer install
npm install && npm run build
cp .env.example .env
# Update DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env for your MySQL database
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
