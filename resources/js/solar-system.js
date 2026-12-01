import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';

function createSolarPanelTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 512;
    canvas.height = 512;
    const ctx = canvas.getContext('2d');

    ctx.fillStyle = '#071326';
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
            grad.addColorStop(0, '#0c2348');
            grad.addColorStop(0.5, '#123266');
            grad.addColorStop(1, '#081a38');
            ctx.fillStyle = grad;
            ctx.fillRect(x, y, w, h);

            ctx.strokeStyle = 'rgba(226, 232, 240, 0.34)';
            ctx.lineWidth = 0.9;
            for (let b = 1; b <= 3; b++) {
                const by = y + (h * b) / 4;
                ctx.beginPath();
                ctx.moveTo(x, by);
                ctx.lineTo(x + w, by);
                ctx.stroke();
            }

            ctx.strokeStyle = 'rgba(241, 245, 249, 0.55)';
            ctx.lineWidth = 1.2;
            ctx.beginPath();
            ctx.moveTo(x + w * 0.5, y);
            ctx.lineTo(x + w * 0.5, y + h);
            ctx.stroke();
        }
    }

    ctx.strokeStyle = '#e2e8f0';
    ctx.lineWidth = 9;
    ctx.strokeRect(4, 4, 504, 504);

    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = 8;
    return tex;
}

function createSunGlowTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 256;
    canvas.height = 256;
    const ctx = canvas.getContext('2d');
    const grad = ctx.createRadialGradient(128, 128, 12, 128, 128, 128);
    grad.addColorStop(0, 'rgba(255, 251, 235, 1)');
    grad.addColorStop(0.28, 'rgba(251, 191, 36, 0.82)');
    grad.addColorStop(0.58, 'rgba(245, 158, 11, 0.25)');
    grad.addColorStop(1, 'rgba(245, 158, 11, 0)');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 256, 256);
    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

function createLouverTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 256;
    canvas.height = 256;
    const ctx = canvas.getContext('2d');
    ctx.fillStyle = '#f1f5f9';
    ctx.fillRect(0, 0, 256, 256);
    for (let y = 18; y < 238; y += 14) {
        ctx.fillStyle = '#94a3b8';
        ctx.fillRect(20, y, 216, 4);
        ctx.fillStyle = '#e2e8f0';
        ctx.fillRect(20, y + 4, 216, 3);
    }
    ctx.strokeStyle = '#cbd5e1';
    ctx.lineWidth = 6;
    ctx.strokeRect(3, 3, 250, 250);
    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

export class SolarSystemScene {
    constructor({ container }) {
        this.container = container;
        this.panelGroups = [];
        this.fanRotors = [];
        this.powerPulses = [];
        this.waterDroplets = [];
        this.canalRipples = [];
        this.farmers = [];
        this.pumpShaft = null;
        this.sunGroup = null;
        this.cropMesh = null;
        this.cropBaseData = [];
        this.dummy = new THREE.Object3D();

        this.clock = new THREE.Clock();
        this.elapsed = 0;

        this.init();
    }

    init() {
        const width = this.container.clientWidth || window.innerWidth;
        const height = this.container.clientHeight || 560;

        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color(0xffffff);

        this.camera = new THREE.PerspectiveCamera(35, width / height, 0.1, 200);
        this.applyResponsiveCamera(width);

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
        this.renderer.domElement.style.touchAction = 'pan-y';
        this.container.appendChild(this.renderer.domElement);

        const pmremGenerator = new THREE.PMREMGenerator(this.renderer);
        this.envRT = pmremGenerator.fromScene(new RoomEnvironment(), 0.04);
        this.scene.environment = this.envRT.texture;
        this.scene.environmentIntensity = 0.5;
        pmremGenerator.dispose();

        this.controls = new OrbitControls(this.camera, this.renderer.domElement);
        this.controls.enableDamping = true;
        this.controls.dampingFactor = 0.05;
        this.controls.target.set(0.5, 1.8, 0);
        this.controls.autoRotate = true;
        this.controls.autoRotateSpeed = 0.72;
        this.controls.enableZoom = false;
        this.controls.enablePan = false;
        this.controls.maxPolarAngle = Math.PI * 0.45;
        this.controls.minPolarAngle = Math.PI * 0.16;

        this.buildLightsAndSun();
        this.buildDioramaPlinth();
        this.buildSolarPlantHouse();
        this.buildCentrifugalPumpStation();
        this.buildIrrigatedCropField();
        this.buildCultivatingFarmers();
        this.buildPowerAndWaterFlow();

        this.onResize = () => {
            if (!this.container) return;
            const w = this.container.clientWidth || window.innerWidth;
            const h = this.container.clientHeight || 560;
            this.camera.aspect = w / h;
            this.applyResponsiveCamera(w);
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(w, h);
        };
        window.addEventListener('resize', this.onResize);

        this.animate();
    }

