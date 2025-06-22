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


// Compte à rebours Waitlist form
 
function initCountdown() {
    const el = document.querySelector('.waitlist-form-subtitle');
    if (!el || el.dataset.countdownInitialized === "true") return;

    el.dataset.countdownInitialized = "true"; 

    document.head.insertAdjacentHTML('beforeend', `
      <style>
        .countdown { font-size: 2rem; font-weight: bold; transition: color 0.5s ease; color: green; }
        .countdown.warning { color: orange; animation: pulse 1.2s ease-in-out infinite; }
        .countdown.critical { color: red; animation: pulse 1s ease-in-out infinite; }
        @keyframes pulse {
          0% { opacity: 1; } 50% { opacity: 0.3; } 100% { opacity: 1; }
        }
      </style>
    `);

    const ACTIVE_DURATION = 4 * 60 * 60;
    const ORANGE_THRESHOLD = 1 * 60 * 60;
    const RED_THRESHOLD = 30 * 60;
    const FREEZE_DURATION = 20 * 60;
    const CYCLE_DURATION = ACTIVE_DURATION + FREEZE_DURATION;

    const formatTime = s => {
      const h = String(Math.floor(s / 3600));
      const m = String(Math.floor((s % 3600) / 60)).padStart(2, '0');
      const sec = String(s % 60).padStart(2, '0');
      return `${h} h ${m} min ${sec} sec`;
    };

    let startTime = localStorage.getItem('countdownStartTime');
    if (!startTime) {
      startTime = Date.now();
      localStorage.setItem('countdownStartTime', startTime);
    } else {
      startTime = parseInt(startTime, 10);
    }

    el.classList.add('countdown');

    const update = () => {
      const now = Date.now();
      const elapsed = Math.floor((now - startTime) / 1000);
      const cyclePos = elapsed % CYCLE_DURATION;

      let countdown = 0;
      let isFrozen = false;

      if (cyclePos < ACTIVE_DURATION) {
        countdown = ACTIVE_DURATION - cyclePos;
      } else {
        isFrozen = true;
        countdown = 0;
      }

      el.textContent = formatTime(countdown);
      el.classList.remove('warning', 'critical');
      if (isFrozen || countdown <= RED_THRESHOLD) {
        el.classList.add('critical');
      } else if (countdown <= ORANGE_THRESHOLD) {
        el.classList.add('warning');
      }
    };

    update();
    setInterval(update, 1000);
  }

  // Chargement initial
  window.addEventListener('DOMContentLoaded', initCountdown);

  // Gestion pour Turbo / navigation dynamique
  document.addEventListener('turbo:load', initCountdown);