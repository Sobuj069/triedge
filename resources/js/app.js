import Alpine from 'alpinejs';
import { initMotionUI } from './motion-fx';
import { SolarSystemScene } from './solar-system';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('solarPortfolio', (initialData) => ({
        nodes: initialData.nodes || [],
        products: initialData.products || [],
        leaders: initialData.leaders || [],
        roadmap: initialData.roadmap || [],

        // 3D Solar Plant Digital Twin state
        sceneInstance: null,
        isPlaying: true,
        solarHour: 12.5,
        showFlow: true,
        showLabels: true,
        wheelZoom: false,
        selectedNode: null,
        hoveredNode: null,
        labels: [],

        // Products filter & modal
        activeCategory: 'All',
        activeProductModal: null,

        // Leadership & Roadmap UI state
        mobileNavOpen: false,
        activeLeaderModal: null,
        activePhase: 0,

        // Business Enquiry Form state
        enquiry: {
            name: '',
            email: '',
            company: '',
            phone: '',
            interest: initialData.defaultInterest || 'Renewable Energy & Solar EPC',
            message: '',
        },
        submitting: false,
        submitSuccess: null,
        submitErrors: {},

        init() {
            this.selectedNode = this.nodes[0] || null;

            this.$nextTick(() => {
                initMotionUI();

                const container = this.$refs.solarCanvas;
                if (!container) return;

                this.sceneInstance = new SolarSystemScene({
                    container,
                    nodes: this.nodes,
                    onSelectNode: (node) => {
                        this.selectedNode = node;
                    },
                    onHoverNode: (node) => {
                        this.hoveredNode = node;
                    },
                    onLabelsUpdate: (labels) => {
                        if (this.showLabels) {
                            this.labels = labels;
                        } else if (this.labels.length > 0) {
                            this.labels = [];
                        }
                    },
                });
            });
        },

        get productCategories() {
            return ['All', ...new Set(this.products.map((p) => p.category))];
        },

        get filteredProducts() {
            if (this.activeCategory === 'All') return this.products;
            return this.products.filter((p) => p.category === this.activeCategory);
        },

        get formattedSolarTime() {
            const h = Math.floor(this.solarHour);
            const m = Math.round((this.solarHour - h) * 60);
            const period = h >= 12 ? 'PM' : 'AM';
            const displayH = h > 12 ? h - 12 : h;
            return `${String(displayH).padStart(2, '0')}:${String(m).padStart(2, '0')} ${period}`;
        },

        get solarTelemetry() {
            const h = parseFloat(this.solarHour);
            const norm = Math.max(0, Math.min(1, (h - 6) / 12));
            const irradiance = Math.max(0, Math.sin(norm * Math.PI));
            const pvKw = Math.round(480 * Math.pow(irradiance, 1.15));
            const facilityLoadKw = h >= 9 && h <= 17 ? 310 : 185;
            const netDelta = pvKw - facilityLoadKw;

            let bessMode = 'Peak Demand Support';
            let bessKw = 0;
            if (h < 10.5 && pvKw > 60) {
                bessMode = 'Morning PV Charging';
                bessKw = Math.min(120, Math.max(25, Math.round(pvKw * 0.35)));
            } else if (h >= 10.5 && h < 14.5) {
                bessMode = 'Midday Reserve Building';
                bessKw = Math.max(0, Math.min(140, netDelta));
            } else if (h >= 14.5 && h < 16.5) {
                bessMode = 'Smart Energy Management';
                bessKw = netDelta >= 0 ? Math.min(60, netDelta) : -Math.min(95, Math.abs(netDelta));
            } else {
                bessMode = 'Peak Demand Support';
                bessKw = -Math.min(130, Math.max(40, facilityLoadKw - pvKw));
            }

            const gridExportKw = Math.max(0, netDelta - Math.max(0, bessKw));
            const soc = Math.min(98, Math.max(28, Math.round(35 + norm * 62)));

            return {
                pvKw,
                facilityLoadKw,
                bessMode,
                bessKw,
                gridExportKw,
                soc,
            };
        },

        selectSubsystem(slug) {
            const node = this.nodes.find((n) => n.slug === slug) || null;
            this.selectedNode = node;
            if (node && this.sceneInstance) {
                this.sceneInstance.focusSubsystem(node.slug);
            }
        },

        resetSolarView() {
            this.selectedNode = this.nodes[0] || null;
            this.sceneInstance?.resetCamera();
        },

        updateSunHour() {
            this.sceneInstance?.updateSunPosition(parseFloat(this.solarHour));
        },

        togglePlay() {
            this.isPlaying = !this.isPlaying;
            this.sceneInstance?.setPlaying(this.isPlaying);
        },

        toggleFlow() {
            this.showFlow = !this.showFlow;
            this.sceneInstance?.setShowFlow(this.showFlow);
        },

        toggleLabels() {
            this.showLabels = !this.showLabels;
            if (!this.showLabels) {
                this.labels = [];
            }
        },

        toggleWheelZoom() {
            this.wheelZoom = !this.wheelZoom;
            this.sceneInstance?.setWheelZoom(this.wheelZoom);
        },

        zoomIn() {
            this.sceneInstance?.zoomBy(0.82);
        },

        zoomOut() {
            this.sceneInstance?.zoomBy(1.22);
        },

        requestProductQuote(product) {
            this.activeProductModal = null;
            if (product) {
                if (product.brand === 'LONGi') {
                    this.enquiry.interest = 'LONGi Solar PV Modules (615W / 620W)';
                } else if (product.brand === 'Haier Energy') {
                    this.enquiry.interest = 'Haier Energy HS3P Inverters / Vestwoods BESS';
                } else if (product.brand === 'HiTHIUM') {
                    this.enquiry.interest = 'HiTHIUM C&I BESS Storage';
                } else {
                    this.enquiry.interest = 'Renewable Energy & Solar EPC';
                }
                this.enquiry.message = `Hello TriEdge Ventures team, please share pricing and datasheet for ${product.name} (${product.model_code}).`;
            }
            document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
        },

        enquireAboutSubsystem(node) {
            if (node) {
                this.enquiry.interest = 'Renewable Energy & Solar EPC';
                this.enquiry.message = `Hello TriEdge Ventures team, I would like to discuss a Solar EPC / ${node.name} project for our facility.`;
            }
            document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
        },

        openProductModal(product) {
            this.activeProductModal = product;
        },

        closeProductModal() {
            this.activeProductModal = null;
        },

        openLeader(leader) {
            this.activeLeaderModal = leader;
        },

        closeLeader() {
            this.activeLeaderModal = null;
        },

        async submitEnquiry() {
            this.submitting = true;
            this.submitSuccess = null;
            this.submitErrors = {};

            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const response = await fetch('/api/enquiries', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify(this.enquiry),
                });

                const data = await response.json();

                if (!response.ok) {
                    if (response.status === 422 && data.errors) {
                        this.submitErrors = data.errors;
                    } else {
                        this.submitErrors = { general: [data.message || 'Could not submit enquiry. Please try again.'] };
                    }
                    return;
                }

                this.submitSuccess = data.message || 'Enquiry submitted successfully!';
                this.enquiry.name = '';
                this.enquiry.email = '';
                this.enquiry.company = '';
                this.enquiry.phone = '';
                this.enquiry.message = '';
            } catch (err) {
                this.submitErrors = { general: ['Network error while submitting enquiry. Please try again.'] };
            } finally {
                this.submitting = false;
            }
        },
    }));
});

Alpine.start();
