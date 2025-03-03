document.addEventListener('DOMContentLoaded', function () {

    /* Dropzone */
    const dropzone = document.querySelector('.dropzone-wrapper');
    const fileInput = document.querySelector('input[type="file"]');
    const previewWrapper = document.getElementById('preview-wrapper');
    const previewImage = document.getElementById('preview-image');
    const removeButton = document.getElementById('remove-image');

    if (dropzone && fileInput && previewWrapper && previewImage && removeButton) {
        dropzone.addEventListener('dragover', function (e) {
            e.preventDefault();
            dropzone.style.borderColor = '#007bff';
            dropzone.style.background = '#fff';
        });

        dropzone.addEventListener('dragleave', function (e) {
            e.preventDefault();
            dropzone.style.borderColor = '#ccc';
            dropzone.style.background = '#f8f9fa';
        });

        fileInput.addEventListener('change', handleFileSelect);

        removeButton.addEventListener('click', function () {
            fileInput.value = '';
            previewWrapper.classList.add('d-none');
            previewImage.src = '#';
        });

        function handleFileSelect(e) {
            const file = e.target.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImage.src = e.target.result;
                    previewWrapper.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        }
    }



/* Toggle status */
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


});

