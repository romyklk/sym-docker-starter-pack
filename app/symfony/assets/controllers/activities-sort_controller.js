import { Controller } from '@hotwired/stimulus';

/**
 * Contrôleur Stimulus pour le tri des rendez-vous d'activités
 */
export default class extends Controller {
    static targets = ['sortButton', 'tableBody', 'tableRow'];

    static values = {
        currentSortColumn: { type: String, default: 'name' },
        currentSortDirection: { type: String, default: 'asc' }
    };    connect() {
        this.initializeSortButtons();
        
        setTimeout(() => {
            this.animateRowsOnLoad();
        }, 100);
    }

    disconnect() {
        // Nettoyer les événements si nécessaire
    }


    initializeSortButtons() {
        this.sortButtonTargets.forEach(button => {
        });
    }

    /**
     * @param {Event} event -
     */
    sort(event) {
        event.preventDefault();

        const button = event.currentTarget;
        const sortBy = button.getAttribute('data-sort');
        const direction = button.getAttribute('data-direction');

        this.sortButtonTargets.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        this.currentSortColumnValue = sortBy;
        this.currentSortDirectionValue = direction;
        this.sortTableByDirection(sortBy, direction);
    }

    /**

     * @param {string} sortBy 
     * @param {string} direction 
     */
    sortTableByDirection(sortBy, direction) {
        if (this.tableRowTargets.length === 0) {
            return;
        }

        if (!this.hasTableBodyTarget) {
            return;
        }

        const rowsArray = Array.from(this.tableRowTargets);
        rowsArray.sort((a, b) => {
            let aValue, bValue;

            switch (sortBy) {
                case 'name':
                    aValue = a.getAttribute('data-name') || '';
                    bValue = b.getAttribute('data-name') || '';
                    break;
                case 'slots':
                    aValue = parseInt(a.getAttribute('data-slots')) || 0;
                    bValue = parseInt(b.getAttribute('data-slots')) || 0;
                    break;
                case 'date':
                    aValue = a.getAttribute('data-date') || '9999-12-31';
                    bValue = b.getAttribute('data-date') || '9999-12-31';
                    break;
                default:
                    return 0;
            }
            if (typeof aValue === 'string') {
                return direction === 'asc'
                    ? aValue.localeCompare(bValue, 'fr', { sensitivity: 'base' })
                    : bValue.localeCompare(aValue, 'fr', { sensitivity: 'base' });
            } else {
                return direction === 'asc'
                    ? aValue - bValue
                    : bValue - aValue;
            }
        });

        rowsArray.forEach(row => {
            row.style.transform = 'translateX(-10px)';
            row.style.opacity = '0.7';
        });

        setTimeout(() => {
            rowsArray.forEach(row => {
                this.tableBodyTarget.appendChild(row);
            });

            this.animateRowsAfterSort(rowsArray);
        }, 150);
    }

    animateRowsOnLoad() {
        this.tableRowTargets.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateY(20px)';

            setTimeout(() => {
                row.style.transition = 'all 0.3s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateY(0)';
            }, index * 100);
        });
    }

    /**
     * @param {Array} rowsArray 
     */
    animateRowsAfterSort(rowsArray) {
        rowsArray.forEach((row, index) => {
            setTimeout(() => {
                row.style.transition = 'all 0.3s ease';
                row.style.transform = 'translateX(0)';
                row.style.opacity = '1';
            }, index * 50);
        });
    }

    /**
     * @param {HTMLElement} row 
     * @param {string} column 
     * @returns {string|number} 
     */
    getSortValue(row, column) {
        switch (column) {
            case 'name':
                return row.getAttribute('data-name') || '';
            case 'slots':
                return parseInt(row.getAttribute('data-slots')) || 0;
            case 'date':
                return row.getAttribute('data-date') || '9999-12-31';
            default:
                return '';
        }
    }
}
