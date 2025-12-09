// document.addEventListener('DOMContentLoaded', function() {
//     const toggleButtons = document.querySelectorAll('.toggle-password');

//     toggleButtons.forEach(button => {
//         button.addEventListener('click', function() {
//             const input = this.parentElement.querySelector('input');
//             const eyeOpen = this.querySelector('.eye-open');
//             const eyeClosed = this.querySelector('.eye-closed');

//             // Toggle le type de l'input
//             if (input.type === 'password') {
//                 input.type = 'text';
//                 eyeOpen.classList.remove('hidden');
//                 eyeClosed.classList.add('hidden');
//             } else {
//                 input.type = 'password';
//                 eyeOpen.classList.add('hidden');
//                 eyeClosed.classList.remove('hidden');
//             }

// resources/js/passwords.js
console.log('Script passwords.js chargé');

document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM chargé');

    const toggleButtons = document.querySelectorAll('.toggle-password');
    console.log('Nombre de boutons trouvés:', toggleButtons.length);

    toggleButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            console.log('Bouton cliqué');
            e.preventDefault();

            // Trouve l'input précédent
            const input = button.previousElementSibling;
            console.log('Input trouvé:', input);

            if (input && input.type) {
                console.log('Type actuel:', input.type);

                if (input.type === 'password') {
                    input.type = 'text';
                    button.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
                    console.log('Changé en text');
                } else {
                    input.type = 'password';
                    button.innerHTML = '<i class="fa-regular fa-eye"></i>';
                    console.log('Changé en password');
                }
            } else {
                console.log('Input non trouvé ou type non défini');
            }
        });
    });
});
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const requirements = {
        length: {
            regex: /.{12,}/,
            element: document.getElementById('length-check')
        },
        uppercase: {
            regex: /[A-Z]/,
            element: document.getElementById('uppercase-check')
        },
        lowercase: {
            regex: /[a-z]/,
            element: document.getElementById('lowercase-check')
        },
        number: {
            regex: /[0-9]/,
            element: document.getElementById('number-check')
        },
        special: {
            regex: /[!@#$%^&*(),.?":{}|<>]/,
            element: document.getElementById('special-check')
        }
    };

    passwordInput.addEventListener('input', function(e) {
        const password = e.target.value;

        // Vérifier chaque exigence
        for (const [key, requirement] of Object.entries(requirements)) {
            const isValid = requirement.regex.test(password);
            requirement.element.classList.toggle('requirement-met', isValid);
        }
    });

    // Réinitialiser les indicateurs quand le champ est vide
    passwordInput.addEventListener('blur', function(e) {
        if (!e.target.value) {
            for (const requirement of Object.values(requirements)) {
                requirement.element.classList.remove('requirement-met');
            }
        }
    });
});
