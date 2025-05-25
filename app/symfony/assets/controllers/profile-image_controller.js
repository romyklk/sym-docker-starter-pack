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
                // Ajouter un timestamp pour éviter le cache du navigateur
                const newImageUrl = data.imageUrl + '?v=' + new Date().getTime();
                
                // Mettre à jour l'avatar dans le dashboard
                this.avatarTarget.src = newImageUrl;
                
                // Mettre à jour toutes les autres images de profil dans la page
                this.updateAllProfileImages(newImageUrl);
            }
        } catch (error) {
            console.error('Upload error:', error);
        }

        this.fileInputTarget.value = '';
    }
    
    /**
     * Met à jour toutes les images de profil de l'utilisateur dans la page
     */
    updateAllProfileImages(newImageUrl) {
        // Mettre à jour l'image dans le header
        const headerUserImage = document.querySelector('.user-image.rounded-circle');
        if (headerUserImage) {
            headerUserImage.src = newImageUrl;
        }
        
        // Mettre à jour toutes les autres images potentielles
        const allUserImages = document.querySelectorAll('img[alt="' + this.avatarTarget.alt + '"]');
        allUserImages.forEach(img => {
            if (img !== this.avatarTarget) { // Éviter de mettre à jour l'image déjà mise à jour
                img.src = newImageUrl;
            }
        });
    }
}
