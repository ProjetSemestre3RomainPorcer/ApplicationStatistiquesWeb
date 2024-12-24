
btnShowHidePassword = document.getElementById("password-eye");
password = document.getElementById("password");


btnShowHidePassword.addEventListener("click", function() {
    if (password.type === 'password') {
        password.type = 'text';
    } else {
        password.type = 'password';
    }
});