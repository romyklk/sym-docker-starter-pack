import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['fileInput', 'avatar']

    connect() {
    }

    triggerFileUpload(event) {
        event.preventDefault();
        this.fileInputTarget.click();
    }

    async handleFileUpload(event) {
        const file = event.target.files[0];
        if (!file) return;

        if (!file.type.match('image.*')) {
            this.fileInputTarget.value = '';
            return;
        }

        const formData = new FormData();
        formData.append('pictureFile', file);

        try {
            const response = await fetch(this.element.dataset.uploadUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error(`Erreur HTTP: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                this.avatarTarget.src = data.imageUrl + '?v=' + new Date().getTime();
            }
        } catch (error) {
            console.error('Upload error:', error);
        }

        this.fileInputTarget.value = '';
    }
}
