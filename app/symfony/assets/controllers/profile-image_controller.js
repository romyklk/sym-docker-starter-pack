import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['fileInput', 'avatar']

    connect() {
        console.log('ProfileImage controller connected');
    }

    triggerFileUpload(event) {
        this.fileInputTarget.click();
    }

    async handleFileUpload(event) {
        const file = event.target.files[0];
        if (!file) return;
        if (!file.type.match('image.*')) {
            console.error('Le fichier sélectionné n\'est pas une image');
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

            const data = await response.json();

            if (data.success && this.hasAvatarTarget) {
                this.avatarTarget.src = data.imageUrl + '?v=' + new Date().getTime();
            }
        } catch (error) {
            console.error('Upload error:', error);
        }
        this.fileInputTarget.value = '';
    }
}
