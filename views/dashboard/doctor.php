<?php

$pageTitle = 'Doctor Dashboard';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
    <div class="container-fluid">
        <h1>Doctor Dashboard</h1>
    </div>
</section>

<section class="content">
<div class="container-fluid">

<div class="row">

<div class="col-lg-4">
    <div class="small-box bg-info">
        <div class="inner">
            <h3><?= $totalAppointments ?></h3>
            <p>Total Appointments</p>
        </div>
    </div>
</div>

<div class="col-lg-4">
    <div class="small-box bg-warning">
        <div class="inner">
            <h3><?= $pendingAppointments ?></h3>
            <p>Pending</p>
        </div>
    </div>
</div>

<div class="col-lg-4">
    <div class="small-box bg-success">
        <div class="inner">
            <h3><?= $completedAppointments ?></h3>
            <p>Completed</p>
        </div>
    </div>
</div>

</div>

<div class="card">
    <div class="card-header">
        Upcoming Appointments
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>
            <tr>
                <th>Patient</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
            </thead>

            <tbody>

            <?php foreach ($upcomingAppointments as $appt): ?>
                <tr>
                    <td><?= sanitize($appt['patient_name']) ?></td>
                    <td><?= sanitize($appt['appt_date']) ?></td>
                    <td><?= formatTime($appt['appt_time']) ?></td>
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