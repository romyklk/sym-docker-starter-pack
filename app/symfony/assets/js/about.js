/**
 * About Page Interactive Components
 * Version complète pour la timeline horizontale
 */

(function () {
    'use strict';

    class AboutPage {
        constructor() {
            this.currentSlide = 0;
            this.totalSlides = 4;
            this.autoSlideInterval = null;
            this.isAutoSliding = true;
            this.init();
        }

        init() {
            // Attendre que le DOM soit chargé
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => {
                    this.setupAll();
                });
            } else {
                this.setupAll();
            }
        }

        setupAll() {
            this.setupTimelineAnimations();
            this.setupMissionAnimations();
            this.setupValuesAnimations();
            this.setupChart();
            this.setupHeroAnimations();
        }

        setupTimelineAnimations() {
            // Git Timeline Animation
            const gitCommits = document.querySelectorAll('.git-commit');

            if (gitCommits.length > 0) {
                const observerOptions = {
                    threshold: 0.2,
                    rootMargin: '0px 0px -50px 0px'
                };

                const gitObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry, index) => {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                entry.target.classList.add('animate-in');

                                // Animate code lines
                                const codeLines = entry.target.querySelectorAll('.git-code-line');
                                codeLines.forEach((line, lineIndex) => {
                                    setTimeout(() => {
                                        line.style.animationPlayState = 'running';
                                    }, lineIndex * 300);
                                });
                            }, index * 200);
                        }
                    });
                }, observerOptions);

                gitCommits.forEach(commit => {
                    gitObserver.observe(commit);
                });
            }
        }

        setupMissionAnimations() {
            const missionFeatures = document.querySelectorAll('.about-mission__feature');

            if (missionFeatures.length > 0) {
                const observerOptions = {
                    threshold: 0.3,
                    rootMargin: '0px 0px -100px 0px'
                };

                const missionObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry, index) => {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                entry.target.classList.add('animate-in');
                            }, index * 150);
                        }
                    });
                }, observerOptions);

                missionFeatures.forEach(feature => {
                    missionObserver.observe(feature);
                });
            }
        }

        setupValuesAnimations() {
            const valueCards = document.querySelectorAll('.about-values__card');

            if (valueCards.length > 0) {
                const observerOptions = {
                    threshold: 0.3,
                    rootMargin: '0px 0px -50px 0px'
                };

                const valuesObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry, index) => {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                entry.target.classList.add('animate-in');
                            }, index * 100);
                        }
                    });
                }, observerOptions);

                valueCards.forEach(card => {
                    valuesObserver.observe(card);
                });
            }
        }

        setupChart() {
            const chartCanvas = document.getElementById('membersChart');
            if (!chartCanvas || typeof Chart === 'undefined') return;

            const ctx = chartCanvas.getContext('2d');

            // Données de démonstration
            const data = {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Nouveaux membres',
                    data: [12, 19, 8, 15, 22, 18],
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            };

            const config = {
                type: 'line',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            display: true,
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 10
                                },
                                color: '#64748b'
                            }
                        },
                        y: {
                            display: false,
                            grid: {
                                display: false
                            }
                        }
                    },
                    elements: {
                        point: {
                            radius: 3,
                            hoverRadius: 5
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            };

            new Chart(ctx, config);
        }

        setupHeroAnimations() {
            // Animation des métriques au défilement
            const metrics = document.querySelectorAll('.about-hero__metric-number');

            if (metrics.length > 0) {
                const observerOptions = {
                    threshold: 0.5
                };

                const metricsObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            this.animateCounter(entry.target);
                        }
                    });
                }, observerOptions);

                metrics.forEach(metric => {
                    metricsObserver.observe(metric);
                });
            }

            // Animation des charts period selector
            const periodItems = document.querySelectorAll('.period-item');
            periodItems.forEach(item => {
                item.addEventListener('click', (e) => {
                    // Retirer active de tous
                    periodItems.forEach(p => p.classList.remove('active'));
                    // Ajouter active au cliqué
                    e.target.classList.add('active');
                });
            });
        }

        animateCounter(element) {
            const target = element.textContent;
            const isPercentage = target.includes('%');
            const isNumberWithUnit = target.includes('+') || target.includes('K');

            let numericValue;
            let suffix = '';

            if (isPercentage) {
                numericValue = parseFloat(target.replace('%', ''));
                suffix = '%';
            } else if (target.includes('K+')) {
                numericValue = parseFloat(target.replace('K+', ''));
                suffix = 'K+';
            } else if (target.includes('+')) {
                numericValue = parseFloat(target.replace('+', ''));
                suffix = '+';
            } else {
                numericValue = parseFloat(target);
            }

            if (isNaN(numericValue)) return;

            const duration = 2000;
            const steps = 60;
            const stepValue = numericValue / steps;
            const stepDuration = duration / steps;

            let currentValue = 0;
            let step = 0;

            const timer = setInterval(() => {
                step++;
                currentValue += stepValue;

                if (step >= steps) {
                    currentValue = numericValue;
                    clearInterval(timer);
                }

                if (suffix === 'K+') {
                    element.textContent = Math.floor(currentValue) + 'K+';
                } else if (isPercentage) {
                    element.textContent = currentValue.toFixed(1) + '%';
                } else {
                    element.textContent = Math.floor(currentValue) + suffix;
                }
            }, stepDuration);
        }
    }

    // Initialiser la classe
    new AboutPage();

})();
