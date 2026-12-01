import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';

/**
 * Generates a procedural CanvasTexture for each planet style or solar surface.
 */
function createProceduralTexture(style, primaryHex, secondaryHex) {
    const canvas = document.createElement('canvas');
    canvas.width = 512;
    canvas.height = 256;
    const ctx = canvas.getContext('2d');

    const grad = ctx.createLinearGradient(0, 0, 512, 256);
    grad.addColorStop(0, primaryHex);
    grad.addColorStop(0.55, secondaryHex);
    grad.addColorStop(1, primaryHex);
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 512, 256);

    if (style === 'sun') {
        const sunGrad = ctx.createRadialGradient(256, 128, 12, 256, 128, 256);
        sunGrad.addColorStop(0, '#fffbeb');
        sunGrad.addColorStop(0.35, '#fde047');
        sunGrad.addColorStop(0.7, '#f59e0b');
        sunGrad.addColorStop(1, '#ea580c');
        ctx.fillStyle = sunGrad;
        ctx.fillRect(0, 0, 512, 256);

        for (let i = 0; i < 420; i++) {
            const x = Math.random() * 512;
            const y = Math.random() * 256;
            const r = 2 + Math.random() * 14;
            ctx.fillStyle = i % 2 === 0 ? 'rgba(255, 251, 235, 0.18)' : 'rgba(194, 65, 12, 0.22)';
            ctx.beginPath();
            ctx.arc(x, y, r, 0, Math.PI * 2);
            ctx.fill();
        }
    } else if (style === 'gas_giant' || style === 'ringed') {
        for (let y = 0; y < 256; y += 6) {
            const alpha = 0.08 + Math.random() * 0.24;
            ctx.fillStyle = y % 12 === 0 ? `rgba(255,255,255,${alpha})` : `rgba(15,23,42,${alpha * 0.7})`;
            ctx.fillRect(0, y, 512, 3 + Math.random() * 5);
        }
    } else if (style === 'terrestrial' || style === 'solar_gold') {
        for (let i = 0; i < 70; i++) {
            const x = Math.random() * 512;
            const y = Math.random() * 256;
            const rx = 14 + Math.random() * 38;
            const ry = 8 + Math.random() * 24;
            ctx.fillStyle = i % 3 === 0 ? 'rgba(255,255,255,0.22)' : 'rgba(2, 132, 199, 0.26)';
            ctx.beginPath();
            ctx.ellipse(x, y, rx, ry, Math.random() * Math.PI, 0, Math.PI * 2);
            ctx.fill();
        }
    } else if (style === 'tech_grid') {
        ctx.strokeStyle = 'rgba(199, 210, 254, 0.38)';
        ctx.lineWidth = 1.5;
        for (let x = 0; x <= 512; x += 32) {
            ctx.beginPath();
            ctx.moveTo(x, 0);
            ctx.lineTo(x, 256);
            ctx.stroke();
        }
        for (let y = 0; y <= 256; y += 32) {
            ctx.beginPath();
            ctx.moveTo(0, y);
            ctx.lineTo(512, y);
            ctx.stroke();
        }
    } else {
        for (let i = 0; i < 160; i++) {
            const x = Math.random() * 512;
            const y = Math.random() * 256;
            const r = 3 + Math.random() * 14;
            ctx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.14)' : 'rgba(0,0,0,0.18)';
            ctx.beginPath();
            ctx.arc(x, y, r, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    const texture = new THREE.CanvasTexture(canvas);
    texture.wrapS = THREE.RepeatWrapping;
    texture.wrapT = THREE.ClampToEdgeWrapping;
    texture.colorSpace = THREE.SRGBColorSpace;
    return texture;
}

function createGlowSprite(colorHex, size = 128) {
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');
    const c = new THREE.Color(colorHex);
    const r = Math.round(c.r * 255);
    const g = Math.round(c.g * 255);
    const b = Math.round(c.b * 255);

    const grad = ctx.createRadialGradient(size / 2, size / 2, 0, size / 2, size / 2, size / 2);
    grad.addColorStop(0, `rgba(255, 251, 235, 0.95)`);
    grad.addColorStop(0.24, `rgba(${r}, ${g}, ${b}, 0.72)`);
    grad.addColorStop(0.55, `rgba(${r}, ${g}, ${b}, 0.22)`);
    grad.addColorStop(1, `rgba(${r}, ${g}, ${b}, 0)`);

    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, size, size);

    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;
    return new THREE.SpriteMaterial({
        map: texture,
        transparent: true,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
    });
}

