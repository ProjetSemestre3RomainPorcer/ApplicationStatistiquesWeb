const intervenantExterieur = document.getElementById("intervenantExterieur");
const zone = document.getElementById('zoneIntervenant');

/* Champs des saisies */
const lastnameInput = document.getElementById('lastname');
const firstnameInput = document.getElementById('firstname');
const phoneInput = document.getElementById('phone');
const organismeInput = document.getElementById('organisme');
const startHourInput = document.getElementById('heureDebut');
const endHourInput = document.getElementById('heureFin');
const dateInput = document.getElementById('date');
const detailsInput = document.getElementById('details');

/* Champs des erreurs */
const lastnameError = document.getElementById('lastnameError');
const firstnameError = document.getElementById('firstnameError');
const phoneError = document.getElementById('phoneError');
const endHourError = document.getElementById('endHourError');
const dateError = document.getElementById('dateError');
const detailsError = document.getElementById('detailsError');

/* Liste des activités */
const listeActivite = document.getElementById('activite');

listeActivite.addEventListener("change", () => { // activité sélectionnée
    const optionSelectionnee = listeActivite.options[listeActivite.selectedIndex];
            
    let option = optionSelectionnee.text;
    if (option != "Formation" && option != "Prêt" && option != "Location") {
        intervenantExterieur.disabled = true;
        clearZoneIntervenant();
    } else { // possibilité de saisir un intervenant extérieur
        if (option == "Formation") {
            organismeInput.disabled = true;
            organismeInput.value = "";
        } else { // posibilité de saisir un organisme
            organismeInput.disabled = false;
        }
        intervenantExterieur.disabled = false;
    }
});

/* Gestion des erreurs */
/* Validité du nom */
lastnameInput.addEventListener("input", () => {
    if (lastnameInput.value.length == 0) {
        lastnameError.innerHTML = "Le nom ne doit pas être vide";
    } else if (lastnameInput.value.length > 50) {
        lastnameError.innerHTML = "Le nom doit être inférieur à 50 caractères";
    } else {
        lastnameError.innerHTML = "";
    }
});

/* Validité du prénom */
firstnameInput.addEventListener("input", () => {
    if (firstnameInput.value.length == 0) {
        firstnameError.innerHTML = "Le prénom ne doit pas être vide";
    } else if (firstnameInput.value.length > 50) {
        firstnameError.innerHTML = "Le prénom doit être inférieur à 50 caractères";
    } else {
        firstnameError.innerHTML = "";
    }
});

/* Validité du téléphone */
phoneInput.addEventListener("input", () => {
    if (phoneInput.value.length != 0 && isNaN(phoneInput.value)) {
        phoneError.innerHTML = "Uniquement des chiffres sont autorisés";
    } else if (phoneInput.value.length != 0 && phoneInput.value.length != 10) {
        phoneError.innerHTML = "Le numéro de téléphone doit avoir 10 chiffres";
    } else {
        phoneError.innerHTML = "";
    }
});

/* Validité de l'heure */
startHourInput.addEventListener("input", () => {
    if(startHourInput.value > endHourInput.value) {
        endHourError.innerHTML 
        = "L'heure de fin doit être supérieur à l'heure de début";
    } else {
        endHourError.innerHTML = "";
    }
});

endHourInput.addEventListener("input", () => {
    if(startHourInput.value >= endHourInput.value) {
        endHourError.innerHTML 
        = "L'heure de fin doit être supérieur à l'heure de début";
    } else {
        endHourError.innerHTML = "";
    }
});

detailsInput.addEventListener("input", () => {
    if (detailsInput.value.length >= 255) {
        detailsError.innerHTML 
        = "La description doit être inférieure à 255 caractères";
    } else {
        detailsError.innerHTML = "";
    }
})

function toggleZone() {
    if (intervenantExterieur.checked) {
        zone.style.display = 'flex';
    } else {
        clearZoneIntervenant();
    }
}

function clearZoneIntervenant() {
    intervenantExterieur.checked = false;
    zone.style.display = 'none';
    lastnameInput.value = '';
    firstnameInput.value = '';
    phoneInput.value = '';
    organismeInput.value = '';
}

intervenantExterieur.addEventListener("click", toggleZone);
intervenantExterieur.disabled = true;
toggleZone();