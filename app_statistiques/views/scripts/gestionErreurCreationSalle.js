/* Récupération des champs de saisie et les zones d'affichage d'erreurs */
const roomNameInput = document.getElementById('roomName');
const roomNameError = document.getElementById('roomNameError');

const roomCapacityInput = document.getElementById('roomCapacity');
const roomCapacityError = document.getElementById('roomCapacityError');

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