<!-- Pop-up de confirmation générique (gérée à l'aide de Bootstrap) -->
<form class="modal fade" id="modal" method="POST" tabindex="-1"
      aria-labelledby="genericConfirmationModal" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- En-tête de la pop-up -->
            <div class="modal-header">
                <h1 class="modal-title fs-5"></h1> <!-- titre -->

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Corps (description) de la pop-up -->
            <div class="modal-body"></div>
            
            <!-- Boutons d'action -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" 
                        data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary" 
                        id="btn-confirm">Confirmer</button>
            </div>
        </div>
    </div>
</form>