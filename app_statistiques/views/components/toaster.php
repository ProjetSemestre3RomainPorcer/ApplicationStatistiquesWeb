<!-- Toaster -->
<?php if (isset($toastType) && isset($toastMessage)) { ?>
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="toast" class="toast align-items-center border-0"
             role="alert" aria-live="assertive" aria-atomic="true">

            <div class="d-flex success-container">
                <div class="toast-body">
                    <div class="inner-toast-body">
                        <!-- Icône du toast -->
                        <i class="fa-regular <?= $toastType == "success"
                                                 ? "fa-circle-check success-mark"
                                                 : "fa-circle-xmark cross-mark" ?>"></i>

                        <!-- Message -->
                        <span><?= $toastMessage ?></span>
                    </div>
                </div>

                <button type="button" class="btn-close me-2 m-auto"
                        data-bs-dismiss="toast" aria-label="Fermer"></button>
            </div>
        </div>
    </div>

    <!-- Affichage du toast -->
    <?php echo "<script>bootstrap.Toast.getOrCreateInstance(document.getElementById('toast')).show()</script>"; ?>
<?php } ?>