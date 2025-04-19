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

                let imageElement = this.element.querySelector('.group__management-image');

                if (!imageElement) {
                    const placeholder = this.element.querySelector('.group__management-image-placeholder');
                    if (placeholder) {
                        imageElement = placeholder.querySelector('.group__management-image');
                    }
                }

                if (imageElement) {
                    imageElement.src = data.imageUrl + '?t=' + new Date().getTime();
                } else {
                    const uploadButton = this.element.querySelector('.group__management-upload');
                    const fileInput = this.element.querySelector('input[type="file"]');

                    this.element.innerHTML = '';
                    const newImage = document.createElement('img');
                    newImage.src = data.imageUrl + '?t=' + new Date().getTime();
                    newImage.alt = "Group picture";
                    newImage.classList.add('group__management-image');
                    this.element.appendChild(newImage);
                    if (uploadButton) this.element.appendChild(uploadButton);
                    if (fileInput) this.element.appendChild(fileInput);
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
