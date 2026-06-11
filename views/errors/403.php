<?php

$pageTitle = '403 Forbidden';

require_once 'views/partials/header.php';
?>

<div class="content-wrapper">

<section class="content">
<div class="error-page">

    <h2 class="headline text-danger">403</h2>

    <div class="error-content">
        <h3>
            <i class="fas fa-ban text-danger"></i>
            Access denied.
        </h3>

        <p>
            You are not authorized to access this page.
        </p>

        <a href="index.php?page=dashboard" class="btn btn-primary">
            Back to Dashboard
        </a>
    </div>

</div>
</section>

</div>

<?php require_once 'views/partials/footer.php'; ?>