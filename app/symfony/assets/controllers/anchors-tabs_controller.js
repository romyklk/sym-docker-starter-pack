import { Controller } from '@hotwired/stimulus';

/**
 * Contrôleur Stimulus pour gérer les onglets avec navigation par ancres
 * 
 * @author ManageChurch
 */
export default class extends Controller {
    static values = {
        storageKey: String,
        contentContainer: { type: String, default: 'tab-content' }
    }

    connect() {
        this.tabLinks = this.element.querySelectorAll('[data-tab]');
        const defaultContentEl = document.getElementById('default-content');
        if (defaultContentEl) {
            this.defaultContent = defaultContentEl.innerHTML;
        }

        this.contentContainer = document.getElementById(this.contentContainerValue);
        if (!this.contentContainer) {
            console.warn(`Content container with id "${this.contentContainerValue}" not found`);
        }

        this.initTabs();

        window.addEventListener('hashchange', this.handleHashChange.bind(this));
    }

    disconnect() {
        window.removeEventListener('hashchange', this.handleHashChange.bind(this));
    }

    initTabs() {

        let activeTab = window.location.hash.slice(1);

        if (!activeTab) {
            activeTab = localStorage.getItem(this.storageKeyValue);

            if (!activeTab && this.tabLinks.length > 0) {
                activeTab = this.tabLinks[0].getAttribute('data-tab');
            }
        }

        if (activeTab) {
            console.log('Active tab:', activeTab);
            this.activateTab(activeTab);
        }
    }

    handleHashChange() {
        const hash = window.location.hash.slice(1);
        if (hash) {
            console.log('Hash changed to:', hash);
            this.activateTab(hash);
        }
    }

    switchTab(event) {
        event.preventDefault();

        const tab = event.currentTarget.getAttribute('data-tab');
        history.pushState(null, null, `#${tab}`);

        localStorage.setItem(this.storageKeyValue, tab);

        this.activateTab(tab);
    }

    activateTab(tabId) {

        if (!this.contentContainer) {
            console.error('Content container not found');
            return;
        }

        this.tabLinks.forEach(link => {
            if (link.getAttribute('data-tab') === tabId) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });

        const activeLink = Array.from(this.tabLinks).find(link => link.getAttribute('data-tab') === tabId);
        if (!activeLink) {
            return;
        }

        const url = activeLink.hasAttribute('data-anchors-tabs-url')
            ? activeLink.getAttribute('data-anchors-tabs-url')
            : null;


        if (tabId === 'profile' && this.defaultContent) {
            this.contentContainer.innerHTML = this.defaultContent;
            this.initDashboardFunctionality();
            return;
        }

        if (url) {
            this.contentContainer.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Chargement...</span></div></div>';

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Erreur HTTP! Statut: ${response.status}`);
                    }
                    return response.text();
                })
                .then(html => {
                    this.contentContainer.innerHTML = html;

                    this.element.dispatchEvent(new CustomEvent('content-loaded', {
                        bubbles: true,
                        detail: { tabId }
                    }));
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    this.contentContainer.innerHTML = `<div class="alert alert-danger m-4">Une erreur est survenue lors du chargement du contenu. Veuillez réessayer.</div>`;
                });
        }
    }

    initDashboardFunctionality() {
        const addTaskBtn = document.getElementById('add-task');
        const todoCheckboxes = document.querySelectorAll('.dashboard__todo-checkbox');

        if (addTaskBtn) {
            addTaskBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const todoInput = document.getElementById('todo-input');
                if (todoInput) {
                    todoInput.classList.toggle('d-none');
                    if (!todoInput.classList.contains('d-none')) {
                        const input = todoInput.querySelector('input');
                        if (input) input.focus();
                    }
                }
            });
        }

        if (todoCheckboxes) {
            todoCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('click', function () {
                    const todoItem = this.closest('.dashboard__todo-item');
                    if (todoItem) {
                        todoItem.classList.toggle('finished');
                        const icon = this.querySelector('i');
                        if (icon) {
                            icon.className = todoItem.classList.contains('finished')
                                ? 'fa-solid fa-circle-check'
                                : 'fa-regular fa-circle';
                        }

                        const badge = todoItem.querySelector('.dashboard__todo-badge');
                        if (badge) {
                            if (todoItem.classList.contains('finished')) {
                                badge.className = 'dashboard__todo-badge badge badge-success';
                                badge.textContent = 'Terminé';
                            } else {
                                badge.className = 'dashboard__todo-badge badge badge-primary';
                                badge.textContent = 'À faire';
                            }
                        }
                    }
                });
            });
        }
    }
}