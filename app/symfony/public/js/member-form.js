document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[name="add_member"]');
    if (!form) return;

    // Éléments du formulaire
    const fileInput = form.querySelector('input[type="file"]');
    const previewWrapper = document.getElementById('preview-wrapper');
    const previewImage = document.getElementById('preview-image');
    const removeButton = document.getElementById('remove-image');
    const dropzone = form.querySelector('.dropzone-wrapper');

    // Gestion du drag & drop
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        dropzone.classList.add('border', 'border-primary');
    }

    function unhighlight(e) {
        dropzone.classList.remove('border', 'border-primary');
    }

    // Gestion du drop
    dropzone.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;

        if (files.length > 0) {
            fileInput.files = files;
            previewFile(files[0]);
        }
    }

    // Prévisualisation de l'image
    fileInput.addEventListener('change', function(e) {
        if (this.files.length > 0) {
            previewFile(this.files[0]);
        }
    });

    function previewFile(file) {
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewWrapper.classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        }
    }

    // Suppression de l'image
    removeButton.addEventListener('click', function() {
        fileInput.value = '';
        previewImage.src = '#';
        previewWrapper.classList.add('d-none');
    });

    // Soumission du formulaire
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.innerHTML;
        
        // Désactiver le bouton et montrer le chargement
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Enregistrement...';

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur réseau');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                window.location.href = data.redirect;
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        });
    });
});
