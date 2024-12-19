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
    lastnameInput.value.length == 0 
    ? lastnameError.innerHTML = "Le nom ne doit pas être vide" 
    : lastnameError.innerHTML = "";
});

firstnameInput.addEventListener("input", () => {
    firstnameInput.value.length == 0
    ? firstnameError.innerHTML = "Le prénom ne doit pas être vide"
    : firstnameError.innerHTML = "";
});

phoneInput.addEventListener("input", () => {
    if (phoneInput.value.length != 0 && !Number.isInteger(parseInt(phoneInput.value))) {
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