document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    const closeButton = document.querySelector('.modal-close');
    const galleryItems = document.querySelectorAll('.gallery-item');

    // Ouvrir le modal
    galleryItems.forEach(item => {
        item.addEventListener('click', function() {
            const img = this.querySelector('.gallery-img');
            modal.style.display = "flex";
            modalImg.src = img.src;
            document.body.style.overflow = 'hidden'; // Empêcher le défilement
        });
    });

    // Fermer le modal
    function closeModal() {
        modal.style.display = "none";
        document.body.style.overflow = 'auto'; // Réactiver le défilement
    }

    closeButton.addEventListener('click', closeModal);
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Fermer avec la touche Echap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'flex') {
            closeModal();
        }
    });
});
