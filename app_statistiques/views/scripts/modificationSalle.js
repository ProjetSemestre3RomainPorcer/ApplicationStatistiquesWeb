document.addEventListener("keydown", function(event) { // Touche pressée
    if (event.key === "Enter") { // Touche entrée pressée
        
        /* Force l'interaction avec le bouton d'enregistrement */
        document.getElementById("btn-enregistrement-modifications").click();
    }
});