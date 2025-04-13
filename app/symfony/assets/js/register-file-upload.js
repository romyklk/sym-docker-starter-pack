 document.addEventListener('DOMContentLoaded', function() {
    const fileInputs = document.querySelectorAll('.file-input-hidden');
    
    fileInputs.forEach(fileInput => {
        const fileNameElement = fileInput.closest('.register__form-group-file').querySelector('.file-name');
        const fileRemoveButton = fileInput.closest('.register__form-group-file').querySelector('.file-remove');
        const maxSize = parseInt(fileInput.dataset.maxSize);

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (file) {
                if (file.size > maxSize) {
                    alert('Le fichier est trop volumineux. La taille maximale autorisée est 5MB.');
                    fileInput.value = '';
                    fileNameElement.textContent = '';
                    fileRemoveButton.style.display = 'none';
                    return;
                }

                fileNameElement.textContent = file.name;
                fileRemoveButton.style.display = 'inline-block';
            } else {
                fileNameElement.textContent = '';
                fileRemoveButton.style.display = 'none';
            }
        });

        fileInput.closest('.register__form-group-file').addEventListener('click', function() {
            fileInput.click();
        });

        fileRemoveButton.addEventListener('click', function() {
            fileInput.value = '';
            fileNameElement.textContent = '';
            fileRemoveButton.style.display = 'none';
        });
    });
});
