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
            }
        })
            .then(response => response.text())
            .then(html => {
                // Create a temporary element to parse the response
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                // Check if there are any flash messages in the response
                const flashMessages = doc.querySelectorAll('.alert');
                if (flashMessages.length > 0) {
                    // If there are flash messages, it means the form submission was successful
                    // Redirect to the list page
                    window.location.href = '/middle/member/list';
                } else {
                    // If no flash messages, replace the form with the new one (containing validation errors)
                    this.element.innerHTML = doc.querySelector('form').innerHTML;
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
