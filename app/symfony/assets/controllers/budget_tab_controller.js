import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['tab', 'content']

    connect() {
        this.activateTab('dashboard');
    }

    switch(event) {
        event.preventDefault();
        const tabId = event.currentTarget.dataset.tab;
        this.activateTab(tabId);
        this.animateCards();
    }

    activateTab(tabId) {
        this.tabTargets.forEach(tab => {
            tab.classList.remove('active');
        });

        this.contentTargets.forEach(content => {
            content.classList.remove('active');
            content.style.display = 'none';
        });

        const selectedTab = this.tabTargets.find(tab => tab.dataset.tab === tabId);
        const selectedContent = this.contentTargets.find(content => content.id === tabId);

        if (selectedTab) {
            selectedTab.classList.add('active');
        }

        if (selectedContent) {
            selectedContent.classList.add('active');
            selectedContent.style.display = 'block';
        }
    }

    animateCards() {
        const cards = document.querySelectorAll('.budget-card');
        cards.forEach((card, index) => {
            card.style.animation = 'none';
            card.offsetHeight;
            card.style.animation = `fadeIn 0.5s ease-out ${index * 0.1}s`;
        });
    }
}
