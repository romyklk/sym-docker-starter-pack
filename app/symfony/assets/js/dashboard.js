document.addEventListener('DOMContentLoaded', function () {

/* Toggle status 
    const statusToggles = document.querySelectorAll('.switch input');
    statusToggles.forEach(toggle => {
        toggle.addEventListener('change', async function () {
            const memberId = this.dataset.memberId;
            const isEnabled = this.checked;

            try {
                const response = await fetch(`/api/v1/users/toggle-status/${memberId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error('Erreur lors de la mise à jour du statut');
                }
                window.location.reload();
            } catch (error) {
                this.checked = !isEnabled;
            }
        });
    });

*/




    const fileInput = document.querySelector('input[type="file"]');
    const previewWrapper = document.getElementById('preview-wrapper');
    const newImagePreview = document.getElementById('new-image-preview');
    const previewImage = document.getElementById('preview-image');
    const removeButton = document.getElementById('remove-image');


    const fileUploadTranslations = {
        invalidFileType: document.documentElement.dataset.invalidFileType || 'Invalid file type',
        uploadFailed: document.documentElement.dataset.uploadFailed || 'Upload failed'
    };

    function showError(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-danger alert-dismissible fade show mt-2';
        errorDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        previewWrapper.insertAdjacentElement('beforebegin', errorDiv);


        setTimeout(() => {
            errorDiv.remove();
        }, 5000);
    }

    if (fileInput) {
        fileInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                if (!file.type.startsWith('image/')) {
                    fileInput.value = '';
                    showError(fileUploadTranslations.invalidFileType);
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImage.src = e.target.result;
                    newImagePreview.style.display = 'block';
                };
                reader.onerror = function () {
                    showError(fileUploadTranslations.uploadFailed);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (removeButton) {
        removeButton.addEventListener('click', function () {
            fileInput.value = '';
            newImagePreview.style.display = 'none';
            previewImage.src = '';
        });
    }






});

