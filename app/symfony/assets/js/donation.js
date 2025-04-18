document.addEventListener('DOMContentLoaded', function () {
    if (!HTMLElement.prototype.hasOwnProperty("popover")) {
        console.warn("Le navigateur ne prend pas en charge l'API Popover, fallback vers le mode traditionnel");

        const deleteBtn = document.getElementById("delete-btn-    {{ donation.id }}");
        const popover = document.getElementById("delete-popover-    {{ donation.id }}");
        const cancelBtn = popover.querySelector(".donation__show-modal-popover-btn-cancel");

        popover.removeAttribute("popover");
        deleteBtn.removeAttribute("popovertarget");
        cancelBtn.removeAttribute("popovertarget");
        cancelBtn.removeAttribute("popovertargetaction");

        // Créer un conteneur pour le modal en fallback
        const overlay = document.createElement('div');
        overlay.className = 'donation__show-modal-overlay';
        overlay.style.display = 'none';
        document.body.appendChild(overlay);

        // Déplacer le popover dans l'overlay
        popover.parentNode.removeChild(popover);
        overlay.appendChild(popover);

        popover.style.position = 'relative';
        popover.style.transform = 'none';
        popover.style.top = 'auto';
        popover.style.left = 'auto';

        deleteBtn.addEventListener("click", function (e) {
            e.preventDefault();
            overlay.style.display = "flex";
            document.body.style.overflow = "hidden";
        });

        cancelBtn.addEventListener("click", function () {
            overlay.style.display = "none";
            document.body.style.overflow = "";
        });

        overlay.addEventListener("click", function (e) {
            if (e.target === overlay) {
                overlay.style.display = "none";
                document.body.style.overflow = "";
            }
        });

        // Fermeture avec Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && overlay.style.display === 'flex') {
                overlay.style.display = "none";
                document.body.style.overflow = "";
            }
        });
    }

    document.querySelectorAll('.donation-item').forEach(function (item) {
        item.addEventListener('click', function () {
            const trigger = this.querySelector('.donation-item-trigger');
            if (trigger) {
                trigger.click();
            } else {
                const id = this.id.replace('donationItem', '');
                const popover = document.getElementById('donationDetail' + id);
                if (popover) {
                    if (typeof popover.showPopover === 'function') {
                        popover.showPopover();
                    } else {
                        popover.style.display = 'block';
                        popover.style.visibility = 'visible';
                        popover.style.opacity = '1';
                    }
                }
            }
        });
    });
    
    document.querySelectorAll('.donation__worship-detail-popover-close, .donation__worship-detail-popover-btn--secondary').forEach(function (button) {
        button.addEventListener('click', function () {
            const popoverId = this.getAttribute('popovertarget');
            if (popoverId) {
                const popover = document.getElementById(popoverId);
                if (popover && typeof popover.hidePopover !== 'function') {
                    popover.style.visibility = 'hidden';
                    popover.style.opacity = '0';
                    setTimeout(function () {
                        popover.style.display = 'none';
                    }, 300);
                }
            }
        });
    });
});