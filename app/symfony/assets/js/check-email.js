document.addEventListener('DOMContentLoaded', function () {
    const card = document.querySelector('.login__card');
    if (card) {
        setTimeout(() => {
            card.classList.add('animated');
        }, 100);
    }
});