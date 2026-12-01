import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';

/**
 * Generates a realistic monocrystalline silicon PV cell grid texture (LONGi Hi-MO 7 style).
 */
function createSolarPanelTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 512;
    canvas.height = 512;
    const ctx = canvas.getContext('2d');

    // Deep photovoltaic navy-black silicon base
    ctx.fillStyle = '#09162a';
    ctx.fillRect(0, 0, 512, 512);

    const cols = 6;
    const rows = 12;
    const pad = 10;
    const cellW = (512 - pad * 2) / cols;
    const cellH = (512 - pad * 2) / rows;

    for (let r = 0; r < rows; r++) {
        for (let c = 0; c < cols; c++) {
            const x = pad + c * cellW + 2;
            const y = pad + r * cellH + 2;
            const w = cellW - 4;
            const h = cellH - 4;

            const grad = ctx.createLinearGradient(x, y, x + w, y + h);
            grad.addColorStop(0, '#0d2242');
            grad.addColorStop(0.5, '#102a52');
            grad.addColorStop(1, '#091930');
            ctx.fillStyle = grad;
            ctx.fillRect(x, y, w, h);

            // Fine silver horizontal busbars
            ctx.strokeStyle = 'rgba(203, 213, 225, 0.25)';
            ctx.lineWidth = 0.8;
            for (let b = 1; b <= 3; b++) {
                const by = y + (h * b) / 4;
                ctx.beginPath();
                ctx.moveTo(x, by);
                ctx.lineTo(x + w, by);
                ctx.stroke();
            }

            // Center vertical tabbing ribbon
            ctx.strokeStyle = 'rgba(226, 232, 240, 0.42)';
            ctx.lineWidth = 1.1;
            ctx.beginPath();
            ctx.moveTo(x + w * 0.5, y);
            ctx.lineTo(x + w * 0.5, y + h);
            ctx.stroke();
        }
    }

    // Subtle brushed aluminum inner border
    ctx.strokeStyle = '#cbd5e1';
    ctx.lineWidth = 8;
    ctx.strokeRect(4, 4, 504, 504);

    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = 8;
    return tex;
}

/**
 * Generates an industrial equipment faceplate texture (Inverter / BESS / Smart Meter).
 */
