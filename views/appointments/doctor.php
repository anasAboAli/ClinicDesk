<?php

$pageTitle = 'My Schedule';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Doctor Schedule</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php require_once 'views/partials/alerts.php'; ?>

            <div class="card">
                <div class="card-body">

                    <form method="GET" class="mb-4">

                        <input type="hidden" name="page" value="appointments">
                        <input type="hidden" name="action" value="doctor">

                        <div class="row">

                            <div class="col-md-3">
                                <select name="status" class="form-control">
                                    <option value="">All Statuses</option>
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <input type="date"
                                    name="start_date"
                                    class="form-control">
                            </div>

                            <div class="col-md-3">
                                <input type="date"
                                    name="end_date"
                                    class="form-control">
                            </div>

                            <div class="col-md-3">
                                <button class="btn btn-primary btn-block">
                                    Filter
                                </button>
                            </div>

                        </div>

                    </form>

                    <table class="table table-bordered">

                        <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Reason</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($appointments as $appt): ?>

                            <tr>
                                <td><?= sanitize($appt['patient_name']) ?></td>
                                <td><?= sanitize($appt['appt_date']) ?></td>
                                <td><?= formatTime($appt['appt_time']) ?></td>
                                <td><?= sanitize($appt['status']) ?></td>
                                <td><?= sanitize($appt['reason']) ?></td>
                                <td>
                                    <?php if ($appt['status'] === 'pending'): ?>

                                        <form method="POST"
                                            action="index.php?page=appointments&action=update"
                                            style="display:inline;">

                                            <input type="hidden"
                                                name="csrf_token"
                                                value="<?= CSRF::generateToken() ?>">

                                            <input type="hidden"
                                                name="id"
                                                value="<?= $appt['id'] ?>">

                                            <input type="hidden"
                                                name="status"
                                                value="confirmed">

                                            <button class="btn btn-info btn-sm">
                                                Confirm
                                            </button>
                                        </form>

                                    <?php endif; ?>

                                    <?php if ($appt['status'] === 'confirmed'): ?>

                                        <form method="POST"
                                            action="index.php?page=appointments&action=update"
                                            style="display:inline;">

                                            <input type="hidden"
                                                name="csrf_token"
                                                value="<?= CSRF::generateToken() ?>">

                                            <input type="hidden"
                                                name="id"
                                                value="<?= $appt['id'] ?>">

                                            <input type="hidden"
                                                name="status"
                                                value="completed">

                                            <input type="text"
                                                name="doctor_notes"
                                                placeholder="Doctor notes"
                                                class="form-control form-control-sm mb-1">

                                            <button class="btn btn-success btn-sm">
                                                Complete
                                            </button>
                                        </form>

                                    <?php endif; ?>

                                    <?php if ($appt['status'] === 'completed'): ?>

                                        <a href="index.php?page=prescriptions&action=create&id=<?= $appt['id'] ?>"
                                        class="btn btn-primary btn-sm">
                                            Add Prescription
                                        </a>

                                    <?php endif; ?>

                                    <?php if ($appt['status'] !== 'completed' && $appt['status'] !== 'cancelled'): ?>

                                        <form method="POST"
                                            action="index.php?page=appointments&action=update"
                                            style="display:inline;">

                                            <input type="hidden"
                                                name="csrf_token"
                                                value="<?= CSRF::generateToken() ?>">

                                            <input type="hidden"
                                                name="id"
                                                value="<?= $appt['id'] ?>">

                                            <input type="hidden"
                                                name="status"
                                                value="cancelled">

                                            <button class="btn btn-danger btn-sm">
                                                Cancel
                                            </button>
                                        </form>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </section>

</div>

<?php require_once 'views/partials/footer.php'; ?>