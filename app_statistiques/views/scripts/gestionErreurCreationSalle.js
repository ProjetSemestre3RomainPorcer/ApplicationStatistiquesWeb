/* Récupération des champs de saisie et les zones d'affichage d'erreurs */
const roomNameInput = document.getElementById('roomName');
const roomNameError = document.getElementById('roomNameError');
const checkboxSalleInformatique = document.getElementById("isTechRoom");
const champNbOrdi = document.getElementById("nbComputer");
const radiosImprimante = document.getElementsByName("hasPrinter");
const listesDeroulantes = document.getElementsByClassName("choices__inner");

const roomCapacityInput = document.getElementById('roomCapacity');
const roomCapacityError = document.getElementById('roomCapacityError');

/* On désactive les éléments liés à la création d'une salle informatique */
if (!checkboxSalleInformatique.checked) {
  switchTechRoomFieldState(null);
}

checkboxSalleInformatique.addEventListener("change", switchTechRoomFieldState);

roomNameInput.addEventListener("input", () => {
  if (roomNameInput.value.length == 0) {
    roomNameError.innerHTML = "Le nom de la salle ne doit pas être vide";
  } else {
    roomNameError.innerHTML = "";
  }
});


roomCapacityInput.addEventListener("input", () => {
    if (roomCapacityInput.value <= 0) {
        roomCapacityError.innerHTML = "La capacité doit être un entier positif";
    } else {
        roomCapacityError.innerHTML = "";
    }
});

roomNameInput.addEventListener("input", () => {
    if (roomNameInput.value.length == 0) {
      roomNameError.innerHTML = "Le nom de la salle ne doit pas être vide";
    } else {
      roomNameError.innerHTML = "";
    }
});


roomNameInput.addEventListener("input", () => {
    if (roomNameInput.value.length == 0) {
      roomNameError.innerHTML = "Le nom de la salle ne doit pas être vide";
    } else {
      roomNameError.innerHTML = "";
    }
});

roomNameInput.addEventListener("input", () => {
    if (roomNameInput.value.length == 0) {
      roomNameError.innerHTML = "Le nom de la salle ne doit pas être vide";
    } else {
      roomNameError.innerHTML = "";
    }
});

/**
 * Active ou désactive les filtres concernant
 * les salles informatiques
 * @param event le bouton qui a été cliqué 
 */
function switchTechRoomFieldState(event) {
    if (event == null || !event.target.checked) {
        console.log(listesDeroulantes);
        champNbOrdi.disabled = true;
        champNbOrdi.classList.add("filtre-desactive");
        radiosImprimante.forEach(radioImprimante => {
            radioImprimante.disabled = true;
        });
        Array.prototype.forEach.call(listesDeroulantes, function(listeDeroulante) {
          listeDeroulante.classList.add("filtre-desactive");
        });
    } else {
        champNbOrdi.disabled = false;
        champNbOrdi.classList.remove("filtre-desactive");
        radiosImprimante.forEach(radioImprimante => {
            radioImprimante.disabled = false;
        });
        Array.prototype.forEach.call(listesDeroulantes, function(listeDeroulante) {
          listeDeroulante.classList.remove("filtre-desactive");
        });
    }
}