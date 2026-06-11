<?php

$pageTitle = 'Users Management';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Users Management</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Users</h3>
                    <a href="index.php?page=users&action=create"
                    class="btn btn-primary btn-sm float-right">
                        Create User
                    </a>
                </div>

                <div class="card-body">

                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><?= sanitize($user['name']) ?></td>
                                <td><?= sanitize($user['email']) ?></td>
                                <td><?= sanitize($user['role']) ?></td>
                                <td>
                                    <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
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