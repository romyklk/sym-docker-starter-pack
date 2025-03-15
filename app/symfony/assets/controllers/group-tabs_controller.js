import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['tab', 'panel']

    connect() {
        this.showTab(0);
        this.addClickEffect();
    }

    addClickEffect() {
        this.tabTargets.forEach(tab => {
            tab.addEventListener('click', function (e) {
                let ripple = document.createElement('div');
                ripple.classList.add('ripple');
                this.appendChild(ripple);

                let rect = this.getBoundingClientRect();
                ripple.style.left = `${e.clientX - rect.left}px`;
                ripple.style.top = `${e.clientY - rect.top}px`;

                setTimeout(() => ripple.remove(), 600);
            });
        });
    }

    switchTab(event) {
        event.preventDefault();
        const clickedTab = event.currentTarget;
        const tabIndex = this.tabTargets.indexOf(clickedTab);
        this.showTab(tabIndex);
    }

    showTab(index) {
        this.tabTargets.forEach((tab, i) => {
            tab.classList.toggle('active', i === index);
        });
        this.panelTargets.forEach((panel, i) => {
            panel.classList.toggle('active', i === index);
        });
    }
}
