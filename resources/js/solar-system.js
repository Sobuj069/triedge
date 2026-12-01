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
        this.flowParticles = [];
        this.clock = new THREE.Clock();
        this.elapsed = 0;

        this.init();
    }

    init() {
        const width = this.container.clientWidth || window.innerWidth;
        const height = this.container.clientHeight || 560;

        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color(0xffffff);

        this.camera = new THREE.PerspectiveCamera(34, width / height, 0.1, 180);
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
        this.renderer.toneMappingExposure = 1.08;
        this.renderer.domElement.style.touchAction = 'pan-y';
        this.container.appendChild(this.renderer.domElement);

        // Studio PMREM reflection environment for realistic glass & aluminum sheen
        const pmremGenerator = new THREE.PMREMGenerator(this.renderer);
        this.envRT = pmremGenerator.fromScene(new RoomEnvironment(), 0.04);
        this.scene.environment = this.envRT.texture;
        this.scene.environmentIntensity = 0.55;
        pmremGenerator.dispose();

        this.controls = new OrbitControls(this.camera, this.renderer.domElement);
        this.controls.enableDamping = true;
        this.controls.dampingFactor = 0.05;
        this.controls.target.set(0.4, 2.2, 0.2);
        this.controls.autoRotate = true;
        this.controls.autoRotateSpeed = 0.95;
        this.controls.enableZoom = false;
        this.controls.enablePan = false;
        this.controls.maxPolarAngle = Math.PI * 0.46;
        this.controls.minPolarAngle = Math.PI * 0.16;

        this.buildLights();
        this.buildArchitecturalPlinth();
        this.buildSolarBuilding();
        this.buildBessAndSubstation();
        this.buildPowerConduits();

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
            this.camera.position.set(24.5, 14.5, 27.5);
        } else if (width < 1024) {
            this.camera.position.set(20.0, 12.2, 22.0);
        } else {
            this.camera.position.set(16.5, 10.5, 18.5);
        }
    }

    buildLights() {
        const hemi = new THREE.HemisphereLight(0xffffff, 0xe2e8f0, 0.95);
        this.scene.add(hemi);

        const rim = new THREE.DirectionalLight(0xe0f2fe, 0.65);
        rim.position.set(-14, 12, -16);
        this.scene.add(rim);

        this.sunLight = new THREE.DirectionalLight(0xfffbeb, 2.3);
        this.sunLight.position.set(16, 22, 14);
        this.sunLight.castShadow = true;
        this.sunLight.shadow.mapSize.width = 2048;
        this.sunLight.shadow.mapSize.height = 2048;
        this.sunLight.shadow.camera.near = 2;
        this.sunLight.shadow.camera.far = 65;
        const d = 16;
        this.sunLight.shadow.camera.left = -d;
        this.sunLight.shadow.camera.right = d;
        this.sunLight.shadow.camera.top = d;
        this.sunLight.shadow.camera.bottom = -d;
        this.sunLight.shadow.bias = -0.0004;
        this.scene.add(this.sunLight);
    }

    buildArchitecturalPlinth() {
        // Pure white infinite contact shadow receiver
        const shadowPlane = new THREE.Mesh(
            new THREE.PlaneGeometry(80, 80),
            new THREE.ShadowMaterial({ opacity: 0.12 })
        );
        shadowPlane.rotation.x = -Math.PI / 2;
        shadowPlane.position.y = 0;
        shadowPlane.receiveShadow = true;
        this.scene.add(shadowPlane);

        // Crisp architectural concrete plinth
        const plinth = new THREE.Mesh(
            new THREE.BoxGeometry(19.5, 0.32, 14.5),
            new THREE.MeshStandardMaterial({ color: 0xe8edf3, roughness: 0.85, metalness: 0.04 })
        );
        plinth.position.set(0.3, 0.16, 0.2);
        plinth.receiveShadow = true;
        plinth.castShadow = true;
        this.scene.add(plinth);
    }

    buildSolarBuilding() {
        const wallMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.65, metalness: 0.06 });
        const roofMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.8 });
        const slateMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.45, metalness: 0.4 });
        const glassMat = new THREE.MeshPhysicalMaterial({
            color: 0x0f2942,
            roughness: 0.08,
            metalness: 0.15,
            clearcoat: 1.0,
            reflectivity: 1.0,
        });

        // Main modern industrial facility
        const body = new THREE.Mesh(new THREE.BoxGeometry(11.6, 3.6, 9.2), wallMat);
        body.position.set(-2.2, 2.12, -1.0);
        body.castShadow = true;
        body.receiveShadow = true;
        this.scene.add(body);

        const roof = new THREE.Mesh(new THREE.BoxGeometry(11.8, 0.18, 9.4), roofMat);
        roof.position.set(-2.2, 3.98, -1.0);
        roof.receiveShadow = true;
        this.scene.add(roof);

        // Parapet walls
        const parapetMat = new THREE.MeshStandardMaterial({ color: 0xdbe3ec, roughness: 0.6 });
        const pFront = new THREE.Mesh(new THREE.BoxGeometry(11.85, 0.36, 0.2), parapetMat);
        pFront.position.set(-2.2, 4.18, 3.65);
        const pBack = pFront.clone();
        pBack.position.z = -5.65;
        const pLeft = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.36, 9.45), parapetMat);
        pLeft.position.set(-8.05, 4.18, -1.0);
        const pRight = pLeft.clone();
        pRight.position.x = 3.65;
        this.scene.add(pFront, pBack, pLeft, pRight);

        // Architectural vertical curtain windows along the facade
        for (let i = 0; i < 6; i++) {
            const win = new THREE.Mesh(new THREE.BoxGeometry(0.72, 2.35, 0.1), glassMat);
            win.position.set(-6.4 + i * 1.65, 2.05, 3.63);
            this.scene.add(win);
        }

        // High-detail animated tracking rooftop LONGi PV Array (4 rows x 5 panels)
        const pvTex = createSolarPanelTexture();
        const pvGlassMat = new THREE.MeshPhysicalMaterial({
            map: pvTex,
            roughness: 0.12,
            metalness: 0.22,
            clearcoat: 1.0,
            clearcoatRoughness: 0.06,
        });
        const aluMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.28, metalness: 0.85 });

        const rows = 4;
        const cols = 5;
        for (let r = 0; r < rows; r++) {
            const rz = -4.35 + r * 2.18;
            const rail = new THREE.Mesh(new THREE.BoxGeometry(10.3, 0.08, 0.1), aluMat);
            rail.position.set(-2.2, 4.3, rz);
            this.scene.add(rail);

            for (let c = 0; c < cols; c++) {
                const px = -6.3 + c * 2.05;
                const pivot = new THREE.Group();
                pivot.position.set(px, 4.58, rz);
                pivot.rotation.x = 0.34;

                const frame = new THREE.Mesh(new THREE.BoxGeometry(1.9, 0.055, 1.72), aluMat);
                frame.castShadow = true;
                frame.receiveShadow = true;
                pivot.add(frame);

                const cells = new THREE.Mesh(new THREE.PlaneGeometry(1.82, 1.64), pvGlassMat);
                cells.rotation.x = -Math.PI / 2;
                cells.position.y = 0.032;
                pivot.add(cells);

                const strut = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.46, 0.08), slateMat);
                strut.position.set(px, 4.35, rz - 0.5);
                this.scene.add(strut);
                this.scene.add(pivot);
                this.panelGroups.push({ pivot, baseTilt: 0.34, phase: r * 0.3 + c * 0.15 });
            }
        }

        // Spinning industrial roof HVAC/ventilation fans
        const fanBaseMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.4, metalness: 0.5 });
        for (let i = 0; i < 2; i++) {
            const fx = -6.0 + i * 2.1;
            const box = new THREE.Mesh(new THREE.BoxGeometry(1.1, 0.52, 1.1), fanBaseMat);
            box.position.set(fx, 4.3, 2.75);
            box.castShadow = true;
            this.scene.add(box);

            const rotor = new THREE.Group();
            rotor.position.set(fx, 4.6, 2.75);
            const b1 = new THREE.Mesh(new THREE.BoxGeometry(0.85, 0.04, 0.14), slateMat);
            const b2 = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.04, 0.85), slateMat);
            rotor.add(b1, b2);
            this.scene.add(rotor);
            this.fanRotors.push(rotor);
        }
    }

    buildBessAndSubstation() {
        const whiteSteel = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.38, metalness: 0.18 });
        const louverMat = new THREE.MeshStandardMaterial({ map: createLouverTexture(), roughness: 0.45, metalness: 0.25 });
        const darkMetal = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.4, metalness: 0.65 });
        const accentEmerald = new THREE.MeshBasicMaterial({ color: 0x10b981 });

        // Modular BESS Container alongside the factory
        const bess = new THREE.Mesh(new THREE.BoxGeometry(4.4, 2.25, 2.15), [
            whiteSteel,
            whiteSteel,
            whiteSteel,
            darkMetal,
            louverMat,
            louverMat,
        ]);
        bess.position.set(6.5, 1.44, -2.5);
        bess.castShadow = true;
        bess.receiveShadow = true;
        this.scene.add(bess);

        const bessLed = new THREE.Mesh(new THREE.BoxGeometry(0.55, 0.06, 0.06), accentEmerald);
        bessLed.position.set(4.8, 2.32, -1.4);
        this.scene.add(bessLed);

        // 3x Three-Phase String Inverter Cabinets
        const invMat = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.35, metalness: 0.22 });
        const invAccent = new THREE.MeshBasicMaterial({ color: 0x0284c7 });
        for (let i = 0; i < 3; i++) {
            const inv = new THREE.Mesh(new THREE.BoxGeometry(0.95, 1.4, 0.45), invMat);
            inv.position.set(5.1 + i * 1.35, 1.05, 0.8);
            inv.castShadow = true;
            this.scene.add(inv);

            const strip = new THREE.Mesh(new THREE.BoxGeometry(0.65, 0.06, 0.04), invAccent);
            strip.position.set(5.1 + i * 1.35, 1.55, 1.04);
            this.scene.add(strip);
        }

        // Compact Finned Step-Up Substation Transformer
        const txTank = new THREE.Mesh(new THREE.BoxGeometry(1.75, 1.75, 1.45), darkMetal);
        txTank.position.set(6.5, 1.2, 4.1);
        txTank.castShadow = true;
        this.scene.add(txTank);

        for (let f = 0; f < 5; f++) {
            const fin = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.35, 1.65), darkMetal);
            fin.position.set(5.8 + f * 0.35, 1.18, 4.1);
            this.scene.add(fin);
        }

        const ceramicMat = new THREE.MeshStandardMaterial({ color: 0x9a3412, roughness: 0.25, metalness: 0.15 });
        for (let b = 0; b < 3; b++) {
            const bush = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.09, 0.55, 12), ceramicMat);
            bush.position.set(6.05 + b * 0.45, 2.35, 4.1);
            this.scene.add(bush);
        }
    }

    buildPowerConduits() {
        const routes = [
            {
                color: 0xd97706,
                points: [
                    new THREE.Vector3(3.4, 4.05, -2.2),
                    new THREE.Vector3(4.3, 4.05, -2.2),
                    new THREE.Vector3(4.3, 1.2, 0.8),
                    new THREE.Vector3(6.4, 1.2, 0.8),
                ],
            },
            {
                color: 0x059669,
                points: [
                    new THREE.Vector3(6.5, 0.42, 0.8),
                    new THREE.Vector3(6.5, 0.42, -1.4),
                ],
            },
            {
                color: 0x0284c7,
                points: [
                    new THREE.Vector3(6.5, 0.42, 1.0),
                    new THREE.Vector3(6.5, 0.42, 3.4),
                ],
            },
        ];

        routes.forEach((route) => {
            const curve = new THREE.CatmullRomCurve3(route.points, false, 'catmullrom', 0.12);
            const tube = new THREE.Mesh(
                new THREE.TubeGeometry(curve, 28, 0.055, 8, false),
                new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.35, metalness: 0.75 })
            );
            this.scene.add(tube);

            for (let i = 0; i < 3; i++) {
                const bead = new THREE.Mesh(
                    new THREE.SphereGeometry(0.095, 12, 12),
                    new THREE.MeshBasicMaterial({ color: route.color })
                );
                this.scene.add(bead);
                this.flowParticles.push({ mesh: bead, curve, t: i / 3, speed: 0.28 });
            }
        });
    }

    animate() {
        this.rafId = requestAnimationFrame(() => this.animate());
        const delta = Math.min(this.clock.getDelta(), 0.05);
        this.elapsed += delta;

        // Subtle solar tracking tilt wave across PV arrays
        this.panelGroups.forEach((p) => {
            p.pivot.rotation.x = p.baseTilt + Math.sin(this.elapsed * 0.7 + p.phase) * 0.06;
        });

        // Smoothly gliding studio sunlight for living architectural shadows
        const sunAngle = 0.65 + Math.sin(this.elapsed * 0.22) * 0.35;
        this.sunLight.position.set(Math.cos(sunAngle) * 22, 20, Math.sin(sunAngle) * 20);

        // Spinning roof turbines
        this.fanRotors.forEach((fan) => {
            fan.rotation.y += delta * 5.0;
        });

        // Animated energy flow pulses along metallic conduits
        this.flowParticles.forEach((p) => {
            p.t = (p.t + delta * p.speed) % 1;
            p.curve.getPointAt(p.t, p.mesh.position);
        });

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