function createRingTexture(colorHex) {
    const canvas = document.createElement('canvas');
    canvas.width = 256;
    canvas.height = 32;
    const ctx = canvas.getContext('2d');
    const c = new THREE.Color(colorHex);
    const r = Math.round(c.r * 255);
    const g = Math.round(c.g * 255);
    const b = Math.round(c.b * 255);

    const grad = ctx.createLinearGradient(0, 0, 256, 0);
    grad.addColorStop(0, `rgba(${r},${g},${b},0.0)`);
    grad.addColorStop(0.25, `rgba(${r},${g},${b},0.55)`);
    grad.addColorStop(0.45, `rgba(255,255,255,0.35)`);
    grad.addColorStop(0.68, `rgba(${r},${g},${b},0.65)`);
    grad.addColorStop(1, `rgba(${r},${g},${b},0.0)`);

    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 256, 32);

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
        this.speedMultiplier = 1.0;
        this.showOrbits = true;
        this.wheelZoomEnabled = false;
        this.selectedSlug = null;
        this.hoveredSlug = null;

        this.planets = [];
        this.orbitLines = [];
        this.clickableMeshes = [];
        this.cameraTransition = null;

        this.raycaster = new THREE.Raycaster();
        this.pointer = new THREE.Vector2(-99, -99);
        this.pointerDownPos = { x: 0, y: 0 };

        this.clock = new THREE.Clock();
        this.elapsedSimTime = 0;

        this.init();
    }

    init() {
        const width = this.container.clientWidth || window.innerWidth;
        const height = this.container.clientHeight || 680;

        this.scene = new THREE.Scene();
        this.scene.fog = new THREE.FogExp2(0x040712, 0.0042);

        this.camera = new THREE.PerspectiveCamera(48, width / height, 0.1, 450);
        const targetOffsetX = width >= 1024 ? -7 : 0;
        this.defaultCamPos = new THREE.Vector3(targetOffsetX, 34, 62);
        this.defaultTarget = new THREE.Vector3(targetOffsetX, 0, 0);
        this.camera.position.copy(this.defaultCamPos);

        this.renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            powerPreference: 'high-performance',
        });
        this.renderer.setSize(width, height);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.15;
        this.container.appendChild(this.renderer.domElement);

        this.controls = new OrbitControls(this.camera, this.renderer.domElement);
        this.controls.enableDamping = true;
        this.controls.dampingFactor = 0.06;
        this.controls.minDistance = 8;
        this.controls.maxDistance = 130;
        this.controls.maxPolarAngle = Math.PI * 0.85;
        this.controls.enableZoom = this.wheelZoomEnabled;
        this.controls.enablePan = false;

        this.buildLights();
        this.buildStarfield();
        this.buildSun();
        this.buildAsteroidBelt();
        this.buildPlanets();

        this.bindEvents();
        this.animate();
    }

    buildLights() {
        const ambient = new THREE.AmbientLight(0x94a3b8, 0.48);
        this.scene.add(ambient);

        const hemi = new THREE.HemisphereLight(0xfde68a, 0x0f172a, 0.55);
        this.scene.add(hemi);

        this.sunLight = new THREE.PointLight(0xffd27d, 3.8, 220, 0.8);
        this.sunLight.position.set(0, 0, 0);
        this.scene.add(this.sunLight);
    }

    buildStarfield() {
        const starCount = 2600;
        const positions = new Float32Array(starCount * 3);
        const colors = new Float32Array(starCount * 3);

        const palette = [
            new THREE.Color('#ffffff'),
            new THREE.Color('#fde68a'),
            new THREE.Color('#7dd3fc'),
            new THREE.Color('#c4b5fd'),
        ];

        for (let i = 0; i < starCount; i++) {
            const radius = 85 + Math.random() * 190;
            const theta = Math.random() * Math.PI * 2;
            const phi = Math.acos(2 * Math.random() - 1);

            positions[i * 3] = radius * Math.sin(phi) * Math.cos(theta);
            positions[i * 3 + 1] = radius * Math.sin(phi) * Math.sin(theta);
            positions[i * 3 + 2] = radius * Math.cos(phi);

            const col = palette[i % palette.length];
            colors[i * 3] = col.r;
            colors[i * 3 + 1] = col.g;
            colors[i * 3 + 2] = col.b;
        }

        const geo = new THREE.BufferGeometry();
        geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        geo.setAttribute('color', new THREE.BufferAttribute(colors, 3));

        const mat = new THREE.PointsMaterial({
            size: 0.72,
            vertexColors: true,
            transparent: true,
            opacity: 0.88,
            sizeAttenuation: true,
        });

        this.starfield = new THREE.Points(geo, mat);
        this.scene.add(this.starfield);
    }

    buildSun() {
        this.sunGroup = new THREE.Group();

        const sunTex = createProceduralTexture('sun', '#fbbf24', '#ea580c');
        const sunGeo = new THREE.SphereGeometry(4.6, 64, 64);
        const sunMat = new THREE.MeshBasicMaterial({
            map: sunTex,
        });
        this.sunMesh = new THREE.Mesh(sunGeo, sunMat);
        this.sunMesh.userData = { isSun: true };
        this.sunGroup.add(this.sunMesh);
        this.clickableMeshes.push(this.sunMesh);

        const innerGlow = new THREE.Sprite(createGlowSprite('#f59e0b', 256));
        innerGlow.scale.set(17.5, 17.5, 1);
        this.sunGroup.add(innerGlow);

        const outerGlow = new THREE.Sprite(createGlowSprite('#fbbf24', 256));
        outerGlow.scale.set(27, 27, 1);
        outerGlow.material.opacity = 0.45;
        this.sunGroup.add(outerGlow);

        const coreRingGeo = new THREE.TorusGeometry(6.3, 0.045, 16, 120);
        const coreRingMat = new THREE.MeshBasicMaterial({
            color: 0xfde68a,
            transparent: true,
            opacity: 0.45,
        });
        this.sunRing = new THREE.Mesh(coreRingGeo, coreRingMat);
        this.sunRing.rotation.x = Math.PI * 0.42;
        this.sunGroup.add(this.sunRing);

        this.scene.add(this.sunGroup);
    }

    buildAsteroidBelt() {
        const count = 320;
        const geo = new THREE.DodecahedronGeometry(0.11, 0);
        const mat = new THREE.MeshStandardMaterial({
            color: 0xfbbf24,
            roughness: 0.65,
            metalness: 0.45,
        });

        this.asteroidBelt = new THREE.InstancedMesh(geo, mat, count);
        const dummy = new THREE.Object3D();

        for (let i = 0; i < count; i++) {
            const angle = (i / count) * Math.PI * 2 + Math.random() * 0.2;
            const radius = 28.2 + (Math.random() - 0.5) * 1.9;
            const y = (Math.random() - 0.5) * 0.85;
            dummy.position.set(Math.cos(angle) * radius, y, Math.sin(angle) * radius);
            dummy.rotation.set(Math.random() * Math.PI, Math.random() * Math.PI, 0);
            const scale = 0.5 + Math.random() * 1.35;
            dummy.scale.setScalar(scale);
            dummy.updateMatrix();
            this.asteroidBelt.setMatrixAt(i, dummy.matrix);
        }

        this.scene.add(this.asteroidBelt);
    }

    buildPlanets() {
        this.nodes.forEach((node) => {
            const orbitGroup = new THREE.Group();
            orbitGroup.rotation.z = node.orbit_inclination || 0;
            orbitGroup.rotation.x = (node.orbit_inclination || 0) * 0.5;
            this.scene.add(orbitGroup);

            // Orbit ellipse line
            const segments = 160;
            const points = [];
            for (let i = 0; i <= segments; i++) {
                const theta = (i / segments) * Math.PI * 2;
                points.push(new THREE.Vector3(Math.cos(theta) * node.orbit_radius, 0, Math.sin(theta) * node.orbit_radius));
            }
            const orbitGeo = new THREE.BufferGeometry().setFromPoints(points);
            const orbitMat = new THREE.LineBasicMaterial({
                color: new THREE.Color(node.color_primary),
                transparent: true,
                opacity: 0.24,
            });
            const orbitLine = new THREE.LineLoop(orbitGeo, orbitMat);
            orbitGroup.add(orbitLine);
            this.orbitLines.push({ slug: node.slug, line: orbitLine, baseColor: node.color_primary });

            // Planet anchor moving along orbit
            const planetAnchor = new THREE.Group();
            orbitGroup.add(planetAnchor);

            const tex = createProceduralTexture(node.planet_style, node.color_primary, node.color_secondary);
            const geo = new THREE.SphereGeometry(node.planet_size, 48, 48);
            const mat = new THREE.MeshStandardMaterial({
                map: tex,
                roughness: 0.52,
                metalness: 0.18,
                emissive: new THREE.Color(node.emissive_color),
                emissiveIntensity: 0.22,
            });

            const mesh = new THREE.Mesh(geo, mat);
            mesh.userData = { node };
            planetAnchor.add(mesh);
            this.clickableMeshes.push(mesh);

            // Atmosphere rim glow
            const glowSprite = new THREE.Sprite(createGlowSprite(node.color_primary, 128));
            glowSprite.scale.set(node.planet_size * 3.4, node.planet_size * 3.4, 1);
            glowSprite.material.opacity = 0.35;
            planetAnchor.add(glowSprite);

            // Rings if enabled
            if (node.has_rings) {
                const ringGeo = new THREE.RingGeometry(node.planet_size * 1.4, node.planet_size * 2.35, 72);
                const ringMat = new THREE.MeshBasicMaterial({
                    map: createRingTexture(node.color_primary),
                    side: THREE.DoubleSide,
                    transparent: true,
                    opacity: 0.85,
                    depthWrite: false,
                });
                const ringMesh = new THREE.Mesh(ringGeo, ringMat);
                ringMesh.rotation.x = Math.PI * 0.44;
                ringMesh.rotation.y = 0.22;
                planetAnchor.add(ringMesh);
            }

            // Orbiting moons
            const moons = [];
            for (let m = 0; m < (node.moons_count || 0); m++) {
                const moonPivot = new THREE.Group();
                moonPivot.rotation.y = (m * Math.PI * 2) / Math.max(1, node.moons_count);
                moonPivot.rotation.z = 0.15 * (m + 1);
                const moonGeo = new THREE.SphereGeometry(Math.max(0.16, node.planet_size * 0.17), 20, 20);
                const moonMat = new THREE.MeshStandardMaterial({
                    color: 0xe2e8f0,
                    emissive: new THREE.Color(node.color_primary),
                    emissiveIntensity: 0.2,
                    roughness: 0.6,
                });
                const moonMesh = new THREE.Mesh(moonGeo, moonMat);
                moonMesh.position.x = node.planet_size * (1.85 + m * 0.55);
                moonPivot.add(moonMesh);
                planetAnchor.add(moonPivot);
                moons.push({ pivot: moonPivot, speed: 1.2 + m * 0.45 });
            }

            this.planets.push({
                node,
                orbitGroup,
                planetAnchor,
                mesh,
                glowSprite,
                moons,
                angle: node.initial_angle || 0,
            });
        });
    }

    bindEvents() {
        this.onResize = () => {
            if (!this.container) return;
            const w = this.container.clientWidth || window.innerWidth;
            const h = this.container.clientHeight || 680;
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
                const hit = hits[0].object;
                if (hit.userData?.node) {
                    const slug = hit.userData.node.slug;
                    if (this.hoveredSlug !== slug) {
                        this.hoveredSlug = slug;
                        this.updateOrbitHighlights();
                        this.onHoverNode?.(hit.userData.node);
                    }
                    dom.style.cursor = 'pointer';
                    return;
                }
                if (hit.userData?.isSun) {
                    dom.style.cursor = 'pointer';
                    if (this.hoveredSlug !== 'sun') {
                        this.hoveredSlug = 'sun';
                        this.onHoverNode?.({ slug: 'sun', name: 'TriEdge Ventures Core', badge: 'Sun • Central Hub' });
                    }
                    return;
                }
            }

            if (this.hoveredSlug !== null) {
                this.hoveredSlug = null;
                this.updateOrbitHighlights();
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
            if (Math.hypot(dx, dy) > 6) return; // Was a drag, not a click

            const rect = dom.getBoundingClientRect();
            this.pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            this.pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

            this.raycaster.setFromCamera(this.pointer, this.camera);
            const hits = this.raycaster.intersectObjects(this.clickableMeshes, false);
            if (hits.length > 0) {
                const hit = hits[0].object;
                if (hit.userData?.node) {
                    this.focusPlanet(hit.userData.node.slug);
                    this.onSelectNode?.(hit.userData.node);
                } else if (hit.userData?.isSun) {
                    this.resetCamera();
                    this.onSelectNode?.(null);
                }
            }
        };

        dom.addEventListener('pointermove', this.onPointerMove);
        dom.addEventListener('pointerdown', this.onPointerDown);
        dom.addEventListener('pointerup', this.onPointerUp);
    }

    updateOrbitHighlights() {
        this.orbitLines.forEach((item) => {
            const active = item.slug === this.selectedSlug || item.slug === this.hoveredSlug;
            item.line.material.opacity = active ? 0.85 : 0.22;
        });
    }

    focusPlanet(slug) {
        this.selectedSlug = slug;
        this.updateOrbitHighlights();

        const targetPlanet = this.planets.find((p) => p.node.slug === slug);
        if (!targetPlanet) return;

        const worldPos = new THREE.Vector3();
        targetPlanet.planetAnchor.getWorldPosition(worldPos);

        const offsetDist = Math.max(7.5, targetPlanet.node.planet_size * 5.2);
        const dir = worldPos.clone().normalize();
        if (dir.lengthSq() === 0) dir.set(0, 0, 1);

        const desiredCamPos = worldPos
            .clone()
            .add(dir.multiplyScalar(offsetDist))
            .add(new THREE.Vector3(0, offsetDist * 0.45, 0));

        this.cameraTransition = {
            startCam: this.camera.position.clone(),
            endCam: desiredCamPos,
            startTarget: this.controls.target.clone(),
            endTarget: worldPos.clone(),
            progress: 0,
            trackSlug: slug,
        };
    }

    resetCamera() {
        this.selectedSlug = null;
        this.updateOrbitHighlights();
        this.cameraTransition = {
            startCam: this.camera.position.clone(),
            endCam: this.defaultCamPos.clone(),
            startTarget: this.controls.target.clone(),
            endTarget: this.defaultTarget.clone(),
            progress: 0,
            trackSlug: null,
        };
    }

    zoomBy(factor) {
        const offset = this.camera.position.clone().sub(this.controls.target);
        const nextLen = THREE.MathUtils.clamp(offset.length() * factor, 9, 125);
        offset.setLength(nextLen);
        this.camera.position.copy(this.controls.target).add(offset);
    }

    setPlaying(playing) {
        this.isPlaying = playing;
    }

    setSpeed(multiplier) {
        this.speedMultiplier = multiplier;
    }

    setShowOrbits(visible) {
        this.showOrbits = visible;
        this.orbitLines.forEach((item) => {
            item.line.visible = visible;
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
            this.elapsedSimTime += delta * this.speedMultiplier;
        }

        // Rotate Sun & Asteroid Belt
        if (this.sunMesh) {
            this.sunMesh.rotation.y += delta * 0.18;
            this.sunRing.rotation.z += delta * 0.25;
        }
        if (this.asteroidBelt && this.isPlaying) {
            this.asteroidBelt.rotation.y += delta * 0.03 * this.speedMultiplier;
        }
        if (this.starfield) {
            this.starfield.rotation.y += delta * 0.004;
        }

        // Update planets
        const labels = [];
        const width = this.container.clientWidth || 1;
        const height = this.container.clientHeight || 1;

        this.planets.forEach((p) => {
            if (this.isPlaying) {
                p.angle += delta * p.node.orbit_speed * this.speedMultiplier;
            }
            const x = Math.cos(p.angle) * p.node.orbit_radius;
            const z = Math.sin(p.angle) * p.node.orbit_radius;
            p.planetAnchor.position.set(x, 0, z);
            p.mesh.rotation.y += delta * 0.45;

            p.moons.forEach((moon) => {
                if (this.isPlaying) {
                    moon.pivot.rotation.y += delta * moon.speed * this.speedMultiplier;
                }
            });

            // Compute projected 2D coordinates for floating HTML labels
            const worldPos = new THREE.Vector3();
            p.planetAnchor.getWorldPosition(worldPos);
            worldPos.y += p.node.planet_size + 0.7;

            const projected = worldPos.clone().project(this.camera);
            const isBehind = projected.z > 1;
            const sx = (projected.x * 0.5 + 0.5) * width;
            const sy = (-projected.y * 0.5 + 0.5) * height;
            const inHeroBox = width >= 1024 ? (sx < 560 && sy < 330) : (sx < 430 && sy < 310);

            labels.push({
                slug: p.node.slug,
                name: p.node.name,
                celestial_name: p.node.celestial_name,
                color: p.node.color_primary,
                x: sx,
                y: sy,
                visible: !isBehind && !inHeroBox && sx > 60 && sx < width - 60 && sy > 52 && sy < height - 135,
            });
        });

        // Smooth camera fly-to
        if (this.cameraTransition) {
            this.cameraTransition.progress = Math.min(1, this.cameraTransition.progress + delta * 1.9);
            const t = 1 - Math.pow(1 - this.cameraTransition.progress, 3);

            if (this.cameraTransition.trackSlug) {
                const tracked = this.planets.find((p) => p.node.slug === this.cameraTransition.trackSlug);
                if (tracked) {
                    const liveWorld = new THREE.Vector3();
                    tracked.planetAnchor.getWorldPosition(liveWorld);
                    const deltaTarget = liveWorld.clone().sub(this.cameraTransition.endTarget);
                    this.cameraTransition.endTarget.copy(liveWorld);
                    this.cameraTransition.endCam.add(deltaTarget);
                }
            }

            this.camera.position.lerpVectors(this.cameraTransition.startCam, this.cameraTransition.endCam, t);
            this.controls.target.lerpVectors(this.cameraTransition.startTarget, this.cameraTransition.endTarget, t);

            if (this.cameraTransition.progress >= 1) {
                this.cameraTransition = null;
            }
        } else if (this.selectedSlug && this.isPlaying) {
            // Gently follow selected planet while it orbits
            const tracked = this.planets.find((p) => p.node.slug === this.selectedSlug);
            if (tracked) {
                const liveWorld = new THREE.Vector3();
                tracked.planetAnchor.getWorldPosition(liveWorld);
                const moveDelta = liveWorld.clone().sub(this.controls.target);
                this.controls.target.copy(liveWorld);
                this.camera.position.add(moveDelta);
            }
        }

        this.controls.update();
        this.renderer.render(this.scene, this.camera);

        if (this.onLabelsUpdate) {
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
