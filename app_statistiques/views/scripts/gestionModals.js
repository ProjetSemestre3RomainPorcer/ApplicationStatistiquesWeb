/* On part du principe qu'une page n'aura qu'un modal */
const genericModal = document.getElementById("modal");

if (genericModal) { // si la page a un modal
    genericModal.addEventListener("show.bs.modal", event => { // modal ouvert
        const triggeringButton = event.relatedTarget; // appelant

        /* Informations à afficher dans la pop-up */
        const modalAction = triggeringButton.getAttribute('data-bs-action');
        const modalTitle = triggeringButton.getAttribute('data-bs-title');
        const modalDescription
        = triggeringButton.getAttribute('data-bs-description');

        /* Affichage des informations */
        genericModal.querySelector(".modal-title").textContent = modalTitle;
        genericModal.querySelector(".modal-body").textContent = modalDescription;

        /* Mise à jour de l'URL du formulaire */
        genericModal.setAttribute("action", modalAction);
    });
}