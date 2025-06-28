import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    static targets = ["metric", "feature", "valueCard", "gitCommit", "periodItem"]
    static values = {
        currentSlide: Number,
        totalSlides: Number,
        autoSliding: Boolean
    }

    connect() {
        this.currentSlideValue = 0
        this.totalSlidesValue = 4
        this.autoSlidingValue = true
        this.autoSlideInterval = null

        this.setupAll()
    }

    disconnect() {
        if (this.autoSlideInterval) {
            clearInterval(this.autoSlideInterval)
        }
    }

    setupAll() {
        this.setupTimelineAnimations()
        this.setupMissionAnimations()
        this.setupValuesAnimations()
        this.setupHeroAnimations()
    }

    setupTimelineAnimations() {
        if (this.hasGitCommitTarget) {
            const observerOptions = {
                threshold: 0.2,
                rootMargin: '0px 0px -50px 0px'
            }

            const gitObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add('animate-in')

                            // Animate code lines
                            const codeLines = entry.target.querySelectorAll('.git-code-line')
                            codeLines.forEach((line, lineIndex) => {
                                setTimeout(() => {
                                    line.style.animationPlayState = 'running'
                                }, lineIndex * 300)
                            })
                        }, index * 200)
                    }
                })
            }, observerOptions)

            this.gitCommitTargets.forEach(commit => {
                gitObserver.observe(commit)
            })
        }
    }

    setupMissionAnimations() {
        if (this.hasFeatureTarget) {
            const observerOptions = {
                threshold: 0.3,
                rootMargin: '0px 0px -100px 0px'
            }

            const missionObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add('animate-in')
                        }, index * 150)
                    }
                })
            }, observerOptions)

            this.featureTargets.forEach(feature => {
                missionObserver.observe(feature)
            })
        }
    }

    setupValuesAnimations() {
        if (this.hasValueCardTarget) {
            const observerOptions = {
                threshold: 0.3,
                rootMargin: '0px 0px -50px 0px'
            }

            const valuesObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add('animate-in')
                        }, index * 100)
                    }
                })
            }, observerOptions)

            this.valueCardTargets.forEach(card => {
                valuesObserver.observe(card)
            })
        }
    }

    setupHeroAnimations() {
        // Animation des métriques au défilement
        if (this.hasMetricTarget) {
            const observerOptions = {
                threshold: 0.5
            }

            const metricsObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        this.animateCounter(entry.target)
                    }
                })
            }, observerOptions)

            this.metricTargets.forEach(metric => {
                metricsObserver.observe(metric)
            })
        }
    }

    // Action pour les period items
    selectPeriod(event) {
        // Retirer active de tous
        this.periodItemTargets.forEach(item => item.classList.remove('active'))
        // Ajouter active au cliqué
        event.currentTarget.classList.add('active')
    }

    animateCounter(element) {
        const target = element.textContent
        const isPercentage = target.includes('%')
        const isNumberWithUnit = target.includes('+') || target.includes('K')

        let numericValue
        let suffix = ''

        if (isPercentage) {
            numericValue = parseFloat(target.replace('%', ''))
            suffix = '%'
        } else if (target.includes('K+')) {
            numericValue = parseFloat(target.replace('K+', ''))
            suffix = 'K+'
        } else if (target.includes('+')) {
            numericValue = parseFloat(target.replace('+', ''))
            suffix = '+'
        } else {
            numericValue = parseFloat(target)
        }

        if (isNaN(numericValue)) return

        const duration = 2000
        const steps = 60
        const stepValue = numericValue / steps
        const stepDuration = duration / steps

        let currentValue = 0
        let step = 0

        const timer = setInterval(() => {
            step++
            currentValue += stepValue

            if (step >= steps) {
                currentValue = numericValue
                clearInterval(timer)
            }

            if (suffix === 'K+') {
                element.textContent = Math.floor(currentValue) + 'K+'
            } else if (isPercentage) {
                element.textContent = currentValue.toFixed(1) + '%'
            } else {
                element.textContent = Math.floor(currentValue) + suffix
            }
        }, stepDuration)
    }
}
