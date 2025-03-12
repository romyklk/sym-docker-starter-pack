document.addEventListener('DOMContentLoaded', function () {
    // Gestion des onglets
    const tabs = document.querySelectorAll('[data-bs-toggle="tab"]');

    tabs.forEach(tab => {
        tab.addEventListener('click', function (e) {
            e.preventDefault();

            tabs.forEach(t => {
                t.classList.remove('active');
                const pane = document.querySelector(t.getAttribute('href'));
                if (pane) {
                    pane.classList.remove('show', 'active');
                }
            });

            this.classList.add('active');
            const targetPane = document.querySelector(this.getAttribute('href'));
            if (targetPane) {
                targetPane.classList.add('show', 'active');
            }
        });
    });

    // Gestion des modales
    const messageLinks = document.querySelectorAll('[data-bs-toggle="modal"]');
    messageLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const targetModal = document.querySelector(this.getAttribute('data-bs-target'));
            if (targetModal) {
                // Fermer toutes les modales ouvertes
                document.querySelectorAll('.modal.show').forEach(modal => {
                    modal.classList.remove('show');
                    modal.style.display = 'none';
                });
                document.querySelector('.modal-backdrop')?.remove();

                // Ouvrir la nouvelle modale
                targetModal.style.display = 'block';
                targetModal.classList.add('show');

                // Ajouter le backdrop
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);

                // Empêcher le scroll du body
                document.body.style.overflow = 'hidden';
                document.body.style.paddingRight = '17px';
            }
        });
    });

    // Gestion de la fermeture des modales
    document.querySelectorAll('.btn-close, [data-bs-dismiss="modal"]').forEach(closeBtn => {
        closeBtn.addEventListener('click', function () {
            const modal = this.closest('.modal');
            if (modal) {
                modal.classList.remove('show');
                modal.style.display = 'none';
                document.querySelector('.modal-backdrop')?.remove();

                // Réactiver le scroll du body
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            }
        });
    });

    // Fermer la modale en cliquant en dehors
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('modal')) {
            e.target.classList.remove('show');
            e.target.style.display = 'none';
            document.querySelector('.modal-backdrop')?.remove();

            // Réactiver le scroll du body
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }
    });
});