function createEquipmentFaceTexture(title, subtitle, accentColor) {
    const canvas = document.createElement('canvas');
    canvas.width = 256;
    canvas.height = 384;
    const ctx = canvas.getContext('2d');

    ctx.fillStyle = '#f8fafc';
    ctx.fillRect(0, 0, 256, 384);

    // Top accent bar
    ctx.fillStyle = accentColor;
    ctx.fillRect(0, 0, 256, 18);

    // Title
    ctx.fillStyle = '#0f172a';
    ctx.font = 'bold 20px sans-serif';
    ctx.fillText(title, 20, 56);

    ctx.fillStyle = '#475569';
    ctx.font = '13px sans-serif';
    ctx.fillText(subtitle, 20, 78);

    // Digital telemetry display screen
    ctx.fillStyle = '#0f172a';
    ctx.fillRect(22, 102, 212, 74);
    ctx.fillStyle = '#38bdf8';
    ctx.font = 'bold 16px monospace';
    ctx.fillText('ONLINE • 98.8% EFF', 34, 134);
    ctx.fillStyle = '#34d399';
    ctx.font = '13px monospace';
    ctx.fillText('GRID SYNC: 400V 50Hz', 34, 158);

    // Cooling louver slots
    ctx.fillStyle = '#cbd5e1';
    for (let y = 210; y < 340; y += 14) {
        ctx.fillRect(24, y, 208, 6);
    }

    ctx.strokeStyle = '#cbd5e1';
    ctx.lineWidth = 4;
    ctx.strokeRect(2, 2, 252, 380);

    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

export class SolarSystemScene {
    constructor({ container, nodes, onSelectNode, onHoverNode, onLabelsUpdate }) {
        this.container = container;
        this.nodes = nodes || [];
        this.onSelectNode = onSelectNode;
        this.onHoverNode = onHoverNode;
        this.onLabelsUpdate = onLabelsUpdate;

        this.isPlaying = true;
        this.solarHour = 12.5; // 12:30 PM peak solar
        this.showFlow = true;
        this.showLabels = true;
        this.wheelZoomEnabled = false;
        this.selectedSlug = null;
        this.hoveredSlug = null;

        this.subsystems = {};
        this.clickableMeshes = [];
        this.flowParticles = [];
        this.fanRotors = [];
        this.cameraTransition = null;

        this.raycaster = new THREE.Raycaster();
        this.pointer = new THREE.Vector2(-99, -99);
        this.pointerDownPos = { x: 0, y: 0 };
        this.clock = new THREE.Clock();

        this.init();
    }

    init() {
        const width = this.container.clientWidth || window.innerWidth;
        const height = this.container.clientHeight || 620;

        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color(0xf4f7fb);
        this.scene.fog = new THREE.Fog(0xf4f7fb, 55, 135);

        this.camera = new THREE.PerspectiveCamera(40, width / height, 0.1, 250);
        this.defaultCamPos = new THREE.Vector3(24, 17, 27);
        this.defaultTarget = new THREE.Vector3(0, 2.2, 0);
        this.camera.position.copy(this.defaultCamPos);

        this.renderer = new THREE.WebGLRenderer({
            antialias: true,
            powerPreference: 'high-performance',
        });
        this.renderer.setSize(width, height);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.06;
        this.container.appendChild(this.renderer.domElement);

        this.controls = new OrbitControls(this.camera, this.renderer.domElement);
        this.controls.enableDamping = true;
        this.controls.dampingFactor = 0.06;
        this.controls.target.copy(this.defaultTarget);
        this.controls.minDistance = 8;
        this.controls.maxDistance = 58;
        this.controls.maxPolarAngle = Math.PI * 0.48;
        this.controls.enableZoom = this.wheelZoomEnabled;

        this.buildLighting();
        this.buildSiteGround();
        this.buildFactoryAndPVArray();
        this.buildInverterStation();
        this.buildBESSContainer();
        this.buildGridMeteringStation();
        this.buildIndustrialLoadWing();
        this.buildPowerConduits();

        this.updateSunPosition(this.solarHour);
        this.bindEvents();
        this.animate();
    }

    buildLighting() {
        const hemi = new THREE.HemisphereLight(0xffffff, 0xdbe4f0, 1.05);
        this.scene.add(hemi);

        const fillLight = new THREE.DirectionalLight(0xe2e8f0, 0.6);
        fillLight.position.set(-18, 14, -14);
        this.scene.add(fillLight);

        this.sunLight = new THREE.DirectionalLight(0xfff7ed, 2.35);
        this.sunLight.castShadow = true;
        this.sunLight.shadow.mapSize.width = 2048;
        this.sunLight.shadow.mapSize.height = 2048;
        this.sunLight.shadow.camera.near = 2;
        this.sunLight.shadow.camera.far = 80;
        const d = 24;
        this.sunLight.shadow.camera.left = -d;
        this.sunLight.shadow.camera.right = d;
        this.sunLight.shadow.camera.top = d;
        this.sunLight.shadow.camera.bottom = -d;
        this.sunLight.shadow.bias = -0.0005;
        this.scene.add(this.sunLight);
    }

    updateSunPosition(hour) {
        this.solarHour = hour;
        // Map 06:00..18:00 to sun arc (east -> zenith -> west)
        const normalized = THREE.MathUtils.clamp((hour - 6) / 12, 0.04, 0.96);
        const angle = normalized * Math.PI;
        const radius = 34;
        const x = -Math.cos(angle) * radius;
        const y = Math.max(4.5, Math.sin(angle) * radius);
        const z = 14;

        this.sunLight.position.set(x, y, z);

        // Subtle realistic daylight warmth shift at morning/evening
        const elevation = Math.sin(angle);
        this.sunLight.intensity = 1.1 + elevation * 1.4;
        this.sunLight.color.setHSL(0.09, 0.55 - elevation * 0.42, 0.92);
    }

    buildSiteGround() {
        const groundGeo = new THREE.PlaneGeometry(160, 160);
        const groundMat = new THREE.MeshStandardMaterial({
            color: 0xeef2f6,
            roughness: 0.92,
            metalness: 0.0,
        });
        const ground = new THREE.Mesh(groundGeo, groundMat);
        ground.rotation.x = -Math.PI / 2;
        ground.receiveShadow = true;
        this.scene.add(ground);

        const grid = new THREE.GridHelper(64, 32, 0xcbd5e1, 0xe2e8f0);
        grid.position.y = 0.01;
        this.scene.add(grid);

        // Concrete industrial compound apron
        const apron = new THREE.Mesh(
            new THREE.BoxGeometry(27, 0.14, 19),
            new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.88 })
        );
        apron.position.set(0, 0.07, 0);
        apron.receiveShadow = true;
        this.scene.add(apron);
    }

    registerSubsystem(slug, group, anchorPos, cameraOffset) {
        const node = this.nodes.find((n) => n.slug === slug) || { slug, name: slug, badge: '' };
        this.subsystems[slug] = {
            node,
            group,
            anchorPos: anchorPos.clone(),
            cameraOffset: cameraOffset.clone(),
        };
        group.traverse((child) => {
            if (child.isMesh) {
                child.userData.subsystemSlug = slug;
                this.clickableMeshes.push(child);
            }
        });
    }

    buildFactoryAndPVArray() {
        const group = new THREE.Group();

        // Main industrial building base
        const buildingMat = new THREE.MeshStandardMaterial({
            color: 0xf8fafc,
            roughness: 0.72,
            metalness: 0.08,
        });
        const trimMat = new THREE.MeshStandardMaterial({
            color: 0x334155,
            roughness: 0.5,
            metalness: 0.35,
        });
        const roofMat = new THREE.MeshStandardMaterial({
            color: 0xdbe3ec,
            roughness: 0.85,
        });

        const building = new THREE.Mesh(new THREE.BoxGeometry(14.5, 4.2, 10.5), buildingMat);
        building.position.set(-3.2, 2.24, -1.8);
        building.castShadow = true;
        building.receiveShadow = true;
        group.add(building);

        // Roof deck & parapet
        const roofDeck = new THREE.Mesh(new THREE.BoxGeometry(14.7, 0.16, 10.7), roofMat);
        roofDeck.position.set(-3.2, 4.4, -1.8);
        roofDeck.receiveShadow = true;
        group.add(roofDeck);

        const parapetMat = new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.6, metalness: 0.25 });
        const parapetFront = new THREE.Mesh(new THREE.BoxGeometry(14.8, 0.35, 0.2), parapetMat);
        parapetFront.position.set(-3.2, 4.55, 3.45);
        const parapetBack = parapetFront.clone();
        parapetBack.position.z = -7.05;
        group.add(parapetFront, parapetBack);

        // Architectural glazing strip on facade
        const glassMat = new THREE.MeshPhysicalMaterial({
            color: 0x0f2942,
            roughness: 0.12,
            metalness: 0.2,
            clearcoat: 1.0,
        });
        const facadeWindows = new THREE.Mesh(new THREE.BoxGeometry(11.5, 1.15, 0.1), glassMat);
        facadeWindows.position.set(-3.2, 2.5, 3.48);
        group.add(facadeWindows);

        // Rooftop LONGi Hi-MO 7 Bifacial PV Array (3 rows x 6 panels)
        const pvTex = createSolarPanelTexture();
        const pvSurfaceMat = new THREE.MeshPhysicalMaterial({
            map: pvTex,
            roughness: 0.18,
            metalness: 0.25,
            clearcoat: 0.95,
            clearcoatRoughness: 0.08,
        });
        const frameMat = new THREE.MeshStandardMaterial({
            color: 0xcbd5e1,
            roughness: 0.35,
            metalness: 0.8,
        });

        const rows = 3;
        const cols = 6;
        const tilt = 0.36; // ~21 deg tilt
        const startX = -8.7;
        const startZ = -5.2;

        for (let r = 0; r < rows; r++) {
            const rowZ = startZ + r * 3.1;
            // Longitudinal aluminum mounting rail
            const rail = new THREE.Mesh(new THREE.BoxGeometry(12.2, 0.08, 0.1), frameMat);
            rail.position.set(-3.2, 4.65, rowZ);
            group.add(rail);

            for (let c = 0; c < cols; c++) {
                const px = startX + c * 2.15;
                const panelGroup = new THREE.Group();
                panelGroup.position.set(px, 5.02, rowZ);
                panelGroup.rotation.x = tilt;

                const backing = new THREE.Mesh(new THREE.BoxGeometry(1.98, 0.06, 2.2), frameMat);
                backing.castShadow = true;
                backing.receiveShadow = true;
                panelGroup.add(backing);

                const cells = new THREE.Mesh(new THREE.PlaneGeometry(1.9, 2.12), pvSurfaceMat);
                cells.rotation.x = -Math.PI / 2;
                cells.position.y = 0.035;
                panelGroup.add(cells);

                // Rear strut support
                const strut = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.55, 0.08), trimMat);
                strut.position.set(px, 4.74, rowZ - 0.65);
                strut.castShadow = true;
                group.add(strut);
                group.add(panelGroup);
            }
        }

        this.scene.add(group);
        this.registerSubsystem('pv-array', group, new THREE.Vector3(-3.2, 6.2, -1.8), new THREE.Vector3(9, 7.5, 11.5));
    }

    buildInverterStation() {
        const group = new THREE.Group();
        const pad = new THREE.Mesh(
            new THREE.BoxGeometry(5.2, 0.22, 2.6),
            new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.85 })
        );
        pad.position.set(6.5, 0.25, -4.4);
        pad.receiveShadow = true;
        group.add(pad);

        // Galvanized Unistrut mounting frame
        const steelMat = new THREE.MeshStandardMaterial({ color: 0x64748b, metalness: 0.7, roughness: 0.35 });
        const rackBack = new THREE.Mesh(new THREE.BoxGeometry(4.6, 2.4, 0.14), steelMat);
        rackBack.position.set(6.5, 1.55, -5.1);
        rackBack.castShadow = true;
        group.add(rackBack);

        // 3x Haier Energy HS3P-25KA String Inverters
        const invFace = createEquipmentFaceTexture('Haier HS3P', '25kW Three-Phase', '#0284c7');
        const cabinetMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.4, metalness: 0.15 });
        const faceMat = new THREE.MeshStandardMaterial({ map: invFace, roughness: 0.35 });

        for (let i = 0; i < 3; i++) {
            const ix = 4.9 + i * 1.6;
            const inv = new THREE.Mesh(new THREE.BoxGeometry(1.15, 1.55, 0.55), [
                cabinetMat,
                cabinetMat,
                cabinetMat,
                cabinetMat,
                faceMat,
                steelMat,
            ]);
            inv.position.set(ix, 1.65, -4.75);
            inv.castShadow = true;
            inv.receiveShadow = true;
            group.add(inv);
        }

        this.scene.add(group);
        this.registerSubsystem('string-inverters', group, new THREE.Vector3(6.5, 2.8, -4.7), new THREE.Vector3(4.5, 3.8, 7.5));
    }

    buildBESSContainer() {
        const group = new THREE.Group();
        const pad = new THREE.Mesh(
            new THREE.BoxGeometry(6.8, 0.24, 3.6),
            new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.85 })
        );
        pad.position.set(7.2, 0.26, 0.2);
        pad.receiveShadow = true;
        group.add(pad);

        // HiTHIUM C&I BESS Container Unit
        const containerFace = createEquipmentFaceTexture('HiTHIUM BESS', 'C&I LFP Storage', '#059669');
        const shellMat = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.42, metalness: 0.2 });
        const darkTrim = new THREE.MeshStandardMaterial({ color: 0x0f2942, roughness: 0.5, metalness: 0.3 });
        const bessFaceMat = new THREE.MeshStandardMaterial({ map: containerFace, roughness: 0.35 });

        const mainBess = new THREE.Mesh(new THREE.BoxGeometry(3.8, 2.55, 2.2), [
            shellMat,
            shellMat,
            darkTrim,
            darkTrim,
            bessFaceMat,
            shellMat,
        ]);
        mainBess.position.set(6.0, 1.65, 0.2);
        mainBess.castShadow = true;
        mainBess.receiveShadow = true;
        group.add(mainBess);

        // 2x Haier Vestwoods L Series Modular Battery Cabinets
        const rackFace = createEquipmentFaceTexture('Vestwoods L', '16.07 kWh LFP', '#10b981');
        const rackFaceMat = new THREE.MeshStandardMaterial({ map: rackFace, roughness: 0.35 });
        for (let i = 0; i < 2; i++) {
            const cab = new THREE.Mesh(new THREE.BoxGeometry(1.05, 2.1, 1.25), [
                shellMat,
                shellMat,
                darkTrim,
                darkTrim,
                rackFaceMat,
                shellMat,
            ]);
            cab.position.set(8.65 + i * 1.22, 1.42, 0.2);
            cab.castShadow = true;
            cab.receiveShadow = true;
            group.add(cab);
        }

        this.scene.add(group);
        this.registerSubsystem('bess-storage', group, new THREE.Vector3(7.2, 3.1, 0.2), new THREE.Vector3(6.2, 4.2, 8.2));
    }

    buildGridMeteringStation() {
        const group = new THREE.Group();
        const pad = new THREE.Mesh(
            new THREE.BoxGeometry(5.6, 0.24, 3.6),
            new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.85 })
        );
        pad.position.set(7.0, 0.26, 5.4);
        pad.receiveShadow = true;
        group.add(pad);

        // Step-up Transformer with radiator cooling fins
        const tankMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.45, metalness: 0.55 });
        const tank = new THREE.Mesh(new THREE.BoxGeometry(1.9, 1.85, 1.5), tankMat);
        tank.position.set(5.8, 1.3, 5.4);
        tank.castShadow = true;
        group.add(tank);

        for (let f = 0; f < 6; f++) {
            const fin = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.4, 1.68), tankMat);
            fin.position.set(5.05 + f * 0.3, 1.25, 5.4);
            group.add(fin);
        }

        // Porcelain HV Bushings
        const bushingMat = new THREE.MeshStandardMaterial({ color: 0x9a3412, roughness: 0.3, metalness: 0.2 });
        for (let b = 0; b < 3; b++) {
            const bush = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.1, 0.55, 12), bushingMat);
            bush.position.set(5.35 + b * 0.45, 2.48, 5.4);
            group.add(bush);
        }

        // Net Metering & IoT Switchgear Cabinet
        const meterFace = createEquipmentFaceTexture('Net Meter', 'SREDA / BREB', '#d97706');
        const meterCab = new THREE.Mesh(new THREE.BoxGeometry(1.5, 2.1, 1.2), [
            new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.45 }),
            new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.45 }),
            tankMat,
            tankMat,
            new THREE.MeshStandardMaterial({ map: meterFace, roughness: 0.35 }),
            new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.45 }),
        ]);
        meterCab.position.set(8.3, 1.42, 5.4);
        meterCab.castShadow = true;
        group.add(meterCab);

        this.scene.add(group);
        this.registerSubsystem('grid-metering', group, new THREE.Vector3(7.0, 2.9, 5.4), new THREE.Vector3(5.8, 4.0, 8.0));
    }

    buildIndustrialLoadWing() {
        const group = new THREE.Group();

        // Rooftop HVAC / VFD Exhaust Fan Units on the factory roof & side bay
        const housingMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.45, metalness: 0.4 });
        const bladeMat = new THREE.MeshStandardMaterial({ color: 0x0f2942, roughness: 0.35, metalness: 0.6 });

        for (let i = 0; i < 2; i++) {
            const hx = -7.5 + i * 2.4;
            const box = new THREE.Mesh(new THREE.BoxGeometry(1.4, 0.7, 1.4), housingMat);
            box.position.set(hx, 4.82, 2.0);
            box.castShadow = true;
            group.add(box);

            const fanHub = new THREE.Group();
            fanHub.position.set(hx, 5.2, 2.0);
            const blade1 = new THREE.Mesh(new THREE.BoxGeometry(1.05, 0.04, 0.16), bladeMat);
            const blade2 = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.04, 1.05), bladeMat);
            fanHub.add(blade1, blade2);
            group.add(fanHub);
            this.fanRotors.push(fanHub);
        }

        // Ground-level VFD Main Distribution Panel beside factory facade
        const mdbFace = createEquipmentFaceTexture('C&I Load MDB', 'VFD Distribution', '#334155');
        const mdb = new THREE.Mesh(new THREE.BoxGeometry(2.6, 2.2, 1.1), [
            housingMat,
            housingMat,
            bladeMat,
            bladeMat,
            new THREE.MeshStandardMaterial({ map: mdbFace, roughness: 0.35 }),
            housingMat,
        ]);
        mdb.position.set(-2.5, 1.24, 5.2);
        mdb.castShadow = true;
        group.add(mdb);

        this.scene.add(group);
        this.registerSubsystem('industrial-load', group, new THREE.Vector3(-2.5, 3.0, 5.2), new THREE.Vector3(6.5, 5.0, 10.0));
    }

    buildPowerConduits() {
        const routes = [
            // PV Array -> String Inverters (DC Bus - Amber)
            {
                color: 0xd97706,
                points: [
                    new THREE.Vector3(2.8, 4.6, -3.5),
                    new THREE.Vector3(4.5, 4.6, -4.75),
                    new THREE.Vector3(4.9, 1.8, -4.75),
                    new THREE.Vector3(6.5, 1.8, -4.75),
                ],
            },
            // String Inverters -> BESS Storage (DC/AC Storage Link - Emerald)
            {
                color: 0x059669,
                points: [
                    new THREE.Vector3(6.5, 0.7, -4.4),
                    new THREE.Vector3(6.5, 0.35, -2.0),
                    new THREE.Vector3(6.5, 0.35, 0.2),
                ],
            },
            // BESS / Inverters -> Net Metering Station (AC Export - Sky Blue)
            {
                color: 0x0284c7,
                points: [
                    new THREE.Vector3(7.0, 0.35, 0.6),
                    new THREE.Vector3(7.0, 0.35, 3.2),
                    new THREE.Vector3(8.3, 0.5, 5.4),
                ],
            },
            // Inverters / BESS -> Industrial Load MDB (Facility Supply - Navy/Slate)
            {
                color: 0x0f2942,
                points: [
                    new THREE.Vector3(5.6, 0.35, 0.5),
                    new THREE.Vector3(2.2, 0.35, 2.8),
                    new THREE.Vector3(-2.5, 0.5, 5.2),
                ],
            },
        ];

        routes.forEach((route) => {
            const curve = new THREE.CatmullRomCurve3(route.points, false, 'catmullrom', 0.15);
            const tubeGeo = new THREE.TubeGeometry(curve, 36, 0.065, 8, false);
            const tubeMat = new THREE.MeshStandardMaterial({
                color: 0x64748b,
                roughness: 0.4,
                metalness: 0.65,
            });
            const tube = new THREE.Mesh(tubeGeo, tubeMat);
            this.scene.add(tube);

            // Subtle engineering pulse markers along the conduit
            for (let p = 0; p < 4; p++) {
                const bead = new THREE.Mesh(
                    new THREE.SphereGeometry(0.11, 12, 12),
                    new THREE.MeshBasicMaterial({ color: route.color })
                );
                this.scene.add(bead);
                this.flowParticles.push({
                    mesh: bead,
                    curve,
                    t: p / 4,
                    speed: 0.24,
                });
            }
        });
    }

    bindEvents() {
        this.onResize = () => {
            if (!this.container) return;
            const w = this.container.clientWidth || window.innerWidth;
            const h = this.container.clientHeight || 620;
            this.camera.aspect = w / h;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(w, h);
        };
        window.addEventListener('resize', this.onResize);

        const dom = this.renderer.domElement;

        this.onPointerMove = (e) => {
            const rect = dom.getBoundingClientRect();
            this.pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            this.pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

            this.raycaster.setFromCamera(this.pointer, this.camera);
            const hits = this.raycaster.intersectObjects(this.clickableMeshes, false);

            if (hits.length > 0) {
                const slug = hits[0].object.userData?.subsystemSlug;
                if (slug && this.subsystems[slug]) {
                    if (this.hoveredSlug !== slug) {
                        this.hoveredSlug = slug;
                        this.onHoverNode?.(this.subsystems[slug].node);
                    }
                    dom.style.cursor = 'pointer';
                    return;
                }
            }

            if (this.hoveredSlug !== null) {
                this.hoveredSlug = null;
                this.onHoverNode?.(null);
            }
            dom.style.cursor = 'grab';
        };

        this.onPointerDown = (e) => {
            this.pointerDownPos = { x: e.clientX, y: e.clientY };
        };

        this.onPointerUp = (e) => {
            const dx = e.clientX - this.pointerDownPos.x;
            const dy = e.clientY - this.pointerDownPos.y;
            if (Math.hypot(dx, dy) > 6) return;

            const rect = dom.getBoundingClientRect();
            this.pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            this.pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

            this.raycaster.setFromCamera(this.pointer, this.camera);
            const hits = this.raycaster.intersectObjects(this.clickableMeshes, false);

            if (hits.length > 0) {
                const slug = hits[0].object.userData?.subsystemSlug;
                if (slug && this.subsystems[slug]) {
                    this.focusSubsystem(slug);
                    this.onSelectNode?.(this.subsystems[slug].node);
                }
            }
        };

        dom.addEventListener('pointermove', this.onPointerMove);
        dom.addEventListener('pointerdown', this.onPointerDown);
        dom.addEventListener('pointerup', this.onPointerUp);
    }

    focusSubsystem(slug) {
        this.selectedSlug = slug;
        const sub = this.subsystems[slug];
        if (!sub) return;

        const target = sub.anchorPos.clone();
        target.y = Math.max(1.4, target.y - 1.2);
        const endCam = target.clone().add(sub.cameraOffset);

        this.cameraTransition = {
            startCam: this.camera.position.clone(),
            endCam,
            startTarget: this.controls.target.clone(),
            endTarget: target,
            progress: 0,
        };
    }

    resetCamera() {
        this.selectedSlug = null;
        this.cameraTransition = {
            startCam: this.camera.position.clone(),
            endCam: this.defaultCamPos.clone(),
            startTarget: this.controls.target.clone(),
            endTarget: this.defaultTarget.clone(),
            progress: 0,
        };
    }

    zoomBy(factor) {
        const offset = this.camera.position.clone().sub(this.controls.target);
        const nextLen = THREE.MathUtils.clamp(offset.length() * factor, 7, 56);
        offset.setLength(nextLen);
        this.camera.position.copy(this.controls.target).add(offset);
    }

    setPlaying(playing) {
        this.isPlaying = playing;
    }

    setShowFlow(visible) {
        this.showFlow = visible;
        this.flowParticles.forEach((p) => {
            p.mesh.visible = visible;
        });
    }

    setWheelZoom(enabled) {
        this.wheelZoomEnabled = enabled;
        this.controls.enableZoom = enabled;
    }

    animate() {
        this.rafId = requestAnimationFrame(() => this.animate());

        const delta = Math.min(this.clock.getDelta(), 0.05);

        if (this.isPlaying) {
            this.fanRotors.forEach((fan) => {
                fan.rotation.y += delta * 4.5;
            });

            if (this.showFlow) {
                const irradianceFactor = Math.max(0.25, Math.sin(THREE.MathUtils.clamp((this.solarHour - 6) / 12, 0.05, 0.95) * Math.PI));
                this.flowParticles.forEach((p) => {
                    p.t = (p.t + delta * p.speed * irradianceFactor) % 1;
                    p.curve.getPointAt(p.t, p.mesh.position);
                });
            }
        }

        if (this.cameraTransition) {
            this.cameraTransition.progress = Math.min(1, this.cameraTransition.progress + delta * 2.1);
            const t = 1 - Math.pow(1 - this.cameraTransition.progress, 3);
            this.camera.position.lerpVectors(this.cameraTransition.startCam, this.cameraTransition.endCam, t);
            this.controls.target.lerpVectors(this.cameraTransition.startTarget, this.cameraTransition.endTarget, t);
            if (this.cameraTransition.progress >= 1) {
                this.cameraTransition = null;
            }
        }

        this.controls.update();
        this.renderer.render(this.scene, this.camera);

        // Project 2D callout labels for the 5 architectural subsystems
        if (this.onLabelsUpdate) {
            const width = this.container.clientWidth || 1;
            const height = this.container.clientHeight || 1;
            const labels = Object.values(this.subsystems).map((sub) => {
                const projected = sub.anchorPos.clone().project(this.camera);
                const sx = (projected.x * 0.5 + 0.5) * width;
                const sy = (-projected.y * 0.5 + 0.5) * height;
                return {
                    slug: sub.node.slug,
                    name: sub.node.name,
                    badge: sub.node.celestial_name,
                    color: sub.node.color_primary,
                    x: sx,
                    y: sy,
                    visible: projected.z < 1 && sx > 125 && sx < width - 125 && sy > 48 && sy < height - 55,
                };
            });
            this.onLabelsUpdate(labels);
        }
    }

    destroy() {
        cancelAnimationFrame(this.rafId);
        window.removeEventListener('resize', this.onResize);
        const dom = this.renderer.domElement;
        dom.removeEventListener('pointermove', this.onPointerMove);
        dom.removeEventListener('pointerdown', this.onPointerDown);
        dom.removeEventListener('pointerup', this.onPointerUp);
        this.controls.dispose();
        this.renderer.dispose();
    }
}
