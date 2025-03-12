import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['fileInput'];

    triggerFileUpload() {
        this.fileInputTarget.click();
    }

    async handleFileUpload(event) {
        const file = event.target.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('pictureFile', file);

        try {
            const response = await fetch(`/middle/group-member/update-picture/${this.groupId}`, {
                method: 'POST',
                body: formData
            });

            if (response.ok) {
                window.location.reload();
            }
        } catch (error) {
            console.error('Erreur lors de l\'upload:', error);
        }
    }

    edit() {
        window.location.href = `/middle/group-member/edit/${this.groupId}`;
    }

    confirmDelete() {
        if (confirm('Êtes-vous sûr de vouloir supprimer ce groupe ?')) {
            window.location.href = `/middle/group-member/delete/${this.groupId}`;
        }
    }

    get groupId() {
        return this.element.dataset.groupId;
    }
}
