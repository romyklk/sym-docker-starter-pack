document.addEventListener('DOMContentLoaded', function () {
    function showFormError(errorElement, inputElement, message) {
        if (!errorElement || !inputElement) return;
        
        errorElement.textContent = message;
        errorElement.style.display = 'block';
        inputElement.classList.add('error');
        
        const formGroup = inputElement.closest('.worship-popover__participants-form-group');
        if (formGroup) {
            formGroup.classList.add('shake');
            setTimeout(() => {
                formGroup.classList.remove('shake');
            }, 600);
        }
    }
    
    function resetFormErrors(errorElement, inputElement) {
        if (!errorElement || !inputElement) return;
        
        errorElement.textContent = '';
        errorElement.style.display = 'none';
        inputElement.classList.remove('error');
    }
    
    const styleElement = document.createElement('style');
    styleElement.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        
        .shake {
            animation: shake 0.6s ease-in-out;
        }
    `;
    document.head.appendChild(styleElement);
    
    const toggles = document.querySelectorAll('.worship-popover__participants-toggle');
    toggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            if (this.checked) {
                const worshipId = this.id.split('-')[2];
                const inputId = `participantsCount-${worshipId}`;
                const inputElement = document.getElementById(inputId);
                
                if (inputElement) {
                    setTimeout(() => {
                        inputElement.focus();
                    }, 300);
                }
            }
        });
    });
    
    const submitButtons = document.querySelectorAll('.worship-popover__participants-submit');
    
    submitButtons.forEach(button => {
        button.addEventListener('click', function() {
            const worshipId = this.getAttribute('data-worship-id');
            const inputId = `participantsCount-${worshipId}`;
            const errorId = `participantsError-${worshipId}`;
            const toggleId = `participants-toggle-${worshipId}`;
            
            const inputElement = document.getElementById(inputId);
            const errorElement = document.getElementById(errorId);
            const toggleElement = document.getElementById(toggleId);
            
            if (!inputElement) return;
            
            const participants = inputElement.value;
            
            if (participants === '' || parseInt(participants) < 1) {
                showFormError(errorElement, inputElement, 'Minimum 1');
                return;
            }
            
            const originalButtonContent = this.innerHTML;
            this.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
            this.disabled = true;
            
            fetch(`/middle/worship/${worshipId}/update-participants`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    participants: parseInt(participants)
                })
            })
            .then(response => response.json())
            .then(data => {
                window.location.href = data.redirect;
            })
            .catch(error => {
                this.innerHTML = originalButtonContent;
                this.disabled = false;
                showFormError(errorElement, inputElement, 'Erreur');
                console.error('Erreur lors de la mise à jour des participants:', error);
            });
        });
    });
    
    const inputFields = document.querySelectorAll('.worship-popover__participants-input');
    
    inputFields.forEach(input => {
        const worshipId = input.id.split('-')[1];
        const errorId = `participantsError-${worshipId}`;
        const errorElement = document.getElementById(errorId);
        
        input.addEventListener('input', function() {
            resetFormErrors(errorElement, this);
        });
        
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const submitButton = this.closest('.worship-popover__participants-form-group')
                    .querySelector('.worship-popover__participants-submit');
                if (submitButton) {
                    submitButton.click();
                }
            }
        });
        
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const worshipId = this.id.split('-')[1];
                const toggleId = `participants-toggle-${worshipId}`;
                const toggleElement = document.getElementById(toggleId);
                
                if (toggleElement) {
                    toggleElement.checked = false;
                }
            }
        });
    });
});