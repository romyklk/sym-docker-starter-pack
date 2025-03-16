import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['membersList']
    static values = {
        copySuccess: String,
        copyError: String
    }

    connect() {
        this.modal = new bootstrap.Modal(document.getElementById('userModal'));
    }

    async copy(event) {
        event.preventDefault();
        const button = event.currentTarget;
        const linkText = button.previousElementSibling.textContent;

        try {
            await navigator.clipboard.writeText(linkText);
            this.showTooltip(button, this.copySuccessValue, false);
        } catch (error) {
            this.showTooltip(button, this.copyErrorValue, true);
        }
    }

    async view(event) {
        event.preventDefault();
        const button = event.currentTarget;
        const token = button.dataset.token;

        this.modal.show();
        this.membersListTarget.innerHTML = this.getLoadingTemplate();

        try {
            const response = await fetch(`/user/${token}/members`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const data = await response.json();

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
        this.modal.hide();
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
