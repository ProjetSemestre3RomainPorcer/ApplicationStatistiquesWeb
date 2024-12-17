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

    /* Récupération de tous les boutons associés au nom générique */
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
    currentBtn = event.target;
    console.log();
    currentUserId = currentBtn.id.split("-")[2]; // Récupération du user id
    curentUserName = currentBtn.dataset.userName;
    currentUserSurname = currentBtn.dataset.userSurname;

    /* Champs à remplacer dans le modal */
    replaceModalUsername = document.getElementsByName("modal-complete-username");

    /* Modification des champs à remplacer */
    updateModalPlaceholders(replaceModalUsername, 
                            " " + currentUserSurname + " " + curentUserName)

    /* Configuration du bouton de confirmation */
    configureModalConfirmationBtn(
        "btn-confirm-delete-user", 
        "index.php?controller=Comptes&action=deleteUser&userId="+currentUserId
    );

    /* Affichage de la pop-up */
    modalDelUser.show();
}

/**
 * Change les placeholders des modals / pop-ups utilisés dans la vue
 * pour y insérer les données voulues
 * @param {*} areasToUpdate Zones où mettre les données (collection)
 * @param {*} whatToAdd La donnée à mettre dans toutes les zones
 */
function updateModalPlaceholders(areasToUpdate, whatToAdd) {
    for (let index = 0; index < areasToUpdate.length; index++) {
        replaceModalUsername[index].innerHTML 
        = whatToAdd;
    }
}

/**
 * Permet au bouton d'action principale du modal de rediriger
 * vers une page
 * @param {*} modalBtnId L'id du bouton associé à l'action voulue du modal
 * @param {*} yasmfLikePath L'url avec le controleur, l'action et 
 *                          d'autres paramètres si besoin
 */
function configureModalConfirmationBtn(modalBtnId, yasmfLikePath) {
    /* Configuration du bouton de confirmation */
    var btnConfirmation = document.getElementById(modalBtnId);
    btnConfirmation.addEventListener("click", function() {

        /* Redirection lors du clique sur la page voulue */
        window.location.href 
        = yasmfLikePath;
    });
}

createDynamicModal("del-user", "modal-del-user-title", "modal-del-user-message", showDeletePopup);






// ====================================================== //

/*
 * TODO: A METTRE DANS UN MARKDOWN
 * Le code ci-dessous est la template pour pouvoir développer
 * une fonction gérant une pop-up (modal en Bootstrap 5.3)
 * 
 * Il sert donc à montrer étape par étape comment faire pour
 * rendre fonctionnel un modal et l'utiliser correctement
 */


// 1. Définir un modal
// const demoModal = new bootstrap.Modal(document.getElementById('[MODAL-ID]'), {}); 
//
// 2. Définir une fonction associée au modal
//
// function show[TYPE]Popup(event) {
//     /* Récupération des données de la page  */
//     currentBtn = event.target;
// 
//     /* Champs à remplacer dans le modal */
//     dataPlaceholder = document.getElementsByName("modal-data-placeholder");
//
//     /* Modification des champs à remplacer */
//     updateModalPlaceholders(dataPlaceholder, [DATA TO MODIFY / ADD])
//
//     /* Configuration du bouton de confirmation */
//     configureModalConfirmationBtn(
//         [CONFIRMATION BUTTON NAME], 
//         [REDIRECTION URL]
//     );
//
//     /* Affichage de la pop-up */
//     demoModal.show();
// }
//
// 3. Créer le modal avec la fonction createDynamicModal
//
// createDynamicModal(genericName, modalTitleName, 
//                    modalMessageName, onClickMethod);