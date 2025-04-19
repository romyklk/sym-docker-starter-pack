document.addEventListener('DOMContentLoaded', function () {

    const navItems = document.querySelectorAll('.entity__dashboard-nav-item a');

    navItems.forEach(item => {
        item.addEventListener('click', function (e) {
            e.preventDefault();

            navItems.forEach(link => {
                link.classList.remove('active');
            });

            this.classList.add('active');

            const section = this.getAttribute('data-section');
            console.log('Active section:', section);
            window.location.hash = section;
        });
    });

    // Back to Top Button - Fonctionnalité améliorée
    const backToTopButton = document.getElementById('backToTop');
    let scrolling = false;
    let lastScrollTop = 0;

    // Montrer/cacher le bouton avec animations améliorées
    function toggleBackToTopButton() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        // Détection de direction du scroll
        if (scrollTop > lastScrollTop && scrollTop > 300) {
            // Descente rapide - ajouter l'effet de pulse
            if (!backToTopButton.classList.contains('pulse') && scrollTop > 1000) {
                backToTopButton.classList.add('pulse');
            }
        } else {
            // Remontée - enlever le pulse
            backToTopButton.classList.remove('pulse');
        }

        // Affichage/masquage avec seuil
        if (scrollTop > 400) {
            if (!backToTopButton.classList.contains('visible')) {
                backToTopButton.classList.add('visible');

                // Animation d'entrée
                setTimeout(() => {
                    backToTopButton.style.transform = 'scale(1.2)';
                    setTimeout(() => {
                        backToTopButton.style.transform = '';
                    }, 200);
                }, 50);
            }
        } else {
            backToTopButton.classList.remove('visible', 'pulse');
        }

        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    }

    // Scroll fluide avec animation avancée
    backToTopButton.addEventListener('click', function () {
        if (scrolling) return;

        // Effet visuel au clic
        this.style.transform = 'scale(0.9)';
        setTimeout(() => {
            this.style.transform = '';
        }, 150);

        // Animation complète du scroll
        scrolling = true;

        // Obtenir la position de défilement actuelle
        const startPosition = window.pageYOffset;
        const startTime = performance.now();

        function scrollAnimation(currentTime) {
            const timeElapsed = currentTime - startTime;
            const progress = Math.min(timeElapsed / 800, 1); // 800ms de durée

            // Fonction d'easing pour un scroll naturel
            const easeOutQuint = 1 - Math.pow(1 - progress, 5);

            // Calculer la nouvelle position
            const position = startPosition * (1 - easeOutQuint);

            window.scrollTo(0, position);

            if (progress < 1) {
                requestAnimationFrame(scrollAnimation);
            } else {
                scrolling = false;
                // Animation finale en haut
                backToTopButton.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    backToTopButton.style.transform = '';
                }, 200);
            }
        }

        requestAnimationFrame(scrollAnimation);
    });

    // Détecter les événements de scroll pour le bouton
    window.addEventListener('scroll', toggleBackToTopButton, { passive: true });

    // Initialisation de l'état du bouton
    toggleBackToTopButton();

    if (window.location.hash) {
        const activeSection = window.location.hash.substring(1);
        const activeLink = document.querySelector(`.entity__dashboard-nav-item a[data-section="${activeSection}"]`);
        if (activeLink) {
            navItems.forEach(link => {
                link.classList.remove('active');
            });
            activeLink.classList.add('active');
        }
    }
    
    
    
    
    // Common chart options for exemple
    Chart.defaults.font.family = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif';
    Chart.defaults.color = '#555';
    Chart.defaults.plugins.tooltip.backgroundColor = '#000';
    Chart.defaults.plugins.tooltip.titleColor = '#fff';
    Chart.defaults.plugins.tooltip.bodyColor = '#fff';
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.cornerRadius = 6;

    // Small line charts for stat cards
    function createSmallLineChart(canvasId, color) {
        const ctx = document.getElementById(canvasId).getContext('2d');

        // Generate random data
        const data = Array.from({
            length: 10
        }, () => Math.floor(Math.random() * 50) + 50);

        return new Chart(ctx, {
            type: 'line',
            data: {
                labels: Array(10).fill(''),
                datasets: [
                    {
                        data: data,
                        borderColor: color,
                        borderWidth: 2,
                        tension: 0.4,
                        pointRadius: 0,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: false
                    }
                },
                scales: {
                    x: {
                        display: false
                    },
                    y: {
                        display: false,
                        min: 0
                    }
                },
                animation: {
                    duration: 2000
                }
            }
        });
    }

    // Create small line charts for each stat card
    createSmallLineChart('mrrChart', '#dc3545');
    createSmallLineChart('customersChart', '#22c55e');
    createSmallLineChart('activeChart', '#22c55e');
    createSmallLineChart('rankingChart', '#22c55e');

    // Analytics Donut Chart
    const analyticsCtx = document.getElementById('analyticsChart').getContext('2d');
    const analyticsChart = new Chart(analyticsCtx, {
        type: 'doughnut',
        data: {
            labels: [
                'Sales', 'Distribute', 'Returns'
            ],
            datasets: [
                {
                    data: [
                        45, 35, 20
                    ],
                    backgroundColor: [
                        '#c4b5fd', // Purple
                        '#fde68a', // Yellow
                        '#a7f3d0' // Green
                    ],
                    borderWidth: 0,
                    hoverOffset: 5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((acc, data) => acc + data, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${percentage}% ($${(value / 100 * 82548).toFixed(2)
                                })`;
                        }
                    }
                }
            }
        }
    });

    // Growth Line Chart
    const growthCtx = document.getElementById('growthChart').getContext('2d');

    // Create gradient
    const gradient = growthCtx.createLinearGradient(0, 0, 0, 200);
    gradient.addColorStop(0, 'rgba(196, 181, 253, 0.5)');
    gradient.addColorStop(1, 'rgba(196, 181, 253, 0)');

    const growthChart = new Chart(growthCtx, {
        type: 'line',
        data: {
            labels: [
                'Sat',
                'Sun',
                'Mon',
                'Tue',
                'Wed',
                'Thu',
                'Fri'
            ],
            datasets: [
                {
                    data: [
                        10000,
                        15000,
                        21000,
                        18000,
                        24000,
                        27000,
                        23000
                    ],
                    borderColor: '#c4b5fd',
                    backgroundColor: gradient,
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#c4b5fd',
                    pointHoverBackgroundColor: '#6366f1',
                    pointBorderWidth: 2,
                    pointHoverBorderWidth: 2,
                    pointBorderColor: '#fff',
                    pointHoverBorderColor: '#fff'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: true,
                    mode: 'index',
                    intersect: false,
                    usePointStyle: true,
                    callbacks: {
                        title: function (context) {
                            return context[0].label;
                        },
                        label: function (context) {
                            return new Intl.NumberFormat('en-US', { style: 'decimal' }).format(context.raw);
                        },
                        labelPointStyle: function () {
                            return { pointStyle: 'circle', rotation: 0 };
                        }
                    },
                    external: function (context) { // Tooltip Element
                        let tooltipEl = document.getElementById('chartjs-tooltip');

                        // Create element on first render
                        if (!tooltipEl) {
                            tooltipEl = document.createElement('div');
                            tooltipEl.id = 'chartjs-tooltip';
                            tooltipEl.classList.add('entity__dashboard-tooltip');
                            document.body.appendChild(tooltipEl);
                        }

                        // Hide if no tooltip
                        const tooltipModel = context.tooltip;
                        if (tooltipModel.opacity === 0) {
                            tooltipEl.style.opacity = 0;
                            return;
                        }

                        // Set Text
                        if (tooltipModel.body) {
                            const titleLines = tooltipModel.title || [];
                            const bodyLines = tooltipModel.body.map(b => b.lines);

                            let innerHtml = '';

                            titleLines.forEach(function (title) {
                                innerHtml += '<div class="entity__dashboard-tooltip-day">' + title + '</div>';
                            });

                            bodyLines.forEach(function (body, i) {
                                innerHtml += '<div class="entity__dashboard-tooltip-value">' + body + '</div>';
                            });

                            tooltipEl.innerHTML = innerHtml;
                        }

                        // Position tooltip and make it visible
                        const position = context.chart.canvas.getBoundingClientRect();
                        tooltipEl.style.opacity = 1;
                        tooltipEl.style.position = 'absolute';
                        tooltipEl.style.left = position.left + window.pageXOffset + tooltipModel.caretX - tooltipEl.offsetWidth / 2 + 'px';
                        tooltipEl.style.top = position.top + window.pageYOffset + tooltipModel.caretY - tooltipEl.offsetHeight - 15 + 'px';
                        tooltipEl.style.pointerEvents = 'none';
                    }
                }
            },
            scales: {
                x: {
                    display: false
                },
                y: {
                    display: true,
                    position: 'left',
                    grid: {
                        color: 'rgba(200, 200, 200, 0.1)',
                        drawBorder: false
                    },
                    ticks: {
                        callback: function (value) {
                            if (value === 0)
                                return '0';

                            if (value === 10000)
                                return '10k';

                            if (value === 20000)
                                return '20k';

                            if (value === 30000)
                                return '30k';

                            if (value === 40000)
                                return '40k';

                            if (value === 50000)
                                return '50k';

                            return '';
                        },
                        padding: 10
                    },
                    min: 0,
                    max: 50000,
                    beginAtZero: true
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            },
            elements: {
                point: {
                    hitRadius: 10
                }
            },
            animation: {
                duration: 2000
            },
            onHover: function (event, elements) {
                if (elements && elements.length) {
                    const index = elements[0].index;
                    if (index === 2) {
                        // Monday (3rd element, index 2)
                        // Create tooltip for Monday
                        const tooltipEl = document.createElement('div');
                        tooltipEl.classList.add('entity__dashboard-tooltip');
                        tooltipEl.style.position = 'absolute';
                        tooltipEl.style.backgroundColor = '#000';
                        tooltipEl.style.color = '#fff';
                        tooltipEl.style.padding = '10px';
                        tooltipEl.style.borderRadius = '6px';
                        tooltipEl.style.pointerEvents = 'none';
                        tooltipEl.innerHTML = '<div class="entity__dashboard-tooltip-day">Monday</div><div class="entity__dashboard-tooltip-value">21,000</div>';
                    }
                }
            }
        },
        plugins: [
            {
                id: 'mondayPoint',
                afterDraw: function (chart) {
                    const ctx = chart.ctx;
                    const xAxis = chart.scales.x;
                    const yAxis = chart.scales.y;
                    const meta = chart.getDatasetMeta(0);
                    const mondayPoint = meta.data[2];
                    // Monday is the 3rd point (index 2)

                    // Draw special point for Monday
                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(mondayPoint.x, mondayPoint.y, 6, 0, Math.PI * 2);
                    ctx.fillStyle = '#6366f1';
                    ctx.fill();
                    ctx.strokeStyle = '#fff';
                    ctx.lineWidth = 2;
                    ctx.stroke();
                    ctx.restore();

                    // Draw tooltip box for Monday
                    ctx.save();
                    ctx.fillStyle = '#000';
                    const tooltipWidth = 100;
                    const tooltipHeight = 60;
                    const tooltipX = mondayPoint.x - tooltipWidth / 2;
                    const tooltipY = mondayPoint.y - tooltipHeight - 10;

                    // Draw tooltip rectangle
                    ctx.beginPath();
                    ctx.roundRect(tooltipX, tooltipY, tooltipWidth, tooltipHeight, 6);
                    ctx.fill();

                    // Draw tooltip text
                    ctx.fillStyle = '#fff';
                    ctx.textAlign = 'center';
                    ctx.font = '600 14px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto';
                    ctx.fillText('Monday', mondayPoint.x, tooltipY + 20);
                    ctx.font = '600 16px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto';
                    ctx.fillText('21,000', mondayPoint.x, tooltipY + 45);

                    // Draw tooltip pointer
                    ctx.beginPath();
                    ctx.moveTo(mondayPoint.x, tooltipY + tooltipHeight);
                    ctx.lineTo(mondayPoint.x - 10, tooltipY + tooltipHeight);
                    ctx.lineTo(mondayPoint.x, tooltipY + tooltipHeight + 10);
                    ctx.lineTo(mondayPoint.x + 10, tooltipY + tooltipHeight);
                    ctx.closePath();
                    ctx.fill();
                    ctx.restore();
                }
            }
        ]
    });
});