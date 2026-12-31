
</div>
  </div>

<!-- Bootstrap Toast Notification -->
<?php if (isset($_SESSION['toast_message'])): ?>

<div class="toast-container position-fixed top-0 end-0 p-3">

    <div id="liveToast" class="toast text-bg-success border-0"
         role="alert" aria-live="assertive" aria-atomic="true">

        <div class="d-flex">

            <div class="toast-body">
                <?= htmlspecialchars($_SESSION['toast_message']) ?>
            </div>

            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"
                    aria-label="Close">
            </button>

        </div>

    </div>

</div>

<?php unset($_SESSION['toast_message']); ?>

<?php endif; ?>

<!-- JavaScript for Bootstrap Validation -->
<script>
    (function () {
        'use strict';

        // Get all forms with Bootstrap validation
        const forms = document.querySelectorAll('.needs-validation');

        // Apply validation to each form
        Array.from(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {

                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add('was-validated');

            }, false);
        });

    })();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript for Bootstrap Toast -->
<script>
    const toastElement = document.getElementById('liveToast');

    if (toastElement) {
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
    }
</script>

</body>
</html>
