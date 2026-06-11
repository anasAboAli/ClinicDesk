<?php

$pageTitle = '404 Not Found';

require_once 'views/partials/header.php';
?>

<div class="content-wrapper">

<section class="content">
<div class="error-page">

    <h2 class="headline text-warning">404</h2>

    <div class="error-content">
        <h3>
            <i class="fas fa-exclamation-triangle text-warning"></i>
            Page not found.
        </h3>

        <p>
            The page you requested does not exist.
        </p>

        <a href="index.php?page=dashboard" class="btn btn-primary">
            Back to Dashboard
        </a>
    </div>

</div>
</section>

</div>

<?php require_once 'views/partials/footer.php'; ?>