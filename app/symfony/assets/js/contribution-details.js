/**
 * Contribution Details - Interaction Management
 * Gestion des interactions pour la page de détails des contributions
 */

document.addEventListener('DOMContentLoaded', function () {
    initContributionDetails();
});

function initContributionDetails() {
    // Initialize transaction form toggle
    initTransactionFormToggle();

    // Initialize form enhancements
    initFormEnhancements();

    // Initialize table interactions
    initTableInteractions();
}

/**
 * Gestion du toggle pour le formulaire de transaction
 */
function initTransactionFormToggle() {
    const toggleButton = document.querySelector('.contribution-details__transaction-toggle');
    const formContainer = document.querySelector('.contribution-details__transaction-form');
    const chevronIcon = document.querySelector('.contribution-details__chevron');

    if (!toggleButton || !formContainer) return;

    // État initial fermé
    let isOpen = false;

    toggleButton.addEventListener('click', function () {
        isOpen = !isOpen;

        // Animation du formulaire
        if (isOpen) {
            formContainer.classList.add('contribution-details__transaction-form--visible');
            toggleButton.classList.add('contribution-details__transaction-toggle--active');
            chevronIcon.classList.add('contribution-details__chevron--rotated');

            // Focus sur le premier champ
            setTimeout(() => {
                const firstInput = formContainer.querySelector('.contribution-details__form-control');
                if (firstInput) firstInput.focus();
            }, 400);
        } else {
            formContainer.classList.remove('contribution-details__transaction-form--visible');
            toggleButton.classList.remove('contribution-details__transaction-toggle--active');
            chevronIcon.classList.remove('contribution-details__chevron--rotated');
        }

        // Mise à jour de l'icône
        const toggleIcon = toggleButton.querySelector('.contribution-details__toggle-icon');
        if (toggleIcon) {
            toggleIcon.textContent = isOpen ? '−' : '+';
        }

        // Accessibility
        toggleButton.setAttribute('aria-expanded', isOpen);
        formContainer.setAttribute('aria-hidden', !isOpen);
    });

    // Keyboard navigation
    toggleButton.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            toggleButton.click();
        }
    });
}

/**
 * Améliorations du formulaire
 */
function initFormEnhancements() {
    const formControls = document.querySelectorAll('.contribution-details__form-control');

    formControls.forEach(control => {
        // Animation des labels flottants
        control.addEventListener('focus', function () {
            this.parentElement.classList.add('contribution-details__form-group--focused');
        });

        control.addEventListener('blur', function () {
            this.parentElement.classList.remove('contribution-details__form-group--focused');

            if (this.value.trim() !== '') {
                this.parentElement.classList.add('contribution-details__form-group--filled');
            } else {
                this.parentElement.classList.remove('contribution-details__form-group--filled');
            }
        });

        // État initial pour les champs pré-remplis
        if (control.value.trim() !== '') {
            control.parentElement.classList.add('contribution-details__form-group--filled');
        }
    });

    // Validation en temps réel
    const amountField = document.querySelector('input[name*="amount"]');
    if (amountField) {
        amountField.addEventListener('input', function () {
            const value = parseFloat(this.value);
            if (isNaN(value) || value <= 0) {
                this.classList.add('contribution-details__form-control--invalid');
            } else {
                this.classList.remove('contribution-details__form-control--invalid');
            }
        });
    }
}

/**
 * Interactions du tableau
 */
function initTableInteractions() {
    const tableRows = document.querySelectorAll('.contribution-details__table-row');

    tableRows.forEach(row => {
        // Animation au survol
        row.addEventListener('mouseenter', function () {
            this.style.transform = 'scale(1.002)';
        });

        row.addEventListener('mouseleave', function () {
            this.style.transform = 'scale(1)';
        });
    });

    // Confirmation pour la suppression
    const deleteButtons = document.querySelectorAll('.contribution-details__btn--danger');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const transactionName = this.closest('tr')?.querySelector('.contribution-details__table-cell--name')?.textContent || 'cette transaction';

            showConfirmationModal(
                'Confirmer la suppression',
                `Êtes-vous sûr de vouloir supprimer "${transactionName}" ? Cette action est irréversible.`,
                () => {
                    // Animation de chargement
                    button.classList.add('contribution-details__btn--loading');
                    button.disabled = true;

                    // Redirection après animation
                    setTimeout(() => {
                        window.location.href = this.href;
                    }, 500);
                }
            );
        });
    });
}

