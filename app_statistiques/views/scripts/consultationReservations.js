checkboxReservationsPersonnelles = document.getElementById("own-reservation-btn-id");
filtreNomEmploye = document.getElementById("name-filter");

/* Champs des saisies */
nameFilter = document.getElementById("name-filter");
activityFilter = document.getElementById("activity-filter");
roomFilter = document.getElementById("room-filter");
minDateFilter = document.getElementById("min-date-filter");
maxDateFilter = document.getElementById("max-date-filter");
minHourFilter = document.getElementById("min-hour-filter");
maxHourFilter = document.getElementById("max-hour-filter");

/* Champs des erreurs */
nameFilterError = document.getElementById("name-filter-error");
activityFilterError = document.getElementById("activity-filter-error");
roomFilterError = document.getElementById("room-filter-error");
minDateFilterError = document.getElementById("min-date-filter-error");
maxDateFilterError = document.getElementById("max-date-filter-error");
minHourFilterError = document.getElementById("min-hour-filter-error");
maxHourFilterError = document.getElementById("max-hour-filter-error");

/* Variables pour la vérification */
let minDateInput = undefined;
let maxDateInput = undefined;
let minHourInput = undefined;
let maxHourInput = undefined;

checkboxReservationsPersonnelles.addEventListener("input", changeNameFilterState);

/* Vérification des filtres au rechargement de la page */
dateFiltersCheck();
hourFiltersCheck();
changeNameFilterState();

function changeNameFilterState() {
    if (checkboxReservationsPersonnelles.checked) {
        filtreNomEmploye.disabled = true;
        filtreNomEmploye.placeholder = "";
        filtreNomEmploye.classList.add("filtre-desactive")
    } else {
        filtreNomEmploye.disabled = false;
        filtreNomEmploye.style.opacity = 1;
        filtreNomEmploye.placeholder = "ex: John Doe";
        filtreNomEmploye.classList.remove("filtre-desactive")
    }
}

/* Validité du nom */
nameFilter.addEventListener("input", () => {
    if (nameFilter.value.length > 150) {
        nameFilterError.innerHTML = "Le nom de l'employé  doit être inférieur à 150 caractères";
    } else {
        nameFilterError.innerHTML = "";
    }
});

/* Validité de la salle */
roomFilter.addEventListener("input", () => {
    if (roomFilter.value.length > 150) {
        roomFilterError.innerHTML = "Le nom de la salle doit être inférieur à 150 caractères";
    } else {
        roomFilterError.innerHTML = "";
    }
});

/* Cohérence des dates */
minDateFilter.addEventListener("blur", dateFiltersCheck);
maxDateFilter.addEventListener("blur", dateFiltersCheck);

/**
 * Vérifie si les dates sont cohérentes, c'est à dire que la date de
 * début de période ne dépasse pas celle de fin de période
 * @param event les données du champ de saisi
 */
function dateFiltersCheck(event = null) {
    
    /* Récupération des données saisies par l'utilisateur */
    if (event == null) { // la méthode est appelée sans les champs

        minDateInput = minDateFilter.value;
        maxDateInput = maxDateFilter.value;
        console.log(minDateFilter);
    } else if (event.srcElement.name == "dateMin") {
        minDateInput = event.target.value;
    } else if (event.srcElement.name == "dateMax") {
        maxDateInput = event.target.value;
    }

    if (minDateInput != undefined && minDateInput != ""
        && maxDateInput != undefined && maxDateInput != ""
        && minDateInput > maxDateInput) { // Cas limite
        
        minDateFilterError.innerHTML =   "Dates incorrectes";
    } else {
        minDateFilterError.innerHTML = "";
    }
}


/* Cohérence des heures */
minHourFilter.addEventListener("blur", hourFiltersCheck);
maxHourFilter.addEventListener("blur", hourFiltersCheck);

/**
 * Vérifie si les dates sont cohérentes, c'est à dire que la date de
 * début de période ne dépasse pas celle de fin de période
 * @param event les données du champ de saisi
 */
function hourFiltersCheck(event = null) {
    
    /* Récupération des données saisies par l'utilisateur */
    if (event == null) { // la méthode est appelée sans les champs
        minHourInput = minHourFilter.value;
        maxHourInput = maxHourFilter.value;
    } else if (event.srcElement.name == "hourMin") {
        minHourInput = event.target.value;
    } else if (event.srcElement.name == "hourMax") {
        maxHourInput = event.target.value;
    }

    if (minHourInput != undefined && minHourInput != ""
        && maxHourInput != undefined && maxHourInput != ""
        && minHourInput > maxHourInput) { // Cas limite
        
        minHourFilterError.innerHTML =   "Horaires incorrectes";
    } else {
        minHourFilterError.innerHTML = "";
    }
}