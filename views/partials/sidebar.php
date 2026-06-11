<?php $role = Auth::role(); ?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="index.php?page=dashboard" class="brand-link">
        <span class="brand-text font-weight-light ml-2">
            ClinicDesk
        </span>
    </a>

    <div class="sidebar">

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column">

                <li class="nav-item">
                    <a href="index.php?page=dashboard" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <?php if ($role === 'admin'): ?>

                    <li class="nav-item">
                        <a href="index.php?page=users" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Users</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=users&role=doctor" class="nav-link">
                            <i class="nav-icon fas fa-user-md"></i>
                            <p>Doctors</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=reports" class="nav-link">
                            <i class="nav-icon fas fa-file-csv"></i>
                            <p>Reports</p>
                        </a>
                    </li>

                <?php endif; ?>

                <?php if ($role === 'doctor'): ?>

                    <li class="nav-item">
                        <a href="index.php?page=appointments&action=doctor" class="nav-link">
                            <i class="nav-icon fas fa-calendar"></i>
                            <p>My Schedule</p>
                        </a>
                    </li>

                <?php endif; ?>

                <?php if ($role === 'patient'): ?>

                    <li class="nav-item">
                        <a href="index.php?page=appointments&action=create" class="nav-link">
                            <i class="nav-icon fas fa-calendar-plus"></i>
                            <p>Book Appointment</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?page=appointments&action=my" class="nav-link">
                            <i class="nav-icon fas fa-calendar"></i>
                            <p>My Appointments</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?page=prescriptions&action=my" class="nav-link">
                            <i class="nav-icon fas fa-file-medical"></i>
                            <p>My Prescriptions</p>
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </nav>

    </div>
</aside>