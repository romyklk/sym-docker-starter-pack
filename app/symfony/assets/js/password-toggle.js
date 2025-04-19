document.addEventListener('DOMContentLoaded', function() {
  
    const loginPasswordToggle = document.querySelector('.login__password-toggle');
    if (loginPasswordToggle) {
        const loginPasswordInput = document.querySelector('.login__form-control[type="password"]');
        handlePasswordToggle(loginPasswordToggle, loginPasswordInput);
    }
    
    const registerPasswordToggles = document.querySelectorAll('.register__password-toggle');
    if (registerPasswordToggles.length > 0) {
        const registerPasswordInputs = document.querySelectorAll('.register__form-control[type="password"]');
        registerPasswordToggles.forEach((toggle, index) => {
            handlePasswordToggle(toggle, registerPasswordInputs[index]);
        });
    }
});

function handlePasswordToggle(toggleButton, passwordInput) {
    if (!toggleButton || !passwordInput) return;

    toggleButton.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type');
        const newType = type === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', newType);

        const icon = this.querySelector('i');
        icon.classList.remove('bi-eye', 'bi-eye-slash');
        icon.classList.add(newType === 'password' ? 'bi-eye' : 'bi-eye-slash');
    });
}
