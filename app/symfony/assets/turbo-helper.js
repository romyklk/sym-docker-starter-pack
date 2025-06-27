import * as Turbo from '@hotwired/turbo';

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('a[href*="logout"]').forEach(link => {
        link.setAttribute('data-turbo', 'false');
    });
    
    document.querySelectorAll('a[href*="login"]').forEach(link => {
        link.setAttribute('data-turbo', 'false');
    });
    
    document.querySelectorAll('form[action*="login"]').forEach(form => {
        form.setAttribute('data-turbo', 'false');
    });
});

document.addEventListener('turbo:before-fetch-request', (event) => {
    event.detail.fetchOptions.headers['X-Turbo-Request'] = '1';
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
        event.detail.fetchOptions.headers['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
    }
});

document.addEventListener('turbo:before-fetch-response', (event) => {
    const response = event.detail.fetchResponse;
    
    if (response.redirected && response.location && typeof response.location === 'string') {
        const locationStr = response.location.toString();
        if (locationStr.indexOf('/login') !== -1 || locationStr.indexOf('/logout') !== -1) {
            event.preventDefault();
            window.location.href = response.location;
        }
    }
});
