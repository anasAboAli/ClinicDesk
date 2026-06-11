<?php

$pageTitle = 'Admin Dashboard';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
    <div class="container-fluid">
        <h1>Admin Dashboard</h1>
    </div>
</section>

<section class="content">
<div class="container-fluid">

<div class="row">

<?php foreach ($roleCounts as $item): ?>
    <div class="col-lg-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $item['total'] ?></h3>
                <p><?= ucfirst($item['role']) ?></p>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<div class="col-lg-4">
    <div class="small-box bg-success">
        <div class="inner">
            <h3><?= $todayAppointments ?></h3>
            <p>Appointments Today</p>
        </div>
    </div>
</div>

</div>

<div class="card">
    <div class="card-header">
        Recent Appointments
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>
            <tr>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
            </thead>

            <tbody>

            <?php foreach ($recentAppointments as $appt): ?>
                <tr>
                    <td><?= sanitize($appt['patient_name']) ?></td>
                    <td><?= sanitize($appt['doctor_name']) ?></td>
                    <td><?= sanitize($appt['appt_date']) ?></td>
                    <td><?= sanitize($appt['status']) ?></td>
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