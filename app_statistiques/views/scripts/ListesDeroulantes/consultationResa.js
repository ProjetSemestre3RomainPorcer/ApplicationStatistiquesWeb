/* Type d'activité */
const activityFilterId = document.getElementById("activity-filter");
new Choices(activityFilterId, {
    
    removeItemButton: true, // Permet de retirer des éléments sélectionnés
    placeholder: true, // Activer l'espace réservé
    loadingText: 'Chargement des types de matériel...',
    noResultsText: 'Aucun type de matériel trouvé',
    noChoicesText: "Il n'y a aucun type de matériel répertorié",
    itemSelectText: '',
    addItems: true,
    addChoices: false,
    addItemText: (value) => {
        return `Appuyez sur entrer pour ajouter <b>"${value}"</b>`;
    },
    uniqueItemText: 'Seulement des éléments uniques sont sélectionnables',
    customAddItemText: 'Seulement les salles correspondants aux '
                       + 'critères peuvent être sélectionnés',
    searchChoices: true,
    position: 'auto',
    searchEnabled: true // Activer la recherche dans le menu déroulant
});

/* Ajout d'un id à une div de choices */
choicesDivActivity = document.getElementById("activity-filter").parentElement.parentElement;
choicesDivActivity.id = "choices-activity-filter";
