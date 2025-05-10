function initializeHomePage() {
    const faqItems = document.querySelectorAll('.home__faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.home__faq-question');
        
        if (question) {
            const newQuestion = question.cloneNode(true);
            question.parentNode.replaceChild(newQuestion, question);
            
            newQuestion.addEventListener('click', () => {
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });

                item.classList.toggle('active');
            });
        }
    });
}

document.addEventListener('DOMContentLoaded', initializeHomePage);
document.addEventListener('turbo:load', initializeHomePage);
document.addEventListener('turbo:render', initializeHomePage);