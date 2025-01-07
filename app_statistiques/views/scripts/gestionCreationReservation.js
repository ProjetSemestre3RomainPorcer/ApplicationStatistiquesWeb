const intervenantExterieur = document.getElementById("intervenantExterieur");
const zone = document.getElementById('zoneIntervenant');

/* Champs des saisies */
const lastnameInput = document.getElementById('lastname');
const firstnameInput = document.getElementById('firstname');
const phoneInput = document.getElementById('phone');
const organismeInput = document.getElementById('organisme');

/* Champs des erreurs */
const lastnameError = document.getElementById('lastnameError');
const firstnameError = document.getElementById('firstnameError');
const phoneError = document.getElementById('phoneError');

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

function toggleZone() {
    if (intervenantExterieur.checked) {
        zone.style.display = 'flex';
    } else {
        zone.style.display = 'none';
        lastnameInput.value = '';
        firstnameInput.value = '';
        phoneInput.value = '';
        organismeInput.value = '';
    }
}

intervenantExterieur.addEventListener("click", toggleZone);

toggleZone();