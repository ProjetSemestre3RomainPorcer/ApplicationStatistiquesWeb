/* Récupération des champs de saisie et les zones d'affichage d'erreurs */
const roomNameInput = document.getElementById('roomName');
const roomNameError = document.getElementById('roomNameError');
const checkboxSalleInformatique = document.getElementById("isTechRoom");
const champNbOrdi = document.getElementById("nbComputer");
const champNbOrdiError = document.getElementById("nbComputerError");
const radiosImprimante = document.getElementsByName("hasPrinter");
const listesDeroulantes = document.getElementsByClassName("choices__inner");
const roomCapacityInput = document.getElementById('roomCapacity');
const roomCapacityError = document.getElementById('roomCapacityError');



/* Vérifie si le champ de la capacité de la salle contient des négatifs */
isCapacityNegative();

/* Vérifie si le champ de le nombre d'ordinateur est négatif   */
isComputerNumberNegative();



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


roomCapacityInput.addEventListener("input", isCapacityNegative);
champNbOrdi.addEventListener("input", isComputerNumberNegative);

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
    
    /* On vérifie si le champ du nombre d'ordi est utilisable */
    isComputerNumberNegative();

    if (event == null || !event.target.checked) {
        champNbOrdi.disabled = true;
        champNbOrdi.classList.add("filtre-desactive");
        radiosImprimante.forEach(radioImprimante => {
            radioImprimante.disabled = true;
            radioImprimante.classList.add("filtre-desactive");
        });
        Array.prototype.forEach.call(listesDeroulantes, function(listeDeroulante) {
          listeDeroulante.classList.add("filtre-desactive");
        });
    } else {
        champNbOrdi.disabled = false;
        champNbOrdi.classList.remove("filtre-desactive");
        radiosImprimante.forEach(radioImprimante => {
            radioImprimante.disabled = false;
            radioImprimante.classList.remove("filtre-desactive");
        });
        Array.prototype.forEach.call(listesDeroulantes, function(listeDeroulante) {
          listeDeroulante.classList.remove("filtre-desactive");
        });
    }
}

function isCapacityNegative() {
  if (roomCapacityInput.value.length > 0 
      && roomCapacityInput.value <= 0) {
      roomCapacityError.innerHTML = "La capacité doit être un entier positif";
  } else if (roomCapacityInput.value.length == 0) {
    roomCapacityError.innerHTML = "La capacité est un champ obligatoire";
  } else if (!isFinite(roomCapacityInput.value)) {
    roomCapacityError.innerHTML = "La capacité est un nombre";
  } else {
      roomCapacityError.innerHTML = "";
  }
}

function isComputerNumberNegative() {
  if (champNbOrdi.value.length > 0 
      && champNbOrdi.value <= 0 
      && checkboxSalleInformatique.checked) {
      champNbOrdiError.innerHTML = "Le nombre d'ordinateurs doit être un " 
                                    + "entier positif";
  } else if (champNbOrdi.value.length == 0
             && checkboxSalleInformatique.checked) {
      champNbOrdiError.innerHTML = "Le nombre d'ordinateurs est à renseigner"; 
  } else {
      champNbOrdiError.innerHTML = "";
  }
}