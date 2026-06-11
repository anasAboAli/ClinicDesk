<?php

$pageTitle = 'My Prescriptions';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>My Prescriptions</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-body">

                    <table class="table table-bordered">

                        <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Diagnosis</th>
                            <th>PDF</th>
                        </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($prescriptions as $p): ?>

                            <tr>
                                <td><?= sanitize($p['doctor_name']) ?></td>

                                <td><?= sanitize($p['appt_date']) ?></td>

                                <td>
                                    <?= sanitize(substr($p['diagnosis'], 0, 50)) ?>
                                </td>

                                <td>
                                    <?php if ($p['file_path']): ?>
                                        <a href="index.php?page=prescriptions&action=download&id=<?= $p['id'] ?>"
                                        class="btn btn-primary btn-sm">
                                            Download
                                        </a>
                                    <?php else: ?>
                                        No PDF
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