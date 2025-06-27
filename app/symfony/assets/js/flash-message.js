function initializeFlashMessages() {
    function removeFlashMessage(message) {
        message.classList.add('hiding');
        setTimeout(function () {
            if (message && message.parentNode) {
                message.parentNode.removeChild(message);
            }
        }, 500);
    }

    document.querySelectorAll('.flash-close').forEach(function (button) {
        const newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);

        newButton.addEventListener('click', function () {
            var message = this.closest('.flash-message');
            removeFlashMessage(message);
        });
    });

    document.querySelectorAll('.flash-message').forEach(function (message) {
        if (message.dataset.timeoutId) {
            clearTimeout(parseInt(message.dataset.timeoutId));
        }

        const timeoutId = setTimeout(function () {
            removeFlashMessage(message);
        }, 5000);

        message.dataset.timeoutId = timeoutId;
    });
}

document.addEventListener('DOMContentLoaded', initializeFlashMessages);
document.addEventListener('turbo:load', initializeFlashMessages);
document.addEventListener('turbo:render', initializeFlashMessages);