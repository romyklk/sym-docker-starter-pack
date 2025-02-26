document.addEventListener('DOMContentLoaded', function () {
    const dropzone = document.querySelector('.dropzone-wrapper');
    const fileInput = document.querySelector('input[type="file"]');
    const previewWrapper = document.getElementById('preview-wrapper');
    const previewImage = document.getElementById('preview-image');
    const removeButton = document.getElementById('remove-image');

    if (dropzone && fileInput && previewWrapper && previewImage && removeButton) {
        // Drag and drop events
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

        // File selection handling
        fileInput.addEventListener('change', handleFileSelect);

        // Remove image button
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
});

