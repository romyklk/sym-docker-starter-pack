function initializeDashboardDropdowns() {
    document.querySelectorAll('.dropdown-toggle').forEach(function (dropdownToggle) {
        const newDropdownToggle = dropdownToggle.cloneNode(true);
        dropdownToggle.parentNode.replaceChild(newDropdownToggle, dropdownToggle);

        newDropdownToggle.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const dropdownMenu = this.nextElementSibling;
            if (dropdownMenu && dropdownMenu.classList.contains('dropdown-menu')) {
                const isOpen = dropdownMenu.classList.contains('show');

                document.querySelectorAll('.dropdown-menu.show').forEach(function (menu) {
                    menu.classList.remove('show');
                });

                if (!isOpen) {
                    dropdownMenu.classList.add('show');
                }
            }
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu.show').forEach(function (menu) {
                menu.classList.remove('show');
            });
        }
    });
}

document.addEventListener('DOMContentLoaded', initializeDashboardDropdowns);
document.addEventListener('turbo:load', initializeDashboardDropdowns);
document.addEventListener('turbo:render', initializeDashboardDropdowns);