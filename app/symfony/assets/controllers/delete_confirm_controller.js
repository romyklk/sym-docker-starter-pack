import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    
    static targets = ["modal", "confirmBtn"];
    static values = {
        urlTemplate: String
    };
    connect() {
        const modal = document.getElementById('deleteConfirmModal');
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                this.close(event);
            }
        });
    }

    open(event) {
        event.preventDefault();
        event.stopPropagation();

        const memberId = event.currentTarget.dataset.memberId;
        const deleteUrl = this.urlTemplateValue.replace("MEMBER_ID", memberId);

        const confirmBtn = document.querySelector('[data-delete-confirm-target="confirmBtn"]');
        if (confirmBtn) {
            confirmBtn.href = deleteUrl;
        }

        const modal = document.getElementById('deleteConfirmModal');
        modal.style.display = 'block';
        modal.classList.add('show');
        document.body.classList.add('modal-open');

        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        document.body.appendChild(backdrop);
    }

    close(event) {
        event.preventDefault();

        const modal = document.getElementById('deleteConfirmModal');
        modal.style.display = 'none';
        modal.classList.remove('show');
        document.body.classList.remove('modal-open');

        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.remove();
        }
    }
}