document.addEventListener('DOMContentLoaded', function() {
    const backToTopButton = document.getElementById('back-to-top');

    // Afficher le bouton lorsque l'utilisateur descend la page
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) { // Modifiez cette valeur selon vos besoins
            backToTopButton.classList.add('visible');
        } else {
            backToTopButton.classList.remove('visible');
        }
    });

    // Remonter en haut de page lorsque le bouton est cliqué
    backToTopButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});
