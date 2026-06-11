<?php

$pageTitle = 'Book Appointment';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Book Appointment</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php require_once 'views/partials/alerts.php'; ?>

            <div class="card">
                <div class="card-body">

                    <form method="POST"
                          action="index.php?page=appointments&action=store">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= CSRF::generateToken() ?>">

                        <div class="form-group">
                            <label>Doctor</label>

                            <select name="doctor_id"
                                    id="doctorSelect"
                                    class="form-control"
                                    required>

                                <option value="">Select Doctor</option>

                                <?php foreach ($doctors as $doctor): ?>
                                    <option
                                        value="<?= $doctor['id'] ?>"
                                        data-days="<?= sanitize($doctor['available_days']) ?>">
                                        <?= sanitize($doctor['name']) ?>
                                        (<?= sanitize($doctor['specialization_name']) ?>)
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Doctor Available Days</label>
                            <div id="availableDays" class="alert alert-info">
                                Select a doctor first
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Date</label>
                            <input type="date"
                                   name="appt_date"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Time Slot</label>

                            <select name="appt_time"
                                    class="form-control"
                                    required>

                                <option value="09:00:00">09:00</option>
                                <option value="09:30:00">09:30</option>
                                <option value="10:00:00">10:00</option>
                                <option value="10:30:00">10:30</option>
                                <option value="11:00:00">11:00</option>
                                <option value="11:30:00">11:30</option>
                                <option value="12:00:00">12:00</option>
                                <option value="12:30:00">12:30</option>
                                <option value="13:00:00">13:00</option>
                                <option value="13:30:00">13:30</option>
                                <option value="14:00:00">14:00</option>
                                <option value="14:30:00">14:30</option>
                                <option value="15:00:00">15:00</option>
                                <option value="15:30:00">15:30</option>
                                <option value="16:00:00">16:00</option>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Reason</label>
                            <textarea name="reason"
                                      class="form-control"
                                      rows="4"
                                      required></textarea>
                        </div>

                        <button class="btn btn-primary">
                            Book Appointment
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </section>

</div>

<script>
document.getElementById('doctorSelect').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const days = selected.getAttribute('data-days');

    document.getElementById('availableDays').innerText =
        days ? days : 'Select a doctor first';
});
</script>

<?php require_once 'views/partials/footer.php'; ?>