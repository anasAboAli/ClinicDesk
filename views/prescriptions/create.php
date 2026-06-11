<?php

$pageTitle = 'Add Prescription';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Add Prescription</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-body">

                    <form method="POST"
                        action="index.php?page=prescriptions&action=store"
                        enctype="multipart/form-data">
                        <input type="hidden"
                               name="csrf_token"
                               value="<?= CSRF::generateToken() ?>">

                        <input type="hidden"
                               name="appointment_id"
                               value="<?= $appointment['id'] ?>">

                        <div class="form-group">
                            <label>Diagnosis</label>
                            <textarea name="diagnosis"
                                      class="form-control"
                                      rows="4"
                                      required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Medications</label>
                            <textarea name="medications"
                                      class="form-control"
                                      rows="4"
                                      required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Notes</label>
                            <textarea name="notes"
                                      class="form-control"
                                      rows="3"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Prescription PDF (Optional)</label>

                            <input type="file"
                                name="prescription_file"
                                class="form-control"
                                accept=".pdf">
                        </div>

                        <button class="btn btn-primary">
                            Save Prescription
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </section>

</div>

<?php require_once 'views/partials/footer.php'; ?>