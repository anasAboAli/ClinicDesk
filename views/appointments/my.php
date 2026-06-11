<?php

$pageTitle = 'My Appointments';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>My Appointments</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php require_once 'views/partials/alerts.php'; ?>

            <div class="card">
                <div class="card-body">

                    <form method="GET" class="mb-4">
                        <input type="hidden" name="page" value="appointments">
                        <input type="hidden" name="action" value="my">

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
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Reason</th>
                            <th>Action</th>
                            <th>Doctor Notes</th>
                        </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($appointments as $appt): ?>

                            <tr>
                                <td><?= sanitize($appt['doctor_name']) ?></td>

                                <td><?= sanitize($appt['appt_date']) ?></td>

                                <td><?= formatTime($appt['appt_time']) ?></td>

                                <td>
                                    <?php
                                    $badge = 'secondary';

                                    if ($appt['status'] === 'pending') {
                                        $badge = 'warning';
                                    }

                                    elseif ($appt['status'] === 'confirmed') {
                                        $badge = 'info';
                                    }

                                    elseif ($appt['status'] === 'completed') {
                                        $badge = 'success';
                                    }

                                    elseif ($appt['status'] === 'cancelled') {
                                        $badge = 'danger';
                                    }
                                    ?>

                                    <span class="badge badge-<?= $badge ?>">
                                        <?= sanitize($appt['status']) ?>
                                    </span>
                                </td>

                                <td><?= sanitize($appt['reason']) ?></td>

                                <td>
                                    <?php if ($appt['status'] === 'pending'): ?>
                                        <form method="POST"
                                            action="index.php?page=appointments&action=cancel">

                                            <input type="hidden"
                                                name="csrf_token"
                                                value="<?= CSRF::generateToken() ?>">

                                            <input type="hidden"
                                                name="id"
                                                value="<?= $appt['id'] ?>">

                                            <button class="btn btn-danger btn-sm">
                                                Cancel
                                            </button>

                                        </form>
                                    <?php endif; ?>
                                </td>
                                <td><?= sanitize($appt['doctor_notes'] ?? '') ?></td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                    <nav>
                        <ul class="pagination">

                            <?php if ($paginator->hasPrev()): ?>
                                <li class="page-item">
                                    <a class="page-link"
                                    href="?page=appointments&action=my&p=<?= $page - 1 ?>">
                                        Previous
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $paginator->totalPages(); $i++): ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link"
                                    href="?page=appointments&action=my&p=<?= $i ?>">
                                        <?= $i ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($paginator->hasNext()): ?>
                                <li class="page-item">
                                    <a class="page-link"
                                    href="?page=appointments&action=my&p=<?= $page + 1 ?>">
                                        Next
                                    </a>
                                </li>
                            <?php endif; ?>

                        </ul>
                    </nav>

                </div>
            </div>

        </div>
    </section>

</div>

<?php require_once 'views/partials/footer.php'; ?>