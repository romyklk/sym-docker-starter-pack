import { Controller } from "@hotwired/stimulus"
import { Chart, registerables } from 'chart.js'

Chart.register(...registerables)

/**
 * Contrôleur Stimulus épuré pour les graphiques du dashboard avec sélection d'année
 */
export default class extends Controller {
    static targets = ["growthChart", "analyticsChart", "yearSelect"]
    static values = {
        growthData: Object,
        analyticsData: Object,
        availableYears: Array,
        currentYear: Number
    }

    connect() {
        this.initializeCharts()
        this.setupYearSelect()
    }

    /**
     * Configure le select d'année
     */
    setupYearSelect() {
        if (this.hasYearSelectTarget) {
            this.yearSelectTarget.addEventListener('change', (event) => {
                const selectedYear = parseInt(event.target.value)
                if (selectedYear && selectedYear !== this.currentYearValue) {
                    this.changeYear(selectedYear)
                }
            })
        }
    }

    disconnect() {
        this.destroyCharts()
    }

    /**
     * Initialise tous les graphiques
     */
    initializeCharts() {
        if (this.hasGrowthChartTarget) {
            this.initializeGrowthChart()
        }

        if (this.hasAnalyticsChartTarget) {
            this.initializeAnalyticsChart()
        }
    }

    /**
     * Initialise le graphique de croissance - Version épurée Chart.js
     */
    initializeGrowthChart() {
        const ctx = this.growthChartTarget.getContext('2d')
        const growthData = this.growthDataValue

        if (!growthData || !growthData.budget || !growthData.donation) {
            console.warn('Données de croissance manquantes')
            return
        }

        // Configuration épurée selon la doc Chart.js
        this.growthChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: growthData.budget.labels, // Utiliser les labels du serveur (Jan à Jul)
                datasets: [{
                    label: 'Budget',
                    data: growthData.budget.data,
                    borderColor: '#9e6de0',
                    backgroundColor: 'rgba(158, 109, 224, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Donations',
                    data: growthData.donation.data,
                    borderColor: '#fec400',
                    backgroundColor: 'rgba(254, 196, 0, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return value.toLocaleString() + ' €'
                            }
                        }
                    },
                    x: {
                        ticks: {
                            color: function (context) {
                                // Le dernier mois est toujours le mois actuel, le mettre en évidence
                                const totalLabels = context.chart.data.labels.length
                                const isLastMonth = context.index === (totalLabels - 1)
                                return isLastMonth ? '#9e6de0' : '#666'
                            },
                            font: function (context) {
                                const totalLabels = context.chart.data.labels.length
                                const isLastMonth = context.index === (totalLabels - 1)
                                return {
                                    weight: isLastMonth ? 'bold' : 'normal'
                                }
                            }
                        }
                    }
                }
            }
        })
    }

    /**
     * Initialise le graphique des analytics (donut)
     */
    initializeAnalyticsChart() {
        const ctx = this.analyticsChartTarget.getContext('2d')
        const analyticsData = this.analyticsDataValue

        if (!analyticsData) {
            console.warn('Données analytics manquantes')
            return
        }

        // Calcul du total pour les pourcentages
        const total = analyticsData.data.reduce((sum, value) => sum + value, 0)

        this.analyticsChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: analyticsData.labels,
                datasets: [{
                    data: analyticsData.data,
                    backgroundColor: ['#9e6de0', '#fec400'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const label = context.label || ''
                                const value = context.parsed
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0

                                // Format du montant avec espaces comme séparateurs de milliers
                                const formattedValue = new Intl.NumberFormat('fr-FR', {
                                    style: 'currency',
                                    currency: 'EUR',
                                    minimumFractionDigits: 0,
                                    maximumFractionDigits: 0
                                }).format(value)

                                return `${label}: ${formattedValue} (${percentage}%)`
                            }
                        }
                    }
                }
            }
        })
    }

    /**
     * Détruit tous les graphiques
     */
    destroyCharts() {
        if (this.growthChart) {
            this.growthChart.destroy()
        }
        if (this.analyticsChart) {
            this.analyticsChart.destroy()
        }
    }

    /**
     * Gère le changement d'année
     */
    async changeYear(event) {
        event.preventDefault()

        const year = parseInt(event.target.dataset.year)
        if (!year || year === this.currentYearValue) {
            return
        }

        try {
            // Indication visuelle de chargement
            this.setLoadingState(true)

            // Récupération des données via AJAX
            const response = await fetch(`/dashboard/charts/year/${year}`)
            const result = await response.json()

            if (result.success && result.data) {
                // Mise à jour des données
                this.growthDataValue = result.data.growthData
                this.analyticsDataValue = result.data.analyticsData
                this.currentYearValue = year

                // Mise à jour de l'affichage de l'année sélectionnée
                this.selectedYearTarget.textContent = year

                // Mise à jour de l'état actif dans le dropdown
                this.updateActiveYear(year)

                // Réinitialisation des graphiques avec les nouvelles données
                this.destroyCharts()
                this.initializeCharts()
            }
        } catch (error) {
            console.error('Erreur lors du changement d\'année:', error)
        } finally {
            this.setLoadingState(false)
        }
    }

    /**
     * Met à jour l'état actif dans le dropdown
     */
    updateActiveYear(selectedYear) {
        const dropdownItems = this.yearDropdownTarget.querySelectorAll('.dropdown-item')
        dropdownItems.forEach(item => {
            const year = parseInt(item.dataset.year)
            if (year === selectedYear) {
                item.classList.add('active')
            } else {
                item.classList.remove('active')
            }
        })
    }

    /**
     * Gère l'état de chargement
     */
    setLoadingState(loading) {
        if (this.hasYearButtonTarget) {
            if (loading) {
                this.yearButtonTarget.disabled = true
                this.yearButtonTarget.style.opacity = '0.6'
            } else {
                this.yearButtonTarget.disabled = false
                this.yearButtonTarget.style.opacity = '1'
            }
        }
    }
}
