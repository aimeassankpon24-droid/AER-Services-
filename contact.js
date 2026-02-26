document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.querySelector('.contact-form');

    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault(); // Empêche le rechargement de la page

            // Récupération du bouton pour l'animation
            const submitBtn = contactForm.querySelector('.btn-send');
            const originalText = submitBtn.innerText;

            // Simulation d'envoi
            submitBtn.innerText = "Envoi en cours...";
            submitBtn.style.opacity = "0.7";
            submitBtn.disabled = true;

            // On simule un délai réseau de 1.5 seconde
            setTimeout(() => {
                // Message de succès
                alert("Merci ! Votre message a bien été envoyé à l'équipe RetraiteDigitale. Nous vous répondrons sous 24h.");
                
                // Réinitialisation du formulaire
                contactForm.reset();
                submitBtn.innerText = originalText;
                submitBtn.style.opacity = "1";
                submitBtn.disabled = false;
            }, 1500);
        });
    }
});