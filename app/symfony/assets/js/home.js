document.addEventListener('DOMContentLoaded', () => { // Initialiser AOS
    AOS.init({ duration: 1000, easing: 'ease-out-cubic', once: true, offset: 50 });
    
    const faqItems = document.querySelectorAll('.home__faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.home__faq-question');

        const answer = item.querySelector('.home__faq-answer');
        
        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');

            // Fermer tous les items actifs
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                }
            });

            // Basculer l'état de l'item cliqué
            item.classList.toggle('active');
        });
    });
});