// const urlParams = new URLSearchParams(queryString);

/* Récupération des modals sur la page */

const modalDelUser = new bootstrap.Modal(document.getElementById('del-user-popup'), {}); // 

/**
 * Génère le script pour une pop-up de type modal
 * @param {*} genericName le nom des boutons à affecter
 * @param {*} modalTitleName l'id du titre de la pop-up
 * @param {*} modalMessageName l'id du message interne à la pop-up
 * @param {*} onClickMethod la méthode à invoquer lors du clique sur
 *                          un des boutons pour générer le modal
 */
function createDynamicModal(genericName, modalTitleName, 
    modalMessageName, onClickMethod) {

    allBtn = document.getElementsByName(genericName); 
    btns = [];

    modalTitle  = document.getElementById(modalTitleName); 
    modalMessage = document.getElementById(modalMessageName); 

    /* Récupération de tous les boutons associés à del-user */
    for (let index = 0; index < allBtn.length; index++) {
        var id = allBtn[index].getAttribute('id');
        btns.push(document.getElementById(id));    
    }

    /* Bind de tous les boutons pour les rendres cliquables */
    for (let index = 0; index < btns.length; index++) {
        btns[index].addEventListener("click", onClickMethod);
        console.log(btns[index]);
    }
}

/**
 * Affiche la pop-up de suppression d'un utilisateur
 * @param {*} event l'action générée par le bouton
 */
function showDeletePopup(event) {
    /* Récupération des données de la page en fonction de l'id du bouton */
    currentBtnId = event.target.id;
    currentUserData = currentBtnId.split("-");
    currrentUserId = currentUserData[2];
    curentUserName = currentUserData[3];
    currentUserSurname = currentUserData[4];

    /* Champs à remplacer dans le modal */
    replaceModalUsername = document.getElementsByName("modal-complete-username");

    /* Modification des champs à remplacer */
    for (let index = 0; index < replaceModalUsername.length; index++) {
    replaceModalUsername[index].innerHTML 
    = " " + currentUserSurname + " " + curentUserName;
    }

    /* Configuration du bouton de confirmation */
    var btnConfirmation = document.getElementById("btn-confirm-delete-user");
    btnConfirmation.addEventListener("click", function() {

        /* Redirection lors du clique sur la page voulue */
        window.location.href 
        = "index.php?controller=Comptes&action=deleteUser&userId=" 
          + currrentUserId;
    });

    /* Affichage de la pop-up */
    modalDelUser.show();
}


createDynamicModal("del-user", "modal-del-user-title", "modal-del-user-message", showDeletePopup);