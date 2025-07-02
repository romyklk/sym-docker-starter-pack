import { Controller } from '@hotwired/stimulus';

// Stimulus controller pour le dashboard
export default class extends Controller {
    static targets = [
        'navItem',
        'backToTop',
        'mrrChart',
        'customersChart',
        'activeChart',
        'rankingChart',
        'analyticsChart',
        'growthChart'
    ];

    connect() {
        // Navigation
        this.initNav();
        // Back to top
        this.initBackToTop();
        // Charts
        this.initCharts();
    }

    // Navigation
    initNav() {
        if (!this.hasNavItemTarget) return;
        this.navItemTargets.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                this.navItemTargets.forEach(link => link.classList.remove('active'));
                item.classList.add('active');
                const section = item.getAttribute('data-section');
                window.location.hash = section;
            });
        });
        if (window.location.hash) {
            const activeSection = window.location.hash.substring(1);
            const activeLink = this.navItemTargets.find(link => link.getAttribute('data-section') === activeSection);
            if (activeLink) {
                this.navItemTargets.forEach(link => link.classList.remove('active'));
                activeLink.classList.add('active');
            }
        }
    }

    // Back to Top
    initBackToTop() {
        if (!this.hasBackToTopTarget) return;
        const btn = this.backToTopTarget;
        let scrolling = false;
        let lastScrollTop = 0;
        const toggleBtn = () => {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            if (scrollTop > lastScrollTop && scrollTop > 300) {
                if (!btn.classList.contains('pulse') && scrollTop > 1000) {
                    btn.classList.add('pulse');
                }
            } else {
                btn.classList.remove('pulse');
            }
            if (scrollTop > 400) {
                if (!btn.classList.contains('visible')) {
                    btn.classList.add('visible');
                    setTimeout(() => {
                        btn.style.transform = 'scale(1.2)';
                        setTimeout(() => { btn.style.transform = ''; }, 200);
                    }, 50);
                }
            } else {
                btn.classList.remove('visible', 'pulse');
            }
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        };
        btn.addEventListener('click', () => {
            if (scrolling) return;
            btn.style.transform = 'scale(0.9)';
            setTimeout(() => { btn.style.transform = ''; }, 150);
            scrolling = true;
            const startPosition = window.pageYOffset;
            const startTime = performance.now();
            function scrollAnimation(currentTime) {
                const timeElapsed = currentTime - startTime;
                const progress = Math.min(timeElapsed / 800, 1);
                const easeOutQuint = 1 - Math.pow(1 - progress, 5);
                const position = startPosition * (1 - easeOutQuint);
                window.scrollTo(0, position);
                if (progress < 1) {
                    requestAnimationFrame(scrollAnimation);
                } else {
                    scrolling = false;
                    btn.style.transform = 'scale(1.1)';
                    setTimeout(() => { btn.style.transform = ''; }, 200);
                }
            }
            requestAnimationFrame(scrollAnimation);
        });
        window.addEventListener('scroll', toggleBtn, { passive: true });
        toggleBtn();
    }

    // Charts
    initCharts() {
        if (typeof Chart === 'undefined') return;
        Chart.defaults.font.family = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif';
        Chart.defaults.color = '#555';
        Chart.defaults.plugins.tooltip.backgroundColor = '#000';
        Chart.defaults.plugins.tooltip.titleColor = '#fff';
        Chart.defaults.plugins.tooltip.bodyColor = '#fff';
        Chart.defaults.plugins.tooltip.padding = 10;
        Chart.defaults.plugins.tooltip.cornerRadius = 6;
        // Small line charts
        this.createSmallLineChart(this.mrrChartTarget, '#dc3545');
        this.createSmallLineChart(this.customersChartTarget, '#22c55e');
        this.createSmallLineChart(this.activeChartTarget, '#22c55e');
        this.createSmallLineChart(this.rankingChartTarget, '#22c55e');
        // Analytics Donut
        if (this.hasAnalyticsChartTarget) {
            const ctx = this.analyticsChartTarget.getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Sales', 'Distribute', 'Returns'],
                    datasets: [{
                        data: [45, 35, 20],
                        backgroundColor: ['#c4b5fd', '#fde68a', '#a7f3d0'],
                        borderWidth: 0,
                        hoverOffset: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((acc, data) => acc + data, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${percentage}% ($${(value / 100 * 82548).toFixed(2)})`;
                                }
                            }
                        }
                    }
                }
            });
        }
        // Growth Line Chart
        if (this.hasGrowthChartTarget) {
            const ctx = this.growthChartTarget.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 200);
            gradient.addColorStop(0, 'rgba(196, 181, 253, 0.5)');
            gradient.addColorStop(1, 'rgba(196, 181, 253, 0)');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
                    datasets: [{
                        data: [10000, 15000, 21000, 18000, 24000, 27000, 23000],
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
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: true,
                            mode: 'index',
                            intersect: false,
                            usePointStyle: true,
                            callbacks: {
                                title: function (context) { return context[0].label; },
                                label: function (context) { return new Intl.NumberFormat('en-US', { style: 'decimal' }).format(context.raw); },
                                labelPointStyle: function () { return { pointStyle: 'circle', rotation: 0 }; }
                            },
                            external: function (context) {
                                let tooltipEl = document.getElementById('chartjs-tooltip');
                                if (!tooltipEl) {
                                    tooltipEl = document.createElement('div');
                                    tooltipEl.id = 'chartjs-tooltip';
                                    tooltipEl.classList.add('entity__dashboard-tooltip');
                                    document.body.appendChild(tooltipEl);
                                }
                                const tooltipModel = context.tooltip;
                                if (tooltipModel.opacity === 0) {
                                    tooltipEl.style.opacity = 0;
                                    return;
                                }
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
                        x: { display: false },
                        y: {
                            display: true,
                            position: 'left',
                            grid: { color: 'rgba(200, 200, 200, 0.1)', drawBorder: false },
                            ticks: {
                                callback: function (value) {
                                    if (value === 0) return '0';
                                    if (value === 10000) return '10k';
                                    if (value === 20000) return '20k';
                                    if (value === 30000) return '30k';
                                    if (value === 40000) return '40k';
                                    if (value === 50000) return '50k';
                                    return '';
                                },
                                padding: 10
                            },
                            min: 0,
                            max: 50000,
                            beginAtZero: true
                        }
                    },
                    interaction: { intersect: false, mode: 'index' },
                    elements: { point: { hitRadius: 10 } },
                    animation: { duration: 2000 },
                    onHover: function (event, elements) {
                        if (elements && elements.length) {
                            const index = elements[0].index;
                            if (index === 2) {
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
                            const meta = chart.getDatasetMeta(0);
                            const mondayPoint = meta.data[2];
                            ctx.save();
                            ctx.beginPath();
                            ctx.arc(mondayPoint.x, mondayPoint.y, 6, 0, Math.PI * 2);
                            ctx.fillStyle = '#6366f1';
                            ctx.fill();
                            ctx.strokeStyle = '#fff';
                            ctx.lineWidth = 2;
                            ctx.stroke();
                            ctx.restore();
                            ctx.save();
                            ctx.fillStyle = '#000';
                            const tooltipWidth = 100;
                            const tooltipHeight = 60;
                            const tooltipX = mondayPoint.x - tooltipWidth / 2;
                            const tooltipY = mondayPoint.y - tooltipHeight - 10;
                            ctx.beginPath();
                            ctx.roundRect(tooltipX, tooltipY, tooltipWidth, tooltipHeight, 6);
                            ctx.fill();
                            ctx.fillStyle = '#fff';
                            ctx.textAlign = 'center';
                            ctx.font = '600 14px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto';
                            ctx.fillText('Monday', mondayPoint.x, tooltipY + 20);
                            ctx.font = '600 16px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto';
                            ctx.fillText('21,000', mondayPoint.x, tooltipY + 45);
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
        }
    }

    createSmallLineChart(canvas, color) {
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const data = Array.from({ length: 10 }, () => Math.floor(Math.random() * 50) + 50);
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: Array(10).fill(''),
                datasets: [{
                    data: data,
                    borderColor: color,
                    borderWidth: 2,
                    tension: 0.4,
                    pointRadius: 0,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: false }
                },
                scales: {
                    x: { display: false },
                    y: { display: false, min: 0 }
                },
                animation: { duration: 2000 }
            }
        });
    }
}
