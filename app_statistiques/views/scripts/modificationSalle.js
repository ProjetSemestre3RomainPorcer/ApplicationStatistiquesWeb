const listes = document.querySelectorAll(".choices__input, .choices");

document.addEventListener("keydown", function(event) { // Touche pressée
    if (event.key === "Enter" // Touche entrée pressée
        /* Touche entrée pressée en dehors des champs des listes */
        && !Array.from(listes).includes(document.activeElement)) { 

        if (document.getElementById('modal').classList.contains('show')) {
            /* Pop-up ouverte, force la confirmation de la modification */
            document.getElementById("btn-confirm").click();
        } else {
            /* Force l'envoi du formulaire via le bouton d'enregistrement */
            document.getElementById("btn-enregistrement-modifications").click();
        }
        event.preventDefault();
    }
});