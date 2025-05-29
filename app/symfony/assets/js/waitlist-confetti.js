// Waitlist Confetti and Success Animation
document.addEventListener('DOMContentLoaded', function () {
    // Écouter les événements Turbo Frame
    document.addEventListener('turbo:frame-load', function (event) {
        const frame = event.target;

        // Vérifier si c'est le frame de la waitlist qui a chargé du contenu de succès
        if (frame.id === 'waitlist-frame') {
            const successFrame = frame.querySelector('.waitlist-success-frame');

            if (successFrame) {
                // Déclencher les confettis après un petit délai pour laisser l'animation CSS se terminer
                setTimeout(() => {
                    triggerConfetti();
                }, 600);
            }
        }
    });
});

function triggerConfetti() {
    const canvas = document.getElementById('confettiCanvas');
    if (!canvas || typeof confetti === 'undefined') {
        return;
    }

    // Configuration du confetti
    const rect = canvas.getBoundingClientRect();
    const canvasConfetti = confetti.create(canvas, {
        resize: true,
        useWorker: true
    });

    // Premier burst de confettis
    canvasConfetti({
        particleCount: 100,
        spread: 70,
        origin: { x: 0.5, y: 0.6 },
        colors: ['#9e6de0', '#4299e1', '#48bb78', '#ed8936', '#f56565']
    });

    // Deuxième burst avec un délai
    setTimeout(() => {
        canvasConfetti({
            particleCount: 50,
            angle: 60,
            spread: 55,
            origin: { x: 0 },
            colors: ['#9e6de0', '#4299e1', '#48bb78']
        });
    }, 250);

    // Troisième burst
    setTimeout(() => {
        canvasConfetti({
            particleCount: 50,
            angle: 120,
            spread: 55,
            origin: { x: 1 },
            colors: ['#ed8936', '#f56565', '#9e6de0']
        });
    }, 400);
}
