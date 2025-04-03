document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('updateParticipantsModal');
    let currentWorshipId = null;

    function showFormError(message) {
        const errorElement = document.getElementById('participantsError');
        const inputElement = document.getElementById('participantsCount');
        errorElement.textContent = message;
        errorElement.style.display = 'block';
        inputElement.classList.add('is-invalid');
        inputElement.closest('.form-group').classList.add('shake');
        setTimeout(() => {
            inputElement.closest('.form-group').classList.remove('shake');
        }, 600);
    }

    function resetFormErrors() {
        const errorElement = document.getElementById('participantsError');
        const inputElement = document.getElementById('participantsCount');
        errorElement.textContent = '';
        errorElement.style.display = 'none';
        inputElement.classList.remove('is-invalid');
    }
    function showModal() {
        modal.classList.add('show');
        modal.style.display = 'block';
        document.body.classList.add('modal-open');
        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        document.body.appendChild(backdrop);
        setTimeout(() => {
            document.getElementById('participantsCount').focus();
        }, 500);
    }

    function closeModal() {
        modal.classList.remove('show');
        modal.style.display = 'none';
        document.body.classList.remove('modal-open');

        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.parentNode.removeChild(backdrop);
        }
    }

    document.querySelectorAll('.update-participants-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            currentWorshipId = this.getAttribute('data-worship-id');
            resetFormErrors();
            showModal();
        });
    });

    modal.querySelector('.close').addEventListener('click', closeModal);
    modal.querySelector('.btn-secondary').addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.getElementById('participantsCount').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('saveParticipants').click();
        }
    });

    document.getElementById('participantsCount').addEventListener('input', function () {
        resetFormErrors();
    });

    document.getElementById('saveParticipants').addEventListener('click', function () {
        const participants = document.getElementById('participantsCount').value;

        if (participants === '' || parseInt(participants) < 1) {
            showFormError('Le nombre de participants doit être au moins de 1');
            return;
        }

        const saveBtn = document.getElementById('saveParticipants');
        saveBtn.innerHTML = '<i class="fa fa-spinner fa-spin mr-2"></i>';
        saveBtn.disabled = true;

        fetch(`/middle/worship/${currentWorshipId}/update-participants`, {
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
                closeModal();
                window.location.href = data.redirect;
            })
            .catch(error => {
                saveBtn.innerHTML = '<i class="fa fa-save mr-2"></i>Enregistrer';
                saveBtn.disabled = false;
                showFormError('Une erreur de connexion est survenue');
            });
    });

    // Réinitialiser le formulaire à chaque ouverture de la modale
    const resetModalForm = function () {
        document.getElementById('participantsCount').value = '';
        resetFormErrors();
    };

    // Assigner l'initialisation du formulaire à l'événement d'affichage de la modale
    document.querySelectorAll('.update-participants-btn').forEach(btn => {
        btn.addEventListener('click', resetModalForm);
    });
});