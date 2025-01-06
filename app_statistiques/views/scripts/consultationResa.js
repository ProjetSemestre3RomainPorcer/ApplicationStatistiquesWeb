checkboxReservationsPersonnelles = document.getElementById("own-reservation-btn-id");
filtreNomEmploye = document.getElementById("name-filter");

checkboxReservationsPersonnelles.addEventListener("change", changeNameFilterState);

function changeNameFilterState() {
    if (checkboxReservationsPersonnelles.checked) {
        filtreNomEmploye.disabled = true;
        filtreNomEmploye.style.opacity = 0.5;
        filtreNomEmploye.placeholder = "";
    } else {
        filtreNomEmploye.disabled = false;
        filtreNomEmploye.style.opacity = 1;
        filtreNomEmploye.placeholder = "ex: John Doe";
    }
}