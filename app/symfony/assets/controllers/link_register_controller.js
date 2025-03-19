import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['membersList', 'tableContainer']
    static values = {
        copySuccess: String,
        copyError: String
    }

    connect() {
        this.modal = new bootstrap.Modal(document.getElementById('userModal'));
        this.initializeKeyboardNavigation();
    }

    initializeKeyboardNavigation() {
        if (this.hasTableContainerTarget) {
            const container = this.tableContainerTarget;

            container.addEventListener('keydown', (e) => {
                const rowHeight = 40;
                const pageSize = container.clientHeight;

                switch (e.key) {
                    case 'ArrowDown':
                        e.preventDefault();
                        container.scrollBy({ top: rowHeight, behavior: 'smooth' });
                        break;
                    case 'ArrowUp':
                        e.preventDefault();
                        container.scrollBy({ top: -rowHeight, behavior: 'smooth' });
                        break;
                    case 'PageDown':
                        e.preventDefault();
                        container.scrollBy({ top: pageSize, behavior: 'smooth' });
                        break;
                    case 'PageUp':
                        e.preventDefault();
                        container.scrollBy({ top: -pageSize, behavior: 'smooth' });
                        break;
                    case 'Home':
                        e.preventDefault();
                        container.scrollTo({ top: 0, behavior: 'smooth' });
                        break;
                    case 'End':
                        e.preventDefault();
                        container.scrollTo({ top: container.scrollHeight, behavior: 'smooth' });
                        break;
                }
            });
        }
    }

    async copy(event) {
        event.preventDefault();
        const target = event.currentTarget;
        const linkText = target.previousElementSibling.textContent;

        try {
            await navigator.clipboard.writeText(linkText.trim());
            target.style.color = 'var(--success)';
            this.showTooltip(target, this.copySuccessValue, false);
        } catch (error) {
            target.style.color = 'var(--danger)';
            this.showTooltip(target, this.copyErrorValue, true);
        }
    }

    async view(event) {
        event.preventDefault();
        const token = event.currentTarget.dataset.token;

        this.modal.show();
        this.membersListTarget.innerHTML = this.getLoadingTemplate();

        try {
            const response = await fetch(`/user/${token}/members`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();
            const data = typeof result === 'string' ? JSON.parse(result) : result;

            if (data.success) {
                this.membersListTarget.innerHTML = data.members.map(member => this.getMemberRowTemplate(member)).join('') || this.getEmptyTemplate();
            } else {
                this.membersListTarget.innerHTML = this.getErrorTemplate(data.message);
            }
        } catch (error) {
            console.error('Failed to fetch members:', error);
            this.membersListTarget.innerHTML = this.getErrorTemplate('Une erreur est survenue lors de la récupération des membres');
        }
    }

    closeModal() {
        if (this.modal) {
            this.modal.hide();
        }
    }

    showTooltip(button, message, isError = false) {
        const tooltip = document.createElement('span');
        tooltip.textContent = message;
        tooltip.style.cssText = this.getTooltipStyles(isError);

        button.style.position = 'relative';
        button.appendChild(tooltip);

        requestAnimationFrame(() => tooltip.style.opacity = '1');

        setTimeout(() => {
            button.style.color = 'var(--purple)';
            tooltip.style.opacity = '0';
            setTimeout(() => tooltip.remove(), 300);
        }, 1000);
    }

    getTooltipStyles(isError) {
        return `
            position: absolute;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            transform: translateY(-25px);
            opacity: 0;
            transition: opacity 0.3s ease;
            background: var(${isError ? '--danger' : '--success'});
        `;
    }

    getLoadingTemplate() {
        return `
            <tr>
                <td colspan="2" class="text-center py-4 text-muted">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden"></span>
                        </div>
                    </div>
                </td>
            </tr>
        `;
    }

    getEmptyTemplate() {
        return `
            <tr>
                <td colspan="2" class="text-center py-4 text-muted">
                    Aucun membre trouvé
                </td>
            </tr>
        `;
    }

    getErrorTemplate(message) {
        return `
            <tr>
                <td colspan="2" class="text-center py-4 text-danger">
                    ${message}
                </td>
            </tr>
        `;
    }

    getMemberRowTemplate(member) {
        return `
            <tr>
                <td class="py-3 px-4">${member.firstName}</td>
                <td class="py-3 px-4">${member.lastName}</td>
            </tr>
        `;
    }
}