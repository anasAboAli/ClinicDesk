<?php

class UserController
{
    public function index()
    {
        Auth::requireRole('admin');

        $userModel = new UserModel();

        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $page = max(1, $page);

        $roleFilter = $_GET['role'] ?? '';

        if ($roleFilter) {
            $total = $userModel->countByRoleFilter($roleFilter);
        } else {
            $total = $userModel->countAll();
        }

        $paginator = new Paginator(
            $total,
            ITEMS_PER_PAGE,
            $page
        );

        if ($roleFilter) {
            $users = $userModel->getByRolePaginated(
                $roleFilter,
                ITEMS_PER_PAGE,
                $paginator->offset()
            );
        } else {
            $users = $userModel->getAllPaginated(
                ITEMS_PER_PAGE,
                $paginator->offset()
            );
        }

        require_once 'views/users/index.php';
    }

    public function create()
    {
        Auth::requireRole('admin');

        $specializationModel = new SpecializationModel();
        $specializations = $specializationModel->getAll();

        require_once 'views/users/create.php';
    }

    public function store()
    {
        Auth::requireRole('admin');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Invalid request.'
            ];

            redirect('index.php?page=users');
        }

        $userModel = new UserModel();
        $allowedRoles = ['doctor', 'patient'];
        if (!in_array($_POST['role'], $allowedRoles)) {
            redirect('index.php?page=users');
        }
        $existing = $userModel->findByEmail($_POST['email']);
        if ($existing) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Email already exists.'
            ];

            redirect('index.php?page=users&action=create');
        }
        $doctorModel = new DoctorModel();

        $data = [
            'name' => trim($_POST['name']),
            'email' => trim($_POST['email']),
            'password' => password_hash($_POST['password'], PASSWORD_BCRYPT),
            'role' => $_POST['role'],
            'phone' => trim($_POST['phone'])
        ];

        $userId = $userModel->create($data);

        if ($_POST['role'] === 'doctor') {
            $doctorData = [
                'user_id' => $userId,
                'specialization_id' => $_POST['specialization_id'],
                'bio' => $_POST['bio'],
                'consultation_fee' => $_POST['consultation_fee'],
                'available_days' => implode(',', $_POST['available_days'] ?? [])
            ];

            $doctorModel->create($doctorData);
        }

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'User created successfully.'
        ];

        redirect('index.php?page=users');
    }
}