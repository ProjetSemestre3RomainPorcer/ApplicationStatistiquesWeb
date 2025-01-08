const estSalleInformatique = document.getElementById("isTechRoom");
estSalleInformatique.addEventListener("change", disableTechChoices);

/* Type de matériel */
const typeMateriel = document.getElementById("typeMateriel");
const choixTypeMateriel = new Choices(typeMateriel, {
    removeItemButton: true, // Permet de retirer des éléments sélectionnés
    placeholder: true, // Activer l'espace réservé
    loadingText: 'Chargement des types de matériel...',
    placeholderValue: 'Choisissez le type de matériel de la salle', // Texte de l'espace réservé
    noResultsText: 'Aucun type de matériel trouvé',
    noChoicesText: "Il n'y a aucun type de matériel répertorié",
    itemSelectText: 'Cliquez pour sélectionner',
    addChoices: true,
    addItemText: (value) => {
        return `Appuyez sur entrer pour ajouter <b>"${value}"</b>`;
    },
    uniqueItemText: 'Seulement des éléments uniques sont sélectionnables',
    customAddItemText: 'Seulement les types de matériel correspondants aux '
                       + 'critères peuvent être sélectionnés',
    searchChoices: true,
    position: 'auto',
    searchEnabled: true // Activer la recherche dans le menu déroulant
});


/* Logiciels installés */
const logicielsInstalles = document.getElementById('logicielsInstalles');
const choixLogiciels = new Choices(logicielsInstalles, {
    removeItemButton: true, // Permet de retirer des éléments sélectionnés
    placeholder: true, // Activer l'espace réservé
    loadingText: 'Chargement des logiciels installés...',
    placeholderValue: 'Choisissez les logiciels installés dans la salle', // Texte de l'espace réservé
    noResultsText: 'Aucun logiciel trouvé',
    noChoicesText: "Il n'y a aucun autre logiciel de répertorié",
    itemSelectText: 'Cliquez pour sélectionner',
    addChoices: true,
    addItemText: (value) => {
        return `Appuyez sur entrer pour ajouter <b>"${value}"</b>`;
    },
    customAddItemText:   'Seulement les logiciels correspondants aux '
                        + 'critères peuvent être sélectionnés',
    searchChoices: true,
    position: 'auto',
    searchEnabled: true // Activer la recherche dans le menu déroulant
});

/* On désactive les éléments liés à la création d'une salle informatique */
if (!checkboxSalleInformatique.checked) {
    disableTechChoices(null);
}
  

function disableTechChoices(event) {
    if (event == null || !event.target.checked) {
        choixLogiciels.disable();
        choixTypeMateriel.disable();
    } else {
        choixLogiciels.enable();
        choixTypeMateriel.enable();
    }
}