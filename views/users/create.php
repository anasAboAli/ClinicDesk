<?php

$pageTitle = 'Create User';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Create User</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-body">

                    <form method="POST"
                          action="index.php?page=users&action=store">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= CSRF::generateToken() ?>">

                        <div class="form-group">
                            <label>Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <select name="role"
                                    class="form-control">
                                <option value="patient">Patient</option>
                                <option value="doctor">Doctor</option>
                            </select>
                            <div id="doctorFields" style="display:none;">
                                <div class="form-group">
                                    <label>Specialization</label>
                                    <select name="specialization_id" class="form-control">
                                        <?php foreach ($specializations as $spec): ?>
                                            <option value="<?= $spec['id'] ?>">
                                                <?= sanitize($spec['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Consultation Fee</label>
                                    <input type="number"
                                        step="0.01"
                                        name="consultation_fee"
                                        class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Bio</label>
                                    <textarea name="bio"
                                            class="form-control"></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Available Days</label><br>

                                    <?php
                                    $days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
                                    foreach ($days as $day):
                                    ?>
                                        <label class="mr-2">
                                            <input type="checkbox"
                                                name="available_days[]"
                                                value="<?= $day ?>">
                                            <?= $day ?>
                                        </label>
                                    <?php endforeach; ?>
                                </div>

                            </div>
                        </div>

                        <button class="btn btn-primary">
                            Save User
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </section>

</div>


<script>
document.querySelector('[name="role"]').addEventListener('change', function() {
    const doctorFields = document.getElementById('doctorFields');

    if (this.value === 'doctor') {
        doctorFields.style.display = 'block';
    } else {
        doctorFields.style.display = 'none';
    }
});
</script>

<?php require_once 'views/partials/footer.php'; ?>