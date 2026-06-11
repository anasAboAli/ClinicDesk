<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link"
               data-widget="pushmenu"
               href="#">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item mr-3 mt-2">
            <?= sanitize(Auth::currentUser()['name']) ?>
        </li>

        <li class="nav-item">
            <form method="POST" action="index.php?page=logout">
                <input type="hidden"
                       name="csrf_token"
                       value="<?= CSRF::generateToken() ?>">

                <button class="btn btn-danger btn-sm">
                    Logout
                </button>
            </form>
        </li>
    </ul>

</nav>