
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.newMember-table__row[data-href]');

    rows.forEach(row => {
        row.addEventListener('click', function () {
            window.location.href = this.getAttribute('data-href');
        });
    });

    const stopPropagationElements = document.querySelectorAll('.newMember-table__row a, .newMember-table__row button');
    stopPropagationElements.forEach(element => {
        element.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    });

    const toggleButton = document.getElementById('newMemberToggle');
    if (toggleButton) {
        toggleButton.addEventListener('change', function () {
            const formContainer = document.getElementById('newMemberFormContainer');
            if (this.checked) {
                formContainer.style.display = 'block';
                setTimeout(() => {
                    formContainer.style.opacity = '1';
                    formContainer.style.transform = 'translateY(0)';
                }, 10);
            } else {
                formContainer.style.opacity = '0';
                formContainer.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    formContainer.style.display = 'none';
                }, 300);
            }
        });
    }
});
