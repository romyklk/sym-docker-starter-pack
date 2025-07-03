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

    disconnect() {
        this.destroyCharts()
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

        console.log('🔍 Données de croissance reçues:', growthData)

        if (!growthData || !growthData.budget || !growthData.donation) {
            console.warn('Données de croissance manquantes:', growthData)
            return
        }

        // Les données ont la structure : {budget: {labels: [], data: []}, donation: {labels: [], data: []}}
        const months = growthData.budget.labels || []
        const budgetData = growthData.budget.data || []
        const donationData = growthData.donation.data || []

        console.log('📅 Mois disponibles:', months)
        console.log('💰 Budget data:', budgetData)
        console.log('🎁 Donations data:', donationData)

        this.growthChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Budget',
                        data: budgetData,
                        borderColor: '#4c63d2',
                        backgroundColor: 'rgba(76, 99, 210, 0.1)',
                        tension: 0.4,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 2
                    },
                    {
                        label: 'Donations',
                        data: donationData,
                        borderColor: '#ff6b6b',
                        backgroundColor: 'rgba(255, 107, 107, 0.1)',
                        tension: 0.4,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                },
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
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: function (context) {
                                const totalLabels = context.chart.data.labels.length
                                const isLastMonth = context.index === (totalLabels - 1)
                                return isLastMonth ? '#4c63d2' : '#666'
                            },
                            font: function (context) {
                                const totalLabels = context.chart.data.labels.length
                                const isLastMonth = context.index === (totalLabels - 1)
                                return {
                                    weight: isLastMonth ? 'bold' : 'normal'
                                }
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            borderDash: [5, 5]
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

        console.log('🍩 Données analytics reçues:', analyticsData)

        if (!analyticsData) {
            console.warn('Données analytics manquantes')
            return
        }

        // Calcul du total pour les pourcentages
        const total = analyticsData.data.reduce((sum, value) => sum + value, 0)
        console.log('📊 Total analytics:', total)
        console.log('🏷️ Labels analytics:', analyticsData.labels)
        console.log('📈 Data analytics:', analyticsData.data)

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
                                const value = context.raw
                                const percentage = ((value / total) * 100).toFixed(1)
                                return `${label}: ${value} (${percentage}%)`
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
            this.growthChart = null
        }

        if (this.analyticsChart) {
            this.analyticsChart.destroy()
            this.analyticsChart = null
        }
    }

    /**
     * Change l'année et met à jour les graphiques
     */
    async changeYear(year) {
        if (!year || year === this.currentYearValue) {
            return
        }

        this.setLoadingState(true)

        try {
            // Récupération des données via AJAX
            const response = await fetch(`/dashboard/charts/year/${year}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`)
            }

            const result = await response.json()

            if (result.success && result.data) {
                console.log('📊 Nouvelles données reçues:', result.data)

                // Mise à jour des données
                this.growthDataValue = result.data.growthData
                this.analyticsDataValue = result.data.analyticsData
                this.currentYearValue = year

                console.log('🔄 Données mises à jour - Growth:', this.growthDataValue)
                console.log('🔄 Données mises à jour - Analytics:', this.analyticsDataValue)

                // Réinitialisation des graphiques avec les nouvelles données
                this.destroyCharts()
                this.initializeCharts()

                console.log(`Dashboard mis à jour pour l'année ${year}`)
            }
        } catch (error) {
            console.error('Erreur lors du changement d\'année:', error)
        } finally {
            this.setLoadingState(false)
        }
    }

    /**
     * Gère l'état de chargement
     */
    setLoadingState(loading) {
        if (this.hasYearSelectTarget) {
            this.yearSelectTarget.disabled = loading
            this.yearSelectTarget.style.opacity = loading ? '0.6' : '1'
        }
    }
}
