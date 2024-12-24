
btnShowHidePassword = document.getElementById("password-eye");
password = document.getElementById("password");
eye = btnShowHidePassword.querySelector('#eye-icon');

/* Version bouton à cliquer  TODO CHOISIR L'UN DES 2*/

// btnShowHidePassword.addEventListener("click", function() {
//     if (password.type === 'password') {
//         password.type = 'text';
//         eye.classList.remove("fa-eye-slash");
//         eye.classList.add("fa-eye");

//     } else {
//         password.type = 'password';
//         eye.classList.remove("fa-eye");
//         eye.classList.add("fa-eye-slash");
//     }
// });

/* Version bouton à maintenir  TODO CHOISIR L'UN DES 2*/

btnShowHidePassword.addEventListener("mousedown", function() {
    password.type = 'text';
    eye.classList.remove("fa-eye-slash");
    eye.classList.add("fa-eye");
});

btnShowHidePassword.addEventListener("mouseup", function() {
    password.type = 'password';
    eye.classList.remove("fa-eye");
    eye.classList.add("fa-eye-slash");
});

btnShowHidePassword.addEventListener("mouseout", function() {
    password.type = 'password';
    eye.classList.remove("fa-eye");
    eye.classList.add("fa-eye-slash");
});