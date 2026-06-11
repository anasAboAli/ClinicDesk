<?php

$pageTitle = 'Reports';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="content-wrapper">

<section class="content-header">
    <div class="container-fluid">
        <h1>Reports</h1>
    </div>
</section>

<section class="content">
<div class="container-fluid">

<div class="card">
<div class="card-body">

<form method="GET">

    <input type="hidden" name="page" value="reports">

    <div class="form-group">
        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control" required>
    </div>

    <div class="form-group">
        <label>End Date</label>
        <input type="date" name="end_date" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Doctor</label>
        <select name="doctor_id" class="form-control">
            <option value="">All Doctors</option>

            <?php foreach ($doctors as $doctor): ?>
                <option value="<?= $doctor['id'] ?>">
                    <?= sanitize($doctor['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button class="btn btn-primary">
        Generate Report
    </button>

</form>

</div>
</div>

<?php if (!empty($reportData)): ?>

<div class="card">
<div class="card-body">

<a href="index.php?page=reports&action=export&start_date=<?= $_GET['start_date'] ?>&end_date=<?= $_GET['end_date'] ?>&doctor_id=<?= $_GET['doctor_id'] ?? '' ?>"
   class="btn btn-success mb-3">
    Export CSV
</a>

<table class="table table-bordered">

<thead>
<tr>
    <th>Patient</th>
    <th>Doctor</th>
    <th>Specialization</th>
    <th>Date</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

<?php foreach ($reportData as $row): ?>
<tr>
    <td><?= sanitize($row['patient_name']) ?></td>
    <td><?= sanitize($row['doctor_name']) ?></td>
    <td><?= sanitize($row['specialization_name']) ?></td>
    <td><?= sanitize($row['appt_date']) ?></td>
    <td><?= sanitize($row['status']) ?></td>
</tr>
<?php endforeach; ?>

</tbody>

</table>

</div>
</div>

<?php endif; ?>

</div>
</section>
</div>

<?php require_once 'views/partials/footer.php'; ?>