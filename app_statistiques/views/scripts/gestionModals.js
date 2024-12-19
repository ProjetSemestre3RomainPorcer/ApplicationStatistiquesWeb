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
        
        /* Données du formulaire à ajouter */
        const modalData = triggeringButton.getAttribute('data-bs-data');

        /* Affichage des informations */
        genericModal.querySelector(".modal-title").textContent = modalTitle;
        genericModal.querySelector(".modal-body").textContent = modalDescription;

        /* Mise à jour de l'URL du formulaire */
        genericModal.setAttribute("action", modalAction);

        /* Ajout de données au formulaire si nécessaire */
        if (modalData) {
            Object.entries(JSON.parse(modalData)).forEach(([key, fieldId]) => {
                let newInput = genericModal.querySelector(`input[name="${key}"]`);

                if (!newInput) { // aucun champ existant pour cette donnée
                    /* Création du champ */
                    newInput = document.createElement("input");
                    newInput.type = "hidden";
                    newInput.name = key;
                    
                    /* Ajout au formulaire */
                    genericModal.appendChild(newInput);
                }
                
                /* Récupération du champ ayant l'id passé en paramètre */
                let field = document.getElementById(fieldId);
                if (field && field.value) {
                    newInput.value = field.value; // mise à jour de la valeur
                }
            });
        }
    });

    genericModal.addEventListener("hide.bs.modal", () => { // modal fermé
        const hiddenInputs 
        = genericModal.querySelectorAll('input[type="hidden"]');

        /* Suppression de tous les champs cachés rajoutés par le modal */
        hiddenInputs.forEach(element => {
            element.remove(); 
        });
    });
}