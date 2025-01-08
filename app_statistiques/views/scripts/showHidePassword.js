
btnShowHidePassword = document.getElementById("password-eye");
password = document.getElementById("passwordField"); // page de connexion
eye = btnShowHidePassword.querySelector('#eye-icon');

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