import Alpine from 'alpinejs';
import { initMotionUI } from './motion-fx';
import { SolarSystemScene } from './solar-system';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('solarPortfolio', (initialData) => ({
        products: initialData.products || [],
        leaders: initialData.leaders || [],
        sceneInstance: null,

        activeCategory: 'All',
        activeProductModal: null,
        mobileNavOpen: false,
        activeLeaderModal: null,

        // Live Hero Typing Animation state
        typedText: 'Built to Scale.',
        typingPhrases: [
            'Built to Scale.',
            'Built to Perform.',
            'Built for Industry.',
            'Powered by Solar.',
        ],
        typingTimer: null,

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
            this.startTypingLoop();

            this.$nextTick(() => {
                initMotionUI();

                const container = this.$refs.solarCanvas;
                if (container) {
                    this.sceneInstance = new SolarSystemScene({ container });
                }
            });
        },

        startTypingLoop() {
            let phraseIndex = 0;
            let charIndex = this.typingPhrases[0].length;
            let deleting = true;

            const step = () => {
                const current = this.typingPhrases[phraseIndex];

                if (deleting) {
                    charIndex--;
                    this.typedText = current.slice(0, Math.max(0, charIndex));
                    if (charIndex <= 0) {
                        deleting = false;
                        phraseIndex = (phraseIndex + 1) % this.typingPhrases.length;
                        this.typingTimer = setTimeout(step, 340);
                        return;
                    }
                    this.typingTimer = setTimeout(step, 42);
                } else {
                    charIndex++;
                    this.typedText = current.slice(0, charIndex);
                    if (charIndex >= current.length) {
                        deleting = true;
                        this.typingTimer = setTimeout(step, 2100);
                        return;
                    }
                    this.typingTimer = setTimeout(step, 78);
                }
            };

            this.typingTimer = setTimeout(step, 1800);
        },

        get productCategories() {
            return ['All', ...new Set(this.products.map((p) => p.category))];
        },

        get filteredProducts() {
            if (this.activeCategory === 'All') return this.products;
            return this.products.filter((p) => p.category === this.activeCategory);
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