    applyResponsiveCamera(width) {
        if (width < 640) {
            this.camera.position.set(27, 15.5, 29);
        } else if (width < 1024) {
            this.camera.position.set(22, 13.0, 24);
        } else {
            this.camera.position.set(18.5, 11.2, 20.5);
        }
    }

    buildLightsAndSun() {
        const hemi = new THREE.HemisphereLight(0xffffff, 0xdbe4f0, 0.95);
        this.scene.add(hemi);

        const rim = new THREE.DirectionalLight(0xe0f2fe, 0.5);
        rim.position.set(-16, 10, -14);
        this.scene.add(rim);

        // Visible Architectural Sun hovering cleanly inside frame over the solar arrays
        this.sunGroup = new THREE.Group();
        this.sunGroup.position.set(-7.8, 7.6, -4.5);

        const sunCore = new THREE.Mesh(
            new THREE.SphereGeometry(0.95, 32, 32),
            new THREE.MeshBasicMaterial({ color: 0xfde047 })
        );
        this.sunGroup.add(sunCore);

        const glowSprite = new THREE.Sprite(
            new THREE.SpriteMaterial({
                map: createSunGlowTexture(),
                transparent: true,
                depthWrite: false,
            })
        );
        glowSprite.scale.set(4.5, 4.5, 1);
        this.sunGroup.add(glowSprite);

        // Subtle golden sunbeam cone shining onto the solar panels
        const beamGeo = new THREE.ConeGeometry(3.2, 5.2, 24, 1, true);
        const beamMat = new THREE.MeshBasicMaterial({
            color: 0xfef08a,
            transparent: true,
            opacity: 0.08,
            side: THREE.DoubleSide,
            depthWrite: false,
        });
        const sunBeam = new THREE.Mesh(beamGeo, beamMat);
        sunBeam.position.set(0.9, -2.5, 1.0);
        sunBeam.rotation.z = 0.24;
        sunBeam.rotation.x = -0.2;
        this.sunGroup.add(sunBeam);

        this.scene.add(this.sunGroup);

        this.sunLight = new THREE.DirectionalLight(0xfffbeb, 2.35);
        this.sunLight.position.copy(this.sunGroup.position).multiplyScalar(1.8);
        this.sunLight.castShadow = true;
        this.sunLight.shadow.mapSize.width = 2048;
        this.sunLight.shadow.mapSize.height = 2048;
        this.sunLight.shadow.camera.near = 2;
        this.sunLight.shadow.camera.far = 75;
        const d = 18;
        this.sunLight.shadow.camera.left = -d;
        this.sunLight.shadow.camera.right = d;
        this.sunLight.shadow.camera.top = d;
        this.sunLight.shadow.camera.bottom = -d;
        this.sunLight.shadow.bias = -0.0004;
        this.scene.add(this.sunLight);
    }

    buildDioramaPlinth() {
        const shadowPlane = new THREE.Mesh(
            new THREE.PlaneGeometry(90, 90),
            new THREE.ShadowMaterial({ opacity: 0.11 })
        );
        shadowPlane.rotation.x = -Math.PI / 2;
        shadowPlane.receiveShadow = true;
        this.scene.add(shadowPlane);

        // Clean architectural wooden/stone outer diorama slab
        const baseSlab = new THREE.Mesh(
            new THREE.BoxGeometry(23.5, 0.42, 14.5),
            new THREE.MeshStandardMaterial({ color: 0xe6ebf0, roughness: 0.85, metalness: 0.04 })
        );
        baseSlab.position.set(0, 0.21, 0);
        baseSlab.receiveShadow = true;
        baseSlab.castShadow = true;
        this.scene.add(baseSlab);

        // Left Concrete Solar Compound Pad
        const concretePad = new THREE.Mesh(
            new THREE.BoxGeometry(11.0, 0.14, 13.6),
            new THREE.MeshStandardMaterial({ color: 0xdbe2ea, roughness: 0.82 })
        );
        concretePad.position.set(-5.8, 0.49, 0);
        concretePad.receiveShadow = true;
        this.scene.add(concretePad);
    }