/**
 * Modal de confirmation personnalisée
 */
function showConfirmationModal(title, message, onConfirm) {
    // Création du modal
    const modal = document.createElement('div');
    modal.className = 'contribution-details__modal-overlay';
    modal.innerHTML = `
        <div class="contribution-details__modal">
            <div class="contribution-details__modal-header">
                <h3 class="contribution-details__modal-title">${title}</h3>
            </div>
            <div class="contribution-details__modal-body">
                <p class="contribution-details__modal-message">${message}</p>
            </div>
            <div class="contribution-details__modal-actions">
                <button class="contribution-details__btn contribution-details__btn--cancel" type="button">
                    <i class="fas fa-times"></i>
                    Annuler
                </button>
                <button class="contribution-details__btn contribution-details__btn--danger contribution-details__btn--confirm" type="button">
                    <i class="fas fa-trash"></i>
                    Supprimer
                </button>
            </div>
        </div>
    `;

    // Styles du modal
    const modalStyles = `
        .contribution-details__modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.75);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            backdrop-filter: blur(4px);
            animation: fadeIn 0.3s ease;
        }
        
        .contribution-details__modal {
            background: var(--cd-white);
            border-radius: var(--cd-radius-lg);
            box-shadow: var(--cd-shadow-xl);
            max-width: 500px;
            width: 90%;
            animation: scaleIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .contribution-details__modal-header {
            padding: 2rem 2rem 1rem;
            border-bottom: 1px solid var(--cd-gray-200);
        }
        
        .contribution-details__modal-title {
            margin: 0;
            color: var(--cd-gray-900);
            font-size: 1.25rem;
            font-weight: 700;
        }
        
        .contribution-details__modal-body {
            padding: 1.5rem 2rem;
        }
        
        .contribution-details__modal-message {
            margin: 0;
            color: var(--cd-gray-700);
            line-height: 1.6;
        }
        
        .contribution-details__modal-actions {
            padding: 1rem 2rem 2rem;
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }
        
        .contribution-details__btn--cancel {
            background: var(--cd-gray-200);
            color: var(--cd-gray-700);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes scaleIn {
            from { 
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to { 
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
    `;

    // Injection des styles
    const styleSheet = document.createElement('style');
    styleSheet.textContent = modalStyles;
    document.head.appendChild(styleSheet);

    // Ajout au DOM
    document.body.appendChild(modal);
    document.body.style.overflow = 'hidden';

    // Event listeners
    const cancelBtn = modal.querySelector('.contribution-details__btn--cancel');
    const confirmBtn = modal.querySelector('.contribution-details__btn--confirm');

    function closeModal() {
        modal.style.animation = 'fadeOut 0.2s ease';
        setTimeout(() => {
            document.body.removeChild(modal);
            document.head.removeChild(styleSheet);
            document.body.style.overflow = '';
        }, 200);
    }

    cancelBtn.addEventListener('click', closeModal);

    confirmBtn.addEventListener('click', () => {
        closeModal();
        onConfirm();
    });

    // Fermeture au clic sur l'overlay
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    // Fermeture avec Escape
    document.addEventListener('keydown', function escHandler(e) {
        if (e.key === 'Escape') {
            closeModal();
            document.removeEventListener('keydown', escHandler);
        }
    });

    // Focus sur le bouton annuler
    setTimeout(() => cancelBtn.focus(), 100);
}

// Utilitaires
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
