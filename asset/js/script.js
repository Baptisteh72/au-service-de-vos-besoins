 /* --- A. Carrousel automatique --- */

       const track = document.getElementById('track');
if (track) {
    const slides = track.querySelectorAll('img');
    let index = 0;

    setInterval(() => {
        index++;
        if (index >= slides.length) index = 0;
        track.style.transform = `translateX(-${index * 100}%)`;
    }, 3000);
}

/* --- B. Menu déroulant --- */
const floatingBtn = document.getElementById('floatingBtn');
const floatingMenu = document.getElementById('floatingMenu');

if (floatingBtn && floatingMenu) {
    const btnIcon = floatingBtn.querySelector('.btn-icon');
    const btnText = floatingBtn.querySelector('.btn-text');

    function closeMenu() {
        floatingMenu.classList.remove('open');
        floatingBtn.classList.remove('active');
        floatingBtn.setAttribute('aria-expanded', 'false');
        btnIcon.textContent = '☰';
        btnText.textContent = 'Menu';
    }
/* Ouverture/fermeture dynamique du menu accessible */
    floatingBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = floatingMenu.classList.toggle('open');
        floatingBtn.classList.toggle('active');
        floatingBtn.setAttribute('aria-expanded', isOpen);

        if (isOpen) {
            btnIcon.textContent = '✕';
            btnText.textContent = 'Fermer';
        } else {
            btnIcon.textContent = '☰';
            btnText.textContent = 'Menu';
        }
    });

    document.querySelectorAll('.floating-link').forEach(link => {
        link.addEventListener('click', () => closeMenu());
    });

    document.addEventListener('click', (e) => {
        if (!floatingMenu.contains(e.target) && !floatingBtn.contains(e.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && floatingMenu.classList.contains('open')) {
            closeMenu();
        }
    });
}

/* --- C. Loupe interactive & Lightbox plein écran --- */
const zoomContainer = document.getElementById('zoomContainer');
const zoomImg = document.getElementById('zoomImg');
const loupeLens = document.getElementById('loupeLens');
const lightboxModal = document.getElementById('lightboxModal');
const lightboxImg = document.getElementById('lightboxImg');
const lightboxClose = document.getElementById('lightboxClose');

if (zoomContainer && zoomImg && loupeLens) {
    const zoomLevel = 2.2;

    zoomContainer.addEventListener('mousemove', (e) => {
        if (window.innerWidth <= 768) return;

        loupeLens.style.display = 'block';
        const rect = zoomImg.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const lensHalfW = loupeLens.offsetWidth / 2;
        const lensHalfH = loupeLens.offsetHeight / 2;

        loupeLens.style.left = `${x - lensHalfW}px`;
        loupeLens.style.top = `${y - lensHalfH}px`;
        loupeLens.style.backgroundImage = `url('${zoomImg.src}')`;
        loupeLens.style.backgroundSize = `${zoomImg.offsetWidth * zoomLevel}px ${zoomImg.offsetHeight * zoomLevel}px`;

        const bgX = (x * zoomLevel) - lensHalfW;
        const bgY = (y * zoomLevel) - lensHalfH;
        loupeLens.style.backgroundPosition = `-${bgX}px -${bgY}px`;
    });

    zoomContainer.addEventListener('mouseleave', () => {
        loupeLens.style.display = 'none';
    });

    if (lightboxModal && lightboxImg) {
        zoomContainer.addEventListener('click', () => {
            lightboxImg.src = zoomImg.src;
            lightboxModal.classList.add('active');
        });
    }
}

// Fermeture de la Lightbox (clic sur la croix, clic en dehors ou touche Échap)
if (lightboxClose && lightboxModal) {
    lightboxClose.addEventListener('click', () => {
        lightboxModal.classList.remove('active');
    });

    lightboxModal.addEventListener('click', (e) => {
        if (e.target === lightboxModal) {
            lightboxModal.classList.remove('active');
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightboxModal.classList.contains('active')) {
            lightboxModal.classList.remove('active');
        }
    });
}
/* --- D. Validation côté client et envoi asynchrone (Fetch API) --- */
const contactForm = document.getElementById('contactForm');
const formFeedback = document.getElementById('formFeedback');
const submitBtn = document.getElementById('submitBtn');

if (contactForm && formFeedback) {
    contactForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const nom = document.getElementById('nom').value.trim();
        const telephone = document.getElementById('telephone').value.trim();
        const email = document.getElementById('email').value.trim();
        const message = document.getElementById('message').value.trim();
        const rgpd = document.getElementById('rgpd').checked;

        // 1. Contrôles de saisie côté navigateur
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const telRegex = /^[0-9\s\.\-\+]{10,20}$/;

        if (nom.length < 2) {
            afficherMessage('⚠️ Veuillez indiquer votre nom ou entreprise (2 caractères min.).', 'error');
            return;
        }
        if (!emailRegex.test(email)) {
            afficherMessage('⚠️ Veuillez saisir une adresse e-mail valide.', 'error');
            return;
        }
        if (telephone !== '' && !telRegex.test(telephone)) {
            afficherMessage('⚠️ Le numéro de téléphone saisi est invalide.', 'error');
            return;
        }
        if (message.length < 10) {
            afficherMessage('⚠️ Merci de détailler votre besoin (10 caractères min.).', 'error');
            return;
        }
        if (!rgpd) {
            afficherMessage('⚠️ Vous devez accepter la politique de confidentialité (RGPD).', 'error');
            return;
        }

        // 2. Envoi asynchrone via l'API Fetch
        const formData = new FormData(contactForm);
        submitBtn.disabled = true;
        submitBtn.textContent = 'Envoi en cours...';

        try {
            const response = await fetch('traitement_contact.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                afficherMessage(result.message, 'success');
                contactForm.reset();
            } else {
                afficherMessage(result.message, 'error');
            }
        } catch (error) {
            afficherMessage('❌ Erreur réseau : impossible de contacter le serveur.', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Envoyer ma demande';
        }
    });

    function afficherMessage(texte, type) {
        formFeedback.textContent = texte;
        formFeedback.style.padding = '0.9rem';
        formFeedback.style.borderRadius = '8px';
        formFeedback.style.fontWeight = '600';
        formFeedback.style.marginBottom = '1rem';

        if (type === 'success') {
            formFeedback.style.backgroundColor = '#dcfce7';
            formFeedback.style.color = '#166534';
            formFeedback.style.border = '1px solid #86efac';
        } else {
            formFeedback.style.backgroundColor = '#fef3c7';
            formFeedback.style.color = '#92400e';
            formFeedback.style.border = '1px solid #fcd34d';
        }
    }
}