    buildSolarPlantHouse() {
        const wallMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.65, metalness: 0.06 });
        const roofMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.8 });
        const slateMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.45, metalness: 0.4 });
        const glassMat = new THREE.MeshPhysicalMaterial({
            color: 0x0f2942,
            roughness: 0.08,
            metalness: 0.15,
            clearcoat: 1.0,
        });

        // Solar Power Plant & Pump Control Building (Left side)
        const building = new THREE.Mesh(new THREE.BoxGeometry(8.2, 3.0, 7.8), wallMat);
        building.position.set(-6.6, 2.06, -1.8);
        building.castShadow = true;
        building.receiveShadow = true;
        this.scene.add(building);

        const roof = new THREE.Mesh(new THREE.BoxGeometry(8.4, 0.16, 8.0), roofMat);
        roof.position.set(-6.6, 3.62, -1.8);
        roof.receiveShadow = true;
        this.scene.add(roof);

        // Architectural windows
        for (let i = 0; i < 4; i++) {
            const win = new THREE.Mesh(new THREE.BoxGeometry(0.65, 1.85, 0.08), glassMat);
            win.position.set(-9.1 + i * 1.65, 2.0, 2.12);
            this.scene.add(win);
        }

        // Rooftop LONGi Solar PV Array (3 rows x 4 panels)
        const pvTex = createSolarPanelTexture();
        const pvGlassMat = new THREE.MeshPhysicalMaterial({
            map: pvTex,
            roughness: 0.12,
            metalness: 0.22,
            clearcoat: 1.0,
            clearcoatRoughness: 0.06,
        });
        const aluMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.28, metalness: 0.85 });

        for (let r = 0; r < 3; r++) {
            const rz = -4.25 + r * 2.25;
            const rail = new THREE.Mesh(new THREE.BoxGeometry(7.3, 0.07, 0.09), aluMat);
            rail.position.set(-6.6, 3.88, rz);
            this.scene.add(rail);

            for (let c = 0; c < 4; c++) {
                const px = -9.4 + c * 1.85;
                const pivot = new THREE.Group();
                pivot.position.set(px, 4.16, rz);
                pivot.rotation.x = 0.34;

                const frame = new THREE.Mesh(new THREE.BoxGeometry(1.72, 0.05, 1.68), aluMat);
                frame.castShadow = true;
                pivot.add(frame);

                const cells = new THREE.Mesh(new THREE.PlaneGeometry(1.64, 1.6), pvGlassMat);
                cells.rotation.x = -Math.PI / 2;
                cells.position.y = 0.03;
                pivot.add(cells);

                const strut = new THREE.Mesh(new THREE.BoxGeometry(0.07, 0.42, 0.07), slateMat);
                strut.position.set(px, 3.92, rz - 0.45);
                this.scene.add(strut, pivot);
                this.panelGroups.push({ pivot, baseTilt: 0.34, phase: r * 0.3 + c * 0.2 });
            }
        }

        // Compact BESS & Solar VFD Inverter Cabinet in front of building
        const louverMat = new THREE.MeshStandardMaterial({ map: createLouverTexture(), roughness: 0.42 });
        const bess = new THREE.Mesh(new THREE.BoxGeometry(3.2, 1.85, 1.5), [
            wallMat,
            wallMat,
            wallMat,
            slateMat,
            louverMat,
            louverMat,
        ]);
        bess.position.set(-8.2, 1.48, 4.4);
        bess.castShadow = true;
        bess.receiveShadow = true;
        this.scene.add(bess);

        // VFD Solar Pump Drive Cabinet (connects PV to Centrifugal Pump)
        const vfdBox = new THREE.Mesh(new THREE.BoxGeometry(1.3, 1.55, 0.7), wallMat);
        vfdBox.position.set(-4.6, 1.34, 4.2);
        vfdBox.castShadow = true;
        this.scene.add(vfdBox);

        const vfdScreen = new THREE.Mesh(
            new THREE.BoxGeometry(0.75, 0.35, 0.05),
            new THREE.MeshBasicMaterial({ color: 0x0284c7 })
        );
        vfdScreen.position.set(-4.6, 1.72, 4.56);
        this.scene.add(vfdScreen);

        // Roof cooling fan
        const fanBox = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.42, 0.95), aluMat);
        fanBox.position.set(-3.4, 3.85, 1.4);
        this.scene.add(fanBox);

        const rotor = new THREE.Group();
        rotor.position.set(-3.4, 4.1, 1.4);
        rotor.add(
            new THREE.Mesh(new THREE.BoxGeometry(0.72, 0.04, 0.12), slateMat),
            new THREE.Mesh(new THREE.BoxGeometry(0.12, 0.04, 0.72), slateMat)
        );
        this.scene.add(rotor);
        this.fanRotors.push(rotor);
    }

    buildCentrifugalPumpStation() {
        const pumpGroup = new THREE.Group();
        pumpGroup.position.set(-1.7, 0.56, 3.4);

        const baseMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.7 });
        const motorMat = new THREE.MeshStandardMaterial({ color: 0x1e3a5f, roughness: 0.35, metalness: 0.65 });
        const castIronMat = new THREE.MeshStandardMaterial({ color: 0x0f2942, roughness: 0.4, metalness: 0.72 });
        const steelPipeMat = new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.28, metalness: 0.82 });
        const brassMat = new THREE.MeshStandardMaterial({ color: 0xd97706, roughness: 0.3, metalness: 0.8 });

        // Raised concrete pump foundation block
        const plinth = new THREE.Mesh(new THREE.BoxGeometry(2.4, 0.35, 1.8), baseMat);
        plinth.position.set(0, 0.175, 0);
        plinth.castShadow = true;
        plinth.receiveShadow = true;
        pumpGroup.add(plinth);

        // Ribbed Electric Motor Cylinder
        const motor = new THREE.Mesh(new THREE.CylinderGeometry(0.42, 0.42, 1.05, 24), motorMat);
        motor.rotation.z = Math.PI / 2;
        motor.position.set(-0.48, 0.76, 0);
        motor.castShadow = true;
        pumpGroup.add(motor);

        // Motor cooling fins
        for (let i = 0; i < 6; i++) {
            const fin = new THREE.Mesh(new THREE.CylinderGeometry(0.46, 0.46, 0.04, 24), motorMat);
            fin.rotation.z = Math.PI / 2;
            fin.position.set(-0.85 + i * 0.14, 0.76, 0);
            pumpGroup.add(fin);
        }

        // Spinning coupling shaft between motor and volute
        this.pumpShaft = new THREE.Group();
        this.pumpShaft.position.set(0.18, 0.76, 0);
        const shaft = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 0.4, 12), brassMat);
        shaft.rotation.z = Math.PI / 2;
        const flange = new THREE.Mesh(new THREE.BoxGeometry(0.12, 0.24, 0.08), brassMat);
        this.pumpShaft.add(shaft, flange);
        pumpGroup.add(this.pumpShaft);

        // Centrifugal Pump Volute (Classic circular spiral housing)
        const volute = new THREE.Mesh(new THREE.CylinderGeometry(0.5, 0.5, 0.36, 28), castIronMat);
        volute.rotation.z = Math.PI / 2;
        volute.position.set(0.52, 0.8, 0);
        volute.castShadow = true;
        pumpGroup.add(volute);

        // Borehole Suction Pipe going into well
        const suctionVert = new THREE.Mesh(new THREE.CylinderGeometry(0.13, 0.13, 0.9, 16), steelPipeMat);
        suctionVert.position.set(0.9, 0.42, 0);
        const suctionElbow = new THREE.Mesh(new THREE.CylinderGeometry(0.13, 0.13, 0.42, 16), steelPipeMat);
        suctionElbow.rotation.z = Math.PI / 2;
        suctionElbow.position.set(0.72, 0.8, 0);
        pumpGroup.add(suctionVert, suctionElbow);

        // Vertical Delivery Riser + Horizontal Discharge Spout into Catch Basin
        const riser = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.12, 1.15, 16), steelPipeMat);
        riser.position.set(0.52, 1.55, 0);
        riser.castShadow = true;
        const spout = new THREE.Mesh(new THREE.CylinderGeometry(0.11, 0.11, 1.25, 16), steelPipeMat);
        spout.rotation.z = Math.PI / 2;
        spout.position.set(1.08, 2.08, 0);
        spout.castShadow = true;
        const nozzle = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.14, 0.12, 16), brassMat);
        nozzle.rotation.z = Math.PI / 2;
        nozzle.position.set(1.68, 2.08, 0);
        pumpGroup.add(riser, spout, nozzle);

        this.scene.add(pumpGroup);

        // Concrete Water Catch Basin / Weir Box right beneath the pump spout
        const basinMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.85 });
        const basinX = 0.65;
        const basinZ = 3.4;
        const basinBase = new THREE.Mesh(new THREE.BoxGeometry(1.8, 0.18, 1.8), basinMat);
        basinBase.position.set(basinX, 0.56, basinZ);
        const wallL = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.72, 1.8), basinMat);
        wallL.position.set(basinX - 0.82, 0.88, basinZ);
        const wallF = new THREE.Mesh(new THREE.BoxGeometry(1.8, 0.72, 0.16), basinMat);
        wallF.position.set(basinX, 0.88, basinZ + 0.82);
        const wallB = wallF.clone();
        wallB.position.z = basinZ - 0.82;
        const wallR = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.42, 1.8), basinMat);
        wallR.position.set(basinX + 0.82, 0.72, basinZ);
        this.scene.add(basinBase, wallL, wallF, wallB, wallR);

        // Shimmering water pool inside catch basin
        const waterMat = new THREE.MeshPhysicalMaterial({
            color: 0x38bdf8,
            roughness: 0.08,
            metalness: 0.05,
            transmission: 0.45,
            transparent: true,
            opacity: 0.88,
            clearcoat: 1.0,
        });
        const basinWater = new THREE.Mesh(new THREE.BoxGeometry(1.52, 0.36, 1.52), waterMat);
        basinWater.position.set(basinX, 0.82, basinZ);
        this.scene.add(basinWater);
    }

    buildIrrigatedCropField() {
        // Rich agricultural soil bed (Right half of diorama)
        const soilMat = new THREE.MeshStandardMaterial({ color: 0x5c4028, roughness: 0.95 });
        const grassBundMat = new THREE.MeshStandardMaterial({ color: 0x4d7c0f, roughness: 0.9 });
        const waterMat = new THREE.MeshPhysicalMaterial({
            color: 0x0ea5e9,
            roughness: 0.1,
            metalness: 0.05,
            transparent: true,
            opacity: 0.84,
            clearcoat: 1.0,
        });

        const fieldBase = new THREE.Mesh(new THREE.BoxGeometry(11.4, 0.24, 13.5), soilMat);
        fieldBase.position.set(5.6, 0.54, 0);
        fieldBase.receiveShadow = true;
        this.scene.add(fieldBase);

        // Raised agricultural border bunds ("Ail") around the paddy field
        const bundBack = new THREE.Mesh(new THREE.BoxGeometry(11.4, 0.22, 0.45), grassBundMat);
        bundBack.position.set(5.6, 0.72, -6.55);
        const bundFront = bundBack.clone();
        bundFront.position.z = 6.55;
        const bundRight = new THREE.Mesh(new THREE.BoxGeometry(0.45, 0.22, 13.5), grassBundMat);
        bundRight.position.set(11.1, 0.72, 0);
        this.scene.add(bundBack, bundFront, bundRight);

        // Main distribution water canal running along the left edge of the field
        const mainCanal = new THREE.Mesh(new THREE.BoxGeometry(0.55, 0.09, 12.2), waterMat);
        mainCanal.position.set(1.65, 0.67, -0.1);
        this.scene.add(mainCanal);

        // Horizontal irrigation furrows branching right across the crop rows
        const furrowZs = [-4.2, -1.4, 1.4, 4.2];
        furrowZs.forEach((fz) => {
            const furrow = new THREE.Mesh(new THREE.BoxGeometry(8.9, 0.08, 0.42), waterMat);
            furrow.position.set(6.2, 0.67, fz);
            this.scene.add(furrow);
        });

        // Raised planted soil ridges + lush green instanced paddy/crop rows
        const cropPositions = [];
        const ridgeZs = [-5.5, -2.8, 0.0, 2.8, 5.45];

        ridgeZs.forEach((rz) => {
            const ridge = new THREE.Mesh(new THREE.BoxGeometry(8.6, 0.16, 1.75), soilMat);
            ridge.position.set(6.25, 0.72, rz);
            ridge.receiveShadow = true;
            this.scene.add(ridge);

            for (let x = 2.3; x <= 10.2; x += 0.52) {
                for (let dz = -0.58; dz <= 0.58; dz += 0.38) {
                    // Leave small clear working spots for the cultivating farmers
                    const nearFarmer1 = Math.hypot(x - 4.8, rz + dz - 0.1) < 0.72;
                    const nearFarmer2 = Math.hypot(x - 8.1, rz + dz + 2.8) < 0.72;
                    if (nearFarmer1 || nearFarmer2) continue;

                    cropPositions.push({
                        x: x + (Math.random() - 0.5) * 0.12,
                        y: 0.8,
                        z: rz + dz + (Math.random() - 0.5) * 0.1,
                        h: 0.42 + Math.random() * 0.24,
                        phase: Math.random() * Math.PI * 2,
                    });
                }
            }
        });

        // Crisp slender crop stalks (InstancedMesh for smooth 60fps sway)
        const bladeGeo = new THREE.ConeGeometry(0.11, 0.62, 5);
        bladeGeo.translate(0, 0.31, 0);
        const bladeMat = new THREE.MeshStandardMaterial({
            color: 0x22c55e,
            roughness: 0.72,
            metalness: 0.02,
        });

        this.cropMesh = new THREE.InstancedMesh(bladeGeo, bladeMat, cropPositions.length);
        this.cropMesh.castShadow = true;
        this.cropMesh.receiveShadow = true;

        const color = new THREE.Color();
        const greens = [0x16a34a, 0x22c55e, 0x4ade80, 0x15803d, 0x65a30d];

        cropPositions.forEach((pos, idx) => {
            this.dummy.position.set(pos.x, pos.y, pos.z);
            this.dummy.scale.set(0.85, pos.h / 0.55, 0.85);
            this.dummy.rotation.set(0, pos.phase, 0);
            this.dummy.updateMatrix();
            this.cropMesh.setMatrixAt(idx, this.dummy.matrix);
            color.setHex(greens[idx % greens.length]);
            this.cropMesh.setColorAt(idx, color);
        });

        this.cropBaseData = cropPositions;
        this.scene.add(this.cropMesh);
    }

    createFarmerFigure({ x, z, rotY, shirtColor, lungiColor, actionPhase }) {
        // Refined architectural-maquette scale cultivating farmer (non-cartoonish)
        const root = new THREE.Group();
        root.position.set(x, 0.8, z);
        root.rotation.y = rotY;

        const skinMat = new THREE.MeshStandardMaterial({ color: 0x8d5524, roughness: 0.75 });
        const shirtMat = new THREE.MeshStandardMaterial({ color: shirtColor, roughness: 0.85 });
        const lungiMat = new THREE.MeshStandardMaterial({ color: lungiColor, roughness: 0.88 });
        const hatMat = new THREE.MeshStandardMaterial({ color: 0xd6b370, roughness: 0.9 });
        const woodMat = new THREE.MeshStandardMaterial({ color: 0x78350f, roughness: 0.85 });
        const ironMat = new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.4, metalness: 0.7 });

        // Lower body / Lungi & legs
        const lower = new THREE.Mesh(new THREE.CylinderGeometry(0.18, 0.22, 0.76, 12), lungiMat);
        lower.position.y = 0.38;
        lower.castShadow = true;
        root.add(lower);

        // Articulated upper torso pivot (for cultivating bend motion)
        const torsoPivot = new THREE.Group();
        torsoPivot.position.y = 0.76;

        const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.19, 0.17, 0.58, 12), shirtMat);
        torso.position.y = 0.29;
        torso.castShadow = true;
        torsoPivot.add(torso);

        // Head
        const head = new THREE.Mesh(new THREE.SphereGeometry(0.15, 16, 16), skinMat);
        head.position.y = 0.72;
        head.castShadow = true;
        torsoPivot.add(head);

        // Traditional conical bamboo/straw farmer hat (Mathal)
        const mathal = new THREE.Mesh(new THREE.ConeGeometry(0.42, 0.22, 16), hatMat);
        mathal.position.y = 0.87;
        mathal.castShadow = true;
        torsoPivot.add(mathal);

        // Arms & Cultivation Hoe (Kodal)
        const toolPivot = new THREE.Group();
        toolPivot.position.set(0, 0.48, 0.14);

        const armL = new THREE.Mesh(new THREE.CylinderGeometry(0.048, 0.045, 0.48, 8), skinMat);
        armL.position.set(-0.2, -0.14, 0.16);
        armL.rotation.x = -0.85;
        const armR = armL.clone();
        armR.position.x = 0.2;
        toolPivot.add(armL, armR);

        // Wooden handle + iron hoe blade (Kodal)
        const handle = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.025, 1.25, 8), woodMat);
        handle.position.set(0.05, -0.35, 0.48);
        handle.rotation.x = 0.45;
        handle.castShadow = true;

        const blade = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.18, 0.03), ironMat);
        blade.position.set(0.05, -0.9, 0.76);
        blade.rotation.x = -0.95;
        blade.castShadow = true;

        toolPivot.add(handle, blade);
        torsoPivot.add(toolPivot);
        root.add(torsoPivot);
        this.scene.add(root);

        this.farmers.push({ torsoPivot, toolPivot, phase: actionPhase });
    }

    buildCultivatingFarmers() {
        // Two Bangladeshi farmers cultivating along the irrigated paddy ridges
        this.createFarmerFigure({
            x: 4.8,
            z: 0.1,
            rotY: 0.75,
            shirtColor: 0xf8fafc,
            lungiColor: 0x1e3a8a,
            actionPhase: 0,
        });

        this.createFarmerFigure({
            x: 8.1,
            z: -2.8,
            rotY: -1.1,
            shirtColor: 0xe0f2fe,
            lungiColor: 0x166534,
            actionPhase: 2.1,
        });
    }

    buildPowerAndWaterFlow() {
        // 1. Armored Power Cable routed flush down building wall -> VFD -> Centrifugal Pump Motor
        const cableCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(-4.6, 3.62, 2.05),
            new THREE.Vector3(-4.6, 0.72, 2.15),
            new THREE.Vector3(-4.6, 0.72, 4.15),
            new THREE.Vector3(-2.65, 0.72, 3.4),
        ]);
        const cableMesh = new THREE.Mesh(
            new THREE.TubeGeometry(cableCurve, 32, 0.055, 8, false),
            new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.4, metalness: 0.7 })
        );
        this.scene.add(cableMesh);

        for (let i = 0; i < 4; i++) {
            const pulse = new THREE.Mesh(
                new THREE.SphereGeometry(0.09, 12, 12),
                new THREE.MeshBasicMaterial({ color: 0xf59e0b })
            );
            this.scene.add(pulse);
            this.powerPulses.push({ mesh: pulse, curve: cableCurve, t: i / 4 });
        }

        // 2. Parabolic Water Jet Gushing from Centrifugal Pump Spout into Catch Basin
        const jetCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(0.0, 2.64, 3.4),
            new THREE.Vector3(0.32, 2.48, 3.4),
            new THREE.Vector3(0.56, 1.82, 3.4),
            new THREE.Vector3(0.68, 0.96, 3.4),
        ]);
        const waterStreamMat = new THREE.MeshPhysicalMaterial({
            color: 0x38bdf8,
            roughness: 0.06,
            transparent: true,
            opacity: 0.85,
            clearcoat: 1.0,
        });
        const streamTube = new THREE.Mesh(new THREE.TubeGeometry(jetCurve, 24, 0.085, 12, false), waterStreamMat);
        this.scene.add(streamTube);

        // Animated sparkling water droplets pouring along the jet & splashing
        const dropGeo = new THREE.SphereGeometry(0.075, 10, 10);
        const dropMat = new THREE.MeshBasicMaterial({ color: 0x7dd3fc });
        for (let i = 0; i < 14; i++) {
            const drop = new THREE.Mesh(dropGeo, dropMat);
            this.scene.add(drop);
            this.waterDroplets.push({
                mesh: drop,
                curve: jetCurve,
                t: i / 14,
                jitterZ: (Math.random() - 0.5) * 0.07,
            });
        }

        // 3. Flowing Water Ripples traveling from Catch Basin -> Main Canal -> Field Furrows
        const furrowCurves = [
            new THREE.CatmullRomCurve3([
                new THREE.Vector3(1.5, 0.72, 3.4),
                new THREE.Vector3(1.65, 0.72, 4.2),
                new THREE.Vector3(10.3, 0.72, 4.2),
            ]),
            new THREE.CatmullRomCurve3([
                new THREE.Vector3(1.5, 0.72, 3.4),
                new THREE.Vector3(1.65, 0.72, 1.4),
                new THREE.Vector3(10.3, 0.72, 1.4),
            ]),
            new THREE.CatmullRomCurve3([
                new THREE.Vector3(1.5, 0.72, 3.4),
                new THREE.Vector3(1.65, 0.72, -1.4),
                new THREE.Vector3(10.3, 0.72, -1.4),
            ]),
            new THREE.CatmullRomCurve3([
                new THREE.Vector3(1.5, 0.72, 3.4),
                new THREE.Vector3(1.65, 0.72, -4.2),
                new THREE.Vector3(10.3, 0.72, -4.2),
            ]),
        ];

        const rippleGeo = new THREE.BoxGeometry(0.38, 0.03, 0.14);
        const rippleMat = new THREE.MeshBasicMaterial({ color: 0xe0f2fe, transparent: true, opacity: 0.85 });

        furrowCurves.forEach((curve, cIdx) => {
            for (let k = 0; k < 3; k++) {
                const ripple = new THREE.Mesh(rippleGeo, rippleMat);
                this.scene.add(ripple);
                this.canalRipples.push({
                    mesh: ripple,
                    curve,
                    t: (k / 3 + cIdx * 0.12) % 1,
                    speed: 0.16,
                });
            }
        });
    }

    animate() {
        this.rafId = requestAnimationFrame(() => this.animate());
        const delta = Math.min(this.clock.getDelta(), 0.05);
        this.elapsed += delta;

        // 1. Subtle breathing motion on Sun + gentle PV tracking tilt
        if (this.sunGroup) {
            this.sunGroup.position.y = 7.6 + Math.sin(this.elapsed * 0.8) * 0.18;
        }
        this.panelGroups.forEach((p) => {
            p.pivot.rotation.x = p.baseTilt + Math.sin(this.elapsed * 0.6 + p.phase) * 0.04;
        });

        // 2. High-speed spinning Centrifugal Pump Shaft & Cooling Fan
        if (this.pumpShaft) {
            this.pumpShaft.rotation.x += delta * 18.0;
        }
        this.fanRotors.forEach((fan) => {
            fan.rotation.y += delta * 5.0;
        });

        // 3. Solar DC/AC Power Pulses -> Pump Motor
        this.powerPulses.forEach((p) => {
            p.t = (p.t + delta * 0.34) % 1;
            p.curve.getPointAt(p.t, p.mesh.position);
        });

        // 4. Water Jet Droplets gushing from Centrifugal Pump
        this.waterDroplets.forEach((d) => {
            d.t = (d.t + delta * 1.15) % 1;
            d.curve.getPointAt(d.t, d.mesh.position);
            d.mesh.position.z += d.jitterZ;
        });

        // 5. Water Ripples flowing down the irrigation canals across the field
        this.canalRipples.forEach((r) => {
            r.t = (r.t + delta * r.speed) % 1;
            r.curve.getPointAt(r.t, r.mesh.position);
        });

        // 6. Farmers cultivating rhythmically with hoes
        this.farmers.forEach((f) => {
            const wave = Math.sin(this.elapsed * 2.4 + f.phase);
            f.torsoPivot.rotation.x = 0.22 + wave * 0.16;
            f.toolPivot.rotation.x = -0.15 + wave * 0.38;
        });

        // 7. Gentle breeze swaying the irrigated green crop stalks
        if (this.cropMesh && this.cropBaseData.length) {
            for (let i = 0; i < this.cropBaseData.length; i++) {
                const c = this.cropBaseData[i];
                this.dummy.position.set(c.x, c.y, c.z);
                this.dummy.scale.set(0.85, c.h / 0.55, 0.85);
                this.dummy.rotation.set(
                    Math.sin(this.elapsed * 1.6 + c.phase) * 0.08,
                    c.phase,
                    Math.cos(this.elapsed * 1.3 + c.phase) * 0.06
                );
                this.dummy.updateMatrix();
                this.cropMesh.setMatrixAt(i, this.dummy.matrix);
            }
            this.cropMesh.instanceMatrix.needsUpdate = true;
        }

        this.controls.update();
        this.renderer.render(this.scene, this.camera);
    }

    destroy() {
        cancelAnimationFrame(this.rafId);
        window.removeEventListener('resize', this.onResize);
        this.envRT?.dispose();
        this.controls.dispose();
        this.renderer.dispose();
    }
}
