<?php

$pageTitle = 'Patient Dashboard';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
    <div class="container-fluid">
        <h1>Patient Dashboard</h1>
    </div>
</section>

<section class="content">
<div class="container-fluid">

<div class="row">

<div class="col-lg-4">
    <div class="small-box bg-info">
        <div class="inner">
            <h3><?= $activeAppointments ?></h3>
            <p>Active Appointments</p>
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

<div class="col-lg-4">
    <div class="small-box bg-primary">
        <div class="inner">
            <h3><?= $totalPrescriptions ?></h3>
            <p>Prescriptions</p>
        </div>
    </div>
</div>

</div>

<div class="card">
    <div class="card-header">
        Next Appointment
    </div>

    <div class="card-body">

        <?php if ($nextAppointment): ?>

            <p>
                Doctor:
                <strong><?= sanitize($nextAppointment['doctor_name']) ?></strong>
            </p>

            <p>
                Date:
                <strong><?= sanitize($nextAppointment['appt_date']) ?></strong>
            </p>

            <p>
                Time:
                <strong><?= formatTime($nextAppointment['appt_time']) ?></strong>
            </p>

        <?php else: ?>

            <p>No upcoming appointments.</p>

        <?php endif; ?>

    </div>
</div>

</div>
</section>
</div>

<?php require_once 'views/partials/footer.php'; ?>