import { Controller } from '@hotwired/stimulus';

/**
 * Contrôleur pour gérer le stockage local des onglets actifs
 */
export default class extends Controller {
    static values = {
        key: String
    }

    connect() {
        const savedTab = localStorage.getItem(this.keyValue);
        if (savedTab) {
            const tabExists = this.element.querySelector(`.component__tab-link[data-tab="${savedTab}"]`);
            if (tabExists) {
                tabExists.click();
            }
        }

        this.element.addEventListener('tab:switched', this.saveActiveTab.bind(this));
    }

    saveActiveTab(event) {
        const tabId = event.detail.tabId;
        localStorage.setItem(this.keyValue, tabId);
    }

    disconnect() {
        this.element.removeEventListener('tab:switched', this.saveActiveTab.bind(this));
    }
}