import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['tab', 'content']
    static values = {
        activeTab: { type: String, default: 'dashboard' }
    }

    connect() {
        const savedTab = localStorage.getItem('budgetActiveTab') || this.activeTabValue;
        this.activateTab(savedTab);
    }

    switch(event) {
        event.preventDefault();
        const tabId = event.currentTarget.dataset.tab;
        this.activateTab(tabId);
        this.animateCards();

        localStorage.setItem('budgetActiveTab', tabId);
        this.activeTabValue = tabId;
    }

    activateTab(tabId) {
        const tabExists = this.tabTargets.some(tab => tab.dataset.tab === tabId);
        if (!tabExists) {
            tabId = this.activeTabValue;
        }

        this.tabTargets.forEach(tab => {
            if (tab.dataset.tab === tabId) {
                tab.classList.add('active');
            } else {
                tab.classList.remove('active');
            }
        });

        this.contentTargets.forEach(content => {
            if (content.id === tabId) {
                content.classList.add('active');
                content.style.display = 'block';
            } else {
                content.classList.remove('active');
                content.style.display = 'none';
            }
        });
    }

    animateCards() {
        setTimeout(() => {
            const cards = document.querySelectorAll('.budget-card');
            cards.forEach((card, index) => {
                card.style.animation = 'none';
                card.offsetHeight;
                card.style.animation = `fadeIn 0.5s ease-out ${index * 0.1}s`;
            });
        }, 100);
    }
}
