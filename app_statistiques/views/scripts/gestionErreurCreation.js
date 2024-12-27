const lastnameError = document.getElementById('lastnameError');
const firstnameError = document.getElementById('firstnameError');
const phoneError = document.getElementById('phoneError');
const loginError = document.getElementById('loginError');
const passwordError = document.getElementById('passwordError');

const lastnameInput = document.getElementById('lastname');
const firstnameInput = document.getElementById('firstname');
const phoneInput = document.getElementById('phone');
const loginInput = document.getElementById('login');
const passwordInput = document.getElementById('password');

lastnameInput.addEventListener("input", () => {
    if (lastnameInput.value.length == 0 ) {
        lastnameError.innerHTML = "Le nom ne doit pas être vide";
    } else if (lastnameInput.value.length > 50) {
        lastnameError.innerHTML = "Le nom doit être inférieur à 50 caractères";
    } else {
        lastnameError.innerHTML = "";
    }
});

firstnameInput.addEventListener("input", () => {
    if (firstnameInput.value.length == 0 ) {
        firstnameError.innerHTML = "Le prénom ne doit pas être vide";
    } else if (firstnameInput.value.length > 50) {
        firstnameError.innerHTML = "Le prénom doit être inférieur à 50 caractères";
    } else {
        firstnameError.innerHTML = "";
    }
});

phoneInput.addEventListener("input", () => {
    if (phoneInput.value.length != 0 && isNaN(phoneInput.value)) {
        phoneError.innerHTML = "Uniquement des chiffres sont autorisés";
    } else if (phoneInput.value.length != 0 && phoneInput.value.length != 4) {
        phoneError.innerHTML = "Le numéro de téléphone doit avoir 4 chiffres";
    } else {
        phoneError.innerHTML = "";
    }
});

loginInput.addEventListener("input", () => {
    if (loginInput.value.length == 0) {
        loginError.innerHTML = "L'identifiant ne doit pas être vide";
    } else {
        loginError.innerHTML = "";
    }
});

passwordInput.addEventListener("input", () => {
    if (passwordInput.value.length == 0) {
        passwordError.innerHTML = "Le mot de passe ne doit pas être vide";
    } else {
        passwordError.innerHTML = "";
    }
});