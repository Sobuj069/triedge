import Alpine from 'alpinejs';
import { SolarSystemScene } from './solar-system';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('solarPortfolio', (initialData) => ({
        nodes: initialData.nodes || [],
        leaders: initialData.leaders || [],
        roadmap: initialData.roadmap || [],

        // 3D Solar System state
        sceneInstance: null,
        isPlaying: true,
        speed: 1.0,
        showOrbits: true,
        showLabels: true,
        wheelZoom: false,
        selectedNode: null,
        hoveredNode: null,
        labels: [],

        // Portfolio UI state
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
            this.$nextTick(() => {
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

        selectPlanet(slug) {
            const node = this.nodes.find((n) => n.slug === slug) || null;
            this.selectedNode = node;
            if (node && this.sceneInstance) {
                this.sceneInstance.focusPlanet(node.slug);
            }
        },

        resetSolarView() {
            this.selectedNode = null;
            this.sceneInstance?.resetCamera();
        },

        togglePlay() {
            this.isPlaying = !this.isPlaying;
            this.sceneInstance?.setPlaying(this.isPlaying);
        },

        updateSpeed() {
            this.sceneInstance?.setSpeed(parseFloat(this.speed));
        },

        toggleOrbits() {
            this.showOrbits = !this.showOrbits;
            this.sceneInstance?.setShowOrbits(this.showOrbits);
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
            this.sceneInstance?.zoomBy(0.8);
        },

        zoomOut() {
            this.sceneInstance?.zoomBy(1.25);
        },

        enquireAboutNode(node) {
            if (node) {
                this.enquiry.interest = this.mapNodeToInterest(node.slug);
                this.enquiry.message = `Hello TriEdge Ventures team, I would like to discuss opportunities regarding ${node.name} (${node.badge}).`;
            }
            const contactEl = document.getElementById('contact');
            contactEl?.scrollIntoView({ behavior: 'smooth' });
        },

        mapNodeToInterest(slug) {
            const map = {
                'energy-oil-gas': 'Oil & Gas / Energy Projects',
                'renewable-energy': 'Renewable Energy & Solar EPC',
                'solar-epc-solutions': 'Renewable Energy & Solar EPC',
                'infrastructure-industry': 'Infrastructure & Industrial Development',
                'international-trade-procurement': 'International Trade & Procurement',
                'strategic-partnerships-investment': 'Strategic Partnerships & Investment',
            };
            return map[slug] || 'Strategic Partnerships & Investment';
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
