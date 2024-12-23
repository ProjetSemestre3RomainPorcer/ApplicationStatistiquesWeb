
// Initialisation de Choices.js
const softwareFilter = document.getElementById('logicielsInstalles-filter');
const softwareChoices = new Choices(softwareFilter, {
  removeItemButton: true, // Permet de retirer des éléments sélectionnés
  placeholder: true, // Activer l'espace réservé
  loadingText: 'Chargement du filtre des logiciels...',
  placeholderValue: 'Choisissez les logiciels que doit avoir la salle', // Texte de l'espace réservé
  noResultsText: 'Aucun logiciel trouvé',
  noChoicesText: "Il n'y a aucun autre logiciel de répertorié",
  itemSelectText: 'Cliquez pour sélectionner',
  uniqueItemText: 'Seulement des éléments uniques sont sélectionnables',
  customAddItemText:   'Seulement les logiciels correspondants aux '
                     + 'critères peuvent être sélectionnés',
  searchChoices: true,
  position: 'auto',
  searchEnabled: true // Activer la recherche dans le menu déroulant
});

// Ajouter un événement au bouton
document.getElementById('submit-btn').addEventListener('click', () => {
  // Récupérer les valeurs sélectionnées
  const selectedValues = Array.from(softwareFilter.selectedOptions).map(option => option.value);

  // Afficher les valeurs sélectionnées
  const output = document.getElementById('output');
  output.innerHTML = `<p>Selected Values: ${selectedValues.join(', ')}</p>`;
});
