document.addEventListener('DOMContentLoaded', function() {
    // 1. Ajout des IDs aux sections principales
    document.querySelector('.intro').id = 'intro-section';

    // Section à propos
    const aboutSection = document.querySelector('section.about');
    if (aboutSection) {
        aboutSection.id = 'why-section'; // Changé pour correspondre au lien "A propos de Choupette"
    }

    // Section atelier
    const workshopSection = document.querySelector('.patchwork-section');
    if (workshopSection) {
        workshopSection.id = 'workshop-section';
    }

    // Section carte
    const mapSection = document.querySelector('.map-container');
    if (mapSection) {
        mapSection.id = 'map-section';
    }

    // Section actualités
    const newsSection = document.querySelector('.news-carousel-section');
    if (newsSection) {
        newsSection.id = 'news-section';
    }

    // 2. Configuration du carrousel d'actualités
    const slides = document.querySelectorAll('.carousel-slide');
    const indicators = document.querySelectorAll('.indicator');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    let currentSlide = 0;
    let autoSlideInterval;

    // Fonction pour afficher une slide spécifique
    function showSlide(index) {
        if (slides.length === 0) return;

        // S'assurer que l'index est valide
        if (index < 0) index = slides.length - 1;
        if (index >= slides.length) index = 0;

        // Positionner les slides
        slides.forEach((slide, i) => {
            slide.style.transform = `translateX(${100 * (i - index)}%)`;
            slide.classList.toggle('active', i === index);
        });

        // Mise à jour des indicateurs
        indicators.forEach((indicator, i) => {
            indicator.classList.toggle('active', i === index);
        });

        currentSlide = index;
    }

    // Initialisation du carrousel
    function initCarousel() {
        if (slides.length === 0) return;

        // Positionner initialement chaque slide
        slides.forEach((slide, i) => {
            slide.style.transform = `translateX(${100 * i}%)`;
        });

        showSlide(0);
    }

    // Fonction pour démarrer le défilement automatique
    function startAutoSlide() {
        if (slides.length === 0) return;

        stopAutoSlide();
        autoSlideInterval = setInterval(() => {
            showSlide(currentSlide + 1);
        }, 6000);
    }

    // Fonction pour arrêter le défilement automatique
    function stopAutoSlide() {
        if (autoSlideInterval) {
            clearInterval(autoSlideInterval);
        }
    }

    // Configuration des boutons du carrousel
    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', () => {
            showSlide(currentSlide - 1);
            startAutoSlide();
        });

        nextBtn.addEventListener('click', () => {
            showSlide(currentSlide + 1);
            startAutoSlide();
        });
    }

    // Configuration des indicateurs
    if (indicators.length > 0) {
        indicators.forEach((indicator, i) => {
            indicator.addEventListener('click', () => {
                showSlide(i);
                startAutoSlide();
            });
        });
    }

    // Démarrer le carrousel
    initCarousel();
    startAutoSlide();

    // Pause au survol
    const carouselContainer = document.querySelector('.carousel-container');
    if (carouselContainer) {
        carouselContainer.addEventListener('mouseenter', stopAutoSlide);
        carouselContainer.addEventListener('mouseleave', startAutoSlide);
    }

    // 3. Configuration de la navigation par section
    const navLinks = document.querySelectorAll('.section-nav-link');

    // Défilement fluide pour tous les liens internes
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                const headerOffset = 100; // Ajustez selon la taille de votre header
                const offsetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // 4. Mise à jour de la section active pendant le défilement
    function updateActiveSection() {
        const scrollPosition = window.scrollY;

        // Créer une liste de sections avec leurs positions
        const sectionPositions = [];

        // Ajouter les positions de chaque section
        const sectionIds = ['intro-section', 'why-section', 'workshop-section', 'map-section', 'news-section'];

        sectionIds.forEach(id => {
            const section = document.getElementById(id);
            if (section) {
                const position = section.offsetTop;
                sectionPositions.push({ id, position });
            }
        });

        // Trier par position (du bas vers le haut)
        sectionPositions.sort((a, b) => b.position - a.position);

        // Trouver la section active (la première qui est au-dessus de la position de défilement)
        let activeId = null;

        for (const section of sectionPositions) {
            if (scrollPosition >= section.position - 200) { // Ajout d'une marge
                activeId = section.id;
                break;
            }
        }

        // Si aucune section n'est trouvée, utiliser la première
        if (!activeId && sectionPositions.length > 0) {
            activeId = sectionPositions[sectionPositions.length - 1].id;
        }

        // Mise à jour de la navigation
        if (activeId) {
            navLinks.forEach(link => {
                link.parentElement.classList.remove('active');
            });

            const activeLink = document.querySelector(`.section-nav-link[href="#${activeId}"]`);
            if (activeLink) {
                activeLink.parentElement.classList.add('active');
            }
        }
    }

    // Écouter l'événement de défilement
    window.addEventListener('scroll', updateActiveSection);

    // Initialiser la section active
    updateActiveSection();

    // 5. Configuration du bouton "Voir les actualités"
    const newsButton = document.querySelector('.news-button');
    if (newsButton) {
        newsButton.addEventListener('click', function(e) {
            e.preventDefault();
            const newsSection = document.getElementById('news-section');
            if (newsSection) {
                const headerOffset = 100;
                const offsetPosition = newsSection.getBoundingClientRect().top + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    }
})
