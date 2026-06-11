<?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-<?= sanitize($_SESSION['flash']['type']) ?>">
        <?= sanitize($_SESSION['flash']['message']) ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>