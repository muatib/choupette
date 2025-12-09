document.addEventListener('DOMContentLoaded', function() {
    // Menu burger
    const burgerBtn = document.querySelector('.burger-menu');
    const navMobile = document.querySelector('.nav-mobile');

    if (burgerBtn && navMobile) {
        burgerBtn.addEventListener('click', function() {
            burgerBtn.classList.toggle('active');
            navMobile.classList.toggle('active');
        });
    }

    // Fermeture du menu au clic en dehors
    document.addEventListener('click', function(e) {
        if (!burgerBtn.contains(e.target) && !navMobile.contains(e.target)) {
            burgerBtn.classList.remove('active');
            navMobile.classList.remove('active');
        }
    });
    // Dropdown du compte
    const dropdownBtns = document.querySelectorAll('.dropdown-btn');

    dropdownBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const content = this.nextElementSibling;
            const isHidden = content.hidden;

            // Ferme tous les menus
            document.querySelectorAll('.dropdown-content').forEach(menu => {
                menu.hidden = true;
            });
            document.querySelectorAll('.dropdown-btn').forEach(button => {
                button.setAttribute('aria-expanded', 'false');
            });

            // Ouvre/ferme le menu cliqué
            content.hidden = !isHidden;
            this.setAttribute('aria-expanded', !isHidden);
        });
    });

    // Ferme au clic ailleurs
    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-content').forEach(menu => {
            menu.hidden = true;
        });
        document.querySelectorAll('.dropdown-btn').forEach(btn => {
            btn.setAttribute('aria-expanded', 'false');
        });
    });
});
