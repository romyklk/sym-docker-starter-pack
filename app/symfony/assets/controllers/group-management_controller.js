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
            }
        } catch (error) {
            console.error('Upload error:', error);
        }
    }

    edit() {
        window.location.href = `/middle/group-member/edit/${this.groupId}`;
    }

    get groupId() {
        return this.element.dataset.groupId;
    }
}
