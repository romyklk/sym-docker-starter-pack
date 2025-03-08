import { Controller } from '@hotwired/stimulus';
import { useDispatch } from 'stimulus-use';



export default class extends Controller {
    static targets = ['input', 'preview', 'previewWrapper', 'removeButton']

    connect() {
        useDispatch(this);
    }

    handleSubmit(event) {
        // Prevent default form submission
        event.preventDefault();

        // Get form data
        const formData = new FormData(this.element);

        // Submit form using fetch
        fetch(this.element.action, {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'text/html,application/xhtml+xml'
            },
            redirect: 'follow'
        })
            .then(response => {
                // If response redirected, get the URL from meta tag or use default
                if (response.redirected) {
                    const redirectMeta = document.querySelector('meta[name="redirect-url"]');
                    window.location.href = redirectMeta ? redirectMeta.getAttribute('content') : '/middle/member/list';
                    return;
                }
                return response.text();
            })
            .then(html => {
                if (!html) return; // Skip if we already redirected
                
                // Create a temporary element to parse the response
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                // Check for validation errors
                const newForm = doc.querySelector('form');
                if (newForm) {
                    this.element.innerHTML = newForm.innerHTML;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }

    previewImage(event) {
        const file = event.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                this.previewTarget.src = e.target.result;
                this.previewWrapperTarget.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    }

    removeImage() {
        this.inputTarget.value = '';
        this.previewWrapperTarget.classList.add('d-none');
        this.previewTarget.src = '#';
    }

    // Handle drag and drop
    dragover(event) {
        event.preventDefault();
        this.element.classList.add('dragover');
    }

    dragleave(event) {
        event.preventDefault();
        this.element.classList.remove('dragover');
    }

    drop(event) {
        event.preventDefault();
        this.element.classList.remove('dragover');

        const files = event.dataTransfer.files;
        if (files.length > 0) {
            this.inputTarget.files = files;
            this.previewImage({ target: { files: files } });
        }
    }
}
