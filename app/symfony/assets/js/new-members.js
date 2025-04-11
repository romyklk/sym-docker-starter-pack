document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.newMember-table__row[data-href]');
    rows.forEach(row => {
        row.addEventListener('click', function () {
            window.location.href = this.getAttribute('data-href');
        });
    });
});