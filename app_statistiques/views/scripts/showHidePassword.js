
btnShowHidePassword = document.getElementById("password-eye");
password = document.getElementById("password");
eye = btnShowHidePassword.querySelector('#eye-icon');

btnShowHidePassword.addEventListener("click", function() {
    if (password.type === 'password') {
        password.type = 'text';
        eye.classList.remove("fa-eye-slash");
        eye.classList.add("fa-eye");

    } else {
        password.type = 'password';
        eye.classList.remove("fa-eye");
        eye.classList.add("fa-eye-slash");
    }
});