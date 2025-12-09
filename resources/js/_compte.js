document.addEventListener('DOMContentLoaded', function() {
    // Fonction pour basculer l'affichage du formulaire d'édition
    window.toggleEditForm = function(addressId) {
        const content = document.getElementById(`address-content-${addressId}`);
        const form = document.getElementById(`edit-form-${addressId}`);

        if (form.style.display === 'none') {
            content.style.display = 'none';
            form.style.display = 'block';
        } else {
            content.style.display = 'block';
            form.style.display = 'none';
        }
    }

    // Gestion des boutons pour afficher/masquer les mots de passe
    const toggleButtons = document.querySelectorAll('.toggle-password');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const input = this.previousElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                this.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
            } else {
                input.type = 'password';
                this.innerHTML = '<i class="fa-regular fa-eye"></i>';
            }
        });
    });
});
