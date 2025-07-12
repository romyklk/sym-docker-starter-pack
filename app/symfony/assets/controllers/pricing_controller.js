import { Controller } from '@hotwired/stimulus';

/**
 * Pricing page controller
 *
 * @author Cascade
 */
export default class extends Controller {
    static targets = [
        'billingToggle',
        'priceAmount',
        'pricePeriod',
        'toggleLabel',
        'faqItem',
        'featureNavItem',
        'featureDetail',
        'scrollIndicator',
        'featureSection',
        'animateElement'
    ];

    connect() {
        this.animateOnScroll();

        this.animateFeatures();
        window.addEventListener('scroll', this.animateOnScroll.bind(this));
        window.addEventListener('scroll', this.animateFeatures.bind(this));
    }

    disconnect() {
        window.removeEventListener('scroll', this.animateOnScroll.bind(this));
        window.removeEventListener('scroll', this.animateFeatures.bind(this));
    }

    toggleBilling() {
        const isYearly = this.billingToggleTarget.checked;
        this.toggleLabelTargets.forEach(label => {
            label.classList.toggle('active');
        });

        const billingType = isYearly ? 'yearly' : 'monthly';
        const frame = document.getElementById('pricing-plans-grid');
        const grid = document.querySelector('.pricing-plans__grid');

        if (frame && grid) {
            grid.classList.add('loading')
            fetch(`/pricing/plans/${billingType}`, {
                headers: {
                    'Accept': 'text/html',
                    'Turbo-Frame': 'pricing-plans-grid'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.text();
                })
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newFrame = doc.getElementById('pricing-plans-grid');

                    if (newFrame) {
                        frame.innerHTML = newFrame.innerHTML;
                    }

                    grid.classList.remove('loading');
                })
                .catch(error => {
                    console.error('Error loading plans:', error);
                    grid.classList.remove('loading');
                });
        }
    }

    toggleFaq(event) {
        const item = event.currentTarget.closest('.pricing-faq__item');
        const isActive = item.classList.contains('active');
        this.faqItemTargets.forEach(faqItem => {
            faqItem.classList.remove('active');
            const faqIcon = faqItem.querySelector('.pricing-faq__icon i');
            faqIcon.classList.remove('fa-minus');
            faqIcon.classList.add('fa-plus');
        });

        if (!isActive) {
            item.classList.add('active');
            const faqIcon = item.querySelector('.pricing-faq__icon i');
            faqIcon.classList.remove('fa-plus');
            faqIcon.classList.add('fa-minus');
        }
    }

    animateOnScroll() {
        this.animateElementTargets.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;

            if (elementPosition < windowHeight * 0.85) {
                element.classList.add('animated');
            }
        });
    }

    scrollToPlans() {
        const plansSection = document.querySelector('.pricing-plans');
        if (plansSection) {
            plansSection.scrollIntoView({ behavior: 'smooth' });
        }
    }
    switchFeature(event) {
        const featureId = event.currentTarget.getAttribute('data-feature');
        this.featureNavItemTargets.forEach(item => {
            item.classList.remove('active');
        });
        this.featureDetailTargets.forEach(detail => {
            detail.classList.remove('active');
        });

        event.currentTarget.classList.add('active');
        const targetDetail = document.getElementById(featureId);
        if (targetDetail) {
            targetDetail.classList.add('active');
        }
    }

    animateFeatures() {
        if (!this.featureSectionTarget) return;

        const featureSectionPosition = this.featureSectionTarget.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;

        if (featureSectionPosition < windowHeight * 0.75) {
            this.featureSectionTarget.classList.add('animated');

            this.featureNavItemTargets.forEach((item, index) => {
                setTimeout(() => {
                    item.classList.add('animated');
                }, 100 * index);
            });

            const activeDetail = document.querySelector('.pricing-features__detail.active');
            if (activeDetail) {
                setTimeout(() => {
                    activeDetail.classList.add('animated');
                }, 300);
            }
            window.removeEventListener('scroll', this.animateFeatures.bind(this));
        }
    }
}
