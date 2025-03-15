import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['fileInput']

    triggerFileUpload(event) {
        this.fileInputTarget.click();
    }

    async handleFileUpload(event) {
        const file = event.target.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('pictureFile', file);

        try {
            const response = await fetch(this.element.dataset.uploadUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                const error = await response.json();
                throw new Error(error.error || 'Upload failed');
            }

            const data = await response.json();

            if (data.success) {
                const imageContainer = this.element.querySelector('.group__management-image-container');
                const imageElement = imageContainer.querySelector('.group__management-image');

                if (imageElement) {
                    imageElement.src = data.imageUrl;
                } else {
                    const newImage = document.createElement('img');
                    newImage.src = data.imageUrl;
                    newImage.alt = "Group picture";
                    newImage.classList.add('group__management-image');
                    imageContainer.innerHTML = '';
                    imageContainer.appendChild(newImage);
                }

                // Afficher un message de succès
                const event = new CustomEvent('notify', {
                    detail: { message: 'Image mise à jour avec succès', type: 'success' }
                });
                window.dispatchEvent(event);
            }
        } catch (error) {
            console.error('Upload error:', error);
            const event = new CustomEvent('notify', {
                detail: { message: error.message || 'Erreur lors de l\'upload', type: 'error' }
            });
            window.dispatchEvent(event);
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
