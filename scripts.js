// On attend que le HTML soit chargé
document.addEventListener("DOMContentLoaded", function() {
    
    // On cherche l'élément #chiffre
    const sectionStats = document.getElementById("chiffre");

    // SÉCURITÉ : Si l'élément n'existe pas (sur pages Livres, Connexion, etc.)
    if (sectionStats === null) {
        console.log("Section statistiques absente : script désactivé pour cette page.");
        return; 
    }

    // Le reste du code ne s'exécute QUE si #chiffre existe
    let started = false;

    window.addEventListener("scroll", function() {
        const position = sectionStats.getBoundingClientRect().top;
        const screenHeight = window.innerHeight;

        if (!started && position < screenHeight - 50) {
            const counters = document.querySelectorAll(".counter");
            
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute("data-target"));
                if (isNaN(target)) return;

                let count = 0;
                const duration = 2000; 
                const increment = target / (duration / 16);

                const updateCount = () => {
                    count += increment;
                    if (count < target) {
                        counter.innerText = Math.floor(count);
                        requestAnimationFrame(updateCount);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
            });
            started = true;
        }
    });
});


$(document).ready(function() { 
    // 1. Défilement fluide (pour les liens de navigation)
    $('nav a').click(function(event) { 
        if (this.hash !== "") {
            event.preventDefault(); 
            var hash = this.hash;
            $('html, body').animate({ 
                scrollTop: $(hash).offset().top 
            }, 1000); 
        }
    }); 

    // 2. Filtrage des livres (Recherche)
    $('#search').on('keyup', function() { 
        var value = $(this).val().toLowerCase(); 
        
        // On filtre les éléments ayant la classe .book-item
        $('.book-item').filter(function() { 
            // On vérifie si le texte à l'intérieur de la carte contient la recherche
            // toggle(true) affiche, toggle(false) cache
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1); 
        }); 
    }); 
});

document.querySelector('form').addEventListener('submit', function(event) {
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');

        // On réinitialise la validation à chaque tentative
        confirmPassword.setCustomValidity('');

        if (password.value !== confirmPassword.value) {
            // Si les mots de passe sont différents, on définit un message d'erreur
            confirmPassword.setCustomValidity('Les mots de passe ne correspondent pas.');
            
            // On force l'affichage du message d'erreur natif
            confirmPassword.reportValidity();
            
            // On empêche l'envoi du formulaire
            event.preventDefault();
        }
    });

    // Optionnel : Effacer l'erreur dès que l'utilisateur recommence à taper
    document.getElementById('confirmPassword').addEventListener('input', function() {
        this.setCustomValidity('');
    });
