document.addEventListener('DOMContentLoaded', function () {
    /* LINK REGISTER */

    const copyButtons = document.querySelectorAll('.link__register-copy');
    const viewButtons = document.querySelectorAll('.link__register-action');
    const userModal = new bootstrap.Modal(document.getElementById('userModal'));
    const modalCloseButton = document.querySelector('#userModal .btn-close');


    const linkRegister = document.querySelector('.link__register');
    const translations = {
        success: linkRegister.dataset.copySuccess,
        error: linkRegister.dataset.copyError
    };

    const baseTooltipStyles = `
        position: absolute;
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        transform: translateY(-25px);
        opacity: 0;
        transition: opacity 0.3s ease;
    `;


    const createTooltip = (message, isError = false) => {
        const tooltip = document.createElement('span');
        tooltip.textContent = message;
        tooltip.style.cssText = `
            ${baseTooltipStyles}
            background: var(${isError ? '--danger' : '--success'});
        `;
        return tooltip;
    };

    copyButtons.forEach(button => {
        button.addEventListener('click', async (event) => {
            event.preventDefault();
            const linkText = button.previousElementSibling.textContent;

            try {

                await navigator.clipboard.writeText(linkText);
                button.style.color = 'var(--success)';
                button.style.transition = 'color 0.3s ease';
                button.style.position = 'relative';

                const tooltip = createTooltip(translations.success);
                button.appendChild(tooltip);

                requestAnimationFrame(() => {
                    tooltip.style.opacity = '1';
                });

                setTimeout(() => {
                    button.style.color = 'var(--gray-600)';
                    tooltip.style.opacity = '0';
                    setTimeout(() => tooltip.remove(), 300);
                }, 1000);

            } catch (error) {
                console.error('Erreur lors de la copie:', error);

                button.style.position = 'relative';
                const errorTooltip = createTooltip(translations.error, true);
                button.appendChild(errorTooltip);

                setTimeout(() => errorTooltip.remove(), 2000);
            }
        });
    });

    viewButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            userModal.show();
        });
    });

    if (modalCloseButton) {
        modalCloseButton.addEventListener('click', () => {
            userModal.hide();
        });
    }


 });