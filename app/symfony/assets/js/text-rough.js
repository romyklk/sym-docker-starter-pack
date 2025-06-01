// Animation du texte rugueux dans la section hero
document.addEventListener('DOMContentLoaded', function () {
    initializeTextRough();
});

document.addEventListener('turbo:load', function () {
    initializeTextRough();
});

document.addEventListener('turbo:render', function () {
    initializeTextRough();
});

function initializeTextRough() {
    const textRoughElements = document.querySelectorAll('.text-rough-animate');

    if (textRoughElements.length === 0) return;

    // Détecter la langue actuelle du site
    const htmlLang = document.documentElement.lang || 'fr';
    
    // Récupérer les mots traduits depuis les attributs data-words-fr ou data-words-en
    let words = [];
    if (textRoughElements[0]) {
        // Utiliser l'attribut correspondant à la langue actuelle
        const wordsAttr = htmlLang === 'en' ? 'wordsEn' : 'wordsFr';
        
        if (textRoughElements[0].dataset[wordsAttr]) {
            // Diviser la chaîne de caractères en tableau
            words = textRoughElements[0].dataset[wordsAttr].split(',');
        } else {
            // Fallback si l'attribut n'existe pas pour la langue actuelle
            words = htmlLang === 'en' 
                ? ['Simplicity', 'Efficiency', 'Innovation', 'Excellence']
                : ['Simplicité', 'Efficacité', 'Innovation', 'Excellence'];
        }
    } else {
        // Fallback si aucun élément n'est trouvé
        words = ['Simplicité', 'Efficacité', 'Innovation', 'Excellence'];
    }
    let currentIndex = 0;

    // Fonction pour changer le mot
    function changeWord() {
        const element = textRoughElements[0];

        // Effet de transition
        element.style.opacity = '0';

        setTimeout(() => {
            // Changer le texte
            element.textContent = words[currentIndex];

            // Afficher le nouveau mot
            element.style.opacity = '1';

            // Passer au mot suivant
            currentIndex = (currentIndex + 1) % words.length;
        }, 300);
    }

    // Initialiser avec le premier mot
    textRoughElements[0].textContent = words[0];
    textRoughElements[0].style.opacity = '1';

    // Changer le mot toutes les 4 secondes
    setInterval(changeWord, 4000);
}
