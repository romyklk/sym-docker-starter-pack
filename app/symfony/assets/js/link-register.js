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

    const membersList = document.getElementById('membersList');

    const createMemberRow = (member) => {
        const row = document.createElement('tr');
        row.className = 'transition-all hover:bg-gray-50';
        
        const fields = [
            member.firstName,
            member.lastName,
        ];

        fields.forEach(field => {
            const td = document.createElement('td');
            td.className = 'py-3 px-4';
            td.textContent = field;
            row.appendChild(td);
        });

        return row;
    };

    viewButtons.forEach(button => {
        button.addEventListener('click', async (event) => {
            event.preventDefault();
            const token = button.dataset.token;
            
            // Show loading state
            membersList.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                <span class="visually-hidden"></span>
                            </div>
                        </div>
                    </td>
                </tr>
            `;
            
            userModal.show();
            
            try {
                const response = await fetch(`/user/${token}/members`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    if (data.members.length === 0) {
                        membersList.innerHTML = `
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Aucun membre trouvé
                                </td>
                            </tr>
                        `;
                    } else {
                        membersList.innerHTML = '';
                        data.members.forEach(member => {
                            membersList.appendChild(createMemberRow(member));
                        });
                    }
                } else {
                    membersList.innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center py-4 text-danger">
                                ${data.message}
                            </td>
                        </tr>
                    `;
                }
            } catch (error) {
                console.error('Failed to fetch members:', error);
                membersList.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-4 text-danger">
                            Une erreur est survenue lors de la récupération des membres
                        </td>
                    </tr>
                `;
            }
        });
    });

    if (modalCloseButton) {
        modalCloseButton.addEventListener('click', () => {
            userModal.hide();
        });
    }


 });