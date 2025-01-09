/* Salles */ //TODO A UPDATE POUR LA CREATION DE RESA
const selectSalle = document.getElementById("salle");
const choixSalle = new Choices(selectSalle, {
    removeItemButton: true, // Permet de retirer des éléments sélectionnés
    placeholder: true, // Activer l'espace réservé
    loadingText: 'Chargement des salles...',
    placeholderValue: 'Choisissez la salle à réserver', // Texte de l'espace réservé
    noResultsText: 'Aucune salle trouvée',
    noChoicesText: "Il n'y a aucune salle de répertorié",
    itemSelectText: 'Cliquez pour sélectionner',
    addChoices: false, // L'utilisateur ne peut pas créer de salles de cette manière
    uniqueItemText: 'Seulement des éléments uniques sont sélectionnables',
    customAddItemText: 'Seulement les types de matériel correspondants aux '
                       + 'critères peuvent être sélectionnés',
    searchChoices: true,
    position: 'auto',
    searchEnabled: true // Activer la recherche dans le menu déroulant
});

/* Salles */ //TODO A UPDATE POUR LA CREATION DE RESA
const selectActivite = document.getElementById("activite");
const choixActivite = new Choices(selectActivite, {
    removeItemButton: true, // Permet de retirer des éléments sélectionnés
    placeholder: true, // Activer l'espace réservé
    loadingText: 'Chargement des activités...',
    placeholderValue: 'Choisissez l\'activité liée à la réservation', // Texte de l'espace réservé
    noResultsText: 'Aucune activité trouvée',
    noChoicesText: "Il n'y a aucune activité de répertorié",
    itemSelectText: 'Cliquez pour sélectionner',
    addChoices: false, // L'utilisateur ne peut pas créer de salles de cette manière
    uniqueItemText: 'Seulement des éléments uniques sont sélectionnables',
    customAddItemText: 'Seulement les types de matériel correspondants aux '
                       + 'critères peuvent être sélectionnés',
    searchChoices: true,
    position: 'auto',
    searchEnabled: true // Activer la recherche dans le menu déroulant
});