/* On part du principe qu'une page n'aura qu'un modal */
const genericModal = document.getElementById("modal");

if (genericModal) { // si la page a un modal
    genericModal.addEventListener("show.bs.modal", event => { // modal ouvert
        const triggeringButton = event.relatedTarget;
        const confirmButton = genericModal.querySelector("#btn-confirm");

        /* Informations à afficher dans la pop-up */
        const modalTitle = triggeringButton.getAttribute('data-bs-title');
        const modalDescription
        = triggeringButton.getAttribute('data-bs-description');

        /* Affichage des informations */
        genericModal.querySelector(".modal-title").textContent = modalTitle;
        genericModal.querySelector(".modal-body").textContent = modalDescription;

        /* Ecoute du bouton de confirmation pour envoyer le formulaire */
        confirmButton.addEventListener("click", () => {
            // Chargement de la page à la bonne URL
            window.location.href
            = triggeringButton.getAttribute('data-bs-action');
        });
    });
}